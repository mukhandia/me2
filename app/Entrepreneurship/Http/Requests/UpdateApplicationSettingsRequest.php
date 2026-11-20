<?php

namespace App\Entrepreneurship\Http\Requests;

use App\Entrepreneurship\Applications\ApplicationFieldCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApplicationSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $fieldKeys = array_keys(ApplicationFieldCatalog::fields());

        return [
            'mandatory_fields' => ['nullable', 'array'],
            'mandatory_fields.*' => ['string', Rule::in($fieldKeys)],
            'support_type_options' => ['required', 'string', 'max:2000'],
            'amount_field_enabled' => ['nullable', 'boolean'],
            'max_attachments' => ['required', 'integer', 'min:0', 'max:20'],
            'max_attachment_kb' => ['required', 'integer', 'min:1', 'max:51200'],
            'allowed_mimes' => ['required', 'string', 'max:500'],
            'privacy_notice' => ['required', 'string', 'max:10000'],
            'retention_days' => ['nullable', 'integer', 'min:1', 'max:36500'],
            'edit_window_hours' => ['required', 'integer', 'min:0', 'max:8760'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'amount_field_enabled' => $this->boolean('amount_field_enabled'),
        ]);
    }
}
