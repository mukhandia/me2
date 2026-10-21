<?php

namespace App\Models\Learning;

use App\Enums\Learning\CourseStatus;
use App\Enums\Learning\DeliveryMode;
use App\Geography\Models\Hub;
use App\Models\Church;
use App\Models\User;
use Database\Factories\Learning\CourseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Catalogue course. Suggested training for an assessment category is
 * Course::forAssessmentCategory($key), or the public catalogue at
 * /learning?assessment={key}. Categories and tags both carry
 * assessment_category_key, and course categories also store comic_category_id.
 * church_id and hub_id are nullable foreign keys to churches and hubs.
 */
#[Fillable([
    'category_id',
    'title',
    'slug',
    'summary',
    'description',
    'programme_label',
    'status',
    'delivery_mode',
    'duration_hours',
    'lessons_required_percent',
    'require_quiz_pass',
    'quiz_pass_score',
    'require_assignments',
    'require_attendance',
    'attendance_required_percent',
    'church_id',
    'hub_id',
    'framework_level',
    'is_paid',
    'price_amount',
    'price_currency',
    'published_at',
    'archived_at',
    'created_by',
])]
class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory;

    protected $table = 'learning_courses';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => CourseStatus::class,
            'delivery_mode' => DeliveryMode::class,
            'require_quiz_pass' => 'boolean',
            'require_assignments' => 'boolean',
            'require_attendance' => 'boolean',
            'is_paid' => 'boolean',
            'published_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(CourseTag::class, 'learning_course_tag', 'course_id', 'tag_id');
    }

    public function trainers(): BelongsToMany
    {
        return $this->belongsToMany(Trainer::class, 'learning_course_trainer', 'course_id', 'trainer_id')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('position')->orderBy('id');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(LearningResource::class)->orderBy('position')->orderBy('id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function attendanceSessions(): HasMany
    {
        return $this->hasMany(AttendanceSession::class)->orderBy('held_on')->orderBy('id');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function hub(): BelongsTo
    {
        return $this->belongsTo(Hub::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', CourseStatus::Published);
    }

    public function scopeForFrameworkLevel(Builder $query, string $level): Builder
    {
        return $query->where('framework_level', $level);
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('status', CourseStatus::Archived);
    }

    /**
     * Courses whose category or tags map to an assessment category key.
     * Does not filter by publication status.
     */
    public function scopeForAssessmentCategory(Builder $query, string $assessmentCategoryKey): Builder
    {
        return $query->where(function (Builder $inner) use ($assessmentCategoryKey) {
            $inner->whereHas('category', fn (Builder $category) => $category->where('assessment_category_key', $assessmentCategoryKey))
                ->orWhereHas('tags', fn (Builder $tag) => $tag->where('assessment_category_key', $assessmentCategoryKey));
        });
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'course';
        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    public function archive(): void
    {
        $this->status = CourseStatus::Archived;
        $this->archived_at = now();
        $this->save();
    }

    public function restoreToPublished(): void
    {
        $this->status = CourseStatus::Published;
        $this->archived_at = null;
        $this->published_at ??= now();
        $this->save();
    }
}
