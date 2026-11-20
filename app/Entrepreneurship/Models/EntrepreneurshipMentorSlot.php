<?php

namespace App\Entrepreneurship\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EntrepreneurshipMentorSlot extends Model
{
    protected $table = 'entrepreneurship_mentor_slots';

    protected $fillable = [
        'mentor_id',
        'starts_at',
        'ends_at',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_available' => 'boolean',
        ];
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(EntrepreneurshipMentor::class, 'mentor_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(EntrepreneurshipMentorBooking::class, 'slot_id');
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true)->where('starts_at', '>', now());
    }
}
