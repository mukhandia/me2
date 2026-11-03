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
        $expertise = $this->expertise_rank === 0 ? __('Primary expertise') : __('Secondary expertise');
        $region = match ($this->region_rank) {
            0 => __('same region'),
            1 => __('same country'),
            default => __('another location'),
        };
        $availability = match ($this->availability_rank) {
            0 => __('available'),
            1 => __('limited availability'),
            default => __('unavailable'),
        };

        return $expertise.', '.$region.', '.$availability;
    }
}
