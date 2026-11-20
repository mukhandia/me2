<?php

namespace App\Entrepreneurship\Enums;

enum AssessmentStatus: string
{
    case Incomplete = 'incomplete';
    case Complete = 'complete';
    case InfoRequested = 'info_requested';
}
