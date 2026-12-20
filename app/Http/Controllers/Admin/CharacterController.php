<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseFile;
use App\Models\Character;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CharacterController extends Controller
{
    public function index()
    {
        $characters = Character::with('caseFile')
            ->latest()
            ->paginate(10);

        return view('admin.characters.index', compact('characters'));
    }

    public function create()
    {
        $cases = CaseFile::orderBy('title')->get();

        return view('admin.characters.create', compact('cases'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'profile' => ['nullable', 'string'],
            'photo' => ['nullable', 'string', 'max:255'],
        ]);

        Character::create($validated);

        return redirect()
            ->route('admin.characters.index')
            ->with('success', 'Karakter berhasil ditambahkan.');
    }

    public function show(Character $character)
    {
        $character->load('caseFile');

        return view('admin.characters.show', compact('character'));
    }

    public function edit(Character $character)
    {
        $cases = CaseFile::orderBy('title')->get();

        return view('admin.characters.edit', compact('character', 'cases'));
    }

    public function update(Request $request, Character $character)
    {
        $validated = $request->validate([
            'case_id' => ['required', 'exists:cases,id'],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'profile' => ['nullable', 'string'],
            'photo' => ['nullable', 'string', 'max:255'],
        ]);

        $character->update($validated);

        return redirect()
            ->route('admin.characters.index')
            ->with('success', 'Karakter berhasil diperbarui.');
    }

    public function destroy(Character $character)
    {
        if ($character->solution()->exists() ||
            $character->submissions()->exists()) {
            return back()->with(
                'error',
                'Karakter tidak dapat dihapus karena masih digunakan dalam data investigasi.'
            );
        }

        $character->delete();

        return redirect()
            ->route('admin.characters.index')
            ->with('success', 'Karakter berhasil dihapus.');
    }
}
