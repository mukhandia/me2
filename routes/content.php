<?php

use App\Http\Controllers\Communication\ContentItemController;
use App\Http\Controllers\Communication\ContentMetricController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth.private'])
    ->prefix('portal/communication/content')
    ->name('communication.content.')
    ->group(function () {
        Route::get('/', [ContentItemController::class, 'index'])->name('index');
        Route::get('/calendar', [ContentItemController::class, 'calendar'])->name('calendar');
        Route::get('/archive', [ContentItemController::class, 'archiveIndex'])->name('archive');
        Route::get('/create', [ContentItemController::class, 'create'])->name('create');
        Route::post('/', [ContentItemController::class, 'store'])->name('store');
        Route::post('/{contentItem}/transition', [ContentItemController::class, 'transition'])->name('transition');
        Route::post('/{contentItem}/archive', [ContentItemController::class, 'archive'])->name('archive.store');
        Route::post('/{contentItem}/restore', [ContentItemController::class, 'restore'])->name('restore');
        Route::post('/{contentItem}/metrics', [ContentMetricController::class, 'store'])->name('metrics.store');
        Route::post('/{contentItem}/metrics/import', [ContentMetricController::class, 'import'])->name('metrics.import');
        Route::get('/{contentItem}', [ContentItemController::class, 'show'])->name('show');
        Route::get('/{contentItem}/edit', [ContentItemController::class, 'edit'])->name('edit');
        Route::put('/{contentItem}', [ContentItemController::class, 'update'])->name('update');
    });
