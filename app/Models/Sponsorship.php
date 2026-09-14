<?php

namespace App\Models;

use App\Enums\SponsorshipStatus;
use App\Models\Concerns\Auditable;
use Database\Factories\SponsorshipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'child_id',
    'started_at',
    'status',
    'application_message',
    'agreement_version',
    'agreement_accepted_at',
    'activated_at',
    'ended_at',
    'reviewed_by',
    'admin_notes',
])]
class Sponsorship extends Model
{
    /** @use HasFactory<SponsorshipFactory> */
    use Auditable, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'started_at' => 'date',
            'agreement_accepted_at' => 'datetime',
            'activated_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function statusEnum(): SponsorshipStatus
    {
        return SponsorshipStatus::from($this->status);
    }

    public function sponsor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    #[Scope]
    protected function open(Builder $query): void
    {
        $query->whereIn('status', SponsorshipStatus::openValues());
    }

    #[Scope]
    protected function pending(Builder $query): void
    {
        $query->where('status', SponsorshipStatus::Pending->value);
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('status', SponsorshipStatus::Active->value);
    }
}
