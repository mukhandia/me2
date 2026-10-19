<?php

namespace App\Enums;

enum ComicThresholdComparison: string
{
    case GreaterThanOrEqual = 'gte';
    case LessThanOrEqual = 'lte';

    public function label(): string
    {
        return match ($this) {
            self::GreaterThanOrEqual => 'At or above',
            self::LessThanOrEqual => 'At or below',
        };
    }

    public function matches(float $score, float $threshold): bool
    {
        return match ($this) {
            self::GreaterThanOrEqual => $score >= $threshold,
            self::LessThanOrEqual => $score <= $threshold,
        };
    }
}
