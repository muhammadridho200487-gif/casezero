<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evidence;
use Illuminate\Http\Request;

class EvidenceController extends Controller
{
    
public function index(Request $request)
{
    $query = Evidence::with('caseFile');

    // Pencarian berdasarkan kode atau nama Evidence.
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('code', 'like', "%{$search}%")
                ->orWhere('title', 'like', "%{$search}%");
        });
    }

    // Filter berdasarkan tipe Evidence.
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    // Filter berdasarkan Case.
    if ($request->filled('case_id')) {
        $query->where('case_id', $request->case_id);
    }

    $evidences = $query
        ->orderBy('case_id')
        ->orderBy('sort_order')
        ->paginate(10)
        ->withQueryString();

    $cases = \App\Models\CaseFile::orderBy('title')->get();

    return view('admin.evidences.index', compact(
        'evidences',
        'cases'
    ));
}


    public function create()
{
    $cases = \App\Models\CaseFile::orderBy('title')->get();

    $prerequisites = Evidence::with('caseFile')
        ->orderBy('case_id')
        ->orderBy('sort_order')
        ->get();

    return view('admin.evidences.create', compact(
        'cases',
        'prerequisites'
    ));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'code' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:document,photo,audio,video,physical,other'],
            'summary' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,mp3,mp4', 'max:10240'],
            'requires_evidence_id' => ['nullable', 'exists:evidences,id'],
            'unlock_hint' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
    ]);

        $prerequisite = null;

    if (!empty($validated['requires_evidence_id'])) {
        $prerequisite = Evidence::findOrFail(
            $validated['requires_evidence_id']
        );

        if (
            $prerequisite->case_id != $validated['case_id']
        ) {
            return back()
                ->withErrors([
                    'requires_evidence_id' => 'Prasyarat harus berasal dari Case yang sama.',
                ])
                ->withInput();
        }
    }

    $existingCode = Evidence::where('case_id', $validated['case_id'])
        ->where('code', $validated['code'])
        ->exists();

    if ($existingCode) {
        return back()
            ->withErrors([
                'code' => 'Kode Evidence sudah digunakan dalam Case ini.',
            ])
            ->withInput();
    }

    if ($request->hasFile('file')) {
        $validated['file_path'] = $request->file('file')
            ->store('evidences', 'public');
    }

    unset($validated['file']);

    Evidence::create($validated);

    return redirect()
        ->route('admin.evidences.index')
        ->with('success', 'Evidence berhasil ditambahkan.');
}

    public function show(Evidence $evidence)
{
    $evidence->load([
        'caseFile',
        'prerequisite',
        'dependentEvidences',
    ]);

    return view('admin.evidences.show', compact('evidence'));
}

    public function edit(Evidence $evidence)
{
    $cases = \App\Models\CaseFile::orderBy('title')->get();

    $prerequisites = Evidence::where('case_id', $evidence->case_id)
        ->where('id', '!=', $evidence->id)
        ->orderBy('sort_order')
        ->get();

    return view('admin.evidences.edit', compact(
        'evidence',
        'cases',
        'prerequisites'
    ));
}

    
public function update(Request $request, Evidence $evidence)
{
    // Lindungi evidence yang sudah digunakan dalam investigasi.
    if (
        $evidence->discoveries()->exists() ||
        $evidence->submissionSelections()->exists() ||
        $evidence->solutionMappings()->exists() ||
        $evidence->dependentEvidences()->exists() ||
        $evidence->caseFile->status === 'published'
    ) {
        return redirect()
            ->route('admin.evidences.index')
            ->with('error', 'Evidence yang sudah digunakan atau berasal dari Case published tidak dapat diubah.');
    }

    $validated = $request->validate([
        'case_id' => ['required', 'exists:cases,id'],
        'code' => [
            'required',
            'string',
            'max:255',
            \Illuminate\Validation\Rule::unique('evidences', 'code')
                ->where('case_id', $request->case_id)
                ->ignore($evidence->id),
        ],
        'title' => ['required', 'string', 'max:255'],
        'type' => ['required', 'in:document,photo,audio,video,physical,other'],
        'summary' => ['nullable', 'string'],
        'description' => ['nullable', 'string'],
        'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,mp3,mp4', 'max:10240'],
        'requires_evidence_id' => ['nullable', 'exists:evidences,id'],
        'unlock_hint' => ['nullable', 'string'],
        'sort_order' => ['nullable', 'integer', 'min:0'],
    ]);

    // Pastikan prasyarat berasal dari Case yang sama.
    if (!empty($validated['requires_evidence_id'])) {
        if ($validated['requires_evidence_id'] == $evidence->id) {
            return back()->withErrors([
                'requires_evidence_id' => 'Evidence tidak boleh menjadi prasyarat dirinya sendiri.',
            ])->withInput();
        }

        $prerequisite = Evidence::findOrFail(
            $validated['requires_evidence_id']
        );

        if ($prerequisite->case_id != $validated['case_id']) {
            return back()->withErrors([
                'requires_evidence_id' => 'Prasyarat harus berasal dari Case yang sama.',
            ])->withInput();
        }

        // Cegah hubungan prasyarat yang membentuk siklus.
        $current = $prerequisite;

        while ($current) {
            if ($current->id == $evidence->id) {
                return back()->withErrors([
                    'requires_evidence_id' => 'Prasyarat tidak boleh membentuk siklus.',
                ])->withInput();
            }

            $current = $current->prerequisite;
        }
    }

    unset($validated['file']);

    // Simpan lampiran baru jika admin mengunggahnya.
    if ($request->hasFile('file')) {
        $newFilePath = $request->file('file')
            ->store('evidences', 'public');

        if ($evidence->file_path) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($evidence->file_path);
        }

        $validated['file_path'] = $newFilePath;
    }

    $evidence->update($validated);

    return redirect()
        ->route('admin.evidences.index')
        ->with('success', 'Evidence berhasil diperbarui.');
}


    
public function destroy(Evidence $evidence)
{
    if (
        $evidence->discoveries()->exists() ||
        $evidence->submissionSelections()->exists() ||
        $evidence->solutionMappings()->exists() ||
        $evidence->dependentEvidences()->exists() ||
        $evidence->caseFile->status === 'published'
    ) {
        return redirect()
            ->route('admin.evidences.index')
            ->with('error', 'Evidence tidak dapat dihapus karena sudah digunakan atau Case sudah dipublikasikan.');
    }

    if ($evidence->file_path) {
        \Illuminate\Support\Facades\Storage::disk('public')
            ->delete($evidence->file_path);
    }

    $evidence->delete();

    return redirect()
        ->route('admin.evidences.index')
        ->with('success', 'Evidence berhasil dihapus.');
}

}
