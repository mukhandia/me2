<?php

use App\Http\Controllers\Api\V1\CatalogueController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::get('churches', [CatalogueController::class, 'churches'])->name('api.v1.churches');
    Route::get('assessments', [CatalogueController::class, 'assessments'])->name('api.v1.assessments');
    Route::get('reports', [CatalogueController::class, 'reports'])->name('api.v1.reports');
    Route::get('courses', [CatalogueController::class, 'courses'])->name('api.v1.courses');
    Route::get('resources', [CatalogueController::class, 'resources'])->name('api.v1.resources');
    Route::get('events', [CatalogueController::class, 'events'])->name('api.v1.events');
});
