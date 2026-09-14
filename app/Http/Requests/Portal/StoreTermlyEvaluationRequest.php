<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class StoreTermlyEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isProgrammeStaff() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'child_id' => ['required', 'exists:children,id'],
            'education_support_id' => ['nullable', 'exists:education_supports,id'],
            'term_label' => ['required', 'string', 'max:40'],
            'academic_score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'attendance_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'welfare_score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'health_score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'counselling_score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'welfare_summary' => ['nullable', 'string', 'max:5000'],
            'health_summary' => ['nullable', 'string', 'max:5000'],
            'counselling_summary' => ['nullable', 'string', 'max:5000'],
            'summary' => ['nullable', 'string', 'max:5000'],
            'recommendations' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
