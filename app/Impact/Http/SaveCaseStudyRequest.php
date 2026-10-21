<?php

namespace App\Impact\Http;

use App\Comic\Access\ComicPermission;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SaveCaseStudyRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User && $user->can(ComicPermission::CASE_STUDIES_MANAGE);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'church_id' => ['nullable', 'integer', 'exists:churches,id'],
            'church_profile' => ['required', 'string', 'max:5000'],
            'initial_challenge' => ['required', 'string', 'max:5000'],
            'assessment' => ['required', 'string', 'max:5000'],
            'intervention' => ['required', 'string', 'max:5000'],
            'implementation' => ['required', 'string', 'max:5000'],
            'results' => ['required', 'string', 'max:5000'],
            'lessons_learned' => ['required', 'string', 'max:5000'],
            'testimonial' => ['nullable', 'string', 'max:5000'],
            'before_indicators' => ['nullable', 'string', 'max:5000'],
            'after_indicators' => ['nullable', 'string', 'max:5000'],
            'consent_granted' => ['nullable', 'boolean'],
            'consent_holder' => ['nullable', 'string', 'max:120'],
            'consent_role' => ['nullable', 'string', 'max:120'],
            'consent_notes' => ['nullable', 'string', 'max:2000'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->boolean('is_published') && ! $this->boolean('consent_granted')) {
                $validator->errors()->add('is_published', __('A case study cannot be published without a consent record.'));
            }

            if ($this->boolean('consent_granted') && ! filled($this->input('consent_holder'))) {
                $validator->errors()->add('consent_holder', __('Record who gave consent before saving a consent record.'));
            }
        });
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'consent_granted' => $this->boolean('consent_granted'),
            'is_published' => $this->boolean('is_published'),
            'church_id' => filled($this->input('church_id')) ? $this->input('church_id') : null,
        ]);
    }
}
