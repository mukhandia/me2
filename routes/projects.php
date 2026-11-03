<?php

use App\Http\Controllers\Communication\ProjectController;
use App\Http\Controllers\Communication\TeamAccessController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth.private'])
    ->prefix('portal/communication/projects')
    ->name('communication.projects.')
    ->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/', [ProjectController::class, 'store'])->name('store');
        Route::post('/from-template/{template}', [ProjectController::class, 'storeFromTemplate'])->name('store-from-template');
        Route::get('/{project}', [ProjectController::class, 'show'])->name('show');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::put('/{project}', [ProjectController::class, 'update'])->name('update');
        Route::delete('/{project}', [ProjectController::class, 'destroy'])->name('destroy');
    });

Route::middleware(['auth.private'])
    ->prefix('portal/communication/team')
    ->name('communication.team.')
    ->group(function () {
        Route::get('/', [TeamAccessController::class, 'index'])->name('index');
        Route::post('/', [TeamAccessController::class, 'store'])->name('store');
        Route::delete('/{grant}', [TeamAccessController::class, 'destroy'])->name('destroy');
    });
