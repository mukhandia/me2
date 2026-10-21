<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['code', 'comic_tech_area_id', 'min_score', 'max_score', 'title', 'body', 'sort_order', 'is_active'])]
class ComicTechRule extends Model
{
    protected $attributes = [
        'sort_order' => 0,
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'min_score' => 'decimal:2',
            'max_score' => 'decimal:2',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(ComicTechArea::class, 'comic_tech_area_id');
    }

    public function matches(ComicTechResponse $response): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->comic_tech_area_id !== null && (int) $this->comic_tech_area_id !== (int) $response->comic_tech_area_id) {
            return false;
        }

        $score = (float) $response->score;

        if ($this->min_score !== null && $score < (float) $this->min_score) {
            return false;
        }

        if ($this->max_score !== null && $score > (float) $this->max_score) {
            return false;
        }

        return true;
    }
}
