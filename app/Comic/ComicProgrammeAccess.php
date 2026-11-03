<?php

namespace App\Comic;

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicScope;
use App\Models\Church;
use App\Models\User;

/**
 * Intervention and journey checks on App\Comic\Access permissions.
 * isChurch() remains only for an existing ME2 church account.
 */
class ComicProgrammeAccess
{
    public function __construct(private ComicScope $scope) {}

    public function configureRules(User $user): bool
    {
        return $user->can(ComicPermission::INTERVENTIONS_MANAGE);
    }

    public function viewPlan(User $user, Church $church): bool
    {
        return $this->viewChurch($user, $church, ComicPermission::INTERVENTIONS_VIEW, ComicPermission::INTERVENTIONS_MANAGE);
    }

    public function editPlan(User $user, Church $church): bool
    {
        return $this->editChurch($user, $church, ComicPermission::INTERVENTIONS_MANAGE);
    }

    public function viewJourney(User $user, Church $church): bool
    {
        return $this->viewChurch($user, $church, ComicPermission::JOURNEY_VIEW, ComicPermission::JOURNEY_MANAGE);
    }

    public function overrideJourney(User $user, Church $church): bool
    {
        return $user->can(ComicPermission::JOURNEY_MANAGE)
            && $this->scope->allowsChurch($user, (int) $church->id);
    }

    public function usesChurchPortal(User $user): bool
    {
        return $user->isChurch() || $user->can(ComicPermission::CHURCH_PROFILE_MANAGE);
    }

    public function configureCatalogue(User $user): bool
    {
        return $user->can(ComicPermission::ASSESSMENTS_MANAGE);
    }

    public function configureStages(User $user): bool
    {
        return $user->can(ComicPermission::JOURNEY_MANAGE);
    }

    public function viewInfrastructure(User $user, Church $church): bool
    {
        return $this->viewChurch($user, $church, ComicPermission::ASSESSMENTS_VIEW, ComicPermission::ASSESSMENTS_MANAGE);
    }

    public function editInfrastructure(User $user, Church $church): bool
    {
        return $this->editChurch($user, $church, ComicPermission::ASSESSMENTS_MANAGE);
    }

    public function viewTeam(User $user, Church $church): bool
    {
        return $this->viewChurch($user, $church, ComicPermission::CHURCHES_VIEW, ComicPermission::TEAM_MANAGE);
    }

    public function manageTeam(User $user, Church $church): bool
    {
        return $this->editChurch($user, $church, ComicPermission::TEAM_MANAGE);
    }

    public function viewTechnology(User $user, Church $church): bool
    {
        return $this->viewChurch($user, $church, ComicPermission::ASSESSMENTS_VIEW, ComicPermission::ASSESSMENTS_MANAGE);
    }

    public function editTechnology(User $user, Church $church): bool
    {
        return $this->editChurch($user, $church, ComicPermission::ASSESSMENTS_MANAGE);
    }

    public function viewPassport(User $user, Church $church): bool
    {
        if ((int) $church->user_id === (int) $user->id && ($user->isChurch() || $user->can(ComicPermission::DASHBOARDS_CHURCH))) {
            return true;
        }

        if (! $this->scope->allowsChurch($user, (int) $church->id)) {
            return false;
        }

        return $user->can(ComicPermission::ASSESSMENTS_VIEW)
            || $user->can(ComicPermission::ASSESSMENTS_MANAGE)
            || $user->can(ComicPermission::DASHBOARDS_CHURCH)
            || $user->can(ComicPermission::CHURCH_PROFILE_MANAGE);
    }

    public function sharePassport(User $user, Church $church): bool
    {
        return $this->editChurch($user, $church, ComicPermission::ASSESSMENTS_MANAGE);
    }

    private function viewChurch(User $user, Church $church, string $view, string $manage): bool
    {
        if (! $user->can($view) && ! $user->can($manage) && ! $user->isChurch()) {
            return false;
        }

        if ((int) $church->user_id === (int) $user->id) {
            return true;
        }

        return $this->scope->allowsChurch($user, (int) $church->id)
            && ($user->can($view) || $user->can($manage));
    }

    private function editChurch(User $user, Church $church, string $manage): bool
    {
        $owns = (int) $church->user_id === (int) $user->id;

        if ($owns && ($user->isChurch() || $user->can(ComicPermission::CHURCH_PROFILE_MANAGE) || $user->can($manage))) {
            return true;
        }

        if (! $this->scope->allowsChurch($user, (int) $church->id)) {
            return false;
        }

        return $user->can($manage) || $user->can(ComicPermission::CHURCH_PROFILE_MANAGE);
    }
}
