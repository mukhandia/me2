<?php

namespace App\Ai\Speech;

use App\Ai\Speech\Contracts\SpeechToText;
use App\Ai\Speech\Drivers\FakeSpeechDriver;
use App\Ai\Speech\Drivers\NullSpeechDriver;
use App\Ai\Speech\Drivers\OpenAiWhisperDriver;

class SpeechManager
{
    public function driver(): SpeechToText
    {
        return match (config('ai.speech.driver')) {
            'openai' => app(OpenAiWhisperDriver::class),
            'fake' => app(FakeSpeechDriver::class),
            default => app(NullSpeechDriver::class),
        };
    }
}
