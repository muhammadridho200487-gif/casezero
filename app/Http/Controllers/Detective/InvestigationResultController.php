<?php

namespace App\Http\Controllers\Detective;

use App\Http\Controllers\Controller;
use App\Models\Investigation;
use Illuminate\View\View;

class InvestigationResultController extends Controller
{
    public function show(Investigation $investigation): View
    {
        // Hanya pemilik investigasi yang boleh mengakses hasil.
        abort_unless(
            (int) $investigation->user_id === (int) auth()->id(),
            403
        );

        // Hasil hanya tersedia untuk investigasi selesai.
        abort_unless(
            $investigation->status === 'completed',
            403
        );

        $investigation->load([
            'caseFile.genre',
            'submissions.selectedCulprit',
            'submissions.selectedMotive',
            'submissions.selectedEvidences.evidence',
        ]);

        $submission = $investigation->submissions->first();

        abort_if($submission === null, 404);

        return view(
            'detective.investigations.result',
            compact('investigation', 'submission')
        );
    }
}