<?php

namespace App\Ai\Speech\Drivers;

use App\Ai\Speech\Contracts\SpeechToText;
use App\Ai\SpeechUnavailable;

class NullSpeechDriver implements SpeechToText
{
    public function name(): string
    {
        return 'null';
    }

    public function enabled(): bool
    {
        return false;
    }

    public function transcribe(string $absolutePath, string $originalName, ?string $language = null): string
    {
        throw new SpeechUnavailable(__('Speech-to-text is turned off. No audio was sent.'));
    }
}
