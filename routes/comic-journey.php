<?php

use App\Comic\Middleware\EnsureComicChurchProgramme;
use App\Http\Controllers\Portal\Admin\ComicInterventionController as AdminInterventionController;
use App\Http\Controllers\Portal\Admin\ComicInterventionRuleController;
use App\Http\Controllers\Portal\Admin\ComicJourneyController as AdminJourneyController;
use App\Http\Controllers\Portal\Church\ComicInterventionController;
use App\Http\Controllers\Portal\Church\ComicJourneyController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::middleware(['auth.private', 'comic.permission:interventions.manage'])
        ->prefix('portal/admin/comic-interventions')
        ->name('portal.admin.comic.interventions.')
        ->group(function () {
            Route::get('/rules', [ComicInterventionRuleController::class, 'index'])->name('rules.index');
            Route::post('/rules', [ComicInterventionRuleController::class, 'store'])->name('rules.store');
            Route::get('/rules/{rule}/edit', [ComicInterventionRuleController::class, 'edit'])->name('rules.edit');
            Route::put('/rules/{rule}', [ComicInterventionRuleController::class, 'update'])->name('rules.update');
            Route::delete('/rules/{rule}', [ComicInterventionRuleController::class, 'destroy'])->name('rules.destroy');
            Route::post('/assessments/{assessment}/rebuild', [AdminInterventionController::class, 'rebuild'])->name('rebuild');
        });

    Route::middleware(['auth.private', 'comic.permission:interventions.view'])
        ->prefix('portal/admin/comic-interventions')
        ->name('portal.admin.comic.interventions.')
        ->group(function () {
            Route::get('/', [AdminInterventionController::class, 'index'])->name('index');
            Route::get('/{intervention}/edit', [AdminInterventionController::class, 'edit'])->name('edit');
            Route::put('/{intervention}', [AdminInterventionController::class, 'update'])->name('update');
        });

    Route::middleware(['auth.private', 'comic.permission:journey.view'])
        ->prefix('portal/admin/comic-journey')
        ->name('portal.admin.comic.journey.')
        ->group(function () {
            Route::get('/', [AdminJourneyController::class, 'index'])->name('index');
            Route::get('/{church}', [AdminJourneyController::class, 'show'])->whereNumber('church')->name('show');
        });

    Route::middleware(['auth.private', 'comic.permission:journey.manage'])
        ->prefix('portal/admin/comic-journey')
        ->name('portal.admin.comic.journey.')
        ->group(function () {
            Route::put('/{church}', [AdminJourneyController::class, 'override'])->whereNumber('church')->name('override');
        });

    Route::middleware(['auth.private', EnsureComicChurchProgramme::class])
        ->prefix('portal/church')
        ->group(function () {
            Route::get('/interventions', [ComicInterventionController::class, 'index'])->name('portal.church.interventions.index');
            Route::get('/interventions/{intervention}/edit', [ComicInterventionController::class, 'edit'])->name('portal.church.interventions.edit');
            Route::put('/interventions/{intervention}', [ComicInterventionController::class, 'update'])->name('portal.church.interventions.update');
            Route::get('/journey', [ComicJourneyController::class, 'show'])->name('portal.church.journey');
        });
});
