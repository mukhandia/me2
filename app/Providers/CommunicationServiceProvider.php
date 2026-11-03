<?php

namespace App\Providers;

use App\Communication\Permissions;
use App\Models\Communication\CommunicationProject;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CommunicationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->booting(function (): void {
            if (blank(config('geography.communication_project_model'))) {
                config(['geography.communication_project_model' => CommunicationProject::class]);
            }
        });
    }

    public function boot(): void
    {
        Permissions::registerWithRoleSystem();

        Route::middleware('web')->group(base_path('routes/projects.php'));
        Route::middleware('web')->group(base_path('routes/content.php'));
        Route::middleware('web')->group(base_path('routes/crisis.php'));
        Route::middleware('web')->group(base_path('routes/ai.php'));
        Route::middleware('web')->group(base_path('routes/audience.php'));
    }
}
