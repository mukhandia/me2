<?php

namespace App\Integrations\Stubs;

use App\Integrations\Contracts\WhatsAppIntegration;

class NullWhatsApp extends ConfiguredIntegration implements WhatsAppIntegration
{
    public function __construct()
    {
        parent::__construct('whatsapp');
    }
}
