<?php

namespace App\Support\Feedback;

use App\Comic\Access\ComicPermission;
use App\Enums\Feedback\FeedbackRole;
use App\Mentorship\Models\SupportRequest;
use App\Models\ComicIntervention;
use App\Models\Learning\Course;
use App\Models\User;
use App\Support\Learning\LearningAccess;

class FeedbackAccess
{
    /**
     * @return list<FeedbackRole>
     */
    public function courseRoles(User $user, Course $course): array
    {
        $roles = [];

        if ($course->enrollments()->where('user_id', $user->id)->exists()) {
            $roles[] = FeedbackRole::Participant;
        }

        if (LearningAccess::canTrainCourse($user, $course)) {
            $roles[] = FeedbackRole::Trainer;
        }

        $churchId = $this->churchId($user);

        if ($churchId !== null && ($course->church_id === $churchId || $course->enrollments()->where('church_id', $churchId)->exists())) {
            $roles[] = FeedbackRole::Church;
        }

        if ($user->can(ComicPermission::MENTORSHIP_MANAGE) || $user->can(ComicPermission::ENGAGEMENTS_MANAGE)) {
            $roles[] = FeedbackRole::Mentor;
        }

        return $roles;
    }

    /**
     * @return list<FeedbackRole>
     */
    public function interventionRoles(User $user, ComicIntervention $intervention): array
    {
        $roles = [];
        $churchId = $this->churchId($user);
        $sameChurch = $churchId !== null && (int) $intervention->church_id === $churchId;

        if ($sameChurch && $user->can(ComicPermission::TRAINING_ACCESS)) {
            $roles[] = FeedbackRole::Participant;
        }

        if ($sameChurch) {
            $roles[] = FeedbackRole::Church;
        }

        if ($user->can(ComicPermission::TRAINING_MANAGE) || $user->can(ComicPermission::PARTICIPANTS_MANAGE)) {
            $roles[] = FeedbackRole::Trainer;
        }

        if ($user->can(ComicPermission::MENTORSHIP_MANAGE) || $user->can(ComicPermission::ENGAGEMENTS_MANAGE)) {
            $roles[] = FeedbackRole::Mentor;
        }

        return $roles;
    }

    /**
     * @return list<FeedbackRole>
     */
    public function mentorshipRoles(User $user, SupportRequest $request): array
    {
        $roles = [];
        $request->loadMissing('assignee');

        if ((int) $request->user_id === (int) $user->id) {
            $roles[] = FeedbackRole::Participant;
        }

        $churchId = $this->churchId($user);

        if ($churchId !== null && (int) $request->church_id === $churchId) {
            $roles[] = FeedbackRole::Church;
        }

        if ($user->can(ComicPermission::TRAINING_MANAGE)) {
            $roles[] = FeedbackRole::Trainer;
        }

        $assignedToUser = (int) ($request->assignee?->user_id ?? 0) === (int) $user->id;

        if ($assignedToUser || $user->can(ComicPermission::MENTORSHIP_MANAGE) || $user->can(ComicPermission::ENGAGEMENTS_MANAGE)) {
            $roles[] = FeedbackRole::Mentor;
        }

        return $roles;
    }

    public function canReview(?User $user): bool
    {
        return $user !== null && (
            $user->can(ComicPermission::PROGRAMMES_MANAGE)
            || $user->can(ComicPermission::REPORTS_VIEW)
            || $user->can(ComicPermission::PLATFORM_MANAGE)
        );
    }

    private function churchId(User $user): ?int
    {
        if ($user->churchProfile?->id) {
            return (int) $user->churchProfile->id;
        }

        $assigned = $user->comicRoleAssignments()->whereNotNull('church_id')->value('church_id');

        return $assigned === null ? null : (int) $assigned;
    }
}
