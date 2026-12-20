<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::withCount('cases')
            ->latest()
            ->paginate(10);

        return view('admin.genres.index', compact('genres'));
    }

    public function create()
    {
        return view('admin.genres.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'slug' => Str::slug(
                $request->input('slug') ?: $request->input('name', '')
            ),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:genres,name'],
            'slug' => ['required', 'string', 'max:255', 'unique:genres,slug'],
            'description' => ['nullable', 'string'],
        ]);

        Genre::create($validated);

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Genre berhasil ditambahkan.');
    }

    public function show(Genre $genre)
    {
        $genre->load('cases');

        return view('admin.genres.show', compact('genre'));
    }

    public function edit(Genre $genre)
    {
        return view('admin.genres.edit', compact('genre'));
    }

    public function update(Request $request, Genre $genre)
    {
        $request->merge([
            'slug' => Str::slug(
                $request->input('slug') ?: $request->input('name', '')
            ),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('genres', 'name')->ignore($genre->id),
            ],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('genres', 'slug')->ignore($genre->id),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $genre->update($validated);

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Genre berhasil diperbarui.');
    }

    public function destroy(Genre $genre)
    {
        if ($genre->cases()->exists()) {
            return back()->with(
                'error',
                'Genre tidak dapat dihapus karena masih memiliki Case.'
            );
        }

        $genre->delete();

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Genre berhasil dihapus.');
    }
}
