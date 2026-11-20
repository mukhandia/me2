<?php

namespace App\Entrepreneurship\Http\Requests;

use App\Entrepreneurship\Applications\ApplicationFieldCatalog;
use App\Entrepreneurship\Models\EntrepreneurshipApplicationSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWorkspaceApplicationRequest extends FormRequest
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
        $amountEnabled = (bool) ($settings['amount_field_enabled'] ?? false);
        $editable = [
            'telephone',
            'age_range',
            'country',
            'county_region',
            'town_community',
            'skills_experience',
            'motivation_readiness',
            'enterprise_name',
            'problem_need',
            'proposed_solution',
            'target_customers',
            'market_evidence',
            'current_stage',
            'business_model',
            'competitors',
            'operational_prospects',
            'skills_needed',
            'equipment_needed',
            'estimated_startup_costs',
            'estimated_operating_costs',
            'support_types',
            'support_justification',
            'known_risks',
            'legal_requirements',
            'implementation_barriers',
        ];

        if ($amountEnabled) {
            $editable[] = 'amount_requested';
        }

        $fields = ApplicationFieldCatalog::fields();
        $rules = [];

        foreach ($editable as $key) {
            if (! isset($fields[$key]) && $key !== 'support_types' && $key !== 'amount_requested') {
                continue;
            }

            if ($key === 'support_types') {
                $rules['support_types'] = ['nullable', 'array'];
                $rules['support_types.*'] = ['string', Rule::in($supportOptions)];

                continue;
            }

            if ($key === 'amount_requested') {
                $rules['amount_requested'] = ['nullable', 'numeric', 'min:0', 'max:999999999.99'];

                continue;
            }

            $type = $fields[$key]['type'];
            $rules[$key] = match ($type) {
                'text' => ['nullable', 'string', 'max:5000'],
                'select' => ['nullable', 'string', Rule::in(ApplicationFieldCatalog::enterpriseStages())],
                default => ['nullable', 'string', 'max:255'],
            };
        }

        return $rules;
    }
}
