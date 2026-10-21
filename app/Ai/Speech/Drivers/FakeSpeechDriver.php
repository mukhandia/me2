<?php

namespace App\Ai\Speech\Drivers;

use App\Ai\Speech\Contracts\SpeechToText;

class FakeSpeechDriver implements SpeechToText
{
    public function name(): string
    {
        return 'fake';
    }

    public function enabled(): bool
    {
        return true;
    }

    public function transcribe(string $absolutePath, string $originalName, ?string $language = null): string
    {
        return 'Transcript of '.$originalName.'. John 3:16. The preacher spoke about welcome.';
    }
}
