<?php

namespace App\Enums;

enum ComicInterventionSource: string
{
    case Gap = 'gap';
    case Priority = 'priority';
    case Both = 'both';

    public function label(): string
    {
        return match ($this) {
            self::Gap => 'Communication gaps',
            self::Priority => 'Priority areas',
            self::Both => 'Gaps and priorities',
        };
    }

    public function matches(string $source): bool
    {
        return $this === self::Both || $this->value === $source;
    }
}
