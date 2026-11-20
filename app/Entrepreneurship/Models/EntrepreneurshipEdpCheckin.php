<?php

namespace App\Entrepreneurship\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EntrepreneurshipEdpCheckin extends Model
{
    protected $table = 'entrepreneurship_edp_checkins';

    protected $fillable = [
        'edp_id',
        'checked_at',
        'progress_notes',
        'changes',
        'intervention_notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'checked_at' => 'datetime',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(EntrepreneurshipEnterpriseDevelopmentPlan::class, 'edp_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
