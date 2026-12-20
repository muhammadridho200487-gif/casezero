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
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        CaseFile::create($validated);

        return redirect()
            ->route('admin.cases.index')
            ->with('success', 'Case berhasil ditambahkan.');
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

        $case->update($validated);

        return redirect()
            ->route('admin.cases.index')
            ->with('success', 'Case berhasil diperbarui.');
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
