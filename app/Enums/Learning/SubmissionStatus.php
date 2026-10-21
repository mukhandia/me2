<?php

namespace App\Enums\Learning;

enum SubmissionStatus: string
{
    case Submitted = 'submitted';
    case Graded = 'graded';

    public function label(): string
    {
        return match ($this) {
            self::Submitted => __('Submitted'),
            self::Graded => __('Graded'),
        };
    }
}
