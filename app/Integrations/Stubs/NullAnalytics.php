<?php

namespace App\Integrations\Stubs;

use App\Integrations\Contracts\AnalyticsIntegration;

class NullAnalytics extends ConfiguredIntegration implements AnalyticsIntegration
{
    public function __construct()
    {
        parent::__construct('analytics');
    }
}
