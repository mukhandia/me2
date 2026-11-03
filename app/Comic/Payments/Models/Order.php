<?php

namespace App\Comic\Payments\Models;

use App\Geography\Models\Region;
use App\Models\Church;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable([
    'number',
    'user_id',
    'church_id',
    'region_id',
    'offering_id',
    'voucher_id',
    'currency',
    'amount',
    'status',
    'driver',
    'payer_phone',
    'provider_reference',
    'checkout_id',
    'details',
    'failure_reason',
    'paid_at',
])]
class Order extends Model
{
    protected $table = 'comic_orders';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function offering(): BelongsTo
    {
        return $this->belongsTo(Offering::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function issuedVoucher(): HasOne
    {
        return $this->hasOne(Voucher::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function grant(): HasOne
    {
        return $this->hasOne(AccessGrant::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'paid' => __('Paid'),
            'failed' => __('Failed'),
            'cancelled' => __('Cancelled'),
            default => __('Pending'),
        };
    }

    public static function nextNumber(): string
    {
        do {
            $number = 'COM-'.now()->format('Y').'-'.strtoupper(Str::random(6));
        } while (self::query()->where('number', $number)->exists());

        return $number;
    }
}
