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
            self::Gap => __('Communication gaps'),
            self::Priority => __('Priority areas'),
            self::Both => __('Gaps and priorities'),
        };
    }

    public function matches(string $source): bool
    {
        return $this === self::Both || $this->value === $source;
    }
}
