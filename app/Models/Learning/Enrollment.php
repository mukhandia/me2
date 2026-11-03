<?php

namespace App\Models\Learning;

use App\Enums\Learning\AttendanceStatus;
use App\Enums\Learning\EnrollmentStatus;
use App\Models\Church;
use App\Models\User;
use App\Support\Learning\LearningAccess;
use Database\Factories\Learning\EnrollmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * A participant's registration on a course.
 * progress_percent is the combined completion of the gates that apply.
 * status, completed_at, and certificate are the queryable completion facts.
 */
#[Fillable([
    'course_id',
    'user_id',
    'church_id',
    'status',
    'progress_percent',
    'registered_at',
    'started_at',
    'completed_at',
    'withdrawn_at',
])]
class Enrollment extends Model
{
    /** @use HasFactory<EnrollmentFactory> */
    use HasFactory;

    protected $table = 'learning_enrollments';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => EnrollmentStatus::class,
            'registered_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'withdrawn_at' => 'datetime',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', EnrollmentStatus::Completed);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', '!=', EnrollmentStatus::Withdrawn);
    }

    public function scopeForUser(Builder $query, User|int $user): Builder
    {
        return $query->where('user_id', $user instanceof User ? $user->id : $user);
    }

    public function isAccessibleBy(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        return $this->user_id === $user->id || LearningAccess::canManage($user);
    }

    /**
     * @return array{sessions: int, present: int, excused: int, absent: int, percent: int|null}
     */
    public function attendanceSummary(): array
    {
        $records = $this->relationLoaded('attendanceRecords')
            ? $this->attendanceRecords
            : $this->attendanceRecords()->get();

        $present = $records->filter(fn (AttendanceRecord $record) => $record->status === AttendanceStatus::Present)->count();
        $excused = $records->filter(fn (AttendanceRecord $record) => $record->status === AttendanceStatus::Excused)->count();
        $absent = $records->filter(fn (AttendanceRecord $record) => $record->status === AttendanceStatus::Absent)->count();
        $total = $records->count();

        return [
            'sessions' => $total,
            'present' => $present,
            'excused' => $excused,
            'absent' => $absent,
            'percent' => $total === 0 ? null : (int) round(($present + $excused) / $total * 100),
        ];
    }
}
