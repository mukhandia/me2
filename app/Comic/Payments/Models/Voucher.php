<?php

namespace App\Comic\Payments\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'offering_id',
    'order_id',
    'code',
    'seats_total',
    'seats_used',
    'sponsor_name',
])]
class Voucher extends Model
{
    protected $table = 'comic_vouchers';

    public function offering(): BelongsTo
    {
        return $this->belongsTo(Offering::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function remaining(): int
    {
        return max(0, $this->seats_total - $this->seats_used);
    }

    public static function nextCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (self::query()->where('code', $code)->exists());

        return $code;
    }
}
