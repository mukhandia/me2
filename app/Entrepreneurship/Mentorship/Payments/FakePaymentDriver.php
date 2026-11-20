<?php

namespace App\Entrepreneurship\Mentorship\Payments;

use App\Entrepreneurship\Models\EntrepreneurshipMentorBooking;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Pluggable test / placeholder gateway until ME2 selects a real provider.
 * Accepts opaque tokens / outcomes only — never card PAN, CVV, or expiry.
 */
final class FakePaymentDriver implements PaymentDriver
{
    public function name(): string
    {
        return 'fake';
    }

    public function checkoutUrl(EntrepreneurshipMentorBooking $booking): string
    {
        return URL::temporarySignedRoute(
            'entrepreneurship.mentors.payment.show',
            now()->addHours(2),
            ['booking' => $booking],
        );
    }

    public function complete(EntrepreneurshipMentorBooking $booking, array $payload = []): array
    {
        // Never read or log full card data. Token / outcome only.
        unset(
            $payload['card_number'],
            $payload['card_pan'],
            $payload['cvv'],
            $payload['cvc'],
            $payload['expiry'],
            $payload['exp_month'],
            $payload['exp_year'],
        );

        $token = (string) ($payload['payment_token'] ?? '');
        $outcome = (string) ($payload['outcome'] ?? '');

        $ok = $token !== ''
            ? ! str_starts_with($token, 'fail_')
            : $outcome === 'success';

        if (! $ok) {
            return [
                'ok' => false,
                'reference' => null,
                'message' => 'Payment failed or declined.',
            ];
        }

        return [
            'ok' => true,
            'reference' => 'FAKE-'.Str::upper(Str::random(10)),
            'message' => 'Payment successful.',
        ];
    }
}
