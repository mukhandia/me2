<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateChildRequest extends FormRequest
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
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'programme' => ['required', 'string', 'max:120'],
            'school' => ['nullable', 'string', 'max:160'],
            'grade' => ['nullable', 'string', 'max:40'],
            'attendance_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'health_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'mentorship_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in([
                'scouted', 'needs_assessment', 'profiled', 'in_review', 'approved', 'rejected', 'matched',
                'awaiting_match', 'under_review',
            ])],
        ];
    }
}
