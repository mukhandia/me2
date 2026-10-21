<?php

namespace App\Enums;

enum ComicJourneyPhase: int
{
    case Assess = 1;
    case Diagnose = 2;
    case Design = 3;
    case Capacity = 4;
    case Implement = 5;
    case Measure = 6;
    case Improve = 7;
    case Accelerate = 8;

    public function label(): string
    {
        return match ($this) {
            self::Assess => __('Assess'),
            self::Diagnose => __('Diagnose'),
            self::Design => __('Design'),
            self::Capacity => __('Build Capacity'),
            self::Implement => __('Implement'),
            self::Measure => __('Measure'),
            self::Improve => __('Improve'),
            self::Accelerate => __('Accelerate with Technology'),
        };
    }

    public function key(): string
    {
        return match ($this) {
            self::Assess => 'assess',
            self::Diagnose => 'diagnose',
            self::Design => 'design',
            self::Capacity => 'capacity',
            self::Implement => 'implement',
            self::Measure => 'measure',
            self::Improve => 'improve',
            self::Accelerate => 'accelerate',
        };
    }

    public function progressPercent(): int
    {
        return (int) round(($this->value / 8) * 100);
    }

    public static function fromNumber(int $number): self
    {
        return self::tryFrom($number) ?? self::Assess;
    }
}
