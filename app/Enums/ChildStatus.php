<?php

namespace App\Enums;

enum ChildStatus: string
{
    case Scouted = 'scouted';
    case NeedsAssessment = 'needs_assessment';
    case Profiled = 'profiled';
    case InReview = 'in_review';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Matched = 'matched';

    /** @deprecated Legacy alias kept for older records / admin forms */
    case AwaitingMatch = 'awaiting_match';

    /** @deprecated Legacy alias kept for older records / admin forms */
    case UnderReview = 'under_review';

    public function label(): string
    {
        return match ($this) {
            self::Scouted => 'Scouted',
            self::NeedsAssessment => 'Needs assessment',
            self::Profiled => 'Profiled',
            self::InReview, self::UnderReview => 'In review',
            self::Approved, self::AwaitingMatch => 'Approved / awaiting match',
            self::Rejected => 'Rejected',
            self::Matched => 'Matched',
        };
    }

    public function isIntakeStage(): bool
    {
        return in_array($this, [
            self::Scouted,
            self::NeedsAssessment,
            self::Profiled,
            self::InReview,
            self::UnderReview,
            self::Rejected,
        ], true);
    }

    public function isMatchable(): bool
    {
        return in_array($this, [self::Approved, self::AwaitingMatch], true);
    }

    public function isSponsorVisible(): bool
    {
        return in_array($this, [
            self::Approved,
            self::AwaitingMatch,
            self::Matched,
        ], true);
    }

    /**
     * @return list<string>
     */
    public static function intakeValues(): array
    {
        return [
            self::Scouted->value,
            self::NeedsAssessment->value,
            self::Profiled->value,
            self::InReview->value,
            self::Approved->value,
            self::Rejected->value,
        ];
    }

    /**
     * @return list<string>
     */
    public static function matchableValues(): array
    {
        return [self::Approved->value, self::AwaitingMatch->value];
    }

    /**
     * @return list<string>
     */
    public static function sponsorVisibleValues(): array
    {
        return [
            self::Approved->value,
            self::AwaitingMatch->value,
            self::Matched->value,
        ];
    }

    /**
     * @return list<string>
     */
    public static function allValues(): array
    {
        return array_map(fn (self $status) => $status->value, self::cases());
    }

    /**
     * Allowed forward transitions for intake workflow.
     *
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Scouted => [self::NeedsAssessment, self::Rejected],
            self::NeedsAssessment => [self::Profiled, self::Rejected],
            self::Profiled => [self::InReview, self::Rejected],
            self::InReview, self::UnderReview => [self::Approved, self::Rejected, self::Profiled],
            self::Approved, self::AwaitingMatch => [self::Matched, self::InReview, self::Rejected],
            self::Matched => [self::Approved],
            self::Rejected => [self::Scouted, self::InReview],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    public function normalize(): self
    {
        return match ($this) {
            self::AwaitingMatch => self::Approved,
            self::UnderReview => self::InReview,
            default => $this,
        };
    }
}
