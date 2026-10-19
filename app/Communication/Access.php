<?php

namespace App\Communication;

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Comic\Access\ComicScope;
use App\Models\Church;
use App\Models\Communication\CommunicationAccessGrant;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use ReflectionMethod;
use Throwable;

class Access
{
    public static function allows(User $user, string $permission, ?int $churchId, ?int $hubId = null): bool
    {
        if (self::delegatedAllows($user, $permission, $churchId, $hubId)) {
            return true;
        }

        if (self::coversAllScopes($user, $permission)) {
            return true;
        }

        if (self::comicAllows($user, $permission, $churchId, $hubId)) {
            return true;
        }

        return self::matchingGrants($user, $permission)
            ->contains(fn (CommunicationAccessGrant $grant): bool => $grant->covers($permission, $churchId, $hubId));
    }

    public static function canAny(User $user, string $permission): bool
    {
        if (self::coversAllScopes($user, $permission) || self::comicHolds($user, $permission)) {
            return true;
        }

        return self::matchingGrants($user, $permission)->isNotEmpty();
    }

    public static function coversAllScopes(User $user, string $permission): bool
    {
        if (self::explicitlyHeld($user, $permission)) {
            return true;
        }

        if (Permissions::isCrisis($permission)) {
            return self::comicCoversAll($user, $permission);
        }

        if ($user->role?->allows($permission) ?? false) {
            return true;
        }

        return self::comicCoversAll($user, $permission);
    }

    public static function canViewCrisis(User $user, ?int $churchId, ?int $hubId = null): bool
    {
        foreach (Permissions::crisis() as $permission) {
            if (self::allows($user, $permission, $churchId, $hubId)) {
                return true;
            }
        }

        return false;
    }

    public static function canAnyCrisis(User $user): bool
    {
        foreach (Permissions::crisis() as $permission) {
            if (self::canAny($user, $permission)) {
                return true;
            }
        }

        return false;
    }

    public static function authorize(?User $user, string $permission, ?int $churchId, ?int $hubId = null): void
    {
        if (! $user instanceof User) {
            abort(404);
        }

        if (self::allows($user, $permission, $churchId, $hubId)) {
            return;
        }

        abort(self::canAny($user, $permission) ? 404 : 403);
    }

    public static function authorizeCrisisView(?User $user, ?int $churchId, ?int $hubId = null): void
    {
        if (! $user instanceof User) {
            abort(404);
        }

        if (self::canViewCrisis($user, $churchId, $hubId)) {
            return;
        }

        abort(self::canAnyCrisis($user) ? 404 : 403);
    }

    /**
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    public static function constrain(Builder $query, User $user, string $permission): Builder
    {
        if (self::coversAllScopes($user, $permission)) {
            return $query;
        }

        return self::constrainByGrants(
            $query,
            self::matchingGrants($user, $permission),
            self::comicChurchIds($user, $permission),
            self::comicHubIds($user, $permission),
        );
    }

    /**
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    public static function constrainCrisis(Builder $query, User $user): Builder
    {
        foreach (Permissions::crisis() as $permission) {
            if (self::coversAllScopes($user, $permission)) {
                return $query;
            }
        }

        $grants = self::grantsFor($user)->filter(function (CommunicationAccessGrant $grant): bool {
            return array_intersect($grant->permissions ?? [], Permissions::crisis()) !== [];
        })->values();

        $churchIds = [];
        $hubIds = [];

        foreach (Permissions::crisis() as $permission) {
            $churchIds = [...$churchIds, ...self::comicChurchIds($user, $permission)];
            $hubIds = [...$hubIds, ...self::comicHubIds($user, $permission)];
        }

        return self::constrainByGrants($query, $grants, $churchIds, $hubIds);
    }

    /**
     * @return list<int>
     */
    public static function churchIds(User $user, string $permission): array
    {
        $ids = self::matchingGrants($user, $permission)
            ->filter(fn (CommunicationAccessGrant $grant): bool => $grant->scope === 'church' && $grant->church_id !== null)
            ->map(fn (CommunicationAccessGrant $grant): int => (int) $grant->church_id)
            ->all();

        return array_values(array_unique([...$ids, ...self::comicChurchIds($user, $permission)]));
    }

    /**
     * @return Collection<int, Church>
     */
    public static function churchesFor(User $user, string $permission): Collection
    {
        return self::churchesForAny($user, [$permission]);
    }

    /**
     * @param  list<string>  $permissions
     * @return Collection<int, Church>
     */
    public static function churchesForAny(User $user, array $permissions): Collection
    {
        foreach ($permissions as $permission) {
            if (self::coversAllScopes($user, $permission)) {
                return Church::query()->orderBy('name')->get();
            }
        }

        $ids = [];

        foreach ($permissions as $permission) {
            if (self::matchingGrants($user, $permission)->contains(fn (CommunicationAccessGrant $grant): bool => $grant->scope === 'global')) {
                return Church::query()->orderBy('name')->get();
            }

            $ids = array_merge($ids, self::churchIds($user, $permission));
        }

        if ($ids === []) {
            return collect();
        }

        return Church::query()->whereKey(array_values(array_unique($ids)))->orderBy('name')->get();
    }

    /**
     * @return list<string>
     */
    public static function grantable(User $user, ?int $churchId, ?int $hubId = null): array
    {
        return array_values(array_filter(
            Permissions::all(),
            fn (string $permission): bool => self::allows($user, $permission, $churchId, $hubId),
        ));
    }

    public static function forget(User $user): void
    {
        $user->unsetRelation('communicationAccessGrants');
    }

    /**
     * @param  Builder<Model>  $query
     * @param  Collection<int, CommunicationAccessGrant>  $grants
     * @param  list<int>  $churchIds
     * @param  list<int>  $hubIds
     * @return Builder<Model>
     */
    private static function constrainByGrants(Builder $query, Collection $grants, array $churchIds = [], array $hubIds = []): Builder
    {
        if ($grants->contains(fn (CommunicationAccessGrant $grant): bool => $grant->scope === 'global')) {
            return $query;
        }

        $churchIds = array_values(array_unique(array_map(intval(...), $churchIds)));
        $hubIds = array_values(array_unique(array_map(intval(...), $hubIds)));

        if ($grants->isEmpty() && $churchIds === [] && $hubIds === []) {
            return $query->whereKey([]);
        }

        $table = $query->getModel()->getTable();

        return $query->where(function (Builder $outer) use ($grants, $churchIds, $hubIds, $table): void {
            foreach ($grants as $grant) {
                $outer->orWhere(function (Builder $inner) use ($grant, $table): void {
                    match ($grant->scope) {
                        'platform' => $inner->whereNull($table.'.church_id')->whereNull($table.'.hub_id'),
                        'church' => $inner->where($table.'.church_id', $grant->church_id),
                        'hub' => $inner->where($table.'.hub_id', $grant->hub_id),
                        default => $inner->whereKey([]),
                    };
                });
            }

            if ($churchIds !== []) {
                $outer->orWhereIn($table.'.church_id', $churchIds);
            }

            if ($hubIds !== []) {
                $outer->orWhereIn($table.'.hub_id', $hubIds);
            }
        });
    }

    /**
     * @return Collection<int, CommunicationAccessGrant>
     */
    private static function matchingGrants(User $user, string $permission): Collection
    {
        return self::grantsFor($user)
            ->filter(fn (CommunicationAccessGrant $grant): bool => in_array($permission, $grant->permissions ?? [], true))
            ->values();
    }

    /**
     * @return Collection<int, CommunicationAccessGrant>
     */
    private static function grantsFor(User $user): Collection
    {
        if ($user->relationLoaded('communicationAccessGrants')) {
            /** @var Collection<int, CommunicationAccessGrant> $grants */
            $grants = $user->getRelation('communicationAccessGrants');

            return $grants;
        }

        $grants = CommunicationAccessGrant::query()->where('user_id', $user->id)->get();
        $user->setRelation('communicationAccessGrants', $grants);

        return $grants;
    }

    private static function comicAllows(User $user, string $permission, ?int $churchId, ?int $hubId): bool
    {
        if (! self::comicHolds($user, $permission)) {
            return false;
        }

        if (self::comicCoversAll($user, $permission)) {
            return true;
        }

        $scope = app(ComicScope::class);

        if ($churchId !== null && $scope->allowsChurch($user, $churchId)) {
            return true;
        }

        return $hubId !== null && in_array($hubId, $scope->hubIds($user), true);
    }

    private static function comicHolds(User $user, string $permission): bool
    {
        return self::assignments($user)
            ->contains(fn (ComicRoleAssignment $assignment): bool => $assignment->role instanceof ComicRole
                && self::roleSatisfies($assignment->role, $permission));
    }

    private static function comicCoversAll(User $user, string $permission): bool
    {
        return self::assignments($user)->contains(function (ComicRoleAssignment $assignment) use ($permission): bool {
            $role = $assignment->role;

            return $role instanceof ComicRole
                && $role->isUnscoped()
                && self::roleSatisfies($role, $permission);
        });
    }

    /**
     * @return list<int>
     */
    private static function comicChurchIds(User $user, string $permission): array
    {
        if (! self::comicHolds($user, $permission) || self::comicCoversAll($user, $permission)) {
            return [];
        }

        return app(ComicScope::class)->churches($user)->pluck('id')->map(fn ($id): int => (int) $id)->all();
    }

    /**
     * @return list<int>
     */
    private static function comicHubIds(User $user, string $permission): array
    {
        if (! self::comicHolds($user, $permission) || self::comicCoversAll($user, $permission)) {
            return [];
        }

        return app(ComicScope::class)->hubIds($user);
    }

    /**
     * @return Collection<int, ComicRoleAssignment>
     */
    private static function assignments(User $user): Collection
    {
        if (! Schema::hasTable('comic_role_assignments')) {
            return collect();
        }

        /** @var Collection<int, ComicRoleAssignment> $assignments */
        $assignments = $user->comicRoleAssignments;

        return $assignments;
    }

    private static function roleSatisfies(ComicRole $role, string $permission): bool
    {
        if (in_array('*', $role->permissions(), true)) {
            return true;
        }

        $direct = match ($permission) {
            Permissions::PROJECTS_VIEW => [ComicPermission::PROJECTS_VIEW, ComicPermission::PROJECTS_PARTICIPATE, ComicPermission::PROJECTS_MANAGE],
            Permissions::PROJECTS_CREATE, Permissions::PROJECTS_UPDATE, Permissions::PROJECTS_DELETE => [ComicPermission::PROJECTS_MANAGE],
            Permissions::CONTENT_VIEW => [ComicPermission::CONTENT_VIEW, ComicPermission::CONTENT_MANAGE],
            Permissions::CONTENT_DRAFT, Permissions::CONTENT_REVIEW, Permissions::CONTENT_APPROVE, Permissions::CONTENT_PUBLISH, Permissions::CONTENT_ANALYTICS, Permissions::CONTENT_ARCHIVE => [ComicPermission::CONTENT_MANAGE],
            Permissions::CRISIS_VIEW => [ComicPermission::CRISIS_VIEW, ComicPermission::CRISIS_MANAGE],
            Permissions::CRISIS_MANAGE, Permissions::CRISIS_INCIDENTS_LOG, Permissions::CRISIS_REVIEW => [ComicPermission::CRISIS_MANAGE],
            Permissions::TEAM_MANAGE => [ComicPermission::TEAM_MANAGE],
            default => [],
        };

        foreach ($direct as $name) {
            if (in_array($name, $role->permissions(), true)) {
                return true;
            }
        }

        if ($role === ComicRole::ChurchAdministrator) {
            return in_array($permission, Permissions::all(), true);
        }

        return $role === ComicRole::CommunicationTeamMember && $permission === Permissions::CONTENT_DRAFT;
    }

    private static function explicitlyHeld(User $user, string $permission): bool
    {
        $permissions = $user->role?->permissions() ?? [];

        if (in_array($permission, $permissions, true)) {
            return true;
        }

        if (method_exists($user, 'hasPermission')) {
            return (bool) $user->hasPermission($permission);
        }

        return false;
    }

    private static function delegatedAllows(User $user, string $permission, ?int $churchId, ?int $hubId): bool
    {
        foreach ([
            'App\\Authorization\\Access',
            'App\\Support\\Roles\\Access',
            'App\\Roles\\Access',
        ] as $class) {
            if (! class_exists($class) || ! method_exists($class, 'allows')) {
                continue;
            }

            try {
                $reflection = new ReflectionMethod($class, 'allows');
                $allowed = $reflection->getNumberOfRequiredParameters() >= 3
                    ? (bool) $class::allows($user, $permission, [
                        'church_id' => $churchId,
                        'hub_id' => $hubId,
                        'module' => 'communication',
                    ])
                    : (bool) $class::allows($user, $permission);
            } catch (Throwable) {
                return false;
            }

            if (! $allowed) {
                return false;
            }

            if (Permissions::isCrisis($permission) && ! self::explicitlyHeld($user, $permission)) {
                return false;
            }

            return true;
        }

        return false;
    }
}
