<?php

namespace App\Entrepreneurship\Http\Requests;

use App\Entrepreneurship\Applications\ApplicationFieldCatalog;
use App\Entrepreneurship\Models\EntrepreneurshipApplicationSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupportRecordRequest extends FormRequest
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
        $settings = EntrepreneurshipApplicationSetting::current();
        $supportOptions = $settings['support_type_options'] ?? ApplicationFieldCatalog::defaultSupportTypeOptions();

        return [
            'support_types' => ['nullable', 'array'],
            'support_types.*' => ['string', Rule::in($supportOptions)],
            'amount' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'currency' => ['nullable', 'string', 'size:3'],
            'disbursement_method' => ['nullable', 'string', 'max:255'],
            'disbursement_schedule' => ['nullable', 'string', 'max:1000'],
            'conditions' => ['nullable', 'string', 'max:5000'],
            'milestones' => ['nullable', 'string', 'max:5000'],
            'repayment_status' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['active', 'suspended', 'closed', 'changed'])],
            'change_note' => ['nullable', 'string', 'max:1000'],
            'agreement' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,jpg,jpeg,png'],
            'agreement_accepted' => ['nullable', 'boolean'],
        ];
    }
}
