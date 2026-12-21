<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseFile;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CaseController extends Controller
{
    public function index()
    {
        $cases = CaseFile::with('genre')
            ->latest()
            ->paginate(10);

        return view('admin.cases.index', compact('cases'));
    }

    public function create()
    {
        $genres = Genre::orderBy('name')->get();

        return view('admin.cases.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'slug' => Str::slug(
                $request->input('slug') ?: $request->input('title', '')
            ),
        ]);

        $validated = $request->validate([
            'genre_id' => ['required', 'exists:genres,id'],
            'case_code' => ['required', 'string', 'max:255', 'unique:cases,case_code'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:cases,slug'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'synopsis' => ['required', 'string'],
            'briefing' => ['nullable', 'string'],
            'chronology' => ['nullable', 'string'],
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'cover_image' => ['nullable', 'string', 'max:255'],
        ]);

        // Semua kasus baru harus dimulai sebagai draft.
        $validated['status'] = 'draft';

        CaseFile::create($validated);

        return redirect()
            ->route('admin.cases.index')
            ->with('success', 'Case berhasil ditambahkan dengan status draft.');
    }

    public function show(CaseFile $case)
    {
        $case->load('genre');

        return view('admin.cases.show', compact('case'));
    }

    public function edit(CaseFile $case)
    {
        $genres = Genre::orderBy('name')->get();

        return view('admin.cases.edit', compact('case', 'genres'));
    }

    public function update(Request $request, CaseFile $case)
    {
        $request->merge([
            'slug' => Str::slug(
                $request->input('slug') ?: $request->input('title', '')
            ),
        ]);

        $validated = $request->validate([
            'genre_id' => ['required', 'exists:genres,id'],
            'case_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cases', 'case_code')->ignore($case->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cases', 'slug')->ignore($case->id),
            ],
            'tagline' => ['nullable', 'string', 'max:255'],
            'synopsis' => ['required', 'string'],
            'briefing' => ['nullable', 'string'],
            'chronology' => ['nullable', 'string'],
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'cover_image' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        // Periksa seluruh persyaratan sebelum publikasi.
        if ($validated['status'] === 'published') {
            $issues = $this->publicationIssues($case);

            if (!empty($issues)) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Case belum dapat dipublikasikan: ' .
                        implode(' ', $issues)
                    );
            }
        }

        $case->update($validated);

        return redirect()
            ->route('admin.cases.index')
            ->with('success', 'Case berhasil diperbarui.');
    }

    /**
     * Memeriksa kelengkapan konten sebelum kasus dipublikasikan.
     */
    private function publicationIssues(CaseFile $case): array
    {
        $case->refresh();

        $issues = [];

        if ($case->characters()->count() < 3) {
            $issues[] = 'Minimal harus memiliki 3 karakter/suspek.';
        }

        if ($case->evidences()->count() < 5) {
            $issues[] = 'Minimal harus memiliki 5 evidence.';
        }

        if ($case->motiveOptions()->count() < 3) {
            $issues[] = 'Minimal harus memiliki 3 pilihan motif.';
        }

        if ($case->hints()->count() < 1) {
            $issues[] = 'Minimal harus memiliki 1 hint.';
        }

        $solution = $case->solution()
            ->with(['culprit', 'correctMotive'])
            ->withCount('evidences')
            ->first();

        if (!$solution) {
            $issues[] = 'Solution kasus belum tersedia.';
            return $issues;
        }

        if (
            !$solution->culprit ||
            $solution->culprit->case_id != $case->id
        ) {
            $issues[] = 'Pelaku dalam Solution belum valid.';
        }

        if (
            !$solution->correctMotive ||
            $solution->correctMotive->case_id != $case->id
        ) {
            $issues[] = 'Motif benar dalam Solution belum valid.';
        }

        if (empty(trim($solution->explanation ?? ''))) {
            $issues[] = 'Penjelasan Solution belum diisi.';
        }

        $validKeyEvidenceCount = $solution->evidences()
            ->whereHas('evidence', function ($query) use ($case) {
                $query->where('case_id', $case->id);
            })
            ->count();

        if ($validKeyEvidenceCount < 1) {
            $issues[] = 'Solution minimal harus memiliki 1 bukti kunci.';
        }

        return $issues;
    }

    public function destroy(CaseFile $case)
    {
        $hasRelatedData =
            $case->characters()->exists() ||
            $case->evidences()->exists() ||
            $case->clues()->exists() ||
            $case->hints()->exists() ||
            $case->motiveOptions()->exists() ||
            $case->solution()->exists() ||
            $case->investigations()->exists();

        if ($hasRelatedData) {
            return back()->with(
                'error',
                'Case tidak dapat dihapus karena masih memiliki data terkait.'
            );
        }

        $case->delete();

        return redirect()
            ->route('admin.cases.index')
            ->with('success', 'Case berhasil dihapus.');
    }
}
