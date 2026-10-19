<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'slug', 'assessment_category_key'])]
class CourseTag extends Model
{
    protected $table = 'learning_course_tags';

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'learning_course_tag', 'tag_id', 'course_id');
    }
}
