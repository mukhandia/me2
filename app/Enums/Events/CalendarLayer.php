<?php

namespace App\Enums\Events;

enum CalendarLayer: string
{
    case Me2 = 'me2';
    case Comic = 'comic';
    case Church = 'church';
    case Region = 'region';
    case Training = 'training';
    case Programme = 'programme';

    public function label(): string
    {
        return match ($this) {
            self::Me2 => __('ME2 platform'),
            self::Comic => __('CoMiC platform'),
            self::Church => __('Church'),
            self::Region => __('Regional hub activity'),
            self::Training => __('Training'),
            self::Programme => __('Other programme'),
        };
    }

    public static function forType(ProgrammeEventType $type): self
    {
        return match ($type) {
            ProgrammeEventType::Training => self::Training,
            ProgrammeEventType::RegionalHubActivity => self::Region,
            default => self::Comic,
        };
    }
}
