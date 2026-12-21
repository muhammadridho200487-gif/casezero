<?php

namespace App\Http\Controllers\Detective;

use App\Http\Controllers\Controller;
use App\Models\CaseFile;
use App\Models\Clue;
use App\Models\Evidence;
use App\Models\Hint;
use App\Models\Investigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InvestigationController extends Controller
{
    // Investigation History
    public function index(): View
    {
        $investigations = Investigation::query()
            ->where('user_id', auth()->id())
            ->with([
                'caseFile.genre',
                'submissions' => function ($query) {
                    $query->orderByDesc('id');
                },
            ])
            ->orderByDesc('id')
            ->paginate(10);

        return view('detective.investigations.index', compact(
            'investigations'
        ));
    }

    // Start / Resume Investigation
    public function start(CaseFile $caseFile): RedirectResponse
    {
        abort_unless(
            $caseFile->status === 'published'
            && $caseFile->solution()->exists(),
            404
        );

        $investigation = DB::transaction(function () use ($caseFile) {
            $lockedCase = CaseFile::query()
                ->whereKey($caseFile->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $lockedCase->status === 'published'
                && $lockedCase->solution()->exists(),
                404
            );

            $existing = Investigation::query()
                ->where('user_id', auth()->id())
                ->where('case_id', $lockedCase->id)
                ->where('status', 'in_progress')
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing;
            }

            return Investigation::create([
                'user_id' => auth()->id(),
                'case_id' => $lockedCase->id,
                'status' => 'in_progress',
                'hints_used' => 0,
                'started_at' => now(),
            ]);
        });

        return redirect()
            ->route('detective.investigations.show', $investigation)
            ->with('success', 'Investigasi siap dilanjutkan.');
    }

    // Investigation Workspace
    public function show(Investigation $investigation): View
    {
        $this->authorizeInvestigation($investigation);

        $investigation->load([
            'caseFile.genre',
            'caseFile.characters',
            'discoveries.evidence',
            'discoveries.clue',
        ]);

        $discoveredEvidenceIds = $investigation->discoveries
            ->whereNotNull('evidence_id')
            ->pluck('evidence_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $discoveredClueIds = $investigation->discoveries
            ->whereNotNull('clue_id')
            ->pluck('clue_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $evidences = Evidence::query()
            ->where('case_id', $investigation->case_id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (Evidence $evidence) use ($discoveredEvidenceIds) {
                $evidence->is_discovered = in_array(
                    $evidence->id,
                    $discoveredEvidenceIds,
                    true
                );

                $evidence->is_locked = $evidence->requires_evidence_id !== null
                    && !in_array(
                        (int) $evidence->requires_evidence_id,
                        $discoveredEvidenceIds,
                        true
                    );

                return $evidence;
            });

        $clues = Clue::query()
            ->where('case_id', $investigation->case_id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (Clue $clue) use ($discoveredClueIds) {
                $clue->is_discovered = in_array(
                    $clue->id,
                    $discoveredClueIds,
                    true
                );

                $clue->is_locked = $clue->requires_clue_id !== null
                    && !in_array(
                        (int) $clue->requires_clue_id,
                        $discoveredClueIds,
                        true
                    );

                return $clue;
            });

        $hints = Hint::query()
            ->where('case_id', $investigation->case_id)
            ->orderBy('sequence')
            ->get()
            ->map(function (Hint $hint) use ($investigation) {
                $hint->is_unlocked =
                    $hint->sequence <= $investigation->hints_used;

                $hint->is_next =
                    $hint->sequence === $investigation->hints_used + 1;

                return $hint;
            });

        return view('detective.investigations.show', compact(
            'investigation',
            'evidences',
            'clues',
            'hints'
        ));
    }

    // Discover Evidence
    public function discoverEvidence(
        Investigation $investigation,
        Evidence $evidence
    ): RedirectResponse {
        $this->authorizeInvestigation($investigation);

        DB::transaction(function () use ($investigation, $evidence) {
            $lockedInvestigation = Investigation::query()
                ->whereKey($investigation->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureInvestigationIsActive($lockedInvestigation);

            $targetEvidence = Evidence::query()
                ->whereKey($evidence->id)
                ->where('case_id', $lockedInvestigation->case_id)
                ->firstOrFail();

            if ($targetEvidence->requires_evidence_id !== null) {
                $prerequisiteDiscovered = $lockedInvestigation
                    ->discoveries()
                    ->where('evidence_id', $targetEvidence->requires_evidence_id)
                    ->exists();

                abort_unless($prerequisiteDiscovered, 403);
            }

            $lockedInvestigation->discoveries()->firstOrCreate(
                [
                    'evidence_id' => $targetEvidence->id,
                ],
                [
                    'discovered_at' => now(),
                ]
            );
        });

        return redirect()
            ->route('detective.investigations.show', $investigation)
            ->with('success', 'Evidence berhasil ditemukan dan ditambahkan ke arsip investigasi.');
    }

    // Discover Clue
    public function discoverClue(
        Investigation $investigation,
        Clue $clue
    ): RedirectResponse {
        $this->authorizeInvestigation($investigation);

        DB::transaction(function () use ($investigation, $clue) {
            $lockedInvestigation = Investigation::query()
                ->whereKey($investigation->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureInvestigationIsActive($lockedInvestigation);

            $targetClue = Clue::query()
                ->whereKey($clue->id)
                ->where('case_id', $lockedInvestigation->case_id)
                ->firstOrFail();

            if ($targetClue->requires_clue_id !== null) {
                $prerequisiteDiscovered = $lockedInvestigation
                    ->discoveries()
                    ->where('clue_id', $targetClue->requires_clue_id)
                    ->exists();

                abort_unless($prerequisiteDiscovered, 403);
            }

            $lockedInvestigation->discoveries()->firstOrCreate(
                [
                    'clue_id' => $targetClue->id,
                ],
                [
                    'discovered_at' => now(),
                ]
            );
        });

        return redirect()
            ->route('detective.investigations.show', $investigation)
            ->with('success', 'Clue berhasil ditemukan dan ditambahkan ke arsip investigasi.');
    }

    // Unlock Hint
    public function unlockHint(
        Investigation $investigation,
        Hint $hint
    ): RedirectResponse {
        $this->authorizeInvestigation($investigation);

        DB::transaction(function () use ($investigation, $hint) {
            $lockedInvestigation = Investigation::query()
                ->whereKey($investigation->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureInvestigationIsActive($lockedInvestigation);

            $targetHint = Hint::query()
                ->whereKey($hint->id)
                ->where('case_id', $lockedInvestigation->case_id)
                ->firstOrFail();

            $currentSequence = (int) $lockedInvestigation->hints_used;

            // Hint yang sudah dibuka boleh dibaca kembali.
            if ($targetHint->sequence <= $currentSequence) {
                return;
            }

            // Hanya Hint berikutnya yang boleh dibuka.
            abort_unless(
                $targetHint->sequence === $currentSequence + 1,
                403
            );

            $lockedInvestigation->hints_used = $targetHint->sequence;
            $lockedInvestigation->save();
        });

        return redirect()
            ->route('detective.investigations.show', $investigation)
            ->with('success', 'Hint berhasil dibuka.');
    }

    // Authorization
    private function authorizeInvestigation(
        Investigation $investigation
    ): void {
        abort_unless(
            (int) $investigation->user_id === (int) auth()->id(),
            403
        );
    }

    // Check Investigation Status
    private function ensureInvestigationIsActive(
        Investigation $investigation
    ): void {
        abort_unless($investigation->status === 'in_progress', 403);
    }
}