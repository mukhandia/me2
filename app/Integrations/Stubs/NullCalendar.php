<?php

namespace App\Integrations\Stubs;

use App\Integrations\Contracts\CalendarIntegration;

class NullCalendar extends ConfiguredIntegration implements CalendarIntegration
{
    public function __construct()
    {
        parent::__construct('calendar');
    }
}
