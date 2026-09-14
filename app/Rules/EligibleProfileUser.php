<?php

namespace App\Rules;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\Admin\AdminRelationOptions;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class EligibleProfileUser implements ValidationRule
{
    /**
     * @param  list<UserRole>  $allowedRoles
     */
    public function __construct(
        private readonly array $allowedRoles,
        private readonly ?string $profileKey = null,
        private readonly ?int $ignoreProfileId = null,
    ) {}

    public function ignoreProfile(?int $profileId): self
    {
        return new self($this->allowedRoles, $this->profileKey, $profileId);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $user = User::query()->find($value);
        if (! $user) {
            $fail('The selected user does not exist.');

            return;
        }

        if ($this->allowedRoles !== [] && ! $user->hasRole(...$this->allowedRoles)) {
            $labels = collect($this->allowedRoles)->map(fn (UserRole $role) => $role->label())->implode(' or ');
            $fail("The selected user must have the {$labels} role.");

            return;
        }

        if ($this->profileKey === null) {
            return;
        }

        if (! isset(AdminRelationOptions::PROFILE_RELATIONS[$this->profileKey])) {
            $fail('Invalid profile relation configuration.');

            return;
        }

        foreach (AdminRelationOptions::PROFILE_RELATIONS as $key => $relation) {
            $existing = $user->{$relation}()->first();
            if ($existing === null) {
                continue;
            }

            if ($key === $this->profileKey && $this->ignoreProfileId !== null && (int) $existing->getKey() === $this->ignoreProfileId) {
                continue;
            }

            if ($key === $this->profileKey) {
                $fail('This user is already linked to another record of this type.');

                return;
            }

            $fail('This user is already linked to a different profile type.');

            return;
        }
    }
}
