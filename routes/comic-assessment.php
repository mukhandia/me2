<?php

use App\Comic\Middleware\EnsureComicAssessmentParticipant;
use App\Http\Controllers\Portal\Admin\ComicAssessmentAdminController;
use App\Http\Controllers\Portal\Admin\ComicFrameworkController;
use App\Http\Controllers\Portal\Admin\ComicRecommendationRuleController;
use App\Http\Controllers\Portal\Church\ComicAssessmentController;
use App\Http\Controllers\Portal\Church\ComicAssessmentShareController;
use App\Http\Controllers\Portal\ComicSharedReportController;
use Illuminate\Support\Facades\Route;

/*
| Record checks live in App\Comic\ComicAccess and use App\Comic\Access\ComicPermission.
| Existing ME2 church accounts are allowed by EnsureComicAssessmentParticipant
| until they hold a Church Administrator assignment.
*/

Route::middleware('web')->group(function () {
    Route::middleware(['auth.private', 'comic.permission:assessments.manage'])
        ->prefix('portal/admin/comic-assessment')
        ->name('portal.admin.comic.')
        ->group(function () {
            Route::get('/', [ComicFrameworkController::class, 'index'])->name('framework');
            Route::put('/thresholds', [ComicFrameworkController::class, 'updateThresholds'])->name('thresholds.update');

            Route::post('/scale', [ComicFrameworkController::class, 'storeScale'])->name('scale.store');
            Route::put('/scale/{option}', [ComicFrameworkController::class, 'updateScale'])->name('scale.update');
            Route::delete('/scale/{option}', [ComicFrameworkController::class, 'destroyScale'])->name('scale.destroy');

            Route::post('/levels', [ComicFrameworkController::class, 'storeLevel'])->name('levels.store');
            Route::get('/levels/{level}', [ComicFrameworkController::class, 'showLevel'])->name('levels.show');
            Route::put('/levels/{level}', [ComicFrameworkController::class, 'updateLevel'])->name('levels.update');
            Route::delete('/levels/{level}', [ComicFrameworkController::class, 'destroyLevel'])->name('levels.destroy');

            Route::post('/categories', [ComicFrameworkController::class, 'storeCategory'])->name('categories.store');
            Route::put('/categories/{category}', [ComicFrameworkController::class, 'updateCategory'])->name('categories.update');
            Route::delete('/categories/{category}', [ComicFrameworkController::class, 'destroyCategory'])->name('categories.destroy');

            Route::post('/questions', [ComicFrameworkController::class, 'storeQuestion'])->name('questions.store');
            Route::put('/questions/{question}', [ComicFrameworkController::class, 'updateQuestion'])->name('questions.update');
            Route::delete('/questions/{question}', [ComicFrameworkController::class, 'destroyQuestion'])->name('questions.destroy');

            Route::get('/rules', [ComicRecommendationRuleController::class, 'index'])->name('rules.index');
            Route::post('/rules', [ComicRecommendationRuleController::class, 'store'])->name('rules.store');
            Route::get('/rules/{rule}/edit', [ComicRecommendationRuleController::class, 'edit'])->name('rules.edit');
            Route::put('/rules/{rule}', [ComicRecommendationRuleController::class, 'update'])->name('rules.update');
            Route::delete('/rules/{rule}', [ComicRecommendationRuleController::class, 'destroy'])->name('rules.destroy');

            Route::post('/responses/{assessment}/shares', [ComicAssessmentShareController::class, 'store'])->name('assessments.shares.store');
            Route::delete('/responses/{assessment}/shares/{share}', [ComicAssessmentShareController::class, 'destroy'])->name('assessments.shares.destroy');
        });

    Route::middleware(['auth.private', 'comic.permission:assessments.view'])
        ->prefix('portal/admin/comic-assessment')
        ->name('portal.admin.comic.')
        ->group(function () {
            Route::get('/responses', [ComicAssessmentAdminController::class, 'index'])->name('assessments.index');
            Route::get('/responses/{assessment}', [ComicAssessmentAdminController::class, 'show'])->name('assessments.show');
            Route::get('/responses/{assessment}/pdf', [ComicAssessmentAdminController::class, 'pdf'])->name('assessments.pdf');
            Route::get('/responses/{assessment}/print', [ComicAssessmentAdminController::class, 'print'])->name('assessments.print');
        });

    Route::middleware(['auth.private', EnsureComicAssessmentParticipant::class])
        ->prefix('portal/church/assessments')
        ->name('portal.church.assessments.')
        ->group(function () {
            Route::get('/', [ComicAssessmentController::class, 'index'])->name('index');
            Route::post('/', [ComicAssessmentController::class, 'store'])->name('store');
            Route::get('/{assessment}/edit', [ComicAssessmentController::class, 'edit'])->name('edit');
            Route::put('/{assessment}', [ComicAssessmentController::class, 'update'])->name('update');
            Route::get('/{assessment}/report', [ComicAssessmentController::class, 'report'])->name('report');
            Route::get('/{assessment}/pdf', [ComicAssessmentController::class, 'pdf'])->name('pdf');
            Route::get('/{assessment}/print', [ComicAssessmentController::class, 'print'])->name('print');
            Route::post('/{assessment}/shares', [ComicAssessmentShareController::class, 'store'])->name('shares.store');
            Route::delete('/{assessment}/shares/{share}', [ComicAssessmentShareController::class, 'destroy'])->name('shares.destroy');
        });

    Route::middleware(['auth.private'])
        ->prefix('portal/assessments/share')
        ->name('portal.comic.share.')
        ->group(function () {
            Route::get('/{token}/pdf', [ComicSharedReportController::class, 'pdf'])->name('pdf');
            Route::get('/{token}/print', [ComicSharedReportController::class, 'print'])->name('print');
            Route::get('/{token}', [ComicSharedReportController::class, 'show'])->name('show');
        });
});
