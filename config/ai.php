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

    'speech' => [
        'driver' => env('SPEECH_DRIVER', 'null'),
        'max_kilobytes' => (int) env('SERMON_AUDIO_MAX_KB', 20480),
        'key' => env('SPEECH_API_KEY', env('OPENAI_API_KEY')),
        'url' => env('SPEECH_BASE_URL', env('OPENAI_BASE_URL', 'https://api.openai.com/v1')),
        'model' => env('SPEECH_MODEL', 'whisper-1'),
        'timeout' => (int) env('SPEECH_TIMEOUT', 60),
    ],

];
