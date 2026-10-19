<?php

namespace App\Models;

use App\Enums\ComicInterventionStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'church_id',
    'comic_assessment_id',
    'comic_intervention_rule_id',
    'comic_category_id',
    'name',
    'problem',
    'objective',
    'recommended_action',
    'responsible',
    'required_resources',
    'estimated_duration',
    'priority_level',
    'target_outcome',
    'status',
    'progress',
    'review_date',
    'sort_order',
])]
class ComicIntervention extends Model
{
    protected $attributes = [
        'priority_level' => 'Medium',
        'status' => 'not_started',
        'progress' => 0,
        'sort_order' => 0,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ComicInterventionStatus::class,
            'progress' => 'integer',
            'review_date' => 'date',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (ComicIntervention $intervention): void {
            if ($intervention->status instanceof ComicInterventionStatus) {
                $intervention->progress = $intervention->status->progress();
            }
        });
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(ComicAssessment::class, 'comic_assessment_id');
    }

    public function rule(): BelongsTo
    {
        return $this->belongsTo(ComicInterventionRule::class, 'comic_intervention_rule_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ComicCategory::class, 'comic_category_id');
    }
}
