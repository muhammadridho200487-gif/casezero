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
            return view('dashboard');
        })->name('dashboard');
    });

// Pengaturan profil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';