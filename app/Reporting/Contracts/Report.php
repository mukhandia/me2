<?php

namespace App\Reporting\Contracts;

interface Report
{
    public function key(): string;

    public function name(): string;

    public function description(): string;

    /**
     * Roles allowed to run this report (admin always allowed via registry).
     *
     * @return list<string>
     */
    public function allowedRoles(): array;

    /**
     * @return array<string, mixed>
     */
    public function generate(array $filters = []): array;
}
