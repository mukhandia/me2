<?php

use App\Entrepreneurship\Http\EntrepreneurshipAdminApplicationsController;
use App\Entrepreneurship\Http\EntrepreneurshipAdminController;
use App\Entrepreneurship\Http\EntrepreneurshipAdminMentorController;
use App\Entrepreneurship\Http\EntrepreneurshipAdminScoringController;
use App\Entrepreneurship\Http\EntrepreneurshipAdminSettingsController;
use App\Entrepreneurship\Http\EntrepreneurshipAdminSupportController;
use App\Entrepreneurship\Http\EntrepreneurshipApplicationController;
use App\Entrepreneurship\Http\EntrepreneurshipMentorController;
use App\Entrepreneurship\Http\EntrepreneurshipWorkspaceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web'])->group(function () {
    Route::get('/entrepreneurship/apply', [EntrepreneurshipApplicationController::class, 'create'])
        ->name('entrepreneurship.apply');
    Route::post('/entrepreneurship/apply', [EntrepreneurshipApplicationController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('entrepreneurship.apply.store');
    Route::get('/entrepreneurship/apply/{application}/received', [EntrepreneurshipApplicationController::class, 'received'])
        ->name('entrepreneurship.apply.received');

    Route::get('/entrepreneurship/mentors', [EntrepreneurshipMentorController::class, 'index'])
        ->name('entrepreneurship.mentors.index');
    Route::get('/entrepreneurship/mentors/{mentor:slug}', [EntrepreneurshipMentorController::class, 'show'])
        ->name('entrepreneurship.mentors.show');
    Route::get('/entrepreneurship/mentors/{mentor:slug}/slots/{slot}/book', [EntrepreneurshipMentorController::class, 'bookForm'])
        ->name('entrepreneurship.mentors.book');
    Route::post('/entrepreneurship/mentors/{mentor:slug}/slots/{slot}/book', [EntrepreneurshipMentorController::class, 'book'])
        ->middleware('throttle:10,1')
        ->name('entrepreneurship.mentors.book.store');
    Route::get('/entrepreneurship/mentor-bookings/{booking}/pay', [EntrepreneurshipMentorController::class, 'showPayment'])
        ->name('entrepreneurship.mentors.payment.show');
    Route::post('/entrepreneurship/mentor-bookings/{booking}/pay', [EntrepreneurshipMentorController::class, 'completePayment'])
        ->middleware('throttle:10,1')
        ->name('entrepreneurship.mentors.payment.complete');
    Route::get('/entrepreneurship/mentor-bookings/{booking}', [EntrepreneurshipMentorController::class, 'showBooking'])
        ->name('entrepreneurship.mentors.booking.show');
});

Route::middleware(['web', 'auth.private'])
    ->prefix('entrepreneurship/workspace')
    ->name('entrepreneurship.workspace.')
    ->group(function () {
        Route::get('/', [EntrepreneurshipWorkspaceController::class, 'index'])->name('index');
        Route::get('/{application}', [EntrepreneurshipWorkspaceController::class, 'show'])->name('show');
        Route::put('/{application}', [EntrepreneurshipWorkspaceController::class, 'update'])->name('update');
    });

Route::middleware(['web', 'auth.private'])->group(function () {
    Route::get('/entrepreneurship/mentor-bookings', [EntrepreneurshipMentorController::class, 'myBookings'])
        ->name('entrepreneurship.mentors.bookings');
    Route::post('/entrepreneurship/mentor-bookings/{booking}/cancel', [EntrepreneurshipMentorController::class, 'cancel'])
        ->middleware('throttle:10,1')
        ->name('entrepreneurship.mentors.booking.cancel');
    Route::post('/entrepreneurship/mentor-bookings/{booking}/reschedule', [EntrepreneurshipMentorController::class, 'reschedule'])
        ->middleware('throttle:10,1')
        ->name('entrepreneurship.mentors.booking.reschedule');
});

Route::middleware(['web', 'entrepreneurship.admin'])
    ->prefix('portal/admin/entrepreneurship')
    ->name('portal.admin.entrepreneurship.')
    ->group(function () {
        Route::get('/content', [EntrepreneurshipAdminController::class, 'content'])->name('content');
        Route::put('/content', [EntrepreneurshipAdminController::class, 'updateContent'])->name('content.update');
        Route::get('/impact', [EntrepreneurshipAdminController::class, 'impact'])->name('impact');
        Route::put('/impact', [EntrepreneurshipAdminController::class, 'updateImpact'])->name('impact.update');

        Route::get('/settings', [EntrepreneurshipAdminSettingsController::class, 'edit'])->name('settings');
        Route::put('/settings', [EntrepreneurshipAdminSettingsController::class, 'update'])->name('settings.update');

        Route::get('/applications', [EntrepreneurshipAdminApplicationsController::class, 'index'])
            ->name('applications.index');
        Route::get('/applications/export', [EntrepreneurshipAdminApplicationsController::class, 'export'])
            ->name('applications.export');
        Route::get('/scoring', [EntrepreneurshipAdminScoringController::class, 'edit'])->name('scoring');
        Route::put('/scoring', [EntrepreneurshipAdminScoringController::class, 'update'])->name('scoring.update');
        Route::get('/applications/{application}', [EntrepreneurshipAdminApplicationsController::class, 'show'])
            ->name('applications.show');
        Route::put('/applications/{application}/completeness', [EntrepreneurshipAdminApplicationsController::class, 'updateCompleteness'])
            ->name('applications.completeness');
        Route::put('/applications/{application}/assessor', [EntrepreneurshipAdminApplicationsController::class, 'assignAssessor'])
            ->name('applications.assessor');
        Route::get('/applications/{application}/attachments/{attachment}', [EntrepreneurshipAdminApplicationsController::class, 'downloadAttachment'])
            ->name('applications.attachments.download');
        Route::put('/applications/{application}/assessment', [EntrepreneurshipAdminApplicationsController::class, 'saveAssessment'])
            ->name('applications.assessment');
        Route::post('/applications/{application}/decision', [EntrepreneurshipAdminApplicationsController::class, 'decide'])
            ->name('applications.decision');
        Route::put('/applications/{application}/edp', [EntrepreneurshipAdminApplicationsController::class, 'saveEdp'])
            ->name('applications.edp');

        Route::get('/applications/{application}/support', [EntrepreneurshipAdminSupportController::class, 'edit'])
            ->name('applications.support');
        Route::put('/applications/{application}/support', [EntrepreneurshipAdminSupportController::class, 'update'])
            ->name('applications.support.update');
        Route::post('/applications/{application}/edp/checkins', [EntrepreneurshipAdminSupportController::class, 'storeCheckin'])
            ->name('applications.edp.checkins.store');

        Route::get('/mentors', [EntrepreneurshipAdminMentorController::class, 'index'])->name('mentors.index');
        Route::get('/mentors/create', [EntrepreneurshipAdminMentorController::class, 'create'])->name('mentors.create');
        Route::post('/mentors', [EntrepreneurshipAdminMentorController::class, 'store'])->name('mentors.store');
        Route::get('/mentors/settings', [EntrepreneurshipAdminMentorController::class, 'settings'])->name('mentors.settings');
        Route::put('/mentors/settings', [EntrepreneurshipAdminMentorController::class, 'updateSettings'])->name('mentors.settings.update');
        Route::get('/mentors/{mentor}/edit', [EntrepreneurshipAdminMentorController::class, 'edit'])->name('mentors.edit');
        Route::put('/mentors/{mentor}', [EntrepreneurshipAdminMentorController::class, 'update'])->name('mentors.update');
        Route::post('/mentors/{mentor}/slots', [EntrepreneurshipAdminMentorController::class, 'storeSlot'])->name('mentors.slots.store');
    });
