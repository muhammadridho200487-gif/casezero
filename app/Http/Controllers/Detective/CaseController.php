<?php

namespace App\Http\Controllers\Detective;

use App\Http\Controllers\Controller;
use App\Models\CaseFile;
use Illuminate\View\View;

class CaseController extends Controller
{
    /**
     * Menampilkan arsip kasus yang sudah dipublikasikan.
     */
    public function index(): View
    {
        $cases = CaseFile::query()
            ->where('status', 'published')
            ->whereHas('solution')
            ->with('genre')
            ->withCount('characters')
            ->latest()
            ->paginate(9);

        return view('detective.cases.index', compact('cases'));
    }

    /**
     * Menampilkan briefing kasus.
     */
    public function show(CaseFile $caseFile): View
    {
        abort_unless(
            $caseFile->status === 'published'
            && $caseFile->solution()->exists(),
            404
        );

        $caseFile->load([
            'genre',
            'characters',
        ]);

        return view('detective.cases.show', compact('caseFile'));
    }
}
