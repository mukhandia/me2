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
            self::Strength => __('Strength'),
            self::Gap => __('Communication gap'),
            self::Priority => __('Priority area'),
        };
    }
}
