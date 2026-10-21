<?php

namespace App\Comic\Payments;

use App\Comic\Access\ComicPermission;
use App\Comic\Payments\Models\Invoice;
use App\Comic\Payments\Models\Order;
use App\Comic\Payments\Models\PaymentEvent;
use App\Models\User;
use App\Notifications\Comic\ComicNotifier;
use App\Notifications\Comic\PermissionRecipients;
use App\Security\SensitiveAudit;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class PaymentCompleter
{
    public function __construct(
        private Fulfilment $fulfilment,
        private SensitiveAudit $audit,
        private ComicNotifier $notifier,
        private PermissionRecipients $recipients,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function markPaid(Order $order, ?string $reference, string $eventKey, array $payload = [], ?User $actor = null): Order
    {
        $existing = PaymentEvent::query()->where('event_key', $eventKey)->first();

        if ($existing) {
            return $existing->order ?? $order->fresh();
        }

        try {
            return DB::transaction(function () use ($order, $reference, $eventKey, $payload, $actor) {
                $locked = Order::query()->lockForUpdate()->findOrFail($order->id);

                PaymentEvent::query()->create([
                    'event_key' => $eventKey,
                    'order_id' => $locked->id,
                    'driver' => $locked->driver,
                    'payload' => $this->safePayload($payload),
                ]);

                if ($locked->status === 'paid') {
                    return $locked;
                }

                $locked->forceFill([
                    'status' => 'paid',
                    'provider_reference' => $reference ?: $locked->provider_reference,
                    'paid_at' => now(),
                    'failure_reason' => null,
                ])->save();

                Invoice::query()->firstOrCreate(
                    ['order_id' => $locked->id],
                    [
                        'number' => 'INV-'.$locked->number,
                        'issued_at' => now(),
                    ],
                );

                $this->fulfilment->grant($locked->fresh(['offering.course', 'user']));
                $this->record($actor ?? $locked->user, 'comic.payment.completed', __('CoMiC payment completed'), $locked);
                $this->notifyPaid($locked->fresh(['offering', 'user']));

                return $locked->fresh();
            });
        } catch (QueryException) {
            return Order::query()->find($order->id) ?? $order;
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function markFailed(Order $order, string $reason, string $eventKey, array $payload = []): Order
    {
        if (PaymentEvent::query()->where('event_key', $eventKey)->exists()) {
            return $order->fresh();
        }

        try {
            return DB::transaction(function () use ($order, $reason, $eventKey, $payload) {
                $locked = Order::query()->lockForUpdate()->findOrFail($order->id);

                PaymentEvent::query()->create([
                    'event_key' => $eventKey,
                    'order_id' => $locked->id,
                    'driver' => $locked->driver,
                    'payload' => $this->safePayload($payload),
                ]);

                if ($locked->status === 'paid') {
                    return $locked;
                }

                $locked->forceFill([
                    'status' => 'failed',
                    'failure_reason' => $reason,
                ])->save();

                $this->record($locked->user, 'comic.payment.failed', __('CoMiC payment failed'), $locked);

                if ($locked->user) {
                    $this->notifier->announce(
                        $locked->user,
                        __('Payment was not completed'),
                        __('Order :number was not paid. The service stays locked.', ['number' => $locked->number]),
                        route('comic.purchases.show', $locked),
                        ['order' => $locked->number],
                    );
                }

                return $locked->fresh();
            });
        } catch (QueryException) {
            return $order->fresh();
        }
    }

    private function notifyPaid(Order $order): void
    {
        if ($order->user) {
            $this->notifier->announce(
                $order->user,
                __('Payment received'),
                __('Your CoMiC order :number is paid.', ['number' => $order->number]),
                route('comic.purchases.show', $order),
                ['order' => $order->number],
            );
        }

        $this->notifier->announce(
            $this->recipients->for(ComicPermission::PAYMENTS_MANAGE),
            __('CoMiC payment received'),
            __('Order :number is paid.', ['number' => $order->number]),
            route('comic.payments.orders.show', $order),
            ['order' => $order->number],
        );
    }

    private function record(?User $user, string $event, string $action, Order $order): void
    {
        $this->audit->record($user, $event, $action, $order, [
            'amount' => $order->amount,
            'currency' => $order->currency,
            'driver' => $order->driver,
            'offering' => $order->offering?->name,
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function safePayload(array $payload): array
    {
        unset($payload['PhoneNumber'], $payload['payer_phone'], $payload['email']);

        return $payload;
    }
}
