<?php

namespace App\Http\Requests\Portal\Matching;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminMatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isProgrammeStaff() ?? false;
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
        ];
    }
}
