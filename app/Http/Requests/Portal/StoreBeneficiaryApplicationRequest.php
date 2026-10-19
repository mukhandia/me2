<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class StoreBeneficiaryApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isBeneficiary() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'guardian_name' => ['nullable', 'string', 'max:120'],
            'school' => ['nullable', 'string', 'max:160'],
            'grade' => ['nullable', 'string', 'max:40'],
            'location' => ['nullable', 'string', 'max:120'],
            'community_name' => ['nullable', 'string', 'max:160'],
            'narrative' => ['required', 'string', 'max:5000'],
            'needs' => ['required', 'string', 'max:5000'],
            'document' => ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,doc,docx'],
        ];
    }
}
