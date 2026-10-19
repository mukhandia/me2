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
            self::Present => 'Present',
            self::Absent => 'Absent',
            self::Excused => 'Excused',
        };
    }

    public function countsAsAttended(): bool
    {
        return $this === self::Present || $this === self::Excused;
    }
}
