<?php

namespace App\Integrations\Stubs;

use App\Integrations\ConfigIntegration;

abstract class ConfiguredIntegration extends ConfigIntegration
{
    public function __construct(string $key)
    {
        parent::__construct($key);
    }
}
