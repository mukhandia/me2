<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\SchoolEnrollmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'child_id',
    'recorded_by',
    'school_name',
    'grade_level',
    'status',
    'enrollment_date',
    'ended_at',
    'placement_notes',
    'term_label',
])]
class SchoolEnrollment extends Model
{
    /** @use HasFactory<SchoolEnrollmentFactory> */
    use Auditable, HasFactory, SoftDeletes;

    public const STATUSES = ['enrolled', 'transferred', 'graduated', 'withdrawn', 'pending'];

    protected $attributes = [
        'status' => 'enrolled',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'enrollment_date' => 'date',
            'ended_at' => 'date',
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
}
