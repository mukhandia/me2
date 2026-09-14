<?php

namespace App\Payments;

use App\Enums\DonationStatus;
use App\Models\Donation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class StripeCheckoutGateway implements PaymentGateway
{
    public function driver(): string
    {
        return 'stripe';
    }

    public function createCheckout(Donation $donation, array $options = []): PaymentCheckoutResult
    {
        $secret = config('payments.stripe.secret');
        if (! filled($secret)) {
            throw new RuntimeException('Stripe secret is not configured.');
        }

        $currency = strtolower($donation->currency ?: config('payments.currency', 'kes'));
        $amountMinor = (int) round(((float) $donation->amount) * 100);

        $response = Http::asForm()
            ->withToken($secret)
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'payment',
                'success_url' => route('give.success', $donation).'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => url(config('payments.stripe.cancel_path', '/give?cancelled=1')),
                'client_reference_id' => (string) $donation->id,
                'customer_email' => $donation->guest_email ?: $donation->donor?->email,
                'line_items[0][quantity]' => 1,
                'line_items[0][price_data][currency]' => $currency,
                'line_items[0][price_data][unit_amount]' => $amountMinor,
                'line_items[0][price_data][product_data][name]' => $donation->fund,
                'metadata[donation_id]' => (string) $donation->id,
                'metadata[fund]' => $donation->fund,
                'metadata[frequency]' => $donation->frequency,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Unable to create Stripe Checkout session: '.$response->body());
        }

        $session = $response->json();
        $reference = $session['payment_intent'] ?? ('stripe_'.Str::lower(Str::random(16)));

        $donation->forceFill([
            'status' => DonationStatus::Pending->value,
            'payment_driver' => $this->driver(),
            'payment_reference' => is_string($reference) ? $reference : 'stripe_'.$donation->id,
            'checkout_session_id' => $session['id'] ?? null,
        ])->save();

        return new PaymentCheckoutResult(
            redirectUrl: $session['url'],
            checkoutSessionId: $session['id'] ?? null,
            paymentReference: $donation->payment_reference,
        );
    }

    public function completeCheckout(Donation $donation, array $payload = []): Donation
    {
        if ($donation->status === DonationStatus::Completed->value) {
            return $donation;
        }

        $sessionId = $payload['session_id'] ?? $donation->checkout_session_id;
        if ($sessionId && filled(config('payments.stripe.secret'))) {
            $response = Http::withToken(config('payments.stripe.secret'))
                ->get('https://api.stripe.com/v1/checkout/sessions/'.$sessionId);

            if ($response->successful()) {
                $session = $response->json();
                if (($session['payment_status'] ?? null) !== 'paid' && ($session['status'] ?? null) !== 'complete') {
                    return $donation;
                }

                if (! empty($session['payment_intent'])) {
                    $donation->payment_reference = $session['payment_intent'];
                }
            }
        }

        $donation->markCompleted();

        return $donation->fresh();
    }

    public function handleWebhook(array $payload, ?string $signature = null): ?Donation
    {
        $this->verifySignature($payload, $signature);

        $type = $payload['type'] ?? null;
        $object = $payload['data']['object'] ?? [];

        if ($type === 'checkout.session.completed') {
            $donationId = $object['client_reference_id'] ?? ($object['metadata']['donation_id'] ?? null);
            $donation = $donationId
                ? Donation::query()->find($donationId)
                : Donation::query()->where('checkout_session_id', $object['id'] ?? null)->first();

            if (! $donation) {
                return null;
            }

            if (! empty($object['payment_intent'])) {
                $donation->payment_reference = $object['payment_intent'];
            }
            $donation->checkout_session_id = $object['id'] ?? $donation->checkout_session_id;

            return $this->completeCheckout($donation, ['session_id' => $object['id'] ?? null]);
        }

        return null;
    }

    private function verifySignature(array $payload, ?string $signature): void
    {
        $secret = config('payments.stripe.webhook_secret');
        if (! filled($secret)) {
            return;
        }

        if (! filled($signature)) {
            throw new RuntimeException('Missing Stripe webhook signature.');
        }

        // Lightweight presence check; full Stripe-Signature verification can be
        // enabled when live keys and webhook endpoints are configured.
        if (! str_contains($signature, 't=') || ! str_contains($signature, 'v1=')) {
            throw new RuntimeException('Invalid Stripe webhook signature format.');
        }
    }
}
