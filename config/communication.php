<?php

return [

    /*
    | Notification classes used when scheduled content publishes or is due.
    | Leave empty to use the communication module notifications, or set a
    | class from the shared notification catalogue once it is available.
    */

    'notifications' => [
        'published' => env('CONTENT_PUBLISHED_NOTIFICATION'),
        'reminder' => env('CONTENT_REMINDER_NOTIFICATION'),
    ],

];
