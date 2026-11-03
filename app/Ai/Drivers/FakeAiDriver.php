<?php

namespace App\Ai\Drivers;

use App\Ai\AiResult;
use App\Ai\Contracts\AiProvider;

class FakeAiDriver implements AiProvider
{
    public function name(): string
    {
        return 'fake';
    }

    public function enabled(): bool
    {
        return true;
    }

    public function complete(string $prompt): AiResult
    {
        return new AiResult(
            'Draft prepared for human review. '.str($prompt)->limit(180)->toString(),
            $this->name(),
            (string) config('ai.label', 'AI-generated'),
        );
    }
}
