<?php

namespace App\Comic\Payments;

use App\Comic\Payments\Models\Order;
use App\Comic\Payments\Models\PaymentEvent;

class WebhookProcessor
{
    public function __construct(private PaymentCompleter $completer) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function mpesa(array $payload): ?Order
    {
        $callback = data_get($payload, 'Body.stkCallback', $payload['stkCallback'] ?? $payload);

        if (! is_array($callback)) {
            return null;
        }

        $checkoutId = $callback['CheckoutRequestID'] ?? null;
        $order = $checkoutId
            ? Order::query()->where('checkout_id', $checkoutId)->first()
            : null;

        if (! $order) {
            return null;
        }

        $meta = [];

        foreach (data_get($callback, 'CallbackMetadata.Item', []) as $item) {
            if (isset($item['Name'])) {
                $meta[$item['Name']] = $item['Value'] ?? null;
            }
        }

        $code = (int) ($callback['ResultCode'] ?? 1);
        $receipt = (string) ($meta['MpesaReceiptNumber'] ?? '');
        $eventKey = 'mpesa:'.$checkoutId.':'.$code.':'.$receipt;

        if ($code !== 0) {
            return $this->completer->markFailed(
                $order,
                (string) ($callback['ResultDesc'] ?? __('M-Pesa payment failed.')),
                $eventKey,
                ['ResultCode' => $code],
            );
        }

        return $this->completer->markPaid($order, $receipt !== '' ? $receipt : null, $eventKey, [
            'ResultCode' => $code,
            'MpesaReceiptNumber' => $receipt,
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function card(array $payload): ?Order
    {
        $provider = (string) config('comic-payments.card_provider', 'stripe');

        if ($provider === 'paystack') {
            $reference = (string) data_get($payload, 'data.reference', '');
            $eventId = (string) data_get($payload, 'data.id', $reference);
            $order = Order::query()
                ->where(fn ($query) => $query->where('number', $reference)->orWhere('checkout_id', $reference))
                ->first();

            if (! $order || data_get($payload, 'data.status') !== 'success') {
                return $order;
            }

            return $this->completer->markPaid($order, $reference, 'paystack:'.$eventId, ['reference' => $reference]);
        }

        if ($provider === 'flutterwave') {
            $reference = (string) data_get($payload, 'data.tx_ref', data_get($payload, 'txRef', ''));
            $eventId = (string) data_get($payload, 'data.id', $reference);
            $order = Order::query()->where('number', $reference)->first();

            if (! $order || (string) data_get($payload, 'data.status', data_get($payload, 'status')) !== 'successful') {
                return $order;
            }

            return $this->completer->markPaid($order, $reference, 'flutterwave:'.$eventId, ['tx_ref' => $reference]);
        }

        $type = $payload['type'] ?? null;
        $object = $payload['data']['object'] ?? [];
        $eventId = (string) ($payload['id'] ?? '');

        if ($type !== 'checkout.session.completed' || $eventId === '') {
            return null;
        }

        $orderId = $object['client_reference_id'] ?? ($object['metadata']['order_id'] ?? null);
        $order = $orderId
            ? Order::query()->find($orderId)
            : Order::query()->where('checkout_id', $object['id'] ?? null)->first();

        if (! $order) {
            return null;
        }

        return $this->completer->markPaid(
            $order,
            is_string($object['payment_intent'] ?? null) ? $object['payment_intent'] : null,
            'stripe:'.$eventId,
            ['type' => $type, 'session' => $object['id'] ?? null],
        );
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function fake(array $payload): ?Order
    {
        $eventId = (string) ($payload['event_id'] ?? '');
        $number = (string) ($payload['order_number'] ?? '');

        if ($eventId === '' || $number === '') {
            return null;
        }

        $known = PaymentEvent::query()->where('event_key', 'fake:'.$eventId)->first();

        if ($known) {
            return $known->order;
        }

        $order = Order::query()->where('number', $number)->first();

        if (! $order) {
            return null;
        }

        if (($payload['status'] ?? 'paid') !== 'paid') {
            return $this->completer->markFailed($order, __('Test payment failed.'), 'fake:'.$eventId, ['event_id' => $eventId]);
        }

        return $this->completer->markPaid($order, (string) ($payload['reference'] ?? 'fake'), 'fake:'.$eventId, ['event_id' => $eventId]);
    }
}
