<?php

use App\Geography\Http\Controllers\GeographyController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth.private'])->prefix('portal/structure')->group(function () {
    Route::get('/geography', [GeographyController::class, 'index'])->name('geography.index');
    Route::post('/geography/countries', [GeographyController::class, 'storeCountry'])->name('geography.countries.store');
    Route::post('/geography/regions', [GeographyController::class, 'storeRegion'])->name('geography.regions.store');
    Route::post('/geography/counties', [GeographyController::class, 'storeCounty'])->name('geography.counties.store');
    Route::post('/geography/denominations', [GeographyController::class, 'storeDenomination'])->name('geography.denominations.store');
    Route::post('/geography/placements', [GeographyController::class, 'storePlacement'])->name('geography.placements.store');
});
