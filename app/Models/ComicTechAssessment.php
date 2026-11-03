<?php

namespace App\Models;

use App\Enums\ComicTechAssessmentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['church_id', 'user_id', 'status', 'overall_score', 'recommendations', 'completed_at'])]
class ComicTechAssessment extends Model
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
            'status' => ComicTechAssessmentStatus::class,
            'overall_score' => 'decimal:2',
            'recommendations' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ComicTechResponse::class);
    }
}
