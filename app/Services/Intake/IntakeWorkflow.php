<?php

namespace App\Services\Intake;

use App\Enums\ChildStatus;
use App\Models\Child;
use App\Models\ChildStatusTransition;
use App\Models\User;
use App\Support\AuditLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class IntakeWorkflow
{
    public function __construct(private AuditLogger $auditLogger) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function scout(array $attributes, ?User $actor = null): Child
    {
        return DB::transaction(function () use ($attributes, $actor) {
            $child = Child::query()->create([
                ...$attributes,
                'status' => ChildStatus::Scouted->value,
                'scouted_at' => now(),
                'programme' => $attributes['programme'] ?? 'Education',
                'photo_path' => $attributes['photo_path'] ?? 'images/sponsorship.jpg',
                'intake_owner_id' => $actor?->id,
            ]);

            $this->recordTransition(
                $child,
                from: null,
                to: ChildStatus::Scouted,
                actor: $actor,
                notes: $attributes['scout_notes'] ?? null,
            );

            $this->auditLogger->record(
                $actor,
                "Intake scouted child #{$child->id} ({$child->full_name})",
            );

            return $child;
        });
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    public function transition(Child $child, ChildStatus $next, ?User $actor = null, array $extra = []): Child
    {
        $current = ChildStatus::from($child->status)->normalize();
        $next = $next->normalize();

        if ($current === $next) {
            return $child;
        }

        if (! $current->canTransitionTo($next)) {
            throw ValidationException::withMessages([
                'status' => "Cannot transition from {$current->label()} to {$next->label()}.",
            ]);
        }

        $this->assertStageRequirements($child, $next, $extra);

        return DB::transaction(function () use ($child, $current, $next, $actor, $extra) {
            $payload = [
                'status' => $next->value,
                ...$extra,
            ];

            $payload = match ($next) {
                ChildStatus::NeedsAssessment => [
                    ...$payload,
                    'assessed_at' => $extra['assessed_at'] ?? now(),
                ],
                ChildStatus::Profiled => [
                    ...$payload,
                    'profiled_at' => $extra['profiled_at'] ?? now(),
                ],
                ChildStatus::InReview => [
                    ...$payload,
                    'reviewed_at' => $extra['reviewed_at'] ?? now(),
                ],
                ChildStatus::Approved => [
                    ...$payload,
                    'approved_at' => $extra['approved_at'] ?? now(),
                    'rejection_reason' => null,
                    'matched_at' => null,
                    'public_slug' => $child->public_slug ?: $this->uniqueSlug($child),
                    'is_featured' => (bool) ($extra['is_featured'] ?? $child->is_featured),
                ],
                ChildStatus::Rejected => [
                    ...$payload,
                    'is_featured' => false,
                ],
                ChildStatus::Matched => [
                    ...$payload,
                    'matched_at' => $extra['matched_at'] ?? now(),
                ],
                ChildStatus::Scouted => [
                    ...$payload,
                    'scouted_at' => $extra['scouted_at'] ?? ($child->scouted_at ?? now()),
                ],
                default => $payload,
            };

            $child->update($payload);

            $notes = $extra['intake_notes']
                ?? $extra['profile_notes']
                ?? $extra['needs_assessment']
                ?? $extra['notes']
                ?? null;

            $this->recordTransition(
                $child,
                from: $current,
                to: $next,
                actor: $actor,
                notes: is_string($notes) ? $notes : null,
                rejectionReason: $next === ChildStatus::Rejected
                    ? (string) ($extra['rejection_reason'] ?? $child->rejection_reason)
                    : null,
            );

            $this->auditLogger->record(
                $actor,
                "Intake status {$current->value} → {$next->value} for child #{$child->id}",
            );

            return $child->fresh();
        });
    }

    public function approve(Child $child, ?User $actor = null, bool $featured = false): Child
    {
        return $this->transition($child, ChildStatus::Approved, $actor, [
            'is_featured' => $featured || $child->is_featured,
        ]);
    }

    public function reject(Child $child, string $reason, ?User $actor = null): Child
    {
        return $this->transition($child, ChildStatus::Rejected, $actor, [
            'rejection_reason' => $reason,
        ]);
    }

    public function markMatched(Child $child, ?User $actor = null, ?string $notes = null): Child
    {
        return $this->transition($child, ChildStatus::Matched, $actor, array_filter([
            'notes' => $notes,
        ], fn ($value) => $value !== null && $value !== ''));
    }

    public function returnToApproved(Child $child, ?User $actor = null, ?string $notes = null): Child
    {
        if (ChildStatus::from($child->status)->normalize() !== ChildStatus::Matched) {
            return $child;
        }

        return $this->transition($child, ChildStatus::Approved, $actor, array_filter([
            'notes' => $notes,
        ], fn ($value) => $value !== null && $value !== ''));
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function assertStageRequirements(Child $child, ChildStatus $next, array $extra): void
    {
        $errors = [];

        $needsAssessment = trim((string) ($extra['needs_assessment'] ?? $child->needs_assessment ?? ''));
        $profileNotes = trim((string) ($extra['profile_notes'] ?? $child->profile_notes ?? ''));
        $rejectionReason = trim((string) ($extra['rejection_reason'] ?? ''));

        if ($next === ChildStatus::NeedsAssessment && $needsAssessment === '') {
            $errors['needs_assessment'] = 'Needs assessment is required before leaving scouting.';
        }

        if ($next === ChildStatus::Profiled) {
            if ($needsAssessment === '') {
                $errors['needs_assessment'] = 'Needs assessment must be completed before profiling.';
            }
            if ($profileNotes === '') {
                $errors['profile_notes'] = 'Profile notes are required before marking a child as profiled.';
            }
        }

        if ($next === ChildStatus::InReview && $profileNotes === '') {
            $errors['profile_notes'] = 'Profiling must be complete before sending to review.';
        }

        if ($next === ChildStatus::Rejected && $rejectionReason === '') {
            $errors['rejection_reason'] = 'A rejection reason is required when rejecting a child.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function recordTransition(
        Child $child,
        ?ChildStatus $from,
        ChildStatus $to,
        ?User $actor,
        ?string $notes = null,
        ?string $rejectionReason = null,
    ): void {
        ChildStatusTransition::query()->create([
            'child_id' => $child->id,
            'from_status' => $from?->value,
            'to_status' => $to->value,
            'actor_user_id' => $actor?->id,
            'notes' => $notes,
            'rejection_reason' => $rejectionReason,
        ]);
    }

    private function uniqueSlug(Child $child): string
    {
        $base = Str::slug($child->first_name.'-'.$child->last_name) ?: 'learner';
        $slug = $base;
        $i = 2;

        while (Child::query()->where('public_slug', $slug)->where('id', '!=', $child->id)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }
}
