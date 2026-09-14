<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\EducationSupportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'child_id',
    'recorded_by',
    'school_name',
    'grade_level',
    'enrollment_status',
    'enrollment_date',
    'placement_notes',
    'school_fees_amount',
    'school_fees_status',
    'welfare_status',
    'health_status',
    'counselling_status',
    'academic_monitoring_percent',
    'support_notes',
    'term_label',
])]
class EducationSupport extends Model
{
    /** @use HasFactory<EducationSupportFactory> */
    use Auditable, HasFactory, SoftDeletes;

    public const ENROLLMENT_STATUSES = ['enrolled', 'transferred', 'graduated', 'withdrawn', 'pending'];

    public const FEE_STATUSES = ['pending', 'partial', 'paid', 'overdue', 'waived'];

    public const SUPPORT_STATUSES = ['stable', 'good', 'on_track', 'monitoring', 'needs_attention', 'critical', 'pending'];

    protected $attributes = [
        'enrollment_status' => 'enrolled',
        'school_fees_status' => 'pending',
        'academic_monitoring_percent' => 0,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'enrollment_date' => 'date',
            'school_fees_amount' => 'decimal:2',
            'academic_monitoring_percent' => 'integer',
        ];
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function termlyEvaluations(): HasMany
    {
        return $this->hasMany(TermlyEvaluation::class);
    }
}
