<?php

namespace App\Comic\Access;

interface ComicAccessRole
{
    public function allows(string $permission): bool;

    /**
     * @return list<string>
     */
    public function granted(): array;

    public function label(): string;

    public function isUnscoped(): bool;
}
