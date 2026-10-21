<?php

namespace App\Enums\Learning;

enum AttendanceStatus: string
{
    case Present = 'present';
    case Absent = 'absent';
    case Excused = 'excused';

    public function label(): string
    {
        return match ($this) {
            self::Present => __('Present'),
            self::Absent => __('Absent'),
            self::Excused => __('Excused'),
        };
    }

    public function countsAsAttended(): bool
    {
        return $this === self::Present || $this === self::Excused;
    }
}
