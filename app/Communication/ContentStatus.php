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
            self::Idea => 'Idea',
            self::Draft => 'Draft',
            self::Review => 'Review',
            self::Approval => 'Approval',
            self::Scheduled => 'Scheduled',
            self::Published => 'Published',
            self::Analytics => 'Analytics',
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
