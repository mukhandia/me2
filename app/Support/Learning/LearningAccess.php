<?php

namespace App\Support\Learning;

use App\Comic\Access\ComicPermission;
use App\Models\Learning\Course;
use App\Models\User;

class LearningAccess
{
    public static function canManage(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        return $user->can(LearningCentre::COURSES_MANAGE)
            || $user->can(LearningCentre::TRAINING_MANAGE);
    }

    public static function canTrain(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        return self::canManage($user) || $user->can(LearningCentre::PARTICIPANTS_MANAGE);
    }

    /**
     * Trainer and administrator permissions can mark attendance. A person
     * linked on the course through learning_trainers.user_id can as well.
     */
    public static function canTrainCourse(?User $user, Course $course): bool
    {
        if ($user === null) {
            return false;
        }

        if (self::canTrain($user)) {
            return true;
        }

        return $course->trainers()
            ->where('learning_trainers.user_id', $user->id)
            ->where('learning_trainers.is_active', true)
            ->exists();
    }

    public static function canParticipate(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        // Church portal accounts use the Learning Centre from the Church Dashboard
        // (Training / Certification). They may not hold a CoMiC participant role yet.
        if ($user->isChurch()) {
            return true;
        }

        return self::canTrain($user)
            || $user->can(LearningCentre::TRAINING_ACCESS)
            || $user->can(ComicPermission::CERTIFICATIONS_VIEW);
    }
}
