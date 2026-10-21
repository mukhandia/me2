<?php

namespace App\Integrations\Stubs;

use App\Integrations\Contracts\PaymentsIntegration;

class NullPayments extends ConfiguredIntegration implements PaymentsIntegration
{
    public function __construct()
    {
        parent::__construct('payments');
    }
}
