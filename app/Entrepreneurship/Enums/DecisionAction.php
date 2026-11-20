<?php

namespace App\Entrepreneurship\Enums;

enum DecisionAction: string
{
    case Approve = 'approve';
    case Decline = 'decline';
    case Defer = 'defer';
    case FurtherInfo = 'further_info';
}
