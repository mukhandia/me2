<?php

namespace App\Models;

use App\Enums\ChildStatus;
use App\Enums\SponsorshipStatus;
use App\Models\Concerns\Auditable;
use Database\Factories\ChildFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id',
    'first_name',
    'last_name',
    'date_of_birth',
    'programme',
    'school',
    'grade',
    'attendance_percent',
    'health_percent',
    'mentorship_percent',
    'photo_path',
    'bio',
    'public_story',
    'guardian_name',
    'location',
    'community_name',
    'scout_notes',
    'needs_assessment',
    'profile_notes',
    'intake_notes',
    'rejection_reason',
    'status',
    'public_slug',
    'is_featured',
    'photo_consent',
    'scouted_at',
    'assessed_at',
    'profiled_at',
    'reviewed_at',
    'approved_at',
    'matched_at',
    'intake_owner_id',
])]
class Child extends Model
{
    /** @use HasFactory<ChildFactory> */
    use Auditable, HasFactory, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'is_featured' => 'boolean',
            'photo_consent' => 'boolean',
            'scouted_at' => 'datetime',
            'assessed_at' => 'datetime',
            'profiled_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
            'matched_at' => 'datetime',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getDisplayPhotoAttribute(): string
    {
        if ($this->photo_consent && filled($this->photo_path)) {
            return asset($this->photo_path);
        }

        return asset('images/sponsorship.jpg');
    }

    public function getSponsorFriendlyStoryAttribute(): string
    {
        return (string) ($this->public_story ?: $this->bio ?: 'A learner in the ME2 Education Pillar awaiting sponsorship support.');
    }

    public function statusEnum(): ChildStatus
    {
        return ChildStatus::from($this->status);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function intakeOwner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'intake_owner_id');
    }

    public function statusTransitions(): HasMany
    {
        return $this->hasMany(ChildStatusTransition::class)->orderBy('created_at')->orderBy('id');
    }

    public function sponsorship(): HasOne
    {
        return $this->hasOne(Sponsorship::class)->latestOfMany();
    }

    public function sponsorships(): HasMany
    {
        return $this->hasMany(Sponsorship::class);
    }

    public function openSponsorships(): HasMany
    {
        return $this->sponsorships()->whereIn('status', SponsorshipStatus::openValues());
    }

    public function activeSponsorship(): HasOne
    {
        return $this->hasOne(Sponsorship::class)->where('status', SponsorshipStatus::Active->value);
    }

    public function academicScores(): HasMany
    {
        return $this->hasMany(AcademicScore::class)->orderBy('term_label');
    }

    public function communications(): HasMany
    {
        return $this->hasMany(Communication::class);
    }

    public function safeguardingRecords(): HasMany
    {
        return $this->hasMany(SafeguardingRecord::class);
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function educationSupports(): HasMany
    {
        return $this->hasMany(EducationSupport::class)->latest('id');
    }

    public function schoolEnrollments(): HasMany
    {
        return $this->hasMany(SchoolEnrollment::class)->latest('id');
    }

    public function schoolFeeSupports(): HasMany
    {
        return $this->hasMany(SchoolFeeSupport::class)->latest('id');
    }

    public function welfareSupportRecords(): HasMany
    {
        return $this->hasMany(WelfareSupportRecord::class)->latest('recorded_on');
    }

    public function healthSupportRecords(): HasMany
    {
        return $this->hasMany(HealthSupportRecord::class)->latest('recorded_on');
    }

    public function counsellingRecords(): HasMany
    {
        return $this->hasMany(CounsellingRecord::class)->latest('session_date');
    }

    public function academicMonitoringEntries(): HasMany
    {
        return $this->hasMany(AcademicMonitoringEntry::class)->latest('id');
    }

    public function termlyEvaluations(): HasMany
    {
        return $this->hasMany(TermlyEvaluation::class)->latest('evaluated_at');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ChildPhoto::class)->latest('taken_on')->latest('id');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ChildUpdate::class)->latest('published_at');
    }

    #[Scope]
    protected function matchable(Builder $query): void
    {
        $query->whereIn('status', ChildStatus::matchableValues())
            ->whereDoesntHave('sponsorships', fn (Builder $q) => $q->whereIn('status', SponsorshipStatus::openValues()));
    }

    #[Scope]
    protected function sponsorVisible(Builder $query): void
    {
        $query->whereIn('status', ChildStatus::sponsorVisibleValues())
            ->whereNotNull('public_slug');
    }

    #[Scope]
    protected function featuredOpportunities(Builder $query): void
    {
        $query->matchable()
            ->where('is_featured', true)
            ->whereNotNull('public_slug')
            ->orderByDesc('approved_at');
    }

    #[Scope]
    protected function inIntake(Builder $query): void
    {
        $query->whereIn('status', [
            ChildStatus::Scouted->value,
            ChildStatus::NeedsAssessment->value,
            ChildStatus::Profiled->value,
            ChildStatus::InReview->value,
            ChildStatus::Rejected->value,
            ChildStatus::UnderReview->value,
        ]);
    }
}
