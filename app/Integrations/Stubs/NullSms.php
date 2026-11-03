<?php

namespace App\Integrations\Stubs;

use App\Integrations\Contracts\SmsIntegration;

class NullSms extends ConfiguredIntegration implements SmsIntegration
{
    public function __construct()
    {
        parent::__construct('sms');
    }
}
