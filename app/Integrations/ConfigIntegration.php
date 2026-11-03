<?php

namespace App\Integrations;

use App\Integrations\Contracts\Integration;

class ConfigIntegration implements Integration
{
    public function __construct(private string $key) {}

    public function key(): string
    {
        return $this->key;
    }

    public function enabled(): bool
    {
        return (bool) config('integrations.'.$this->key.'.enabled', false);
    }
}
