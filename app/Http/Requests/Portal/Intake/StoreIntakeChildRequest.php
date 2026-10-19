<?php

namespace App\Http\Requests\Portal\Intake;

use Illuminate\Foundation\Http\FormRequest;

class StoreIntakeChildRequest extends FormRequest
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
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'programme' => ['nullable', 'string', 'max:120'],
            'community_name' => ['nullable', 'string', 'max:160'],
            'location' => ['nullable', 'string', 'max:120'],
            'guardian_name' => ['nullable', 'string', 'max:120'],
            'scout_notes' => ['nullable', 'string', 'max:5000'],
            'school' => ['nullable', 'string', 'max:160'],
            'grade' => ['nullable', 'string', 'max:40'],
            'bio' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
