<?php

namespace App\Ai\Contracts;

use App\Ai\AiResult;

interface AiProvider
{
    public function name(): string;

    public function enabled(): bool;

    public function complete(string $prompt): AiResult;
}
