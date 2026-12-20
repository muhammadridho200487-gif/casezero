<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseFile;
use App\Models\MotiveOption;
use App\Models\Solution;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MotiveOptionController extends Controller
{
    public function index(Request $request)
    {
        $query = MotiveOption::with('caseFile');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%");
            });
        }

        if ($request->filled('case_id')) {
            $query->where('case_id', $request->case_id);
        }

        $motiveOptions = $query
            ->orderBy('case_id')
            ->orderBy('sort_order')
            ->paginate(10)
            ->withQueryString();

        $cases = CaseFile::orderBy('title')->get();

        return view('admin.motive-options.index', compact(
            'motiveOptions',
            'cases'
        ));
    }

    public function create()
    {
        $cases = CaseFile::where('status', 'draft')
            ->orderBy('title')
            ->get();

        return view('admin.motive-options.create', compact('cases'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('motive_options', 'code')
                    ->where(fn ($query) => $query->where(
                        'case_id',
                        $request->input('case_id')
                    )),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] ??= 0;

        $case = CaseFile::findOrFail($validated['case_id']);

        if ($case->status !== 'draft') {
            return back()
                ->withErrors([
                    'case_id' => 'Motive Option hanya dapat ditambahkan pada Case berstatus Draft.',
                ])
                ->withInput();
        }

        MotiveOption::create($validated);

        return redirect()
            ->route('admin.motive-options.index')
            ->with('success', 'Motive Option berhasil ditambahkan.');
    }

    public function show(MotiveOption $motiveOption)
    {
        $motiveOption->load('caseFile');

        return view('admin.motive-options.show', compact('motiveOption'));
    }

    public function edit(MotiveOption $motiveOption)
    {
        if ($motiveOption->caseFile->status !== 'draft') {
            return redirect()
                ->route('admin.motive-options.index')
                ->with('error', 'Motive Option pada Case yang sudah dipublikasikan tidak dapat diedit.');
        }

        if ($this->isUsed($motiveOption)) {
            return redirect()
                ->route('admin.motive-options.index')
                ->with('error', 'Motive Option yang sudah digunakan dalam Solution atau Submission tidak dapat diedit.');
        }

        $cases = CaseFile::where('status', 'draft')
            ->orderBy('title')
            ->get();

        return view('admin.motive-options.edit', compact(
            'motiveOption',
            'cases'
        ));
    }

    public function update(Request $request, MotiveOption $motiveOption)
    {
        if ($motiveOption->caseFile->status !== 'draft') {
            return back()->with(
                'error',
                'Motive Option pada Case yang sudah dipublikasikan tidak dapat diubah.'
            );
        }

        if ($this->isUsed($motiveOption)) {
            return back()->with(
                'error',
                'Motive Option yang sudah digunakan dalam Solution atau Submission tidak dapat diubah.'
            );
        }

        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('motive_options', 'code')
                    ->where(fn ($query) => $query->where(
                        'case_id',
                        $request->input('case_id')
                    ))
                    ->ignore($motiveOption->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] ??= 0;

        $case = CaseFile::findOrFail($validated['case_id']);

        if ($case->status !== 'draft') {
            return back()
                ->withErrors([
                    'case_id' => 'Motive Option hanya dapat dipindahkan ke Case berstatus Draft.',
                ])
                ->withInput();
        }

        $motiveOption->update($validated);

        return redirect()
            ->route('admin.motive-options.index')
            ->with('success', 'Motive Option berhasil diperbarui.');
    }

    public function destroy(MotiveOption $motiveOption)
    {
        if ($motiveOption->caseFile->status !== 'draft') {
            return back()->with(
                'error',
                'Motive Option pada Case yang sudah dipublikasikan tidak dapat dihapus.'
            );
        }

        if ($this->isUsed($motiveOption)) {
            return back()->with(
                'error',
                'Motive Option tidak dapat dihapus karena sudah digunakan dalam Solution atau Submission.'
            );
        }

        $motiveOption->delete();

        return redirect()
            ->route('admin.motive-options.index')
            ->with('success', 'Motive Option berhasil dihapus.');
    }

    private function isUsed(MotiveOption $motiveOption): bool
    {
        $usedInSolution = Solution::where(
            'correct_motive_option_id',
            $motiveOption->id
        )->exists();

        $usedInSubmission = Submission::where(
            'selected_motive_option_id',
            $motiveOption->id
        )->exists();

        return $usedInSolution || $usedInSubmission;
    }
}
