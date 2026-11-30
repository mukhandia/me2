<?php

namespace App\Entrepreneurship\Mentorship\Payments;

use App\Entrepreneurship\Models\EntrepreneurshipMentorBooking;
use Illuminate\Support\Facades\URL;

/**
 * Placeholder for ME2-selected gateway / manual confirmation workflows.
 * Does not auto-confirm bookings.
 */
final class ManualPaymentDriver implements PaymentDriver
{
    public function name(): string
    {
        return 'manual';
    }

    public function checkoutUrl(EntrepreneurshipMentorBooking $booking): string
    {
        return URL::temporarySignedRoute(
            'entrepreneurship.mentors.payment.show',
            now()->addHours(24),
            ['booking' => $booking],
        );
    }

    public function complete(EntrepreneurshipMentorBooking $booking, array $payload = []): array
    {
        return [
            'ok' => false,
            'reference' => null,
            'message' => 'Manual payment requires ME2 administrator confirmation. Booking stays unconfirmed.',
        ];
    }
}
