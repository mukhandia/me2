<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\TermlyEvaluationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'child_id',
    'education_support_id',
    'prepared_by',
    'term_label',
    'academic_score',
    'attendance_percent',
    'welfare_score',
    'health_score',
    'counselling_score',
    'welfare_summary',
    'health_summary',
    'counselling_summary',
    'summary',
    'recommendations',
    'snapshot',
    'evaluated_at',
])]
class TermlyEvaluation extends Model
{
    /** @use HasFactory<TermlyEvaluationFactory> */
    use Auditable, HasFactory, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'academic_score' => 'integer',
            'attendance_percent' => 'integer',
            'welfare_score' => 'integer',
            'health_score' => 'integer',
            'counselling_score' => 'integer',
            'snapshot' => 'array',
            'evaluated_at' => 'datetime',
        ];
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    public function educationSupport(): BelongsTo
    {
        return $this->belongsTo(EducationSupport::class);
    }

    public function preparer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prepared_by');
    }
}
