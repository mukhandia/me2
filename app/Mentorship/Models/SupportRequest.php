<?php

namespace App\Mentorship\Models;

use App\Geography\Models\Region;
use App\Models\Church;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'church_id',
    'user_id',
    'area',
    'region_id',
    'location',
    'details',
    'status',
    'assigned_expert_profile_id',
    'assigned_by',
])]
class SupportRequest extends Model
{
    protected $attributes = [
        'status' => 'open',
    ];

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(ExpertProfile::class, 'assigned_expert_profile_id');
    }

    public function suggestions(): HasMany
    {
        return $this->hasMany(SupportMatchSuggestion::class)->orderBy('rank');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(MentorshipSession::class)->orderBy('starts_at');
    }

    public function areaLabel(): string
    {
        return __(config('mentorship.areas.'.$this->area, $this->area));
    }
}
