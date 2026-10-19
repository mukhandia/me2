<?php

namespace App\Models\Communication;

use Database\Factories\Communication\CommunicationProjectTemplateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'slug',
    'name',
    'description',
    'campaign_objective',
    'target_audience',
    'key_message',
    'communication_channels',
    'content_plan',
    'responsible_team',
    'timeline_notes',
    'budget_notes',
    'performance_indicators',
])]
class CommunicationProjectTemplate extends Model
{
    /** @use HasFactory<CommunicationProjectTemplateFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'communication_channels' => 'array',
            'performance_indicators' => 'array',
        ];
    }

    public function projects(): HasMany
    {
        return $this->hasMany(CommunicationProject::class, 'template_id');
    }
}
