<?php

namespace App\Services\Matching;

use App\Enums\ChildStatus;
use App\Enums\SponsorshipStatus;
use App\Enums\UserRole;
use App\Models\Child;
use App\Models\Sponsor;
use App\Models\Sponsorship;
use App\Models\User;
use App\Services\Intake\IntakeWorkflow;
use App\Support\AuditLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SponsorshipMatching
{
    public function __construct(
        private AuditLogger $auditLogger,
        private IntakeWorkflow $intakeWorkflow,
    ) {}

    /**
     * Score and list eligible sponsors for an approved child.
     *
     * @return list<array{sponsor: User, score: int, capacity_remaining: int}>
     */
    public function suggestSponsors(Child $child, int $limit = 10): array
    {
        if (! ChildStatus::from($child->status)->isMatchable()) {
            return [];
        }

        return User::query()
            ->where('role', UserRole::Sponsor)
            ->with('sponsorProfile')
            ->withCount([
                'sponsorships as open_sponsorships_count' => fn ($q) => $q->whereIn('status', SponsorshipStatus::openValues()),
            ])
            ->get()
            ->map(function (User $sponsor) use ($child) {
                $profile = $sponsor->sponsorProfile;
                $max = max(1, (int) ($profile?->max_active_sponsorships ?? 1));
                $open = (int) $sponsor->open_sponsorships_count;
                $remaining = $max - $open;

                if ($remaining < 1) {
                    return null;
                }

                $score = 10;
                if ($profile?->preferred_location && $child->location) {
                    $score += strcasecmp($profile->preferred_location, $child->location) === 0 ? 20 : 0;
                }
                if ($profile?->preferred_programme && $child->programme) {
                    $score += strcasecmp($profile->preferred_programme, $child->programme) === 0 ? 15 : 0;
                }
                if ($profile?->preferred_grade && $child->grade) {
                    $score += strcasecmp($profile->preferred_grade, $child->grade) === 0 ? 10 : 0;
                }

                return [
                    'sponsor' => $sponsor,
                    'score' => $score,
                    'capacity_remaining' => $remaining,
                ];
            })
            ->filter()
            ->sortByDesc('score')
            ->take($limit)
            ->values()
            ->all();
    }

    /**
     * @param  array{message?: string|null, agreement_version?: string|null}  $meta
     */
    public function apply(Child $child, User $sponsorUser, array $meta = [], ?User $actor = null): Sponsorship
    {
        $this->assertChildAvailable($child);
        $this->assertSponsorEligible($sponsorUser);

        return DB::transaction(function () use ($child, $sponsorUser, $meta, $actor) {
            $existingOpen = Sponsorship::query()
                ->where('child_id', $child->id)
                ->whereIn('status', SponsorshipStatus::openValues())
                ->lockForUpdate()
                ->exists();

            if ($existingOpen) {
                throw ValidationException::withMessages([
                    'child' => 'This learner already has an open sponsorship application or active match.',
                ]);
            }

            $sponsorship = Sponsorship::query()->updateOrCreate(
                [
                    'user_id' => $sponsorUser->id,
                    'child_id' => $child->id,
                ],
                [
                    'started_at' => now()->toDateString(),
                    'status' => SponsorshipStatus::Pending->value,
                    'application_message' => $meta['message'] ?? null,
                    'agreement_version' => $meta['agreement_version'] ?? '2026-week3',
                    'agreement_accepted_at' => now(),
                    'activated_at' => null,
                    'ended_at' => null,
                    'admin_notes' => null,
                ],
            );

            $this->auditLogger->record(
                $actor ?? $sponsorUser,
                "Sponsorship application pending for child #{$child->id} by sponsor #{$sponsorUser->id}",
            );

            return $sponsorship->fresh(['child', 'sponsor']);
        });
    }

    public function activate(Sponsorship $sponsorship, ?User $actor = null): Sponsorship
    {
        return DB::transaction(function () use ($sponsorship, $actor) {
            $sponsorship = Sponsorship::query()->whereKey($sponsorship->id)->lockForUpdate()->firstOrFail();
            $child = Child::query()->whereKey($sponsorship->child_id)->lockForUpdate()->firstOrFail();

            $this->assertChildAvailable($child, allowPendingFor: $sponsorship->id);
            $this->assertSponsorEligible($sponsorship->sponsor, ignoreSponsorshipId: $sponsorship->id);

            Sponsorship::query()
                ->where('child_id', $child->id)
                ->where('id', '!=', $sponsorship->id)
                ->whereIn('status', SponsorshipStatus::openValues())
                ->update([
                    'status' => SponsorshipStatus::Cancelled->value,
                    'ended_at' => now(),
                ]);

            $sponsorship->update([
                'status' => SponsorshipStatus::Active->value,
                'started_at' => $sponsorship->started_at ?? now()->toDateString(),
                'activated_at' => now(),
                'ended_at' => null,
                'reviewed_by' => $actor?->id,
            ]);

            $this->intakeWorkflow->markMatched(
                $child,
                $actor,
                "Activated sponsorship #{$sponsorship->id}",
            );

            $this->auditLogger->record(
                $actor,
                "Activated sponsorship #{$sponsorship->id} for child #{$child->id}",
            );

            return $sponsorship->fresh(['child', 'sponsor']);
        });
    }

    public function cancel(Sponsorship $sponsorship, ?User $actor = null, ?string $notes = null): Sponsorship
    {
        return DB::transaction(function () use ($sponsorship, $actor, $notes) {
            $sponsorship->update([
                'status' => SponsorshipStatus::Cancelled->value,
                'ended_at' => now(),
                'admin_notes' => $notes ?? $sponsorship->admin_notes,
                'reviewed_by' => $actor?->id,
            ]);

            $child = $sponsorship->child;
            if ($child && ! $child->openSponsorships()->exists()) {
                $this->intakeWorkflow->returnToApproved(
                    $child,
                    $actor,
                    "Cancelled sponsorship #{$sponsorship->id}",
                );
            }

            $this->auditLogger->record(
                $actor,
                "Cancelled sponsorship #{$sponsorship->id}",
            );

            return $sponsorship->fresh(['child', 'sponsor']);
        });
    }

    public function complete(Sponsorship $sponsorship, ?User $actor = null): Sponsorship
    {
        return DB::transaction(function () use ($sponsorship, $actor) {
            $sponsorship->update([
                'status' => SponsorshipStatus::Completed->value,
                'ended_at' => now(),
                'reviewed_by' => $actor?->id,
            ]);

            $child = $sponsorship->child;
            if ($child && ! $child->openSponsorships()->exists()) {
                $this->intakeWorkflow->returnToApproved(
                    $child,
                    $actor,
                    "Completed sponsorship #{$sponsorship->id}",
                );
            }

            $this->auditLogger->record(
                $actor,
                "Completed sponsorship #{$sponsorship->id}",
            );

            return $sponsorship->fresh(['child', 'sponsor']);
        });
    }

    /**
     * Admin direct match: create/activate in one step.
     */
    public function matchNow(Child $child, User $sponsorUser, ?User $actor = null): Sponsorship
    {
        $application = $this->apply($child, $sponsorUser, [
            'message' => 'Admin-directed match',
            'agreement_version' => 'admin-match',
        ], $actor);

        return $this->activate($application, $actor);
    }

    private function assertChildAvailable(Child $child, ?int $allowPendingFor = null): void
    {
        $status = ChildStatus::from($child->status);

        if (! $status->isMatchable()) {
            throw ValidationException::withMessages([
                'child' => 'Only approved learners can enter the sponsorship matching pool.',
            ]);
        }

        $query = Sponsorship::query()
            ->where('child_id', $child->id)
            ->whereIn('status', SponsorshipStatus::openValues());

        if ($allowPendingFor) {
            $query->where('id', '!=', $allowPendingFor);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'child' => 'This learner already has an open sponsorship.',
            ]);
        }
    }

    private function assertSponsorEligible(User $sponsorUser, ?int $ignoreSponsorshipId = null): void
    {
        if ($sponsorUser->role !== UserRole::Sponsor) {
            throw ValidationException::withMessages([
                'sponsor' => 'Only sponsor accounts can be matched.',
            ]);
        }

        $profile = $sponsorUser->sponsorProfile;
        $max = max(1, (int) ($profile?->max_active_sponsorships ?? 1));

        $openQuery = Sponsorship::query()
            ->where('user_id', $sponsorUser->id)
            ->whereIn('status', SponsorshipStatus::openValues());

        if ($ignoreSponsorshipId) {
            $openQuery->where('id', '!=', $ignoreSponsorshipId);
        }

        if ($openQuery->count() >= $max) {
            throw ValidationException::withMessages([
                'sponsor' => 'This sponsor has reached their active sponsorship capacity.',
            ]);
        }
    }
}
