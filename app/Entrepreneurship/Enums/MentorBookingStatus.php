<?php

namespace App\Entrepreneurship\Enums;

enum MentorBookingStatus: string
{
    case PendingPayment = 'pending_payment';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';
    case Failed = 'failed';
    case NoShow = 'no_show';
}
