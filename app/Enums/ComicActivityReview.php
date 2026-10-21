<?php

namespace App\Enums;

enum ComicActivityReview: string
{
    case Logged = 'logged';
    case Accepted = 'accepted';
    case Returned = 'returned';

    public function label(): string
    {
        return match ($this) {
            self::Logged => __('Logged'),
            self::Accepted => __('Accepted'),
            self::Returned => __('Returned'),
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
