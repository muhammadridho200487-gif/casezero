<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\GenreController;
use App\Http\Controllers\Admin\CaseController;
use App\Http\Controllers\Admin\CharacterController;
use App\Http\Controllers\Admin\EvidenceController;
use App\Http\Controllers\Admin\ClueController;
use App\Http\Controllers\Admin\HintController;
use App\Http\Controllers\Admin\MotiveOptionController;
use App\Http\Controllers\Admin\SolutionController;
use App\Http\Controllers\Detective\CaseController as DetectiveCaseController;
use App\Http\Controllers\Detective\InvestigationController;
use App\Http\Controllers\Detective\ConclusionController;
use App\Http\Controllers\Detective\InvestigationResultController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard utama: arahkan berdasarkan role pengguna
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('detective.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Area khusus Admin
Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        // CRUD Genre
        Route::resource('genres', GenreController::class);

        // CRUD Case
        Route::resource('cases', CaseController::class);

        Route::resource('characters', CharacterController::class);

        Route::resource('evidences', EvidenceController::class);

        Route::resource('clues', ClueController::class);

        Route::resource('hints', HintController::class);

        Route::resource('motive-options', MotiveOptionController::class);

        Route::resource('solutions', SolutionController::class);
    });

// Area khusus Detective
Route::middleware(['auth', 'verified', 'role:detective'])
    ->prefix('detective')
    ->name('detective.')
    ->group(function () {
        Route::get('/dashboard', function () {

    $activeInvestigation = \App\Models\Investigation::query()
        ->where('user_id', auth()->id())
        ->where('status', 'in_progress')
        ->with('caseFile.genre')
        ->withCount([
            'discoveries as discovered_evidence_count' => function ($query) {
                $query->whereNotNull('evidence_id');
            },
        ])
        ->latest('id')
        ->first();

    $recentInvestigations = \App\Models\Investigation::query()
        ->where('user_id', auth()->id())
        ->with(['caseFile.genre', 'submissions'])
        ->withCount([
            'discoveries as discovered_evidence_count' => function ($query) {
                $query->whereNotNull('evidence_id');
            },
        ])
        ->when($activeInvestigation, function ($query) use ($activeInvestigation) {
            $query->where('id', '!=', $activeInvestigation->id);
        })
        ->latest('id')
        ->limit(3)
        ->get();

    return view('dashboard', compact(
        'activeInvestigation',
        'recentInvestigations'
    ));

})->name('dashboard');

        // Case Selection
        Route::get('/cases', [DetectiveCaseController::class, 'index'])
            ->name('cases.index');

        Route::get('/cases/{caseFile}', [DetectiveCaseController::class, 'show'])
            ->name('cases.show');

        // Start / Resume Investigation
        Route::post('/cases/{caseFile}/start', [InvestigationController::class, 'start'])
            ->name('cases.start');

        // Investigation History
Route::get('/investigations', [InvestigationController::class, 'index'])
    ->name('investigations.index');

        // Investigation Detail
Route::get('/investigations/{investigation}', [InvestigationController::class, 'show'])
    ->name('investigations.show');

        Route::post(
            '/investigations/{investigation}/evidences/{evidence}/discover',
            [InvestigationController::class, 'discoverEvidence']
        )->name('investigations.evidences.discover');

        Route::post(
            '/investigations/{investigation}/clues/{clue}/discover',
            [InvestigationController::class, 'discoverClue']
        )->name('investigations.clues.discover');


        Route::post(
            '/investigations/{investigation}/hints/{hint}/unlock',
            [InvestigationController::class, 'unlockHint']
        )->name('investigations.hints.unlock');

        Route::get(
    '/investigations/{investigation}/conclusion',
    [ConclusionController::class, 'create']
)->name('investigations.conclusion.create');

Route::post(
    '/investigations/{investigation}/conclusion',
    [ConclusionController::class, 'store']
)->name('investigations.conclusion.store');

Route::get(
    '/investigations/{investigation}/result',
    [InvestigationResultController::class, 'show']
)->name('investigations.result');
    });

// Pengaturan profil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';