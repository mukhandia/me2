<?php

namespace App\Entrepreneurship\Models;

use App\Entrepreneurship\Enums\AssessmentStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EntrepreneurshipAssessment extends Model
{
    protected $table = 'entrepreneurship_assessments';

    protected $fillable = [
        'application_id',
        'scoring_config_id',
        'assessor_id',
        'status',
        'dimension_ratings',
        'evidence',
        'comments',
        'follow_ups',
        'total_score',
        'recommendation',
        'proposed_support',
        'conditions',
    ];

    protected function casts(): array
    {
        return [
            'status' => AssessmentStatus::class,
            'dimension_ratings' => 'array',
            'evidence' => 'array',
            'comments' => 'array',
            'follow_ups' => 'array',
            'proposed_support' => 'array',
            'total_score' => 'decimal:2',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(EntrepreneurshipApplication::class, 'application_id');
    }

    public function scoringConfig(): BelongsTo
    {
        return $this->belongsTo(EntrepreneurshipScoringConfig::class, 'scoring_config_id');
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessor_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(EntrepreneurshipAssessmentLog::class, 'assessment_id');
    }
}
