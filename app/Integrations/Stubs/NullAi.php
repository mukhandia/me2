<?php

namespace App\Integrations\Stubs;

use App\Integrations\Contracts\AiIntegration;

class NullAi extends ConfiguredIntegration implements AiIntegration
{
    public function __construct()
    {
        parent::__construct('ai');
    }
}
