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
            self::Logged => 'Logged',
            self::Accepted => 'Accepted',
            self::Returned => 'Returned',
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
