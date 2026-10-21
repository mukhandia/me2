<?php

return [

    /*
    | SMS and WhatsApp stay off until a paid gateway is configured.
    | Extra charges apply. The channel classes no-op while these are false.
    |
    */

    'sms' => [
        'enabled' => (bool) env('COMIC_SMS_ENABLED', false),
    ],

    'whatsapp' => [
        'enabled' => (bool) env('COMIC_WHATSAPP_ENABLED', false),
    ],

    'deadline_days' => (int) env('COMIC_COURSE_DEADLINE_DAYS', 3),

];
