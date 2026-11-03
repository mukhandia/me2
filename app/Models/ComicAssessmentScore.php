<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'comic_assessment_id',
    'subject_type',
    'subject_id',
    'slug',
    'name',
    'score',
    'weight',
])]
class ComicAssessmentScore extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subject_id' => 'integer',
            'score' => 'decimal:2',
            'weight' => 'decimal:2',
        ];
    }

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(ComicAssessment::class, 'comic_assessment_id');
    }
}
