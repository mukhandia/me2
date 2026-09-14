<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBeneficiaryProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isBeneficiary() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'bio' => ['nullable', 'string', 'max:2000'],
            'public_story' => ['nullable', 'string', 'max:2000'],
            'school' => ['nullable', 'string', 'max:160'],
            'grade' => ['nullable', 'string', 'max:80'],
            'guardian_name' => ['nullable', 'string', 'max:120'],
        ];
    }
}
