<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'comic_category_id',
    'code',
    'prompt',
    'help_text',
    'weight',
    'sort_order',
    'is_active',
])]
class ComicQuestion extends Model
{
    protected $attributes = [
        'weight' => 1,
        'sort_order' => 0,
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ComicCategory::class, 'comic_category_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ComicAssessmentResponse::class);
    }
}
