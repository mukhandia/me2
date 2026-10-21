<?php

namespace App\Crisis;

enum PlanStatus: string
{
    case Draft = 'draft';
    case Active = 'active';

    public function label(): string
    {
        return match ($this) {
            self::Draft => __('Draft'),
            self::Active => __('Active'),
        };
    }
}
