<?php

namespace App\Enums\Feedback;

enum FeedbackRole: string
{
    case Participant = 'participant';
    case Church = 'church';
    case Trainer = 'trainer';
    case Mentor = 'mentor';

    public function label(): string
    {
        return match ($this) {
            self::Participant => __('Participant'),
            self::Church => __('Church'),
            self::Trainer => __('Trainer'),
            self::Mentor => __('Mentor'),
        };
    }
}
