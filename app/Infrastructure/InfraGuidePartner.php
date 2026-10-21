<?php

namespace App\Infrastructure;

use App\Mentorship\Models\ExpertProfile;
use App\Models\User;
use App\Partnerships\PartnershipApplication;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'infra_guidance_id',
    'partnership_application_id',
    'expert_profile_id',
    'is_approved',
    'approved_by',
    'approved_at',
])]
class InfraGuidePartner extends Model
{
    protected $table = 'infra_guide_partners';

    protected $attributes = [
        'is_approved' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    public function guidance(): BelongsTo
    {
        return $this->belongsTo(InfraGuidance::class, 'infra_guidance_id');
    }

    public function partnership(): BelongsTo
    {
        return $this->belongsTo(PartnershipApplication::class, 'partnership_application_id');
    }

    public function expert(): BelongsTo
    {
        return $this->belongsTo(ExpertProfile::class, 'expert_profile_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
