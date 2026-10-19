<?php

namespace App\Policies\Communication;

use App\Communication\Access;
use App\Communication\Permissions;
use App\Models\Communication\CommunicationProject;
use App\Models\User;
use App\Policies\Communication\Concerns\AuthorizesScopedRecord;

class CommunicationProjectPolicy
{
    use AuthorizesScopedRecord;

    public function viewAny(User $user): bool
    {
        return Access::canAny($user, Permissions::PROJECTS_VIEW);
    }

    public function view(User $user, CommunicationProject $project): bool
    {
        return $this->allows($user, Permissions::PROJECTS_VIEW, $project);
    }

    public function create(User $user): bool
    {
        return Access::canAny($user, Permissions::PROJECTS_CREATE);
    }

    public function update(User $user, CommunicationProject $project): bool
    {
        return $this->allows($user, Permissions::PROJECTS_UPDATE, $project);
    }

    public function delete(User $user, CommunicationProject $project): bool
    {
        return $this->allows($user, Permissions::PROJECTS_DELETE, $project);
    }
}
