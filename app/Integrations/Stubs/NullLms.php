<?php

namespace App\Integrations\Stubs;

use App\Integrations\Contracts\LmsIntegration;

class NullLms extends ConfiguredIntegration implements LmsIntegration
{
    public function __construct()
    {
        parent::__construct('lms');
    }
}
