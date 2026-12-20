<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseFile;
use App\Models\Clue;
use App\Models\InvestigationDiscovery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClueController extends Controller
{
    public function index(Request $request)
    {
        $query = Clue::with(['caseFile', 'prerequisite']);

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

        $clues = $query
            ->orderBy('case_id')
            ->orderBy('sort_order')
            ->paginate(10)
            ->withQueryString();

        $cases = CaseFile::orderBy('title')->get();

        return view('admin.clues.index', compact('clues', 'cases'));
    }

    public function create()
    {
        $cases = CaseFile::where('status', 'draft')
            ->orderBy('title')
            ->get();

        $prerequisites = Clue::with('caseFile')
            ->orderBy('case_id')
            ->orderBy('sort_order')
            ->get();

        return view('admin.clues.create', compact('cases', 'prerequisites'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('clues', 'code')
                    ->where(fn ($query) => $query->where(
                        'case_id',
                        $request->input('case_id')
                    )),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'requires_clue_id' => ['nullable', 'exists:clues,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] ??= 0;

        $case = CaseFile::findOrFail($validated['case_id']);

        if ($case->status !== 'draft') {
            return back()
                ->withErrors([
                    'case_id' => 'Clue hanya dapat ditambahkan pada Case berstatus Draft.',
                ])
                ->withInput();
        }

        if (!empty($validated['requires_clue_id'])) {
            $prerequisite = Clue::findOrFail(
                $validated['requires_clue_id']
            );

            if ($prerequisite->case_id != $validated['case_id']) {
                return back()
                    ->withErrors([
                        'requires_clue_id' => 'Prasyarat harus berasal dari Case yang sama.',
                    ])
                    ->withInput();
            }
        }

        Clue::create($validated);

        return redirect()
            ->route('admin.clues.index')
            ->with('success', 'Clue berhasil ditambahkan.');
    }

    public function show(Clue $clue)
    {
        $clue->load([
            'caseFile',
            'prerequisite',
            'dependentClues',
        ]);

        return view('admin.clues.show', compact('clue'));
    }

    public function edit(Clue $clue)
    {
        if ($clue->caseFile->status !== 'draft') {
            return redirect()
                ->route('admin.clues.index')
                ->with('error', 'Clue pada Case yang sudah dipublikasikan tidak dapat diedit.');
        }

        $cases = CaseFile::where('status', 'draft')
            ->orderBy('title')
            ->get();

        $prerequisites = Clue::where('case_id', $clue->case_id)
            ->where('id', '!=', $clue->id)
            ->orderBy('sort_order')
            ->get();

        return view('admin.clues.edit', compact(
            'clue',
            'cases',
            'prerequisites'
        ));
    }

    public function update(Request $request, Clue $clue)
    {
        if ($clue->caseFile->status !== 'draft') {
            return back()->with(
                'error',
                'Clue pada Case yang sudah dipublikasikan tidak dapat diubah.'
            );
        }

        if (
            InvestigationDiscovery::where('clue_id', $clue->id)->exists()
            || $clue->dependentClues()->exists()
        ) {
            return back()->with(
                'error',
                'Clue yang sudah digunakan dalam investigasi atau menjadi prasyarat Clue lain tidak dapat diubah.'
            );
        }

        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('clues', 'code')
                    ->where(fn ($query) => $query->where(
                        'case_id',
                        $request->input('case_id')
                    ))
                    ->ignore($clue->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'requires_clue_id' => ['nullable', 'exists:clues,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] ??= 0;

        $case = CaseFile::findOrFail($validated['case_id']);

        if ($case->status !== 'draft') {
            return back()
                ->withErrors([
                    'case_id' => 'Clue hanya dapat dipindahkan ke Case berstatus Draft.',
                ])
                ->withInput();
        }

        if (!empty($validated['requires_clue_id'])) {
            $prerequisite = Clue::findOrFail(
                $validated['requires_clue_id']
            );

            if ($prerequisite->case_id != $validated['case_id']) {
                return back()
                    ->withErrors([
                        'requires_clue_id' => 'Prasyarat harus berasal dari Case yang sama.',
                    ])
                    ->withInput();
            }

            if ($prerequisite->id == $clue->id) {
                return back()
                    ->withErrors([
                        'requires_clue_id' => 'Clue tidak dapat menjadi prasyarat bagi dirinya sendiri.',
                    ])
                    ->withInput();
            }

            $current = $prerequisite;
            $visited = [];

            while ($current) {
                if ($current->id == $clue->id) {
                    return back()
                        ->withErrors([
                            'requires_clue_id' => 'Relasi prasyarat membentuk siklus dan tidak diperbolehkan.',
                        ])
                        ->withInput();
                }

                if (in_array($current->id, $visited)) {
                    break;
                }

                $visited[] = $current->id;

                $current = $current->requires_clue_id
                    ? Clue::find($current->requires_clue_id)
                    : null;
            }
        }

        $clue->update($validated);

        return redirect()
            ->route('admin.clues.index')
            ->with('success', 'Clue berhasil diperbarui.');
    }

    public function destroy(Clue $clue)
    {
        if ($clue->caseFile->status !== 'draft') {
            return back()->with(
                'error',
                'Clue pada Case yang sudah dipublikasikan tidak dapat dihapus.'
            );
        }

        if (
            InvestigationDiscovery::where('clue_id', $clue->id)->exists()
            || $clue->dependentClues()->exists()
        ) {
            return back()->with(
                'error',
                'Clue tidak dapat dihapus karena masih digunakan dalam investigasi atau menjadi prasyarat Clue lain.'
            );
        }

        $clue->delete();

        return redirect()
            ->route('admin.clues.index')
            ->with('success', 'Clue berhasil dihapus.');
    }
}
