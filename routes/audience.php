<?php

use App\Http\Controllers\Communication\AudienceInsightController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth.private'])
    ->prefix('portal/communication/audience')
    ->name('communication.audience.')
    ->group(function () {
        Route::get('/', [AudienceInsightController::class, 'index'])->name('index');
        Route::post('/groups', [AudienceInsightController::class, 'storeGroup'])->name('groups.store');
        Route::post('/observations', [AudienceInsightController::class, 'storeObservation'])->name('observations.store');
        Route::post('/suggest', [AudienceInsightController::class, 'suggest'])->name('suggest');
    });
