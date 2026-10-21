<?php

use App\Http\Controllers\Feedback\ProgrammeFeedbackController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth.private')->prefix('feedback')->name('feedback.')->group(function () {
    Route::get('/courses/{course}', [ProgrammeFeedbackController::class, 'course'])->name('courses.create');
    Route::post('/courses/{course}', [ProgrammeFeedbackController::class, 'storeCourse'])->name('courses.store');
    Route::get('/interventions/{intervention}', [ProgrammeFeedbackController::class, 'intervention'])->name('interventions.create');
    Route::post('/interventions/{intervention}', [ProgrammeFeedbackController::class, 'storeIntervention'])->name('interventions.store');
    Route::get('/mentorship/{supportRequest}', [ProgrammeFeedbackController::class, 'mentorship'])->name('mentorship.create');
    Route::post('/mentorship/{supportRequest}', [ProgrammeFeedbackController::class, 'storeMentorship'])->name('mentorship.store');
    Route::get('/effectiveness', [ProgrammeFeedbackController::class, 'rollup'])->name('rollup');
});
