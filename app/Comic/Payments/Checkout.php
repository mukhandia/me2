<?php

namespace App\Comic\Payments;

use App\Comic\Access\ComicPermission;
use App\Comic\Payments\Gateway\CheckoutResult;
use App\Comic\Payments\Gateway\GatewayRegistry;
use App\Comic\Payments\Models\Offering;
use App\Comic\Payments\Models\Order;
use App\Geography\Models\ChurchPlacement;
use App\Models\Church;
use App\Models\User;
use App\Security\SensitiveAudit;
use Illuminate\Validation\ValidationException;

class Checkout
{
    public function __construct(
        private GatewayRegistry $gateways,
        private SensitiveAudit $audit,
    ) {}

    /**
     * @param  array<string, mixed>  $options
     */
    public function start(User $user, Offering $offering, string $driver, array $options = []): CheckoutResult
    {
        if (! $offering->purchasable()) {
            throw ValidationException::withMessages([
                'offering' => __('This service does not have a price yet. An administrator must set one.'),
            ]);
        }

        $gateway = $this->gateways->get($driver);

        if (! $gateway->enabled()) {
            throw ValidationException::withMessages([
                'driver' => __('That payment method is not available.'),
            ]);
        }

        if ($offering->kind->needsChurch() && blank($options['church_id'] ?? null)) {
            throw ValidationException::withMessages([
                'church_id' => __('Choose the church this support is for. Consultancy stays optional.'),
            ]);
        }

        $churchId = isset($options['church_id']) && $options['church_id'] !== '' ? (int) $options['church_id'] : null;

        if ($churchId !== null && ! $this->allowsChurch($user, $churchId)) {
            throw ValidationException::withMessages([
                'church_id' => __('Choose a church you can act for.'),
            ]);
        }
        $regionId = $churchId
            ? ChurchPlacement::query()->where('church_id', $churchId)->value('region_id')
            : null;

        $order = Order::query()->create([
            'number' => Order::nextNumber(),
            'user_id' => $user->id,
            'church_id' => $churchId ?: null,
            'region_id' => $regionId ? (int) $regionId : null,
            'offering_id' => $offering->id,
            'currency' => $offering->currency ?: Currency::current(),
            'amount' => $offering->price_amount,
            'status' => 'pending',
            'driver' => $driver,
            'details' => $options['details'] ?? null,
        ]);

        $this->audit->record($user, 'comic.payment.started', __('CoMiC payment started'), $order, [
            'amount' => $order->amount,
            'currency' => $order->currency,
            'driver' => $driver,
            'offering' => $offering->name,
        ]);

        return $gateway->begin($order->fresh(['offering', 'user']), $options);
    }

    private function allowsChurch(User $user, int $churchId): bool
    {
        if (! Church::query()->whereKey($churchId)->exists()) {
            return false;
        }

        if ($user->can(ComicPermission::CHURCHES_VIEW) || $user->can(ComicPermission::PAYMENTS_MANAGE)) {
            return true;
        }

        if ((int) $user->churchProfile?->id === $churchId) {
            return true;
        }

        return $user->comicRoleAssignments()->where('church_id', $churchId)->exists();
    }
}
