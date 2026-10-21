<?php

namespace App\Enums\Feedback;

enum FeedbackSubject: string
{
    case Course = 'course';
    case Intervention = 'intervention';
    case Mentorship = 'mentorship';

    public function label(): string
    {
        return match ($this) {
            self::Course => __('Training'),
            self::Intervention => __('Intervention'),
            self::Mentorship => __('Mentorship'),
        };
    }
}
