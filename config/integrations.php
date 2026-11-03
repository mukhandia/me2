<?php

return [

    /*
    | Future integrations. Every driver stays inactive until a later release
    | sets enabled to true and supplies credentials through the environment.
    */

    'social_media' => ['enabled' => false, 'driver' => env('INTEGRATION_SOCIAL_DRIVER')],
    'email_marketing' => ['enabled' => false, 'driver' => env('INTEGRATION_EMAIL_DRIVER')],
    'sms' => ['enabled' => false, 'driver' => env('INTEGRATION_SMS_DRIVER')],
    'whatsapp' => ['enabled' => false, 'driver' => env('INTEGRATION_WHATSAPP_DRIVER')],
    'video' => ['enabled' => false, 'driver' => env('INTEGRATION_VIDEO_DRIVER')],
    'analytics' => ['enabled' => false, 'driver' => env('INTEGRATION_ANALYTICS_DRIVER')],
    'payments' => ['enabled' => false, 'driver' => env('INTEGRATION_PAYMENTS_DRIVER')],
    'lms' => ['enabled' => false, 'driver' => env('INTEGRATION_LMS_DRIVER')],
    'ai' => ['enabled' => false, 'driver' => env('INTEGRATION_AI_DRIVER')],
    'chms' => ['enabled' => false, 'driver' => env('INTEGRATION_CHMS_DRIVER')],
    'cloud_storage' => ['enabled' => false, 'driver' => env('INTEGRATION_STORAGE_DRIVER')],
    'calendar' => ['enabled' => false, 'driver' => env('INTEGRATION_CALENDAR_DRIVER')],

];
