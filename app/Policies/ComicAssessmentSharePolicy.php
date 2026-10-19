<?php

namespace App\Policies;

use App\Comic\ComicAccess;
use App\Models\ComicAssessmentShare;
use App\Models\User;

class ComicAssessmentSharePolicy
{
    public function __construct(private ComicAccess $access) {}

    public function view(User $user, ComicAssessmentShare $share): bool
    {
        return $this->access->viewShare($user, $share);
    }

    public function delete(User $user, ComicAssessmentShare $share): bool
    {
        $assessment = $share->assessment;

        return $assessment !== null && $this->access->manageAssessment($user, $assessment);
    }
}
