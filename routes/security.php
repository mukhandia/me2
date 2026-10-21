<?php

use App\Http\Controllers\Security\DataSubjectRequestController;
use App\Http\Controllers\Security\LegalDocumentController;
use App\Http\Controllers\Security\PreferenceController;
use App\Http\Controllers\Security\TwoFactorController;
use Illuminate\Support\Facades\Route;

Route::get('/privacy-policy', fn () => app(LegalDocumentController::class)->show('privacy-policy'))
    ->name('legal.privacy');
Route::get('/data-retention', fn () => app(LegalDocumentController::class)->show('data-retention'))
    ->name('legal.retention');
Route::get('/legal/{slug}', [LegalDocumentController::class, 'show'])
    ->where('slug', 'privacy-policy|data-retention')
    ->name('legal.show');

Route::post('/preferences/locale', [PreferenceController::class, 'locale'])->name('preferences.locale');
Route::post('/preferences/low-data', [PreferenceController::class, 'lowData'])->name('preferences.low-data');

Route::get('/two-factor-challenge', [TwoFactorController::class, 'challenge'])->name('two-factor.challenge');
Route::post('/two-factor-challenge', [TwoFactorController::class, 'verify'])
    ->middleware('throttle:6,1')
    ->name('two-factor.verify');

Route::middleware('auth.private')->group(function () {
    Route::get('/account/security', [TwoFactorController::class, 'create'])->name('account.security');
    Route::post('/account/security/two-factor', [TwoFactorController::class, 'enable'])->name('account.two-factor.enable');
    Route::post('/account/security/two-factor/confirm', [TwoFactorController::class, 'confirm'])->name('account.two-factor.confirm');
    Route::delete('/account/security/two-factor', [TwoFactorController::class, 'disable'])->name('account.two-factor.disable');

    Route::get('/account/privacy', [DataSubjectRequestController::class, 'index'])->name('account.privacy');
    Route::post('/account/privacy/requests', [DataSubjectRequestController::class, 'store'])->name('account.privacy.requests.store');
    Route::get('/account/privacy/requests/{dataSubjectRequest}/download', [DataSubjectRequestController::class, 'download'])
        ->name('account.privacy.requests.download');

    Route::get('/portal/admin/legal/{slug}', [LegalDocumentController::class, 'edit'])
        ->where('slug', 'privacy-policy|data-retention')
        ->name('admin.legal.edit');
    Route::put('/portal/admin/legal/{slug}', [LegalDocumentController::class, 'update'])
        ->where('slug', 'privacy-policy|data-retention')
        ->name('admin.legal.update');

    Route::get('/portal/admin/data-requests', [DataSubjectRequestController::class, 'adminIndex'])->name('admin.data-requests.index');
    Route::post('/portal/admin/data-requests/{dataSubjectRequest}/export', [DataSubjectRequestController::class, 'completeExport'])
        ->name('admin.data-requests.export');
    Route::post('/portal/admin/data-requests/{dataSubjectRequest}/delete', [DataSubjectRequestController::class, 'completeDeletion'])
        ->name('admin.data-requests.delete');
    Route::post('/portal/admin/data-requests/{dataSubjectRequest}/reject', [DataSubjectRequestController::class, 'reject'])
        ->name('admin.data-requests.reject');
});
