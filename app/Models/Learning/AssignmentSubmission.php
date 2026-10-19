<?php

namespace App\Models\Learning;

use App\Enums\Learning\SubmissionStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'enrollment_id',
    'assignment_id',
    'body',
    'score',
    'status',
    'submitted_at',
    'graded_at',
    'graded_by',
])]
class AssignmentSubmission extends Model
{
    protected $table = 'learning_assignment_submissions';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => SubmissionStatus::class,
            'submitted_at' => 'datetime',
            'graded_at' => 'datetime',
        ];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function grader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'graded_by');
    }

    public function passed(): bool
    {
        if ($this->status !== SubmissionStatus::Graded || $this->score === null) {
            return false;
        }

        return $this->score >= $this->assignment->passingScore();
    }
}
