<?php

namespace App\Integrations\Stubs;

use App\Integrations\Contracts\EmailMarketingIntegration;

class NullEmailMarketing extends ConfiguredIntegration implements EmailMarketingIntegration
{
    public function __construct()
    {
        parent::__construct('email_marketing');
    }
}
