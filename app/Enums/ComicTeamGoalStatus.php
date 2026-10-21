<?php

namespace App\Enums;

enum ComicTeamGoalStatus: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Met = 'met';
    case Missed = 'missed';

    public function label(): string
    {
        return match ($this) {
            self::Open => __('Open'),
            self::InProgress => __('In progress'),
            self::Met => __('Met'),
            self::Missed => __('Missed'),
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
