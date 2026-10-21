<?php

use App\Comic\Middleware\EnsureComicChurchProgramme;
use App\Http\Controllers\Portal\Admin\ComicProgrammeAdminController;
use App\Http\Controllers\Portal\Church\ComicInfrastructureController;
use App\Http\Controllers\Portal\Church\ComicTeamController;
use App\Http\Controllers\Portal\Church\ComicTechnologyController;
use App\Infrastructure\Http\InfraGuidanceController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::middleware(['auth.private', 'comic.permission:assessments.manage'])
        ->prefix('portal/admin/comic-programme')
        ->name('portal.admin.comic.programme.')
        ->group(function () {
            Route::get('/', [ComicProgrammeAdminController::class, 'index'])->name('index');
            Route::get('/infrastructure', [ComicProgrammeAdminController::class, 'infrastructure'])->name('infrastructure.index');
            Route::post('/infrastructure', [ComicProgrammeAdminController::class, 'storeInfrastructure'])->name('infrastructure.store');
            Route::put('/infrastructure/{area}', [ComicProgrammeAdminController::class, 'updateInfrastructure'])->name('infrastructure.update');
            Route::get('/guidance', [InfraGuidanceController::class, 'index'])->name('guidance.index');
            Route::put('/guidance/{guidance}', [InfraGuidanceController::class, 'update'])->name('guidance.update');
            Route::post('/guidance/{guidance}/partners', [InfraGuidanceController::class, 'storePartner'])->name('guidance.partners.store');
            Route::post('/guidance/partners/{partner}/approve', [InfraGuidanceController::class, 'approvePartner'])->name('guidance.partners.approve');
            Route::delete('/guidance/partners/{partner}', [InfraGuidanceController::class, 'destroyPartner'])->name('guidance.partners.destroy');
            Route::get('/team', [ComicProgrammeAdminController::class, 'team'])->name('team.index');
            Route::post('/team/roles', [ComicProgrammeAdminController::class, 'storeRole'])->name('roles.store');
            Route::put('/team/roles/{role}', [ComicProgrammeAdminController::class, 'updateRole'])->name('roles.update');
            Route::post('/team/skills', [ComicProgrammeAdminController::class, 'storeSkill'])->name('skills.store');
            Route::put('/team/skills/{skill}', [ComicProgrammeAdminController::class, 'updateSkill'])->name('skills.update');
            Route::get('/technology', [ComicProgrammeAdminController::class, 'technology'])->name('technology.index');
            Route::post('/technology/areas', [ComicProgrammeAdminController::class, 'storeTechnologyArea'])->name('technology.areas.store');
            Route::put('/technology/areas/{area}', [ComicProgrammeAdminController::class, 'updateTechnologyArea'])->name('technology.areas.update');
            Route::post('/technology/rules', [ComicProgrammeAdminController::class, 'storeTechnologyRule'])->name('technology.rules.store');
            Route::put('/technology/rules/{rule}', [ComicProgrammeAdminController::class, 'updateTechnologyRule'])->name('technology.rules.update');
            Route::delete('/technology/rules/{rule}', [ComicProgrammeAdminController::class, 'destroyTechnologyRule'])->name('technology.rules.destroy');
            Route::get('/maturity', [ComicProgrammeAdminController::class, 'maturity'])->name('maturity.edit');
            Route::put('/maturity', [ComicProgrammeAdminController::class, 'updateMaturity'])->name('maturity.update');
            Route::get('/capacity', [ComicProgrammeAdminController::class, 'capacity'])->name('capacity.edit');
            Route::put('/capacity', [ComicProgrammeAdminController::class, 'updateCapacity'])->name('capacity.update');
            Route::get('/churches/{church}/infrastructure', [ComicInfrastructureController::class, 'admin'])->name('churches.infrastructure');
            Route::put('/churches/{church}/infrastructure', [ComicInfrastructureController::class, 'adminUpdate'])->name('churches.infrastructure.update');
            Route::get('/churches/{church}/technology', [ComicTechnologyController::class, 'admin'])->name('churches.technology');
            Route::put('/churches/{church}/technology', [ComicTechnologyController::class, 'adminUpdate'])->name('churches.technology.update');
        });

    Route::middleware(['auth.private', 'comic.permission:journey.manage'])
        ->prefix('portal/admin/comic-journey/stages')
        ->name('portal.admin.comic.journey.stages.')
        ->group(function () {
            Route::get('/', [ComicProgrammeAdminController::class, 'stages'])->name('index');
            Route::put('/{stage}', [ComicProgrammeAdminController::class, 'updateStage'])->name('update');
        });

    Route::middleware(['auth.private', EnsureComicChurchProgramme::class])
        ->prefix('portal/church')
        ->group(function () {
            Route::get('/infrastructure', [ComicInfrastructureController::class, 'show'])->name('portal.church.infrastructure');
            Route::put('/infrastructure', [ComicInfrastructureController::class, 'update'])->name('portal.church.infrastructure.update');
            Route::get('/technology', [ComicTechnologyController::class, 'show'])->name('portal.church.technology');
            Route::put('/technology', [ComicTechnologyController::class, 'update'])->name('portal.church.technology.update');
        });

    Route::middleware(['auth.private'])
        ->prefix('portal/church/team')
        ->name('portal.church.team.')
        ->group(function () {
            Route::get('/', [ComicTeamController::class, 'index'])->name('index');
            Route::post('/', [ComicTeamController::class, 'store'])->name('store');
            Route::get('/{member}', [ComicTeamController::class, 'show'])->name('show');
            Route::put('/{member}/skills', [ComicTeamController::class, 'skills'])->name('skills');
            Route::post('/{member}/cpd', [ComicTeamController::class, 'cpd'])->name('cpd.store');
        });
});
