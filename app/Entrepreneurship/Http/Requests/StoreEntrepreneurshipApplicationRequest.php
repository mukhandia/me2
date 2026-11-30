<?php

namespace App\Entrepreneurship\Http\Requests;

use App\Entrepreneurship\Applications\ApplicationFieldCatalog;
use App\Entrepreneurship\Models\EntrepreneurshipApplicationSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEntrepreneurshipApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $settings = EntrepreneurshipApplicationSetting::current();
        $mandatory = $settings['mandatory_fields'] ?? [];
        $supportOptions = $settings['support_type_options'] ?? ApplicationFieldCatalog::defaultSupportTypeOptions();
        $amountEnabled = (bool) ($settings['amount_field_enabled'] ?? false);
        $maxAttachments = (int) ($settings['max_attachments'] ?? 3);
        $maxKb = (int) ($settings['max_attachment_kb'] ?? 5120);
        $mimes = implode(',', $settings['allowed_mimes'] ?? ['pdf', 'jpg', 'jpeg', 'png']);

        $rules = [];

        foreach (ApplicationFieldCatalog::fields() as $key => $field) {
            if ($key === 'support_types' || $key === 'amount_requested') {
                continue;
            }

            $required = in_array($key, $mandatory, true);
            $base = $required ? ['required'] : ['nullable'];

            $rules[$key] = match ($field['type']) {
                'email' => array_merge($base, ['email', 'max:255']),
                'text' => array_merge($base, ['string', 'max:5000']),
                'select' => array_merge($base, ['string', Rule::in(ApplicationFieldCatalog::enterpriseStages())]),
                default => array_merge($base, ['string', 'max:255']),
            };
        }

        $rules['support_types'] = [
            in_array('support_types', $mandatory, true) ? 'required' : 'nullable',
            'array',
            'min:1',
        ];
        $rules['support_types.*'] = ['string', Rule::in($supportOptions)];

        if ($amountEnabled) {
            $rules['amount_requested'] = [
                in_array('amount_requested', $mandatory, true) ? 'required' : 'nullable',
                'numeric',
                'min:0',
                'max:999999999.99',
            ];
        } else {
            $rules['amount_requested'] = ['prohibited'];
        }

        $rules['attachments'] = ['nullable', 'array', 'max:'.$maxAttachments];
        $rules['attachments.*'] = ['file', 'max:'.$maxKb, 'mimes:'.$mimes];
        $rules['privacy_accepted'] = ['accepted'];
        $rules['declaration_accepted'] = ['accepted'];

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'privacy_accepted.accepted' => __('You must acknowledge the privacy notice.'),
            'declaration_accepted.accepted' => __('You must confirm the submission declaration.'),
            'amount_requested.prohibited' => __('Funding amount requests are not enabled for this form.'),
        ];
    }
}
