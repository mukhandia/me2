<?php

namespace App\Providers;

use App\Models\ChildPhoto;
use App\Models\ChildUpdate;
use App\Models\Document;
use App\Models\SafeguardingRecord;
use App\Payments\PaymentGateway;
use App\Payments\PaymentGatewayManager;
use App\Policies\ChildPhotoPolicy;
use App\Policies\ChildUpdatePolicy;
use App\Policies\DocumentPolicy;
use App\Policies\SafeguardingRecordPolicy;
use App\Reporting\DonationsSummaryReport;
use App\Reporting\MeIndicatorsSnapshotReport;
use App\Reporting\ReportRegistry;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ReportRegistry::class, function () {
            $registry = new ReportRegistry;
            $registry->register(new DonationsSummaryReport);
            $registry->register(new MeIndicatorsSnapshotReport);

            return $registry;
        });

        $this->app->singleton(PaymentGatewayManager::class);
        $this->app->bind(PaymentGateway::class, fn ($app) => $app->make(PaymentGatewayManager::class)->default());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useTailwind();

        Gate::policy(Document::class, DocumentPolicy::class);
        Gate::policy(SafeguardingRecord::class, SafeguardingRecordPolicy::class);
        Gate::policy(ChildPhoto::class, ChildPhotoPolicy::class);
        Gate::policy(ChildUpdate::class, ChildUpdatePolicy::class);
    }
}
