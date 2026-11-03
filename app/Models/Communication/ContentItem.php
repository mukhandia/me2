<?php

namespace App\Models\Communication;

use App\Communication\ContentStatus;
use App\Models\Church;
use App\Models\Communication\Concerns\ScopesCommunication;
use App\Models\User;
use App\Policies\Communication\ContentItemPolicy;
use Database\Factories\Communication\ContentItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'church_id',
    'hub_id',
    'communication_project_id',
    'created_by',
    'updated_by',
    'title',
    'channel',
    'audience',
    'summary',
    'body',
    'status',
    'scheduled_for',
    'published_at',
    'archived_at',
    'analytics_notes',
    'ai_generated',
    'ai_task',
    'human_approved_at',
    'schedule_reminded_at',
    'sermon_pack_id',
])]
#[UsePolicy(ContentItemPolicy::class)]
class ContentItem extends Model
{
    /** @use HasFactory<ContentItemFactory> */
    use HasFactory, ScopesCommunication;

    protected $attributes = [
        'status' => 'idea',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'scheduled_for' => 'datetime',
            'published_at' => 'datetime',
            'archived_at' => 'datetime',
            'ai_generated' => 'boolean',
            'human_approved_at' => 'datetime',
            'schedule_reminded_at' => 'datetime',
        ];
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(CommunicationProject::class, 'communication_project_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function transitions(): HasMany
    {
        return $this->hasMany(ContentTransition::class)->latest();
    }

    public function metrics(): HasMany
    {
        return $this->hasMany(ContentMetric::class)->latest('recorded_on');
    }

    public function sermonPack(): BelongsTo
    {
        return $this->belongsTo(SermonPack::class);
    }
}
