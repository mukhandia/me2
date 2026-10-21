<?php

use App\Http\Controllers\Events\ProgrammeEventController;
use Illuminate\Support\Facades\Route;

Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [ProgrammeEventController::class, 'index'])->name('index');
    Route::get('/calendar.ics', [ProgrammeEventController::class, 'export'])->name('export');
    Route::get('/hub-events/{hubEvent}', [ProgrammeEventController::class, 'showHubEvent'])->name('hub-event');
    Route::get('/hub-calendar/{entry}', [ProgrammeEventController::class, 'showHubCalendar'])->name('hub-calendar');

    Route::middleware('auth.private')->group(function () {
        Route::get('/mentorship/{session}', [ProgrammeEventController::class, 'showSession'])->name('mentorship');
        Route::get('/church/create', [ProgrammeEventController::class, 'createChurch'])->name('church.create');
        Route::post('/church', [ProgrammeEventController::class, 'storeChurch'])->name('church.store');
        Route::get('/church/{event}/edit', [ProgrammeEventController::class, 'editChurch'])->name('church.edit');
        Route::put('/church/{event}', [ProgrammeEventController::class, 'updateChurch'])->name('church.update');

        Route::post('/hub-events/{hubEvent}/register', [ProgrammeEventController::class, 'registerHubEvent'])->name('hub-event.register');
        Route::post('/hub-calendar/{entry}/register', [ProgrammeEventController::class, 'registerHubCalendar'])->name('hub-calendar.register');

        Route::middleware('comic.permission:programmes.manage,hubs.manage,training.manage')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/', [ProgrammeEventController::class, 'adminIndex'])->name('index');
            Route::get('/create', [ProgrammeEventController::class, 'create'])->name('create');
            Route::post('/', [ProgrammeEventController::class, 'store'])->name('store');
            Route::get('/{event}/edit', [ProgrammeEventController::class, 'edit'])->name('edit');
            Route::put('/{event}', [ProgrammeEventController::class, 'update'])->name('update');
            Route::post('/{event}/cancel', [ProgrammeEventController::class, 'cancel'])->name('cancel');
        });

        Route::post('/{event}/register', [ProgrammeEventController::class, 'register'])->name('register');
    });

    Route::get('/{event}', [ProgrammeEventController::class, 'show'])->name('show');
});
