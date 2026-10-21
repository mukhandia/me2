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
            self::Video => __('Video'),
            self::Pdf => __('PDF'),
            self::Text => __('Reading'),
            self::Live => __('Live session'),
        };
    }
}
