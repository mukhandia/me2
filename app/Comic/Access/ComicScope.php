<?php

namespace App\Comic\Access;

use App\Enums\UserRole;
use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Hub;
use App\Models\Church;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Church and region scoping for CoMiC roles.
 *
 * Regional coordinators are limited to `region_id` on their assignment.
 * Church membership prefers `church_placements` and `hub_church` from the
 * geography module. `churches.region_id` is used when that column exists.
 * {@see ComicScopeLink} remains a nullable hook. Church administrators are
 * limited to `church_id` on their assignment (and their church profile).
 */
class ComicScope
{
    public function seesAll(User $user): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        return $this->hasAnyRole($user, [
            ComicRole::SuperAdministrator,
            ComicRole::ComicAdministrator,
        ]);
    }

    public function isSuperAdministrator(User $user): bool
    {
        return $user->role === UserRole::Admin
            || $this->hasRole($user, ComicRole::SuperAdministrator);
    }

    public function hasRole(User $user, ComicRole $role): bool
    {
        return $this->hasAnyRole($user, [$role]);
    }

    /**
     * @param  list<ComicRole>  $roles
     */
    public function hasAnyRole(User $user, array $roles): bool
    {
        if (! $this->tableReady()) {
            return false;
        }

        $wanted = array_map(fn (ComicRole $role) => $role->value, $roles);

        return $user->comicRoleAssignments
            ->contains(fn (ComicRoleAssignment $assignment) => in_array($assignment->role->value, $wanted, true));
    }

    /**
     * @return list<int>
     */
    public function churchIds(User $user): array
    {
        $ids = [];

        if ($this->tableReady()) {
            foreach ($user->comicRoleAssignments as $assignment) {
                if ($assignment->church_id) {
                    $ids[] = (int) $assignment->church_id;
                }
            }
        }

        $profileId = $user->churchProfile?->id;
        if ($profileId && $this->assignmentAllowsChurchScope($user)) {
            $ids[] = (int) $profileId;
        }

        return array_values(array_unique($ids));
    }

    /**
     * @return list<int>
     */
    public function regionIds(User $user): array
    {
        return $this->scopeIds($user, 'region_id');
    }

    /**
     * @return list<int>
     */
    public function hubIds(User $user): array
    {
        return $this->scopeIds($user, 'hub_id');
    }

    /**
     * @return list<int>
     */
    public function denominationIds(User $user): array
    {
        return $this->scopeIds($user, 'denomination_id');
    }

    public function allowsChurch(User $user, int $churchId): bool
    {
        if ($this->seesAll($user)) {
            return true;
        }

        if (in_array($churchId, $this->visibleChurchIds($user), true)) {
            return true;
        }

        $regionIds = $this->regionIds($user);

        if ($regionIds !== [] && Schema::hasColumn('churches', 'region_id')) {
            $regionId = Church::query()->whereKey($churchId)->value('region_id');

            return $regionId !== null && in_array((int) $regionId, $regionIds, true);
        }

        return false;
    }

    public function allowsRegion(User $user, int $regionId): bool
    {
        if ($this->seesAll($user)) {
            return true;
        }

        return in_array($regionId, $this->regionIds($user), true);
    }

    /**
     * @return Builder<Church>
     */
    public function churches(User $user): Builder
    {
        $query = Church::query();

        if ($this->seesAll($user)) {
            return $query;
        }

        $regionIds = $this->regionIds($user);
        $ids = $this->visibleChurchIds($user);

        if (Schema::hasColumn('churches', 'region_id') && $regionIds !== []) {
            return $query->where(function (Builder $inner) use ($regionIds, $ids): void {
                $inner->whereIn('region_id', $regionIds);

                if ($ids !== []) {
                    $inner->orWhereIn('id', $ids);
                }
            });
        }

        if ($ids === []) {
            return $query->whereRaw('0 = 1');
        }

        return $query->whereIn('id', $ids);
    }

    /**
     * Constrain a module query that has `church_id` and/or `region_id`.
     *
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    public function apply(Builder $query, User $user): Builder
    {
        if ($this->seesAll($user)) {
            return $query;
        }

        $table = $query->getModel()->getTable();
        $hasChurch = Schema::hasColumn($table, 'church_id');
        $hasRegion = Schema::hasColumn($table, 'region_id');
        $churchIds = $this->churchIds($user);
        $regionIds = $this->regionIds($user);

        if (! $hasChurch && ! $hasRegion) {
            return $query->whereRaw('0 = 1');
        }

        return $query->where(function (Builder $inner) use ($table, $hasChurch, $hasRegion, $churchIds, $regionIds): void {
            $constrained = false;

            if ($hasRegion && $regionIds !== []) {
                $inner->whereIn($table.'.region_id', $regionIds);
                $constrained = true;
            }

            if ($hasChurch && $churchIds !== []) {
                if ($constrained) {
                    $inner->orWhereIn($table.'.church_id', $churchIds);
                } else {
                    $inner->whereIn($table.'.church_id', $churchIds);
                }
                $constrained = true;
            }

            if (! $constrained) {
                $inner->whereRaw('0 = 1');
            }
        });
    }

    /**
     * @return list<int>
     */
    private function scopeIds(User $user, string $column): array
    {
        if (! $this->tableReady()) {
            return [];
        }

        return $user->comicRoleAssignments
            ->pluck($column)
            ->filter(fn ($id) => $id !== null && (int) $id > 0)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @return list<int>
     */
    private function visibleChurchIds(User $user): array
    {
        $regionIds = $this->regionIds($user);
        $hubIds = $this->hubIds($user);
        $denominationIds = $this->denominationIds($user);

        return $this->integerIds([
            ...$this->churchIds($user),
            ...$this->churchIdsInRegions($regionIds),
            ...$this->churchIdsForHubs($hubIds),
            ...$this->churchIdsForDenominations($denominationIds),
        ]);
    }

    /**
     * @param  list<int>  $regionIds
     * @return list<int>
     */
    private function churchIdsInRegions(array $regionIds): array
    {
        if ($regionIds === []) {
            return [];
        }

        $ids = [];

        if (class_exists(ChurchPlacement::class) && Schema::hasTable('church_placements')) {
            $ids = array_merge($ids, ChurchPlacement::query()->whereIn('region_id', $regionIds)->pluck('church_id')->all());
        }

        if (class_exists(Hub::class) && Schema::hasTable('hubs') && Schema::hasTable('hub_church')) {
            $hubIds = Hub::query()->whereIn('region_id', $regionIds)->pluck('id')->all();
            $ids = array_merge($ids, $this->churchIdsForHubs($hubIds));
        }

        if (Schema::hasTable('comic_scope_links')) {
            $ids = array_merge(
                $ids,
                ComicScopeLink::query()->whereIn('region_id', $regionIds)->pluck('church_id')->all(),
            );
        }

        return $this->integerIds($ids);
    }

    /**
     * @param  list<int>  $hubIds
     * @return list<int>
     */
    private function churchIdsForHubs(array $hubIds): array
    {
        if ($hubIds === [] || ! Schema::hasTable('hub_church')) {
            return [];
        }

        return $this->integerIds(
            DB::table('hub_church')->whereIn('hub_id', $hubIds)->pluck('church_id')->all(),
        );
    }

    /**
     * @param  list<int>  $denominationIds
     * @return list<int>
     */
    private function churchIdsForDenominations(array $denominationIds): array
    {
        if ($denominationIds === [] || ! class_exists(ChurchPlacement::class) || ! Schema::hasTable('church_placements')) {
            return [];
        }

        return $this->integerIds(
            ChurchPlacement::query()->whereIn('denomination_id', $denominationIds)->pluck('church_id')->all(),
        );
    }

    /**
     * @param  list<mixed>  $ids
     * @return list<int>
     */
    private function integerIds(array $ids): array
    {
        return array_values(array_unique(array_filter(array_map(
            fn ($id) => $id === null ? 0 : (int) $id,
            $ids,
        ))));
    }

    private function assignmentAllowsChurchScope(User $user): bool
    {
        if (! $this->tableReady()) {
            return false;
        }

        return $user->comicRoleAssignments->contains(function (ComicRoleAssignment $assignment): bool {
            return $assignment->role->allows(ComicPermission::CHURCHES_VIEW)
                || $assignment->role->allows(ComicPermission::CHURCH_PROFILE_MANAGE)
                || $assignment->role->allows(ComicPermission::DASHBOARDS_CHURCH);
        });
    }

    private function tableReady(): bool
    {
        return Schema::hasTable('comic_role_assignments');
    }
}
