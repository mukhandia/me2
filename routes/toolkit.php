<?php

use App\Toolkit\Http\Controllers\ToolkitController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth.private'])->prefix('portal/structure')->group(function () {
    Route::get('/toolkit', [ToolkitController::class, 'index'])->name('toolkit.index');
    Route::get('/toolkit/{item}', [ToolkitController::class, 'show'])->name('toolkit.show');
    Route::put('/toolkit/{item}', [ToolkitController::class, 'update'])->name('toolkit.update');
    Route::get('/toolkit/{item}/download', [ToolkitController::class, 'download'])->name('toolkit.download');
    Route::post('/toolkit/{item}/submissions', [ToolkitController::class, 'storeSubmission'])->name('toolkit.submissions.store');
});
