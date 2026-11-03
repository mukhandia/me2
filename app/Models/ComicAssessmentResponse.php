<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['comic_assessment_id', 'comic_question_id', 'score', 'notes'])]
class ComicAssessmentResponse extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
        ];
    }

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(ComicAssessment::class, 'comic_assessment_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(ComicQuestion::class, 'comic_question_id');
    }
}
