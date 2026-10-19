<?php

namespace App\Enums\Learning;

enum SubmissionStatus: string
{
    case Submitted = 'submitted';
    case Graded = 'graded';

    public function label(): string
    {
        return match ($this) {
            self::Submitted => 'Submitted',
            self::Graded => 'Graded',
        };
    }
}
