<?php

namespace App\Policies\Crisis;

use App\Communication\Access;
use App\Communication\Permissions;
use App\Models\Crisis\CrisisIncident;
use App\Models\User;
use App\Policies\Communication\Concerns\AuthorizesScopedRecord;

class CrisisIncidentPolicy
{
    use AuthorizesScopedRecord;

    public function viewAny(User $user): bool
    {
        return Access::canAnyCrisis($user);
    }

    public function view(User $user, CrisisIncident $incident): bool
    {
        return Access::canViewCrisis($user, $incident->church_id, $incident->hub_id);
    }

    public function create(User $user): bool
    {
        return Access::canAny($user, Permissions::CRISIS_INCIDENTS_LOG);
    }

    public function log(User $user, CrisisIncident $incident): bool
    {
        return $this->allows($user, Permissions::CRISIS_INCIDENTS_LOG, $incident);
    }

    public function review(User $user, CrisisIncident $incident): bool
    {
        return $this->allows($user, Permissions::CRISIS_REVIEW, $incident);
    }
}
