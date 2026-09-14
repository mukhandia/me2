<?php

namespace App\Http\Requests\Portal;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MatchSponsorshipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', UserRole::Sponsor->value),
            ],
            'started_at' => ['nullable', 'date'],
        ];
    }

    public function sponsor(): User
    {
        return User::query()->findOrFail($this->integer('user_id'));
    }
}
