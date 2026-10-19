<?php

use App\Geography\Http\Controllers\HubController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth.private'])->prefix('portal/structure')->group(function () {
    Route::get('/hubs', [HubController::class, 'index'])->name('hubs.index');
    Route::post('/hubs', [HubController::class, 'store'])->name('hubs.store');
    Route::get('/hubs/{hub}', [HubController::class, 'show'])->name('hubs.show');
    Route::put('/hubs/{hub}', [HubController::class, 'update'])->name('hubs.update');
    Route::post('/hubs/{hub}/churches', [HubController::class, 'storeChurch'])->name('hubs.churches.store');
    Route::delete('/hubs/{hub}/churches/{church}', [HubController::class, 'destroyChurch'])->name('hubs.churches.destroy');
    Route::post('/hubs/{hub}/trainers', [HubController::class, 'storeTrainer'])->name('hubs.trainers.store');
    Route::delete('/hubs/{hub}/trainers/{user}', [HubController::class, 'destroyTrainer'])->name('hubs.trainers.destroy');
    Route::post('/hubs/{hub}/programmes', [HubController::class, 'storeProgramme'])->name('hubs.programmes.store');
    Route::post('/hubs/{hub}/calendar', [HubController::class, 'storeCalendarEntry'])->name('hubs.calendar.store');
    Route::post('/hubs/{hub}/events', [HubController::class, 'storeEvent'])->name('hubs.events.store');
    Route::post('/hubs/{hub}/reports', [HubController::class, 'storeReport'])->name('hubs.reports.store');
});
