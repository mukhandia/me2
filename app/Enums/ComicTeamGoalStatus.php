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
            self::Open => 'Open',
            self::InProgress => 'In progress',
            self::Met => 'Met',
            self::Missed => 'Missed',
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
