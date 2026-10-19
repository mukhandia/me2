<?php

namespace App\Resources\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Validation\Rule;

class StoreLibraryGrantRequest extends LibraryRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'grant_type' => ['required', Rule::in(['role', 'hub', 'church'])],
            'role' => ['nullable', 'required_if:grant_type,role', Rule::in(array_map(fn (UserRole $role) => $role->value, UserRole::cases()))],
            'hub_id' => ['nullable', 'required_if:grant_type,hub', 'integer', 'exists:hubs,id'],
            'church_id' => ['nullable', 'required_if:grant_type,church', 'integer', 'exists:churches,id'],
        ];
    }
}
