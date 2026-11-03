<?php

namespace App\Integrations\Stubs;

use App\Integrations\Contracts\ChmsIntegration;

class NullChms extends ConfiguredIntegration implements ChmsIntegration
{
    public function __construct()
    {
        parent::__construct('chms');
    }
}
