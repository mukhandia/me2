<?php

namespace App\Communication;

use RuntimeException;

class InvalidContentTransition extends RuntimeException
{
    public static function forStatuses(ContentStatus $from, ContentStatus $to): self
    {
        return new self("Content cannot move from {$from->label()} to {$to->label()}.");
    }
}
