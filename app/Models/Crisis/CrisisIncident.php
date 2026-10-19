<?php

namespace App\Models\Crisis;

use App\Crisis\IncidentSeverity;
use App\Crisis\IncidentStatus;
use App\Models\Church;
use App\Models\Communication\Concerns\ScopesCommunication;
use App\Models\User;
use App\Policies\Crisis\CrisisIncidentPolicy;
use Database\Factories\Crisis\CrisisIncidentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'church_id',
    'hub_id',
    'crisis_plan_id',
    'logged_by',
    'title',
    'description',
    'severity',
    'status',
    'occurred_at',
    'location',
    'channels_affected',
    'actions_taken',
])]
#[UsePolicy(CrisisIncidentPolicy::class)]
class CrisisIncident extends Model
{
    /** @use HasFactory<CrisisIncidentFactory> */
    use HasFactory, ScopesCommunication;

    protected $attributes = [
        'status' => 'open',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'severity' => IncidentSeverity::class,
            'status' => IncidentStatus::class,
            'occurred_at' => 'datetime',
            'channels_affected' => 'array',
        ];
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(CrisisPlan::class, 'crisis_plan_id');
    }

    public function logger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(CrisisIncidentLog::class)->oldest();
    }

    public function review(): HasOne
    {
        return $this->hasOne(CrisisReview::class);
    }
}
