<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['comic_tech_assessment_id', 'comic_tech_area_id', 'score'])]
class ComicTechResponse extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'score' => 'integer',
        ];
    }

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(ComicTechAssessment::class, 'comic_tech_assessment_id');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(ComicTechArea::class, 'comic_tech_area_id');
    }
}
