<?php

namespace App\Entrepreneurship\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EntrepreneurshipEnterpriseDevelopmentPlan extends Model
{
    protected $table = 'entrepreneurship_enterprise_development_plans';

    protected $fillable = [
        'application_id',
        'objectives',
        'activities',
        'support',
        'responsibilities',
        'milestones',
        'review_dates',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'objectives' => 'array',
            'activities' => 'array',
            'support' => 'array',
            'responsibilities' => 'array',
            'milestones' => 'array',
            'review_dates' => 'array',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(EntrepreneurshipApplication::class, 'application_id');
    }

    public function checkins(): HasMany
    {
        return $this->hasMany(EntrepreneurshipEdpCheckin::class, 'edp_id');
    }
}
