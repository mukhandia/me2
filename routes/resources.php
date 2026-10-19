<?php

use App\Resources\Http\Controllers\LibraryController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth.private'])->prefix('portal/structure')->group(function () {
    Route::get('/resources', [LibraryController::class, 'index'])->name('resources.index');
    Route::post('/resources', [LibraryController::class, 'store'])->name('resources.store');
    Route::post('/resources/categories', [LibraryController::class, 'storeCategory'])->name('resources.categories.store');
    Route::get('/resources/{resource}', [LibraryController::class, 'show'])->name('resources.show');
    Route::put('/resources/{resource}', [LibraryController::class, 'update'])->name('resources.update');
    Route::get('/resources/{resource}/download', [LibraryController::class, 'download'])->name('resources.download');
    Route::post('/resources/{resource}/grants', [LibraryController::class, 'storeGrant'])->name('resources.grants.store');
    Route::delete('/resources/{resource}/grants/{grant}', [LibraryController::class, 'destroyGrant'])->name('resources.grants.destroy');
    Route::post('/hubs/{hub}/library-resources', [LibraryController::class, 'storeHubLink'])->name('hubs.library.store');
});
