<?php

namespace App\Http\Requests\Portal\Intake;

use Illuminate\Foundation\Http\FormRequest;

class UpdateIntakeChildRequest extends FormRequest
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
            'programme' => ['required', 'string', 'max:120'],
            'school' => ['nullable', 'string', 'max:160'],
            'grade' => ['nullable', 'string', 'max:40'],
            'guardian_name' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'community_name' => ['nullable', 'string', 'max:160'],
            'scout_notes' => ['nullable', 'string', 'max:5000'],
            'needs_assessment' => ['nullable', 'string', 'max:5000'],
            'profile_notes' => ['nullable', 'string', 'max:5000'],
            'intake_notes' => ['nullable', 'string', 'max:5000'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'public_story' => ['nullable', 'string', 'max:2000'],
            'photo_consent' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'attendance_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'health_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'mentorship_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
        ];
    }
}
