<?php

namespace App\Internships;

enum InternshipAvailability: string
{
    case FullTime = 'full_time';
    case PartTime = 'part_time';
    case Flexible = 'flexible';

    public function label(): string
    {
        return match ($this) {
            self::FullTime => __('Full-time'),
            self::PartTime => __('Part-time'),
            self::Flexible => __('Flexible or hybrid'),
        };
    }

    /**
     * @return list<self>
     */
    public static function ordered(): array
    {
        return self::cases();
    }
}
