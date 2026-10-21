<?php

namespace App\Integrations\Contracts;

interface Integration
{
    public function key(): string;

    public function enabled(): bool;
}
