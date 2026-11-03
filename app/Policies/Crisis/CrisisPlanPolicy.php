<?php

namespace App\Policies\Crisis;

use App\Communication\Access;
use App\Communication\Permissions;
use App\Models\Crisis\CrisisPlan;
use App\Models\User;
use App\Policies\Communication\Concerns\AuthorizesScopedRecord;

class CrisisPlanPolicy
{
    use AuthorizesScopedRecord;

    public function viewAny(User $user): bool
    {
        return Access::canAnyCrisis($user);
    }

    public function view(User $user, CrisisPlan $plan): bool
    {
        return Access::canViewCrisis($user, $plan->church_id, $plan->hub_id);
    }

    public function create(User $user): bool
    {
        return Access::canAny($user, Permissions::CRISIS_MANAGE);
    }

    public function update(User $user, CrisisPlan $plan): bool
    {
        return $this->allows($user, Permissions::CRISIS_MANAGE, $plan);
    }
}
