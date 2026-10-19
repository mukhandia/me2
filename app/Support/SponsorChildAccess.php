<?php

namespace App\Support;

use App\Models\Child;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class SponsorChildAccess
{
    public function canView(User $user, Child $child): bool
    {
        if ($user->isProgrammeStaff()) {
            return true;
        }

        if (! $user->isSponsor()) {
            return false;
        }

        return $user->sponsorships()
            ->where('child_id', $child->id)
            ->exists();
    }

    /**
     * @return list<int>
     */
    public function childIdsFor(User $user): array
    {
        return $user->sponsorships()
            ->pluck('child_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    public function constrainChildren(Builder $query, User $user): Builder
    {
        $ids = $this->childIdsFor($user);

        if ($ids === []) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereIn('id', $ids);
    }
}
