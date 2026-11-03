<?php

namespace App\Models\Learning;

use App\Models\ComicCategory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'assessment_category_key', 'comic_category_id', 'description'])]
class CourseCategory extends Model
{
    protected $table = 'learning_course_categories';

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'category_id');
    }

    public function comicCategory(): BelongsTo
    {
        return $this->belongsTo(ComicCategory::class, 'comic_category_id');
    }
}
