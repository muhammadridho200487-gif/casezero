<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseFile;
use App\Models\Character;
use App\Models\Evidence;
use App\Models\MotiveOption;
use App\Models\Solution;
use App\Models\SolutionEvidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SolutionController extends Controller
{
    public function index(Request $request)
    {
        $query = Solution::with([
            'caseFile',
            'culprit',
            'correctMotive',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('caseFile', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('case_code', 'like', "%{$search}%");
            });
        }

        $solutions = $query->latest()->paginate(10)->withQueryString();

        return view('admin.solutions.index', compact('solutions'));
    }

    public function create()
    {
        $cases = CaseFile::where('status', 'draft')
            ->whereDoesntHave('solution')
            ->orderBy('title')
            ->get();

        $caseIds = $cases->pluck('id');

        $characters = Character::whereIn('case_id', $caseIds)
            ->orderBy('name')
            ->get();

        $motiveOptions = MotiveOption::whereIn('case_id', $caseIds)
            ->orderBy('sort_order')
            ->get();

        $evidences = Evidence::whereIn('case_id', $caseIds)
            ->orderBy('sort_order')
            ->get();

        return view('admin.solutions.create', compact(
            'cases',
            'characters',
            'motiveOptions',
            'evidences'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'case_id' => [
                'required',
                'integer',
                'exists:cases,id',
            ],
            'culprit_character_id' => [
                'required',
                'integer',
                Rule::exists('characters', 'id')
                    ->where('case_id', $request->input('case_id')),
            ],
            'correct_motive_option_id' => [
                'required',
                'integer',
                Rule::exists('motive_options', 'id')
                    ->where('case_id', $request->input('case_id')),
            ],
            'explanation' => ['required', 'string', 'min:20'],
            'evidence_ids' => ['required', 'array', 'min:1'],
            'evidence_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('evidences', 'id')
                    ->where('case_id', $request->input('case_id')),
            ],
        ]);

        $case = CaseFile::findOrFail($validated['case_id']);

        if ($case->status !== 'draft') {
            return back()->withErrors([
                'case_id' => 'Solution hanya dapat dibuat untuk Case berstatus Draft.',
            ])->withInput();
        }

        if ($case->solution()->exists()) {
            return back()->withErrors([
                'case_id' => 'Case ini sudah memiliki Solution.',
            ])->withInput();
        }

        DB::transaction(function () use ($validated) {
            $solution = Solution::create([
                'case_id' => $validated['case_id'],
                'culprit_character_id' => $validated['culprit_character_id'],
                'correct_motive_option_id' => $validated['correct_motive_option_id'],
                'explanation' => $validated['explanation'],
            ]);

            foreach ($validated['evidence_ids'] as $evidenceId) {
                SolutionEvidence::create([
                    'solution_id' => $solution->id,
                    'evidence_id' => $evidenceId,
                ]);
            }
        });

        return redirect()
            ->route('admin.solutions.index')
            ->with('success', 'Solution berhasil dibuat.');
    }

    public function show(Solution $solution)
    {
        $solution->load([
            'caseFile',
            'culprit',
            'correctMotive',
            'evidences.evidence',
        ]);

        return view('admin.solutions.show', compact('solution'));
    }

    public function edit(Solution $solution)
    {
        if (!$this->canModify($solution)) {
            return redirect()
                ->route('admin.solutions.index')
                ->with('error', 'Solution tidak dapat diubah karena Case sudah dipublikasikan atau memiliki aktivitas investigasi.');
        }

        $solution->load('evidences');

        $case = $solution->caseFile;

        $characters = Character::where('case_id', $case->id)
            ->orderBy('name')
            ->get();

        $motiveOptions = MotiveOption::where('case_id', $case->id)
            ->orderBy('sort_order')
            ->get();

        $evidences = Evidence::where('case_id', $case->id)
            ->orderBy('sort_order')
            ->get();

        $selectedEvidenceIds = $solution->evidences
            ->pluck('evidence_id')
            ->toArray();

        return view('admin.solutions.edit', compact(
            'solution',
            'case',
            'characters',
            'motiveOptions',
            'evidences',
            'selectedEvidenceIds'
        ));
    }

    public function update(Request $request, Solution $solution)
    {
        if (!$this->canModify($solution)) {
            return redirect()
                ->route('admin.solutions.index')
                ->with('error', 'Solution tidak dapat diubah karena Case sudah dipublikasikan atau memiliki aktivitas investigasi.');
        }

        $caseId = $solution->case_id;

        $validated = $request->validate([
            'culprit_character_id' => [
                'required',
                'integer',
                Rule::exists('characters', 'id')
                    ->where('case_id', $caseId),
            ],
            'correct_motive_option_id' => [
                'required',
                'integer',
                Rule::exists('motive_options', 'id')
                    ->where('case_id', $caseId),
            ],
            'explanation' => ['required', 'string', 'min:20'],
            'evidence_ids' => ['required', 'array', 'min:1'],
            'evidence_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('evidences', 'id')
                    ->where('case_id', $caseId),
            ],
        ]);

        DB::transaction(function () use ($validated, $solution) {
            $solution->update([
                'culprit_character_id' => $validated['culprit_character_id'],
                'correct_motive_option_id' => $validated['correct_motive_option_id'],
                'explanation' => $validated['explanation'],
            ]);

            $solution->evidences()->delete();

            foreach ($validated['evidence_ids'] as $evidenceId) {
                SolutionEvidence::create([
                    'solution_id' => $solution->id,
                    'evidence_id' => $evidenceId,
                ]);
            }
        });

        return redirect()
            ->route('admin.solutions.show', $solution)
            ->with('success', 'Solution berhasil diperbarui.');
    }

    public function destroy(Solution $solution)
    {
        if (!$this->canModify($solution)) {
            return redirect()
                ->route('admin.solutions.index')
                ->with('error', 'Solution tidak dapat dihapus karena Case sudah dipublikasikan atau memiliki aktivitas investigasi.');
        }

        DB::transaction(function () use ($solution) {
            $solution->evidences()->delete();
            $solution->delete();
        });

        return redirect()
            ->route('admin.solutions.index')
            ->with('success', 'Solution berhasil dihapus.');
    }

    private function canModify(Solution $solution): bool
    {
        return $solution->caseFile->status === 'draft'
            && !$solution->caseFile->investigations()->exists();
    }
}
