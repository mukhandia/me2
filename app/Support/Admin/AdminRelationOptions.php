<?php

namespace App\Support\Admin;

use App\Enums\UserRole;
use App\Models\Child;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use InvalidArgumentException;

final class AdminRelationOptions
{
    /**
     * Profile tables keyed by the options `unassigned` query value → User relation name.
     *
     * @var array<string, string>
     */
    public const PROFILE_RELATIONS = [
        'sponsors' => 'sponsorProfile',
        'donors' => 'donorProfile',
        'churches' => 'churchProfile',
        'partners' => 'partnerOrganization',
        'youth' => 'entrepreneurshipParticipant',
        'children' => 'beneficiaryChild',
    ];

    /**
     * @param  list<string>|null  $roles
     * @return list<array{id: int, label: string, meta: array<string, mixed>}>
     */
    public function users(
        ?string $search = null,
        ?array $roles = null,
        ?string $unassigned = null,
        ?int $includeId = null,
        int $limit = 25,
    ): array {
        if ($unassigned !== null && ! isset(self::PROFILE_RELATIONS[$unassigned])) {
            throw new InvalidArgumentException("Unknown unassigned profile [{$unassigned}].");
        }

        $query = User::query()->orderBy('name');

        if ($roles !== null && $roles !== []) {
            $query->whereIn('role', $roles);
        }

        if ($unassigned !== null) {
            $relation = self::PROFILE_RELATIONS[$unassigned];
            $query->where(function (Builder $builder) use ($relation, $includeId): void {
                $builder->whereDoesntHave($relation);
                if ($includeId !== null) {
                    $builder->orWhere('users.id', $includeId);
                }
            });
        }

        if (filled($search)) {
            $term = '%'.trim($search).'%';
            $query->where(function (Builder $builder) use ($term, $includeId): void {
                $builder->where(function (Builder $inner) use ($term): void {
                    $inner->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('role', 'like', $term);
                });

                if ($includeId !== null) {
                    $builder->orWhere('users.id', $includeId);
                }
            });
        }

        return $this->mapUsers($query->limit($limit)->get());
    }

    /**
     * @return list<array{id: int, label: string, meta: array<string, mixed>}>
     */
    public function children(?string $search = null, ?int $includeId = null, int $limit = 25): array
    {
        $query = Child::query()
            ->orderBy('last_name')
            ->orderBy('first_name');

        if (filled($search)) {
            $term = '%'.trim($search).'%';
            $query->where(function (Builder $builder) use ($term): void {
                $builder->where('first_name', 'like', $term)
                    ->orWhere('last_name', 'like', $term)
                    ->orWhere('programme', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhere('school', 'like', $term);
            });
        }

        if ($includeId !== null) {
            $query->orWhere('id', $includeId);
        }

        return $query->limit($limit)->get()->map(fn (Child $child): array => [
            'id' => $child->id,
            'label' => trim($child->full_name.' · '.($child->programme ?: 'Programme').($child->status ? ' · '.$child->status : '')),
            'meta' => [
                'status' => $child->status,
                'programme' => $child->programme,
            ],
        ])->all();
    }

    public static function formatUserLabel(User $user): string
    {
        $role = $user->role?->label() ?? 'Unknown role';

        return "{$user->name} <{$user->email}> · {$role}";
    }

    /**
     * @param  Collection<int, User>  $users
     * @return list<array{id: int, label: string, meta: array<string, mixed>}>
     */
    private function mapUsers(Collection $users): array
    {
        return $users->unique('id')->values()->map(fn (User $user): array => [
            'id' => $user->id,
            'label' => self::formatUserLabel($user),
            'meta' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role?->value,
                'role_label' => $user->role?->label(),
            ],
        ])->all();
    }

    /**
     * @return list<string>
     */
    public static function parseRoles(?string $roleParam): array
    {
        if (! filled($roleParam)) {
            return [];
        }

        $roles = [];
        foreach (explode(',', $roleParam) as $value) {
            $value = trim($value);
            if ($value === '') {
                continue;
            }
            $enum = UserRole::tryFrom($value);
            if ($enum === null) {
                throw new InvalidArgumentException("Unknown role [{$value}].");
            }
            $roles[] = $enum->value;
        }

        return $roles;
    }
}
