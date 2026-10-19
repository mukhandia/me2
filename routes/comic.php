<?php

use App\Http\Controllers\Comic\AdministratorDashboardController;
use App\Http\Controllers\Comic\ChurchDashboardController;
use App\Http\Controllers\Comic\ChurchDirectoryController;
use App\Http\Controllers\Comic\ComicReportController;
use App\Http\Controllers\Comic\PublicAccessController;
use App\Http\Controllers\Comic\RoleAssignmentController;
use App\Http\Controllers\Comic\WorkspaceController;
use Illuminate\Support\Facades\Route;

Route::get('/comic/public', [PublicAccessController::class, 'show'])->name('comic.public');
Route::get('/comic/join', [PublicAccessController::class, 'create'])->name('comic.join');
Route::post('/comic/join', [PublicAccessController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('comic.join.store');

Route::middleware(['auth.private', 'comic.member'])->group(function () {
    Route::get('/comic/workspace', WorkspaceController::class)->name('comic.workspace');
});

Route::middleware(['auth.private', 'comic.permission:dashboards.church'])->group(function () {
    Route::get('/comic/dashboard', ChurchDashboardController::class)->name('comic.church.dashboard');
});

Route::middleware(['auth.private', 'comic.permission:dashboards.comic'])->group(function () {
    Route::get('/comic/admin', AdministratorDashboardController::class)->name('comic.admin.dashboard');
});

Route::middleware(['auth.private', 'comic.permission:reports.view'])->group(function () {
    Route::get('/comic/reports', [ComicReportController::class, 'index'])->name('comic.reports.index');
    Route::get('/comic/reports/{level}.csv', [ComicReportController::class, 'csv'])->name('comic.reports.csv');
    Route::get('/comic/reports/{level}.pdf', [ComicReportController::class, 'pdf'])->name('comic.reports.pdf');
    Route::get('/comic/reports/{level}', [ComicReportController::class, 'show'])->name('comic.reports.show');
});

Route::middleware(['auth.private', 'comic.permission:churches.view,church.profile.manage'])->group(function () {
    Route::get('/comic/churches', [ChurchDirectoryController::class, 'index'])->name('comic.churches.index');
});

Route::middleware(['auth.private', 'comic.permission:roles.assign'])->group(function () {
    Route::get('/comic/roles', [RoleAssignmentController::class, 'index'])->name('comic.roles.index');
    Route::post('/comic/roles', [RoleAssignmentController::class, 'store'])->name('comic.roles.store');
    Route::delete('/comic/roles/{assignment}', [RoleAssignmentController::class, 'destroy'])->name('comic.roles.destroy');
});
