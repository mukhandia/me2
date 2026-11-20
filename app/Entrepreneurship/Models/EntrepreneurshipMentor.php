<?php

namespace App\Entrepreneurship\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EntrepreneurshipMentor extends Model
{
    protected $table = 'entrepreneurship_mentors';

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'expertise',
        'background',
        'guidance_areas',
        'session_format',
        'duration_minutes',
        'fee',
        'currency',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'expertise' => 'array',
            'guidance_areas' => 'array',
            'fee' => 'decimal:2',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function slots(): HasMany
    {
        return $this->hasMany(EntrepreneurshipMentorSlot::class, 'mentor_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(EntrepreneurshipMentorBooking::class, 'mentor_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
