<?php

namespace App\Entrepreneurship\Mentorship\Payments;

use App\Entrepreneurship\Models\EntrepreneurshipMentorBooking;

interface PaymentDriver
{
    public function name(): string;

    /**
     * URL where the entrepreneur completes (or fails) payment for a pending booking.
     */
    public function checkoutUrl(EntrepreneurshipMentorBooking $booking): string;

    /**
     * @return array{ok: bool, reference: string|null, message: string}
     */
    public function complete(EntrepreneurshipMentorBooking $booking, array $payload = []): array;
}
