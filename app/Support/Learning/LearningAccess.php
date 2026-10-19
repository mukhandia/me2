<?php

namespace App\Support\Learning;

use App\Enums\UserRole;
use App\Models\Learning\Course;
use App\Models\User;

class LearningAccess
{
    public static function canManage(?User $user): bool
    {
        return $user?->allows(LearningCentre::MANAGE) ?? false;
    }

    public static function canTrain(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        return $user->allows(LearningCentre::TRAIN) || $user->allows(LearningCentre::MANAGE);
    }

    /**
     * Trainers assigned to the course may mark attendance for it even before
     * the Trainer role grants learning.train.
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

        if ($user->allows(LearningCentre::PARTICIPATE) || self::canTrain($user)) {
            return true;
        }

        return ! self::permissionGranted(LearningCentre::PARTICIPATE);
    }

    public static function permissionGranted(string $permission): bool
    {
        foreach (UserRole::cases() as $role) {
            if (in_array($permission, $role->permissions(), true)) {
                return true;
            }
        }

        return false;
    }
}
