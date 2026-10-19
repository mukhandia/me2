<?php

namespace App\Enums\Learning;

enum EnrollmentStatus: string
{
    case Registered = 'registered';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Withdrawn = 'withdrawn';

    public function label(): string
    {
        return match ($this) {
            self::Registered => 'Registered',
            self::InProgress => 'In progress',
            self::Completed => 'Completed',
            self::Withdrawn => 'Withdrawn',
        };
    }
}
