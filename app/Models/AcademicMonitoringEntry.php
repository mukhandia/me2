<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\AcademicMonitoringEntryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'child_id',
    'recorded_by',
    'term_label',
    'subject',
    'attendance_percent',
    'score',
    'monitoring_percent',
    'notes',
    'recorded_on',
])]
class AcademicMonitoringEntry extends Model
{
    /** @use HasFactory<AcademicMonitoringEntryFactory> */
    use Auditable, HasFactory, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'attendance_percent' => 'integer',
            'score' => 'integer',
            'monitoring_percent' => 'integer',
            'recorded_on' => 'date',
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
