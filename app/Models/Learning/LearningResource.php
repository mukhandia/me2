<?php

namespace App\Models\Learning;

use App\Enums\Learning\ResourceKind;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'course_id',
    'lesson_id',
    'title',
    'kind',
    'disk',
    'path',
    'external_url',
    'mime_type',
    'position',
])]
class LearningResource extends Model
{
    protected $table = 'learning_resources';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kind' => ResourceKind::class,
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
