<?php

namespace App\Entrepreneurship\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EntrepreneurshipSupportRecord extends Model
{
    protected $table = 'entrepreneurship_support_records';

    protected $fillable = [
        'application_id',
        'support_types',
        'amount',
        'currency',
        'disbursement',
        'conditions',
        'milestones',
        'repayment_status',
        'agreement_path',
        'agreement_accepted_at',
        'status',
        'change_log',
    ];

    protected function casts(): array
    {
        return [
            'support_types' => 'array',
            'amount' => 'decimal:2',
            'disbursement' => 'array',
            'milestones' => 'array',
            'change_log' => 'array',
            'agreement_accepted_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(EntrepreneurshipApplication::class, 'application_id');
    }
}
