<?php

namespace App\Policies;

use App\Comic\ComicAccess;
use App\Models\ComicAssessment;
use App\Models\User;

class ComicAssessmentPolicy
{
    public function __construct(private ComicAccess $access) {}

    public function view(User $user, ComicAssessment $assessment): bool
    {
        return $assessment->isCompleted() && $this->access->viewAssessment($user, $assessment);
    }

    public function update(User $user, ComicAssessment $assessment): bool
    {
        return $assessment->isDraft() && $this->access->manageAssessment($user, $assessment);
    }

    public function share(User $user, ComicAssessment $assessment): bool
    {
        return $assessment->isCompleted() && $this->access->manageAssessment($user, $assessment);
    }
}
