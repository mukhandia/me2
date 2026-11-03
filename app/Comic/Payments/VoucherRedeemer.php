<?php

namespace App\Comic\Payments;

use App\Comic\Payments\Models\Order;
use App\Comic\Payments\Models\Voucher;
use App\Geography\Models\ChurchPlacement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VoucherRedeemer
{
    public function __construct(private PaymentCompleter $completer) {}

    public function redeem(User $user, string $code, ?int $churchId = null): Order
    {
        return DB::transaction(function () use ($user, $code, $churchId) {
            $voucher = Voucher::query()->where('code', strtoupper(trim($code)))->lockForUpdate()->first();

            if ($voucher === null || $voucher->remaining() < 1) {
                throw ValidationException::withMessages([
                    'code' => __('That sponsor code has no seats left.'),
                ]);
            }

            $voucher->increment('seats_used');
            $regionId = $churchId
                ? ChurchPlacement::query()->where('church_id', $churchId)->value('region_id')
                : null;

            $order = Order::query()->create([
                'number' => Order::nextNumber(),
                'user_id' => $user->id,
                'church_id' => $churchId,
                'region_id' => $regionId ? (int) $regionId : null,
                'offering_id' => $voucher->offering_id,
                'voucher_id' => $voucher->id,
                'currency' => Currency::current(),
                'amount' => 0,
                'status' => 'pending',
                'driver' => 'voucher',
            ]);

            return $this->completer->markPaid(
                $order,
                $voucher->code,
                'voucher:'.$voucher->id.':'.$voucher->seats_used,
            );
        });
    }
}
