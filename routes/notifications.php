<?php

use App\Http\Controllers\Notifications\InboxController;
use App\Http\Controllers\Notifications\NotificationSettingsController;
use App\Http\Controllers\Notifications\NotificationTemplateController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth.private')->prefix('comic/notifications')->name('comic.notifications.')->group(function () {
    Route::get('/settings', [NotificationSettingsController::class, 'edit'])->name('settings');
    Route::put('/settings', [NotificationSettingsController::class, 'update'])->name('settings.update');

    Route::middleware('comic.permission:platform.manage')->group(function () {
        Route::get('/templates', [NotificationTemplateController::class, 'index'])->name('templates');
        Route::put('/templates/{template}', [NotificationTemplateController::class, 'update'])->name('templates.update');
        Route::post('/announcements', [NotificationTemplateController::class, 'announce'])->name('announce');
    });

    Route::get('/', [InboxController::class, 'index'])->name('index');
    Route::post('/read-all', [InboxController::class, 'readAll'])->name('read-all');
    Route::post('/{id}/read', [InboxController::class, 'read'])->name('read');
});
