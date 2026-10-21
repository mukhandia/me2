<?php

use App\Http\Controllers\Ai\AiAssistantController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth.private'])
    ->prefix('portal/communication/ai')
    ->name('communication.ai.')
    ->group(function () {
        Route::get('/', [AiAssistantController::class, 'index'])->name('index');
        Route::post('/', [AiAssistantController::class, 'store'])->name('store');
    });
