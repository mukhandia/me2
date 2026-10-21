<?php

namespace App\Ai\Speech\Contracts;

interface SpeechToText
{
    public function name(): string;

    public function enabled(): bool;

    public function transcribe(string $absolutePath, string $originalName, ?string $language = null): string;
}
