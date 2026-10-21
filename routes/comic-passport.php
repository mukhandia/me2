<?php

use App\Http\Controllers\Portal\Church\ComicPassportController;
use App\Http\Controllers\Portal\Church\ComicPassportShareController;
use App\Http\Controllers\Portal\ComicSharedPassportController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::middleware(['auth.private'])
        ->prefix('portal/church/passport')
        ->name('portal.church.passport')
        ->group(function () {
            Route::get('/', [ComicPassportController::class, 'show']);
            Route::get('/pdf', [ComicPassportController::class, 'pdf'])->name('.pdf');
            Route::get('/print', [ComicPassportController::class, 'print'])->name('.print');
            Route::post('/shares', [ComicPassportShareController::class, 'store'])->name('.shares.store');
            Route::delete('/shares/{share}', [ComicPassportShareController::class, 'destroy'])->name('.shares.destroy');
        });

    Route::middleware(['auth.private'])
        ->prefix('portal/passports/share')
        ->name('portal.comic.passport.share.')
        ->group(function () {
            Route::get('/{token}/pdf', [ComicSharedPassportController::class, 'pdf'])->name('pdf');
            Route::get('/{token}/print', [ComicSharedPassportController::class, 'print'])->name('print');
            Route::get('/{token}', [ComicSharedPassportController::class, 'show'])->name('show');
        });
});
