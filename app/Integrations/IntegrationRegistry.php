<?php

namespace App\Integrations;

use App\Integrations\Contracts\Integration;
use App\Integrations\Stubs\NullAi;
use App\Integrations\Stubs\NullAnalytics;
use App\Integrations\Stubs\NullCalendar;
use App\Integrations\Stubs\NullChms;
use App\Integrations\Stubs\NullCloudStorage;
use App\Integrations\Stubs\NullEmailMarketing;
use App\Integrations\Stubs\NullLms;
use App\Integrations\Stubs\NullPayments;
use App\Integrations\Stubs\NullSms;
use App\Integrations\Stubs\NullSocialMedia;
use App\Integrations\Stubs\NullVideo;
use App\Integrations\Stubs\NullWhatsApp;

class IntegrationRegistry
{
    /**
     * @return list<Integration>
     */
    public function all(): array
    {
        return [
            new NullSocialMedia,
            new NullEmailMarketing,
            new NullSms,
            new NullWhatsApp,
            new NullVideo,
            new NullAnalytics,
            new NullPayments,
            new NullLms,
            new NullAi,
            new NullChms,
            new NullCloudStorage,
            new NullCalendar,
        ];
    }
}
