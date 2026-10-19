<?php

namespace App\Resources\Access;

use App\Comic\Access\ComicPermission;
use App\Geography\Models\Hub;
use App\Models\User;
use App\Resources\Models\LibraryAccessGrant;
use App\Resources\Models\LibraryResource;

class LibraryAccess
{
    public function manage(User $user): bool
    {
        return $user->can(ComicPermission::RESOURCES_MANAGE);
    }

    public function browse(User $user): bool
    {
        return $this->manage($user)
            || $user->can(ComicPermission::RESOURCES_VIEW)
            || $user->isChurch();
    }

    public function view(User $user, LibraryResource $resource): bool
    {
        if ($this->manage($user)) {
            return true;
        }

        if (! $resource->is_published) {
            return false;
        }

        if ($resource->access_mode === 'open') {
            return true;
        }

        $resource->loadMissing('accessGrants');

        return $resource->accessGrants->contains(
            fn (LibraryAccessGrant $grant) => $this->matches($user, $grant)
        );
    }

    public function matches(User $user, LibraryAccessGrant $grant): bool
    {
        return match ($grant->grant_type) {
            'role' => $user->role?->value === $grant->role,
            'church' => $user->churchProfile?->id !== null && $user->churchProfile->id === $grant->church_id,
            'hub' => $grant->hub_id !== null && in_array($grant->hub_id, $this->hubIdsFor($user), true),
            default => false,
        };
    }

    /**
     * @return list<int>
     */
    public function hubIdsFor(User $user): array
    {
        $churchId = $user->churchProfile?->id;

        return Hub::query()
            ->where(function ($query) use ($user, $churchId): void {
                $query->where('coordinator_user_id', $user->id)
                    ->orWhereHas('trainers', fn ($trainers) => $trainers->where('users.id', $user->id));

                if ($churchId) {
                    $query->orWhereHas('churches', fn ($churches) => $churches->where('churches.id', $churchId));
                }
            })
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }
}
