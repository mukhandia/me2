<?php

namespace App\Comic\Payments\Gateway;

use App\Comic\Payments\Models\Order;

class ManualOrderDriver implements ComicOrderDriver
{
    public function driver(): string
    {
        return 'manual';
    }

    public function enabled(): bool
    {
        return true;
    }

    public function label(): string
    {
        return __('Manual or offline');
    }

    public function begin(Order $order, array $options = []): CheckoutResult
    {
        $order->forceFill([
            'status' => 'pending',
            'driver' => $this->driver(),
        ])->save();

        return new CheckoutResult(
            route('comic.purchases.show', $order),
            __('The order is waiting for an administrator to confirm the offline payment.'),
        );
    }
}
