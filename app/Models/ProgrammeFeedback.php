<?php

namespace App\Models;

use App\Enums\Feedback\FeedbackRole;
use App\Enums\Feedback\FeedbackSubject;
use App\Mentorship\Models\SupportRequest;
use App\Models\Learning\Course;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'subject_type',
    'subject_key',
    'course_id',
    'comic_intervention_id',
    'support_request_id',
    'user_id',
    'role',
    'church_id',
    'rating',
    'effectiveness',
    'improvement_areas',
    'comments',
])]
class ProgrammeFeedback extends Model
{
    protected $table = 'programme_feedback';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subject_type' => FeedbackSubject::class,
            'role' => FeedbackRole::class,
            'rating' => 'integer',
            'effectiveness' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function intervention(): BelongsTo
    {
        return $this->belongsTo(ComicIntervention::class, 'comic_intervention_id');
    }

    public function supportRequest(): BelongsTo
    {
        return $this->belongsTo(SupportRequest::class);
    }

    public function scopeForSubject(Builder $query, FeedbackSubject $subject): Builder
    {
        return $query->where('subject_type', $subject);
    }

    public function scopeNeedsImprovement(Builder $query): Builder
    {
        return $query->where(function (Builder $inner) {
            $inner->where('effectiveness', '<=', 3)
                ->orWhereNotNull('improvement_areas');
        })->where(function (Builder $inner) {
            $inner->whereNotNull('improvement_areas')->where('improvement_areas', '!=', '');
        });
    }
}
