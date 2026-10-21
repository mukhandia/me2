<?php

namespace App\Integrations\Stubs;

use App\Integrations\Contracts\VideoIntegration;

class NullVideo extends ConfiguredIntegration implements VideoIntegration
{
    public function __construct()
    {
        parent::__construct('video');
    }
}
