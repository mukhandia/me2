<?php

namespace App\Comic\Payments\Gateway;

use App\Comic\Payments\Models\Order;
use App\Payments\Mpesa\MpesaClient;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Wraps the donation module's MpesaClient. It does not call MpesaStkGateway,
 * so an STK push for a CoMiC order never writes a donation row.
 */
class MpesaOrderDriver implements ComicOrderDriver
{
    public function __construct(private MpesaClient $client) {}

    public function driver(): string
    {
        return 'mpesa';
    }

    public function enabled(): bool
    {
        return (bool) config('payments.mpesa.enabled')
            && filled(config('payments.mpesa.consumer_key'))
            && filled(config('payments.mpesa.consumer_secret'))
            && filled(config('payments.mpesa.passkey'))
            && filled(config('payments.mpesa.shortcode'))
            && filled(config('comic-payments.mpesa_webhook_secret'));
    }

    public function label(): string
    {
        return __('M-Pesa');
    }

    public function begin(Order $order, array $options = []): CheckoutResult
    {
        $phone = $options['phone'] ?? null;

        if (blank($phone)) {
            throw new RuntimeException(__('M-Pesa phone number is required.'));
        }

        if ($order->amount < 1) {
            throw new RuntimeException(__('Set a price before taking payment.'));
        }

        $callback = (string) (config('comic-payments.mpesa_callback_url')
            ?: route('comic.payments.mpesa.callback', ['token' => config('comic-payments.mpesa_webhook_secret')]));

        $stk = $this->client->stkPush([
            'amount' => (int) $order->amount,
            'phone' => MpesaClient::normalizePhone((string) $phone),
            'account_reference' => Str::limit($order->number, 12, ''),
            'transaction_desc' => Str::limit('CoMiC '.$order->number, 13, ''),
            'callback_url' => $callback,
        ]);

        $order->forceFill([
            'status' => 'pending',
            'driver' => $this->driver(),
            'payer_phone' => MpesaClient::normalizePhone((string) $phone),
            'checkout_id' => $stk['CheckoutRequestID'] ?? null,
            'provider_reference' => $stk['MerchantRequestID'] ?? null,
        ])->save();

        return new CheckoutResult(
            redirectUrl: route('comic.purchases.show', $order),
            message: (string) ($stk['CustomerMessage'] ?? __('Check your phone to complete the M-Pesa payment.')),
        );
    }
}
