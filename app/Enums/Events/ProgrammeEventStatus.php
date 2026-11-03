<?php

namespace App\Enums\Events;

enum ProgrammeEventStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => __('Draft'),
            self::Published => __('Published'),
            self::Cancelled => __('Cancelled'),
        };
    }
}
