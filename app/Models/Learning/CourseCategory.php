<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'assessment_category_key', 'description'])]
class CourseCategory extends Model
{
    protected $table = 'learning_course_categories';

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'category_id');
    }
}
