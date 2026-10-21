<?php

namespace App\Enums\Events;

enum CalendarFilter: string
{
    case All = 'all';
    case Me2 = 'me2';
    case Comic = 'comic';
    case Church = 'church';
    case Region = 'region';
    case Training = 'training';
    case Events = 'events';
    case Mentorship = 'mentorship';

    public function label(): string
    {
        return match ($this) {
            self::All => __('All'),
            self::Me2 => __('ME2'),
            self::Comic => __('CoMiC'),
            self::Church => __('My Church'),
            self::Region => __('My Region'),
            self::Training => __('Training'),
            self::Events => __('Events'),
            self::Mentorship => __('Mentorship'),
        };
    }

    public function requiresAccount(): bool
    {
        return $this === self::Church || $this === self::Region;
    }
}
