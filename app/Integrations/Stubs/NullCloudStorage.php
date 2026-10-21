<?php

namespace App\Integrations\Stubs;

use App\Integrations\Contracts\CloudStorageIntegration;

class NullCloudStorage extends ConfiguredIntegration implements CloudStorageIntegration
{
    public function __construct()
    {
        parent::__construct('cloud_storage');
    }
}
