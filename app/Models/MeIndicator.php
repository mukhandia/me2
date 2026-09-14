<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'code',
    'name',
    'pillar',
    'unit',
    'baseline_value',
    'target_value',
    'current_value',
    'frequency',
    'status',
    'description',
])]
class MeIndicator extends Model
{
    use Auditable, SoftDeletes;

    protected $attributes = [
        'frequency' => 'quarterly',
        'status' => 'active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'baseline_value' => 'decimal:2',
            'target_value' => 'decimal:2',
            'current_value' => 'decimal:2',
        ];
    }
}
