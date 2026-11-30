<?php

namespace App\Entrepreneurship\Enums;

enum ApplicationStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case InReview = 'in_review';
    case InfoRequested = 'info_requested';
    case Approved = 'approved';
    case Declined = 'declined';
    case Deferred = 'deferred';
    case Closed = 'closed';
}
