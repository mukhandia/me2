<?php

namespace App\Comic\Payments\Gateway;

use Illuminate\Http\Request;

class WebhookVerifier
{
    public function assertMpesa(Request $request): void
    {
        $secret = (string) config('comic-payments.mpesa_webhook_secret');
        $token = (string) ($request->query('token') ?: $request->header('X-Comic-Signature'));

        if ($secret === '' || $token === '' || ! hash_equals($secret, $token)) {
            abort(401);
        }
    }

    public function assertCard(Request $request): void
    {
        match ((string) config('comic-payments.card_provider', 'stripe')) {
            'paystack' => $this->assertPaystack($request),
            'flutterwave' => $this->assertFlutterwave($request),
            default => $this->assertStripe($request),
        };
    }

    public function assertFake(Request $request): void
    {
        $secret = (string) config('comic-payments.fake_secret');
        $signature = (string) $request->header('X-Comic-Signature');
        $expected = hash_hmac('sha256', $request->getContent(), $secret);

        if ($signature === '' || ! hash_equals($expected, $signature)) {
            abort(401);
        }
    }

    private function assertStripe(Request $request): void
    {
        $secret = (string) config('payments.stripe.webhook_secret');
        $header = (string) $request->header('Stripe-Signature');

        if ($secret === '' || $header === '') {
            abort(401);
        }

        $timestamp = null;
        $signatures = [];

        foreach (explode(',', $header) as $part) {
            [$key, $value] = array_pad(explode('=', trim($part), 2), 2, null);

            if ($key === 't') {
                $timestamp = $value;
            }

            if ($key === 'v1' && is_string($value) && $value !== '') {
                $signatures[] = $value;
            }
        }

        if (! is_string($timestamp) || $timestamp === '' || $signatures === []) {
            abort(401);
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$request->getContent(), $secret);

        foreach ($signatures as $signature) {
            if (hash_equals($expected, $signature)) {
                return;
            }
        }

        abort(401);
    }

    private function assertPaystack(Request $request): void
    {
        $secret = (string) config('comic-payments.paystack_secret');
        $signature = (string) $request->header('x-paystack-signature');
        $expected = hash_hmac('sha512', $request->getContent(), $secret);

        if ($secret === '' || $signature === '' || ! hash_equals($expected, $signature)) {
            abort(401);
        }
    }

    private function assertFlutterwave(Request $request): void
    {
        $secret = (string) config('comic-payments.flutterwave_hash');
        $hash = (string) $request->header('verif-hash');

        if ($secret === '' || $hash === '' || ! hash_equals($secret, $hash)) {
            abort(401);
        }
    }
}
