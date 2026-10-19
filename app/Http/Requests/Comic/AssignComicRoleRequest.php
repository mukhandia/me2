<?php

namespace App\Http\Requests\Comic;

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicScope;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignComicRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user instanceof User || ! $user->can(ComicPermission::ROLES_ASSIGN)) {
            return false;
        }

        $role = ComicRole::tryFrom((string) $this->input('role'));

        if ($role === ComicRole::SuperAdministrator && ! app(ComicScope::class)->isSuperAdministrator($user)) {
            return false;
        }

        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'role' => ['required', Rule::enum(ComicRole::class)],
            'church_id' => ['nullable', 'integer', 'exists:churches,id'],
            'region_id' => ['nullable', 'integer', 'min:1'],
            'hub_id' => ['nullable', 'integer', 'min:1'],
            'denomination_id' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
