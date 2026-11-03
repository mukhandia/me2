<?php

namespace App\Models\Communication;

use App\Communication\ProjectStatus;
use App\Models\Church;
use App\Models\Communication\Concerns\ScopesCommunication;
use App\Models\User;
use App\Policies\Communication\CommunicationProjectPolicy;
use Database\Factories\Communication\CommunicationProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'church_id',
    'hub_id',
    'template_id',
    'created_by',
    'name',
    'status',
    'campaign_objective',
    'target_audience',
    'key_message',
    'communication_channels',
    'content_plan',
    'responsible_team',
    'timeline_start',
    'timeline_end',
    'timeline_notes',
    'budget_amount',
    'budget_currency',
    'budget_notes',
    'performance_indicators',
    'results',
])]
#[UsePolicy(CommunicationProjectPolicy::class)]
class CommunicationProject extends Model
{
    /** @use HasFactory<CommunicationProjectFactory> */
    use HasFactory, ScopesCommunication;

    protected $attributes = [
        'status' => 'planning',
        'budget_currency' => 'KES',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ProjectStatus::class,
            'communication_channels' => 'array',
            'performance_indicators' => 'array',
            'timeline_start' => 'date',
            'timeline_end' => 'date',
            'budget_amount' => 'decimal:2',
        ];
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(CommunicationProjectTemplate::class, 'template_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function contentItems(): HasMany
    {
        return $this->hasMany(ContentItem::class);
    }
}
