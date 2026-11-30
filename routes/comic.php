<?php

use App\Acceleration\Http\AccelerationAdminController;
use App\Acceleration\Http\AccelerationController;
use App\Http\Controllers\Comic\AdministratorDashboardController;
use App\Http\Controllers\Comic\ChurchDashboardController;
use App\Http\Controllers\Comic\ChurchDirectoryController;
use App\Http\Controllers\Comic\ComicReportController;
use App\Http\Controllers\Comic\ComicSettingsController;
use App\Http\Controllers\Comic\PublicAccessController;
use App\Http\Controllers\Comic\RoleAssignmentController;
use App\Http\Controllers\Comic\WorkspaceController;
use App\Impact\Http\CaseStudyAdminController;
use App\Impact\Http\CaseStudyController;
use App\Network\Http\NetworkReviewController;
use App\Internships\Http\InternshipApplicationController;
use App\Partnerships\Http\PartnershipApplicationController;
use App\Partnerships\Http\PartnershipReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/comic/public', [PublicAccessController::class, 'show'])->name('comic.public');
Route::get('/comic/join', [PublicAccessController::class, 'create'])->name('comic.join');
Route::post('/comic/join', [PublicAccessController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('comic.join.store');

Route::get('/comic/partner', [PartnershipApplicationController::class, 'create'])->name('comic.partner');
Route::post('/comic/partner', [PartnershipApplicationController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('comic.partner.store');

Route::get('/comic/internships', [InternshipApplicationController::class, 'create'])->name('comic.internships.create');
Route::post('/comic/internships', [InternshipApplicationController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('comic.internships.store');

Route::get('/comic/case-studies', [CaseStudyController::class, 'index'])->name('comic.case-studies.index');
Route::get('/comic/acceleration', [AccelerationController::class, 'index'])->name('comic.acceleration');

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
    Route::get('/comic/reports/{level}.xlsx', [ComicReportController::class, 'xlsx'])->name('comic.reports.xlsx');
    Route::get('/comic/reports/{level}.pdf', [ComicReportController::class, 'pdf'])->name('comic.reports.pdf');
    Route::get('/comic/reports/{level}', [ComicReportController::class, 'show'])->name('comic.reports.show');
});

Route::middleware(['auth.private', 'comic.permission:churches.view,church.profile.manage'])->group(function () {
    Route::get('/comic/churches', [ChurchDirectoryController::class, 'index'])->name('comic.churches.index');
});

Route::middleware(['auth.private', 'comic.permission:platform.manage'])->group(function () {
    Route::get('/comic/settings', [ComicSettingsController::class, 'index'])->name('comic.settings');
    Route::get('/comic/settings/roles', [ComicSettingsController::class, 'roles'])->name('comic.settings.roles');
    Route::put('/comic/settings/roles', [ComicSettingsController::class, 'updateRoles'])->name('comic.settings.roles.update');
    Route::post('/comic/settings/roles', [ComicSettingsController::class, 'storeRole'])->name('comic.settings.roles.store');
    Route::delete('/comic/settings/roles/{roleKey}', [ComicSettingsController::class, 'destroyRole'])
        ->where('roleKey', '[a-z0-9_]+')
        ->name('comic.settings.roles.destroy');
    Route::get('/comic/settings/content', [ComicSettingsController::class, 'content'])->name('comic.settings.content');
    Route::put('/comic/settings/content', [ComicSettingsController::class, 'updateContent'])->name('comic.settings.content.update');
    Route::get('/comic/settings/reports', [ComicSettingsController::class, 'reports'])->name('comic.settings.reports');
    Route::put('/comic/settings/reports', [ComicSettingsController::class, 'updateReports'])->name('comic.settings.reports.update');
});

Route::middleware(['auth.private', 'comic.permission:network.manage'])->group(function () {
    Route::get('/comic/network', [NetworkReviewController::class, 'index'])->name('comic.network.index');
    Route::post('/comic/network/{application}/approve', [NetworkReviewController::class, 'approve'])->name('comic.network.approve');
    Route::post('/comic/network/{application}/reject', [NetworkReviewController::class, 'reject'])->name('comic.network.reject');
});

Route::middleware(['auth.private', 'comic.permission:partnerships.manage'])->group(function () {
    Route::get('/comic/partnerships', [PartnershipReviewController::class, 'index'])->name('comic.partnerships.index');
    Route::put('/comic/partnerships/{application}', [PartnershipReviewController::class, 'update'])->name('comic.partnerships.update');
});

Route::middleware(['auth.private', 'comic.permission:case_studies.manage'])->group(function () {
    Route::get('/comic/case-studies/manage', [CaseStudyAdminController::class, 'index'])->name('comic.case-studies.manage');
    Route::get('/comic/case-studies/create', [CaseStudyAdminController::class, 'create'])->name('comic.case-studies.create');
    Route::post('/comic/case-studies', [CaseStudyAdminController::class, 'store'])->name('comic.case-studies.store');
    Route::get('/comic/case-studies/{caseStudy}/edit', [CaseStudyAdminController::class, 'edit'])->name('comic.case-studies.edit');
    Route::put('/comic/case-studies/{caseStudy}', [CaseStudyAdminController::class, 'update'])->name('comic.case-studies.update');
    Route::delete('/comic/case-studies/{caseStudy}', [CaseStudyAdminController::class, 'destroy'])->name('comic.case-studies.destroy');
});

Route::middleware(['auth.private', 'comic.permission:acceleration.manage'])->group(function () {
    Route::get('/comic/acceleration/manage', [AccelerationAdminController::class, 'index'])->name('comic.acceleration.manage');
    Route::post('/comic/acceleration/categories', [AccelerationAdminController::class, 'storeCategory'])->name('comic.acceleration.categories.store');
    Route::put('/comic/acceleration/categories/{category}', [AccelerationAdminController::class, 'updateCategory'])->name('comic.acceleration.categories.update');
    Route::post('/comic/acceleration/technologies', [AccelerationAdminController::class, 'storeTechnology'])->name('comic.acceleration.technologies.store');
    Route::put('/comic/acceleration/technologies/{technology}', [AccelerationAdminController::class, 'updateTechnology'])->name('comic.acceleration.technologies.update');
});

Route::middleware(['auth.private', 'comic.permission:roles.assign'])->group(function () {
    Route::get('/comic/roles', [RoleAssignmentController::class, 'index'])->name('comic.roles.index');
    Route::post('/comic/roles', [RoleAssignmentController::class, 'store'])->name('comic.roles.store');
    Route::delete('/comic/roles/{assignment}', [RoleAssignmentController::class, 'destroy'])->name('comic.roles.destroy');
});

Route::get('/comic/acceleration/{technology}', [AccelerationController::class, 'show'])->name('comic.acceleration.show');
Route::get('/comic/case-studies/{caseStudy}', [CaseStudyController::class, 'show'])->name('comic.case-studies.show');
