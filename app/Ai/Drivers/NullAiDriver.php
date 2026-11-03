<?php

namespace App\Ai\Drivers;

use App\Ai\AiResult;
use App\Ai\AiUnavailable;
use App\Ai\Contracts\AiProvider;

class NullAiDriver implements AiProvider
{
    public function name(): string
    {
        return 'null';
    }

    public function enabled(): bool
    {
        return false;
    }

    public function complete(string $prompt): AiResult
    {
        throw new AiUnavailable(__('AI is turned off. No request was sent.'));
    }
}
