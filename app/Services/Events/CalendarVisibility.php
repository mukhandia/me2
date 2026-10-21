<?php

namespace App\Services\Events;

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicScope;
use App\Enums\Events\CalendarLayer;
use App\Enums\Events\ProgrammeEventStatus;
use App\Enums\Events\ProgrammeEventType;
use App\Mentorship\Models\MentorshipSession;
use App\Models\ProgrammeEvent;
use App\Models\User;

class CalendarVisibility
{
    public function __construct(private readonly ComicScope $scope) {}

    public function canSeeProgrammeEvent(?User $user, ProgrammeEvent $event): bool
    {
        if ($event->status !== ProgrammeEventStatus::Published) {
            return false;
        }

        if ($event->type === ProgrammeEventType::MentorshipSession) {
            return false;
        }

        if ($event->layer === CalendarLayer::Church && ! $event->is_public) {
            if ($user === null) {
                return false;
            }

            if ($this->scope->seesAll($user)) {
                return true;
            }

            return in_array((int) $event->church_id, $this->scope->churchIds($user), true);
        }

        return true;
    }

    public function canSeeSession(?User $user, MentorshipSession $session): bool
    {
        if ($user === null) {
            return false;
        }

        $session->loadMissing('supportRequest.assignee');
        $request = $session->supportRequest;

        if ($request === null) {
            return false;
        }

        if ((int) $request->user_id === (int) $user->id) {
            return true;
        }

        return (int) ($request->assignee?->user_id ?? 0) === (int) $user->id;
    }

    public function canManageChurchEvents(User $user): bool
    {
        if ($this->scope->churchIds($user) === []) {
            return false;
        }

        return $user->can(ComicPermission::CHURCH_PROFILE_MANAGE)
            || $user->can(ComicPermission::CONTENT_MANAGE)
            || $user->can(ComicPermission::CONTENT_DRAFT);
    }

    /**
     * @return list<int>
     */
    public function churchIds(User $user): array
    {
        return $this->scope->churchIds($user);
    }

    /**
     * @return list<int>
     */
    public function regionIds(User $user): array
    {
        return $this->scope->regionIds($user);
    }

    public function seesAll(User $user): bool
    {
        return $this->scope->seesAll($user);
    }
}
