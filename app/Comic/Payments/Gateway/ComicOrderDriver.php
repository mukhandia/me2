<?php

namespace App\Comic\Payments\Gateway;

use App\Comic\Payments\Models\Order;

/**
 * Provider-agnostic checkout for a CoMiC order.
 * Donation PaymentGateway stays donation-shaped and is not called.
 */
interface ComicOrderDriver
{
    public function driver(): string;

    public function enabled(): bool;

    public function label(): string;

    /**
     * @param  array<string, mixed>  $options
     */
    public function begin(Order $order, array $options = []): CheckoutResult;
}
