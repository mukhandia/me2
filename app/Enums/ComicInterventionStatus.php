<?php

namespace App\Enums;

enum ComicInterventionStatus: string
{
    case NotStarted = 'not_started';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case RequiresReview = 'requires_review';
    case OnHold = 'on_hold';

    public function label(): string
    {
        return match ($this) {
            self::NotStarted => __('Not Started'),
            self::InProgress => __('In Progress'),
            self::Completed => __('Completed'),
            self::RequiresReview => __('Requires Review'),
            self::OnHold => __('On Hold'),
        };
    }

    public function progress(): int
    {
        return match ($this) {
            self::NotStarted => 0,
            self::OnHold => 10,
            self::InProgress => 50,
            self::RequiresReview => 80,
            self::Completed => 100,
        };
    }
}
