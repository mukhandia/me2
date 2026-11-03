<?php

namespace App\Ai;

use App\Ai\Contracts\AiProvider;
use App\Ai\Drivers\FakeAiDriver;
use App\Ai\Drivers\NullAiDriver;
use App\Ai\Drivers\OpenAiCompatibleDriver;

class AiManager
{
    public function provider(): AiProvider
    {
        return match (config('ai.driver')) {
            'openai' => app(OpenAiCompatibleDriver::class),
            'fake' => app(FakeAiDriver::class),
            default => app(NullAiDriver::class),
        };
    }
}
