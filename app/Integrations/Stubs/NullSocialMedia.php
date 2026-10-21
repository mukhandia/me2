<?php

namespace App\Integrations\Stubs;

use App\Integrations\Contracts\SocialMediaIntegration;

class NullSocialMedia extends ConfiguredIntegration implements SocialMediaIntegration
{
    public function __construct()
    {
        parent::__construct('social_media');
    }
}
