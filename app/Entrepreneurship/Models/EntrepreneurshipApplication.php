<?php

namespace App\Entrepreneurship\Models;

use App\Entrepreneurship\Enums\ApplicationStage;
use App\Entrepreneurship\Enums\ApplicationStatus;
use App\Entrepreneurship\Enums\CompletenessStatus;
use App\Entrepreneurship\Enums\DecisionAction;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EntrepreneurshipApplication extends Model
{
    protected $table = 'entrepreneurship_applications';

    protected $fillable = [
        'reference',
        'user_id',
        'status',
        'stage',
        'full_name',
        'telephone',
        'email',
        'age_range',
        'country',
        'county_region',
        'town_community',
        'skills_experience',
        'motivation_readiness',
        'enterprise_name',
        'problem_need',
        'proposed_solution',
        'target_customers',
        'market_evidence',
        'current_stage',
        'business_model',
        'competitors',
        'operational_prospects',
        'skills_needed',
        'equipment_needed',
        'estimated_startup_costs',
        'estimated_operating_costs',
        'support_types',
        'amount_requested',
        'support_justification',
        'known_risks',
        'legal_requirements',
        'implementation_barriers',
        'privacy_accepted_at',
        'declaration_accepted_at',
        'completeness_status',
        'assigned_assessor_id',
        'decision',
        'decision_rationale',
        'internal_decision_notes',
        'decided_by',
        'decided_at',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
            'stage' => ApplicationStage::class,
            'completeness_status' => CompletenessStatus::class,
            'decision' => DecisionAction::class,
            'support_types' => 'array',
            'amount_requested' => 'decimal:2',
            'privacy_accepted_at' => 'datetime',
            'declaration_accepted_at' => 'datetime',
            'decided_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedAssessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_assessor_id');
    }

    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(EntrepreneurshipApplicationAttachment::class, 'application_id');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(EntrepreneurshipAssessment::class, 'application_id');
    }

    public function workflowEvents(): HasMany
    {
        return $this->hasMany(EntrepreneurshipWorkflowEvent::class, 'application_id');
    }

    public function developmentPlan(): HasOne
    {
        return $this->hasOne(EntrepreneurshipEnterpriseDevelopmentPlan::class, 'application_id');
    }

    public function supportRecords(): HasMany
    {
        return $this->hasMany(EntrepreneurshipSupportRecord::class, 'application_id');
    }
}
