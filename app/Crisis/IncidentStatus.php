<?php

namespace App\Crisis;

enum IncidentStatus: string
{
    case Open = 'open';
    case Monitoring = 'monitoring';
    case Contained = 'contained';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::Monitoring => 'Monitoring',
            self::Contained => 'Contained',
            self::Closed => 'Closed',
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
