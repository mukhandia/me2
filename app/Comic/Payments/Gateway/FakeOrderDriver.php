<?php

namespace App\Comic\Payments\Gateway;

use App\Comic\Payments\Models\Order;
use App\Comic\Payments\PaymentCompleter;

/**
 * Test driver. It does not use the donation FakePaymentGateway.
 */
class FakeOrderDriver implements ComicOrderDriver
{
    public function driver(): string
    {
        return 'fake';
    }

    public function enabled(): bool
    {
        return (bool) config('comic-payments.fake_enabled');
    }

    public function label(): string
    {
        return __('Test payment');
    }

    public function begin(Order $order, array $options = []): CheckoutResult
    {
        $order->forceFill(['driver' => $this->driver()])->save();
        app(PaymentCompleter::class)->markPaid($order, 'fake_'.$order->id, 'fake-auto-'.$order->id);

        return new CheckoutResult(
            route('comic.purchases.show', $order->fresh()),
            __('Payment recorded.'),
        );
    }
}
