<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseFile;
use App\Models\Hint;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HintController extends Controller
{
    public function index(Request $request)
    {
        $query = Hint::with('caseFile');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('content', 'like', "%{$search}%");
        }

        if ($request->filled('case_id')) {
            $query->where('case_id', $request->case_id);
        }

        $hints = $query
            ->orderBy('case_id')
            ->orderBy('sequence')
            ->paginate(10)
            ->withQueryString();

        $cases = CaseFile::orderBy('title')->get();

        return view('admin.hints.index', compact('hints', 'cases'));
    }

    public function create()
    {
        $cases = CaseFile::where('status', 'draft')
            ->orderBy('title')
            ->get();

        return view('admin.hints.create', compact('cases'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'sequence' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('hints', 'sequence')
                    ->where(fn ($query) => $query->where(
                        'case_id',
                        $request->input('case_id')
                    )),
            ],
            'content' => ['required', 'string', 'max:10000'],
        ]);

        $case = CaseFile::findOrFail($validated['case_id']);

        if ($case->status !== 'draft') {
            return back()
                ->withErrors([
                    'case_id' => 'Hint hanya dapat ditambahkan pada Case berstatus Draft.',
                ])
                ->withInput();
        }

        Hint::create($validated);

        return redirect()
            ->route('admin.hints.index')
            ->with('success', 'Hint berhasil ditambahkan.');
    }

    public function show(Hint $hint)
    {
        $hint->load('caseFile');

        return view('admin.hints.show', compact('hint'));
    }

    public function edit(Hint $hint)
    {
        if ($hint->caseFile->status !== 'draft') {
            return redirect()
                ->route('admin.hints.index')
                ->with('error', 'Hint pada Case yang sudah dipublikasikan tidak dapat diedit.');
        }

        $cases = CaseFile::where('status', 'draft')
            ->orderBy('title')
            ->get();

        return view('admin.hints.edit', compact('hint', 'cases'));
    }

    public function update(Request $request, Hint $hint)
    {
        if ($hint->caseFile->status !== 'draft') {
            return back()->with(
                'error',
                'Hint pada Case yang sudah dipublikasikan tidak dapat diubah.'
            );
        }

        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'sequence' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('hints', 'sequence')
                    ->where(fn ($query) => $query->where(
                        'case_id',
                        $request->input('case_id')
                    ))
                    ->ignore($hint->id),
            ],
            'content' => ['required', 'string', 'max:10000'],
        ]);

        $case = CaseFile::findOrFail($validated['case_id']);

        if ($case->status !== 'draft') {
            return back()
                ->withErrors([
                    'case_id' => 'Hint hanya dapat dipindahkan ke Case berstatus Draft.',
                ])
                ->withInput();
        }

        $hint->update($validated);

        return redirect()
            ->route('admin.hints.index')
            ->with('success', 'Hint berhasil diperbarui.');
    }

    public function destroy(Hint $hint)
    {
        if ($hint->caseFile->status !== 'draft') {
            return back()->with(
                'error',
                'Hint pada Case yang sudah dipublikasikan tidak dapat dihapus.'
            );
        }

        $hint->delete();

        return redirect()
            ->route('admin.hints.index')
            ->with('success', 'Hint berhasil dihapus.');
    }
}
