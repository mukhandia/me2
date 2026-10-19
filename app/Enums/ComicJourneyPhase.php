<?php

namespace App\Enums;

enum ComicJourneyPhase: int
{
    case Assessment = 1;
    case Intervention = 2;
    case Capacity = 3;
    case Infrastructure = 4;
    case Implementation = 5;
    case Improvement = 6;

    public function label(): string
    {
        return match ($this) {
            self::Assessment => 'Communication Status Assessment',
            self::Intervention => 'Intervention Design',
            self::Capacity => 'Capacity Building',
            self::Infrastructure => 'Infrastructure Development',
            self::Implementation => 'Implementation Support',
            self::Improvement => 'Continuous Improvement',
        };
    }

    public function progressPercent(): int
    {
        return (int) round(($this->value / 6) * 100);
    }

    public static function fromNumber(int $number): self
    {
        return self::tryFrom($number) ?? self::Assessment;
    }
}
