<?php

namespace App\Enums\Learning;

enum LessonType: string
{
    case Video = 'video';
    case Pdf = 'pdf';
    case Text = 'text';
    case Live = 'live';

    public function label(): string
    {
        return match ($this) {
            self::Video => 'Video',
            self::Pdf => 'PDF',
            self::Text => 'Reading',
            self::Live => 'Live session',
        };
    }
}
