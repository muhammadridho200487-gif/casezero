<?php

namespace App\Http\Controllers\Detective;

use App\Http\Controllers\Controller;
use App\Models\Character;
use App\Models\Evidence;
use App\Models\Investigation;
use App\Models\MotiveOption;
use App\Models\Solution;
use App\Services\InvestigationScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConclusionController extends Controller
{
    public function create(Investigation $investigation): View
    {
        $this->authorizeInvestigation($investigation);

        abort_unless($investigation->status === 'in_progress', 403);

        $characters = Character::where('case_id', $investigation->case_id)
            ->orderBy('name')
            ->get();

        $motives = MotiveOption::where('case_id', $investigation->case_id)
            ->orderBy('sort_order')
            ->get();

        $evidences = Evidence::where('case_id', $investigation->case_id)
            ->whereIn(
                'id',
                $investigation->discoveries()
                    ->whereNotNull('evidence_id')
                    ->pluck('evidence_id')
            )
            ->orderBy('sort_order')
            ->get();

        return view('detective.investigations.conclusion', compact(
            'investigation',
            'characters',
            'motives',
            'evidences'
        ));
    }

    public function store(
        Request $request,
        Investigation $investigation,
        InvestigationScoringService $scoring
    ): RedirectResponse {
        $this->authorizeInvestigation($investigation);

        $validated = $request->validate([
            'selected_culprit_id' => ['required', 'integer'],
            'selected_motive_option_id' => ['required', 'integer'],
            'evidence_ids' => ['required', 'array', 'min:1', 'max:5'],
            'evidence_ids.*' => ['required', 'integer', 'distinct'],
        ]);

        DB::transaction(function () use (
            $investigation,
            $validated,
            $scoring
        ) {
            $locked = Investigation::query()
                ->whereKey($investigation->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                (int) $locked->user_id === (int) auth()->id(),
                403
            );

            abort_unless($locked->status === 'in_progress', 403);

            abort_if($locked->submissions()->exists(), 403);

            $culpritValid = Character::where('case_id', $locked->case_id)
                ->whereKey($validated['selected_culprit_id'])
                ->exists();

            $motiveValid = MotiveOption::where('case_id', $locked->case_id)
                ->whereKey($validated['selected_motive_option_id'])
                ->exists();

            if (!$culpritValid || !$motiveValid) {
                throw ValidationException::withMessages([
                    'selected_culprit_id' => 'Tersangka atau motif tidak valid untuk kasus ini.',
                ]);
            }

            $evidenceIds = array_map('intval', $validated['evidence_ids']);

            $validCount = Evidence::where('case_id', $locked->case_id)
                ->whereIn('id', $evidenceIds)
                ->whereIn(
                    'id',
                    $locked->discoveries()
                        ->whereNotNull('evidence_id')
                        ->pluck('evidence_id')
                )
                ->count();

            if ($validCount !== count($evidenceIds)) {
                throw ValidationException::withMessages([
                    'evidence_ids' => 'Pilih hanya evidence yang sudah ditemukan dalam kasus ini.',
                ]);
            }

            $solution = Solution::where('case_id', $locked->case_id)
                ->firstOrFail();

            $result = $scoring->calculate(
                $locked,
                $solution,
                (int) $validated['selected_culprit_id'],
                (int) $validated['selected_motive_option_id'],
                $evidenceIds
            );

            $submission = $locked->submissions()->create([
                'selected_culprit_id' => $validated['selected_culprit_id'],
                'selected_motive_option_id' => $validated['selected_motive_option_id'],
                'score' => $result['score'],
                'correct_evidence_count' => $result['correct_evidence_count'],
                'wrong_evidence_count' => $result['wrong_evidence_count'],
                'hints_used' => $locked->hints_used,
                'submitted_at' => now(),
            ]);

            foreach ($evidenceIds as $evidenceId) {
                $submission->selectedEvidences()->create([
                    'evidence_id' => $evidenceId,
                    'is_correct' => in_array(
                        $evidenceId,
                        $result['correct_evidence_ids'],
                        true
                    ),
                ]);
            }

            $locked->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);
        });

        return redirect()
    ->route('detective.investigations.result', $investigation)
    ->with('success', 'Kesimpulan berhasil dikirim dan investigasi selesai.');
    }

    private function authorizeInvestigation(
        Investigation $investigation
    ): void {
        abort_unless(
            (int) $investigation->user_id === (int) auth()->id(),
            403
        );
    }
}