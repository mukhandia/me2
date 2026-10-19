<?php

namespace App\Comic;

use App\Models\ComicAssessment;
use App\Models\ComicAssessmentShare;
use App\Models\User;

/**
 * Access seam for the Communication Status Assessment.
 *
 * Platform roles belong to the shared role system. When docs/ROLES.md lands,
 * change only this class: Super Admin and CoMiC Admin configure the framework,
 * Church Admin completes the assessment, and explicit grants cover the other
 * authorized leaders. This class does not define a second set of roles.
 */
class ComicAccess
{
    public const CONFIGURE = 'comic.framework.manage';

    public const TAKE = 'comic.assessment.take';

    public const VIEW_ANY = 'comic.assessment.view_any';

    public function configureFramework(User $user): bool
    {
        return $user->allows(self::CONFIGURE) || $user->isAdmin();
    }

    public function takeAssessment(User $user): bool
    {
        return $user->allows(self::TAKE) || $user->isChurch();
    }

    public function viewAnyAssessments(User $user): bool
    {
        return $user->allows(self::VIEW_ANY) || $user->isAdmin();
    }

    public function ownsAssessment(User $user, ComicAssessment $assessment): bool
    {
        $assessment->loadMissing('church');

        return (int) $assessment->church?->user_id === (int) $user->id;
    }

    public function viewAssessment(User $user, ComicAssessment $assessment): bool
    {
        if ($this->viewAnyAssessments($user) || $this->ownsAssessment($user, $assessment)) {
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
        return $this->viewAnyAssessments($user) || $this->ownsAssessment($user, $assessment);
    }

    /**
     * Sharing is an explicit grant to an existing portal account.
     * Public visitors have no account. Narrow the check here when leader
     * permissions are published in the platform role system.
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

        if ($this->viewAnyAssessments($user) || $this->ownsAssessment($user, $assessment)) {
            return true;
        }

        return (int) $share->user_id === (int) $user->id;
    }
}
