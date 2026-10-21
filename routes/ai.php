<?php

use App\Http\Controllers\Ai\AiAssistantController;
use App\Http\Controllers\Ai\SermonPackController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth.private'])
    ->prefix('portal/communication/ai')
    ->name('communication.ai.')
    ->group(function () {
        Route::get('/', [AiAssistantController::class, 'index'])->name('index');
        Route::post('/', [AiAssistantController::class, 'store'])->name('store');
        Route::get('/sermons/create', [SermonPackController::class, 'create'])->name('sermons.create');
        Route::post('/sermons', [SermonPackController::class, 'store'])->name('sermons.store');
        Route::get('/sermons/{sermonPack}', [SermonPackController::class, 'show'])->name('sermons.show');
        Route::get('/sermons/{sermonPack}/audio', [SermonPackController::class, 'audio'])->name('sermons.audio');
    });
