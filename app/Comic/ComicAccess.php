<?php

namespace App\Comic;

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicScope;
use App\Models\ComicAssessment;
use App\Models\ComicAssessmentShare;
use App\Models\ComicPassportShare;
use App\Models\User;

/**
 * Assessment checks on top of the platform role system in App\Comic\Access.
 * Permissions are ComicPermission::ASSESSMENTS_*. The isChurch() branch is
 * only for existing ME2 church accounts that do not yet have an assignment.
 */
class ComicAccess
{
    public function __construct(private ComicScope $scope) {}

    public function configureFramework(User $user): bool
    {
        return $user->can(ComicPermission::ASSESSMENTS_MANAGE);
    }

    public function takeAssessment(User $user): bool
    {
        return $user->can(ComicPermission::ASSESSMENTS_SUBMIT)
            || $user->can(ComicPermission::ASSESSMENTS_MANAGE)
            || $user->isChurch();
    }

    public function viewAnyAssessments(User $user): bool
    {
        return $user->can(ComicPermission::ASSESSMENTS_VIEW)
            || $user->can(ComicPermission::ASSESSMENTS_MANAGE);
    }

    public function ownsAssessment(User $user, ComicAssessment $assessment): bool
    {
        $assessment->loadMissing('church');

        return (int) $assessment->church?->user_id === (int) $user->id;
    }

    public function viewAssessment(User $user, ComicAssessment $assessment): bool
    {
        if ($this->ownsAssessment($user, $assessment)) {
            return true;
        }

        if ($this->withinScope($user, $assessment) && $this->viewAnyAssessments($user)) {
            return true;
        }

        if ($this->withinScope($user, $assessment) && $user->can(ComicPermission::ASSESSMENTS_SUBMIT)) {
            return true;
        }

        return $assessment->shares()
            ->where('user_id', $user->id)
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->exists();
    }

    public function manageAssessment(User $user, ComicAssessment $assessment): bool
    {
        if ($this->ownsAssessment($user, $assessment)) {
            return true;
        }

        if (! $this->withinScope($user, $assessment)) {
            return false;
        }

        return $user->can(ComicPermission::ASSESSMENTS_MANAGE)
            || $user->can(ComicPermission::ASSESSMENTS_SUBMIT);
    }

    /**
     * Sharing grants an existing portal account. Public visitors have no account.
     */
    public function canReceiveShare(User $user): bool
    {
        return $user->allows('portal.access') || $user->isAdmin();
    }

    public function viewShare(User $user, ComicAssessmentShare $share): bool
    {
        if ($share->isExpired()) {
            return false;
        }

        $assessment = $share->assessment;
        if ($assessment === null || ! $assessment->isCompleted()) {
            return false;
        }

        if ((int) $share->user_id === (int) $user->id || $this->ownsAssessment($user, $assessment)) {
            return true;
        }

        return $this->viewAnyAssessments($user) && $this->withinScope($user, $assessment);
    }

    public function viewPassportShare(User $user, ComicPassportShare $share): bool
    {
        if ($share->isExpired()) {
            return false;
        }

        $share->loadMissing('church');

        if ($share->church === null) {
            return false;
        }

        if ((int) $share->user_id === (int) $user->id || (int) $share->church->user_id === (int) $user->id) {
            return true;
        }

        return $this->viewAnyAssessments($user)
            && $this->scope->allowsChurch($user, (int) $share->church_id);
    }

    private function withinScope(User $user, ComicAssessment $assessment): bool
    {
        $churchId = (int) $assessment->church_id;

        return $churchId > 0 && $this->scope->allowsChurch($user, $churchId);
    }
}
