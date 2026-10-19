<?php

namespace App\Mentorship\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'support_request_id',
    'expert_profile_id',
    'rank',
    'expertise_rank',
    'region_rank',
    'availability_rank',
])]
class SupportMatchSuggestion extends Model
{
    public function request(): BelongsTo
    {
        return $this->belongsTo(SupportRequest::class, 'support_request_id');
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(ExpertProfile::class, 'expert_profile_id');
    }

    public function summary(): string
    {
        $expertise = $this->expertise_rank === 0 ? 'primary expertise' : 'secondary expertise';
        $region = match ($this->region_rank) {
            0 => 'same region',
            1 => 'same country',
            default => 'another location',
        };
        $availability = match ($this->availability_rank) {
            0 => 'available',
            1 => 'limited availability',
            default => 'unavailable',
        };

        return ucfirst($expertise).', '.$region.', '.$availability;
    }
}
