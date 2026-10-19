<?php

use App\Http\Controllers\Crisis\CrisisIncidentController;
use App\Http\Controllers\Crisis\CrisisWorkspaceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth.private'])
    ->prefix('portal/communication/crisis')
    ->name('crisis.')
    ->group(function () {
        Route::get('/', [CrisisWorkspaceController::class, 'index'])->name('index');
        Route::post('/plan', [CrisisWorkspaceController::class, 'storePlan'])->name('plan.store');
        Route::put('/plan/{plan}', [CrisisWorkspaceController::class, 'updatePlan'])->name('plan.update');
        Route::post('/plan/{plan}/checklist', [CrisisWorkspaceController::class, 'storeChecklistItem'])->name('checklist.store');
        Route::put('/checklist/{item}', [CrisisWorkspaceController::class, 'updateChecklistItem'])->name('checklist.update');
        Route::post('/contacts', [CrisisWorkspaceController::class, 'storeContact'])->name('contacts.store');
        Route::delete('/contacts/{contact}', [CrisisWorkspaceController::class, 'destroyContact'])->name('contacts.destroy');
        Route::post('/hierarchy', [CrisisWorkspaceController::class, 'storeStep'])->name('hierarchy.store');
        Route::delete('/hierarchy/{step}', [CrisisWorkspaceController::class, 'destroyStep'])->name('hierarchy.destroy');
        Route::post('/templates', [CrisisWorkspaceController::class, 'storeTemplate'])->name('templates.store');
        Route::delete('/templates/{template}', [CrisisWorkspaceController::class, 'destroyTemplate'])->name('templates.destroy');
        Route::post('/guidelines', [CrisisWorkspaceController::class, 'storeGuideline'])->name('guidelines.store');
        Route::delete('/guidelines/{guideline}', [CrisisWorkspaceController::class, 'destroyGuideline'])->name('guidelines.destroy');

        Route::get('/incidents', [CrisisIncidentController::class, 'index'])->name('incidents.index');
        Route::get('/incidents/create', [CrisisIncidentController::class, 'create'])->name('incidents.create');
        Route::post('/incidents', [CrisisIncidentController::class, 'store'])->name('incidents.store');
        Route::get('/incidents/{incident}', [CrisisIncidentController::class, 'show'])->name('incidents.show');
        Route::post('/incidents/{incident}/logs', [CrisisIncidentController::class, 'storeLog'])->name('incidents.logs.store');
        Route::post('/incidents/{incident}/review', [CrisisIncidentController::class, 'storeReview'])->name('incidents.review.store');
    });
