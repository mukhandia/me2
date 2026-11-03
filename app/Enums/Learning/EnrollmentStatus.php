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
            self::Registered => __('Registered'),
            self::InProgress => __('In progress'),
            self::Completed => __('Completed'),
            self::Withdrawn => __('Withdrawn'),
        };
    }
}
