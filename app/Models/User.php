<?php

namespace App\Models;

use App\Comic\Access\Concerns\HasComicAccess;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role', 'must_set_password'])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable implements CanResetPasswordContract
{
    /** @use HasFactory<UserFactory> */
    use CanResetPassword, HasApiTokens, HasComicAccess, HasFactory, Notifiable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'must_set_password' => 'boolean',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
            'low_data_mode' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isCaseWorker(): bool
    {
        return $this->role === UserRole::CaseWorker;
    }

    /**
     * Admin or case worker: programme staff who manage intake/education.
     */
    public function isProgrammeStaff(): bool
    {
        return $this->isAdmin() || $this->isCaseWorker();
    }

    public function isSponsor(): bool
    {
        return $this->role === UserRole::Sponsor;
    }

    public function isDonor(): bool
    {
        return $this->role === UserRole::Donor;
    }

    public function isBeneficiary(): bool
    {
        return $this->role === UserRole::Beneficiary;
    }

    public function isYouthParticipant(): bool
    {
        return $this->role === UserRole::YouthParticipant;
    }

    public function isChurch(): bool
    {
        return $this->role === UserRole::Church;
    }

    public function isPartnerOrganization(): bool
    {
        return $this->role === UserRole::PartnerOrganization;
    }

    public function hasRole(UserRole ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function sponsorships(): HasMany
    {
        return $this->hasMany(Sponsorship::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function communications(): HasMany
    {
        return $this->hasMany(Communication::class);
    }

    public function authoredNewsPosts(): HasMany
    {
        return $this->hasMany(NewsPost::class, 'author_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function sponsorProfile(): HasOne
    {
        return $this->hasOne(Sponsor::class);
    }

    public function donorProfile(): HasOne
    {
        return $this->hasOne(Donor::class);
    }

    public function churchProfile(): HasOne
    {
        return $this->hasOne(Church::class);
    }

    public function partnerOrganization(): HasOne
    {
        return $this->hasOne(PartnerOrganization::class);
    }

    public function entrepreneurshipParticipant(): HasOne
    {
        return $this->hasOne(EntrepreneurshipParticipant::class);
    }

    public function beneficiaryChild(): HasOne
    {
        return $this->hasOne(Child::class);
    }

    public function uploadedDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'uploaded_by');
    }

    public function dataSubjectRequests(): HasMany
    {
        return $this->hasMany(DataSubjectRequest::class);
    }

    public function hasConfirmedTwoFactor(): bool
    {
        return $this->two_factor_confirmed_at !== null && filled($this->two_factor_secret);
    }
}
