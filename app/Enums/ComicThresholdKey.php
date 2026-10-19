<?php

namespace App\Enums;

enum ComicThresholdKey: string
{
    case Strength = 'strength';
    case Gap = 'gap';
    case Priority = 'priority';

    public function label(): string
    {
        return match ($this) {
            self::Strength => 'Strength',
            self::Gap => 'Communication gap',
            self::Priority => 'Priority area',
        };
    }
}
