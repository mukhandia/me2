<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\HealthSupportRecordFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'child_id',
    'recorded_by',
    'recorded_on',
    'category',
    'status',
    'notes',
    'term_label',
])]
class HealthSupportRecord extends Model
{
    /** @use HasFactory<HealthSupportRecordFactory> */
    use Auditable, HasFactory, SoftDeletes;

    public const CATEGORIES = ['checkup', 'treatment', 'nutrition', 'immunization', 'referral', 'other'];

    public const STATUSES = ['open', 'monitoring', 'good', 'needs_attention', 'critical', 'closed'];

    protected $attributes = [
        'status' => 'open',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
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
