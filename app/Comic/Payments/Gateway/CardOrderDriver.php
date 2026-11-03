<?php

namespace App\Comic\Payments\Gateway;

use App\Comic\Payments\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Card checkout using the same Stripe keys as donations, or Paystack / Flutterwave
 * when COMIC_CARD_PROVIDER says so. StripeCheckoutGateway is not called.
 */
class CardOrderDriver implements ComicOrderDriver
{
    public function driver(): string
    {
        return 'card';
    }

    public function enabled(): bool
    {
        return match ($this->provider()) {
            'paystack' => filled(config('comic-payments.paystack_secret')),
            'flutterwave' => filled(config('comic-payments.flutterwave_secret')) && filled(config('comic-payments.flutterwave_hash')),
            default => filled(config('payments.stripe.key')) && filled(config('payments.stripe.secret')),
        };
    }

    public function label(): string
    {
        return __('Card');
    }

    public function provider(): string
    {
        return (string) config('comic-payments.card_provider', 'stripe');
    }

    public function begin(Order $order, array $options = []): CheckoutResult
    {
        if ($order->amount < 1) {
            throw new RuntimeException(__('Set a price before taking payment.'));
        }

        $result = match ($this->provider()) {
            'paystack' => $this->paystack($order, $options),
            'flutterwave' => $this->flutterwave($order, $options),
            default => $this->stripe($order),
        };

        $order->forceFill([
            'status' => 'pending',
            'driver' => $this->driver(),
            'checkout_id' => $result['id'],
            'provider_reference' => $result['reference'],
        ])->save();

        return new CheckoutResult($result['url'], __('Continue to the card payment page.'));
    }

    /**
     * @return array{id: string, reference: string, url: string}
     */
    private function stripe(Order $order): array
    {
        $response = Http::asForm()
            ->withToken((string) config('payments.stripe.secret'))
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'payment',
                'success_url' => route('comic.purchases.show', $order),
                'cancel_url' => route('comic.checkout.show', $order->offering),
                'client_reference_id' => (string) $order->id,
                'customer_email' => $order->user?->email,
                'line_items[0][quantity]' => 1,
                'line_items[0][price_data][currency]' => strtolower($order->currency),
                'line_items[0][price_data][unit_amount]' => $order->amount * 100,
                'line_items[0][price_data][product_data][name]' => $order->offering?->name ?? $order->number,
                'metadata[order_id]' => (string) $order->id,
                'metadata[order_number]' => $order->number,
            ]);

        if (! $response->successful() || blank($response->json('url'))) {
            throw new RuntimeException(__('The card provider could not start checkout.'));
        }

        return [
            'id' => (string) $response->json('id'),
            'reference' => (string) ($response->json('payment_intent') ?: $response->json('id')),
            'url' => (string) $response->json('url'),
        ];
    }

    /**
     * @param  array<string, mixed>  $options
     * @return array{id: string, reference: string, url: string}
     */
    private function paystack(Order $order, array $options): array
    {
        $email = $options['email'] ?? $order->user?->email;

        $response = Http::withToken((string) config('comic-payments.paystack_secret'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'email' => $email,
                'amount' => $order->amount * 100,
                'currency' => $order->currency,
                'reference' => $order->number,
                'callback_url' => route('comic.purchases.show', $order),
                'metadata' => ['order_id' => $order->id],
            ]);

        if (! $response->successful() || blank($response->json('data.authorization_url'))) {
            throw new RuntimeException(__('The card provider could not start checkout.'));
        }

        return [
            'id' => (string) $response->json('data.reference', $order->number),
            'reference' => (string) $response->json('data.reference', $order->number),
            'url' => (string) $response->json('data.authorization_url'),
        ];
    }

    /**
     * @param  array<string, mixed>  $options
     * @return array{id: string, reference: string, url: string}
     */
    private function flutterwave(Order $order, array $options): array
    {
        $response = Http::withToken((string) config('comic-payments.flutterwave_secret'))
            ->post('https://api.flutterwave.com/v3/payments', [
                'tx_ref' => $order->number,
                'amount' => $order->amount,
                'currency' => $order->currency,
                'redirect_url' => route('comic.purchases.show', $order),
                'customer' => [
                    'email' => $options['email'] ?? $order->user?->email,
                    'name' => $order->user?->name,
                ],
                'meta' => ['order_id' => $order->id],
            ]);

        if (! $response->successful() || blank($response->json('data.link'))) {
            throw new RuntimeException(__('The card provider could not start checkout.'));
        }

        return [
            'id' => $order->number,
            'reference' => $order->number,
            'url' => (string) $response->json('data.link'),
        ];
    }
}
