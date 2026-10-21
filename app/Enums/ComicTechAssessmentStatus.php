<?php

namespace App\Enums;

enum ComicTechAssessmentStatus: string
{
    case Draft = 'draft';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Draft => __('Draft'),
            self::Completed => __('Completed'),
        };
    }
}
