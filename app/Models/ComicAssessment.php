<?php

namespace App\Models;

use App\Enums\ComicAssessmentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'church_id',
    'user_id',
    'status',
    'overall_score',
    'report',
    'started_at',
    'completed_at',
])]
class ComicAssessment extends Model
{
    protected $attributes = [
        'status' => 'draft',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ComicAssessmentStatus::class,
            'overall_score' => 'decimal:2',
            'report' => 'array',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function conductor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ComicAssessmentResponse::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(ComicAssessmentScore::class);
    }

    public function shares(): HasMany
    {
        return $this->hasMany(ComicAssessmentShare::class);
    }

    public function isDraft(): bool
    {
        return $this->status === ComicAssessmentStatus::Draft;
    }

    public function isCompleted(): bool
    {
        return $this->status === ComicAssessmentStatus::Completed;
    }
}
