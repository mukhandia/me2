<?php

namespace App\Ai;

class AiResult
{
    public function __construct(
        public string $text,
        public string $driver,
        public string $label = 'AI-generated',
    ) {}
}
