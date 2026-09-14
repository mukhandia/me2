<?php

namespace App\Models;

use App\Enums\DonationStatus;
use App\Notifications\DonationReceiptReadyNotification;
use Database\Factories\DonationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'amount',
    'currency',
    'fund',
    'donated_at',
    'notes',
    'status',
    'frequency',
    'payment_driver',
    'payment_reference',
    'checkout_session_id',
    'receipt_number',
    'guest_name',
    'guest_email',
    'payer_phone',
    'merchant_request_id',
    'sponsorship_id',
    'paid_at',
])]
class Donation extends Model
{
    /** @use HasFactory<DonationFactory> */
    use HasFactory;

    protected $attributes = [
        'currency' => 'KES',
        'status' => 'pending',
        'frequency' => 'one-time',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'donated_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function statusEnum(): DonationStatus
    {
        return DonationStatus::from($this->status);
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function sponsorship(): BelongsTo
    {
        return $this->belongsTo(Sponsorship::class);
    }

    public function markCompleted(): void
    {
        if (! $this->receipt_number) {
            $this->receipt_number = $this->generateReceiptNumber();
        }

        $wasPending = $this->status !== DonationStatus::Completed->value;

        $this->forceFill([
            'status' => DonationStatus::Completed->value,
            'paid_at' => $this->paid_at ?? now(),
            'donated_at' => $this->donated_at ?? now(),
        ])->save();

        if ($wasPending && $this->donor) {
            $this->donor->notify(new DonationReceiptReadyNotification($this->fresh()));
        }
    }

    public function markFailed(?string $notes = null): void
    {
        $this->forceFill([
            'status' => DonationStatus::Failed->value,
            'notes' => $notes ? Str::limit($notes, 240) : $this->notes,
        ])->save();
    }

    public function isPaid(): bool
    {
        return $this->statusEnum()->isPaid();
    }

    private function generateReceiptNumber(): string
    {
        return 'ME2-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
    }
}
