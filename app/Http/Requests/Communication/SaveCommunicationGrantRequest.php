<?php

namespace App\Http\Requests\Communication;

use App\Communication\Access;
use App\Communication\Permissions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCommunicationGrantRequest extends FormRequest
{
    use AuthorizesCommunicationScope;

    protected function prepareForValidation(): void
    {
        $this->prepareCommunicationScope();
    }

    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && Access::allows($user, $this->permission(), $this->churchId(), $this->hubId());
    }

    protected function permission(): string
    {
        return Permissions::TEAM_MANAGE;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:users,email'],
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => ['required', 'string', Rule::in(Permissions::all())],
            'church_id' => ['nullable', 'integer', 'exists:churches,id'],
            'hub_id' => ['nullable', 'integer'],
            'scope' => ['nullable', Rule::in(['church', 'platform', 'hub', 'global'])],
        ];
    }
}
