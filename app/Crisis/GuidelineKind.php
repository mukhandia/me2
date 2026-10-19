<?php

namespace App\Crisis;

enum GuidelineKind: string
{
    case MediaResponse = 'media_response';
    case SocialMedia = 'social_media';

    public function label(): string
    {
        return match ($this) {
            self::MediaResponse => 'Media response guidelines',
            self::SocialMedia => 'Social media response guidance',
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
