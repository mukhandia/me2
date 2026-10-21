<?php

namespace App\Enums;

enum ComicInfrastructureStatus: string
{
    case Existing = 'existing';
    case PartiallyDeveloped = 'partially_developed';
    case NotAvailable = 'not_available';
    case RequiresImprovement = 'requires_improvement';

    public function label(): string
    {
        return match ($this) {
            self::Existing => __('Existing'),
            self::PartiallyDeveloped => __('Partially Developed'),
            self::NotAvailable => __('Not Available'),
            self::RequiresImprovement => __('Requires Improvement'),
        };
    }

    public function score(): int
    {
        return match ($this) {
            self::Existing => 5,
            self::PartiallyDeveloped => 3,
            self::RequiresImprovement => 2,
            self::NotAvailable => 1,
        };
    }

    public function improved(): bool
    {
        return $this === self::Existing || $this === self::PartiallyDeveloped;
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
