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
            self::Open => __('Open'),
            self::Monitoring => __('Monitoring'),
            self::Contained => __('Contained'),
            self::Closed => __('Closed'),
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
