<?php

namespace App\Communication;

enum ContentStatus: string
{
    case Idea = 'idea';
    case Draft = 'draft';
    case Review = 'review';
    case Approval = 'approval';
    case Scheduled = 'scheduled';
    case Published = 'published';
    case Analytics = 'analytics';

    public function label(): string
    {
        return match ($this) {
            self::Idea => __('Idea'),
            self::Draft => __('Draft'),
            self::Review => __('Review'),
            self::Approval => __('Approval'),
            self::Scheduled => __('Scheduled'),
            self::Published => __('Published'),
            self::Analytics => __('Analytics'),
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
