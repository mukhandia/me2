<?php

namespace App\Reporting;

use App\Reporting\Contracts\Report;

abstract class AbstractReport implements Report
{
    abstract public function key(): string;

    abstract public function name(): string;

    abstract public function description(): string;

    public function allowedRoles(): array
    {
        return ['admin'];
    }

    abstract public function generate(array $filters = []): array;
}
