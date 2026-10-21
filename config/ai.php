<?php

return [

    /*
    | The assistant page stays hidden until this flag is true.
    | Drivers read keys only from the environment.
    */

    'assistant_enabled' => (bool) env('AI_ASSISTANT_ENABLED', false),

    'driver' => env('AI_DRIVER', 'null'),

    'label' => 'AI-generated',

    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
        'timeout' => (int) env('OPENAI_TIMEOUT', 30),
    ],

];
