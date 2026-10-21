<?php

use App\Mentorship\Http\Controllers\MentorshipController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth.private'])->prefix('portal/structure')->group(function () {
    Route::get('/mentorship', [MentorshipController::class, 'index'])->name('mentorship.index');
    Route::post('/mentorship/requests', [MentorshipController::class, 'storeRequest'])->name('mentorship.requests.store');
    Route::get('/mentorship/requests/{supportRequest}', [MentorshipController::class, 'show'])->name('mentorship.requests.show');
    Route::post('/mentorship/requests/{supportRequest}/assign', [MentorshipController::class, 'assign'])->name('mentorship.requests.assign');
    Route::post('/mentorship/requests/{supportRequest}/sessions', [MentorshipController::class, 'storeSession'])->name('mentorship.requests.sessions.store');
    Route::post('/mentorship/experts', [MentorshipController::class, 'storeExpert'])->name('mentorship.experts.store');
});
