<?php

namespace App\Entrepreneurship\Models;

use App\Entrepreneurship\Enums\MentorBookingStatus;
use App\Entrepreneurship\Enums\MentorPaymentStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EntrepreneurshipMentorBooking extends Model
{
    protected $table = 'entrepreneurship_mentor_bookings';

    protected $fillable = [
        'reference',
        'mentor_id',
        'slot_id',
        'entrepreneur_user_id',
        'entrepreneur_name',
        'entrepreneur_email',
        'entrepreneur_phone',
        'session_format',
        'duration_minutes',
        'fee',
        'currency',
        'starts_at',
        'ends_at',
        'booking_status',
        'payment_status',
        'payment_provider',
        'payment_reference',
        'policy_accepted_at',
        'notes',
        'reminder_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'booking_status' => MentorBookingStatus::class,
            'payment_status' => MentorPaymentStatus::class,
            'fee' => 'decimal:2',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'policy_accepted_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
        ];
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(EntrepreneurshipMentor::class, 'mentor_id');
    }

    public function slot(): BelongsTo
    {
        return $this->belongsTo(EntrepreneurshipMentorSlot::class, 'slot_id');
    }

    public function entrepreneur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entrepreneur_user_id');
    }

    public function isConfirmed(): bool
    {
        return $this->booking_status === MentorBookingStatus::Confirmed
            && $this->payment_status === MentorPaymentStatus::Paid;
    }
}
