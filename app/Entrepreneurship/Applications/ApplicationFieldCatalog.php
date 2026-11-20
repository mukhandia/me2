<?php

namespace App\Entrepreneurship\Applications;

/**
 * Spec §14 field catalog. Mandatory flags are ME2-configurable via application settings.
 */
final class ApplicationFieldCatalog
{
    /**
     * @return array<string, array{group: string, label: string, type: string, default_required: bool}>
     */
    public static function fields(): array
    {
        return [
            'full_name' => ['group' => 'applicant', 'label' => 'Full name', 'type' => 'string', 'default_required' => true],
            'telephone' => ['group' => 'applicant', 'label' => 'Telephone', 'type' => 'string', 'default_required' => true],
            'email' => ['group' => 'applicant', 'label' => 'Email', 'type' => 'email', 'default_required' => true],
            'age_range' => ['group' => 'applicant', 'label' => 'Age or age range', 'type' => 'string', 'default_required' => false],
            'country' => ['group' => 'applicant', 'label' => 'Country', 'type' => 'string', 'default_required' => true],
            'county_region' => ['group' => 'applicant', 'label' => 'County / region', 'type' => 'string', 'default_required' => true],
            'town_community' => ['group' => 'applicant', 'label' => 'Town / community', 'type' => 'string', 'default_required' => true],
            'skills_experience' => ['group' => 'applicant', 'label' => 'Skills, experience and training', 'type' => 'text', 'default_required' => true],
            'motivation_readiness' => ['group' => 'applicant', 'label' => 'Motivation, commitment and readiness', 'type' => 'text', 'default_required' => true],

            'enterprise_name' => ['group' => 'enterprise', 'label' => 'Enterprise or proposed business name', 'type' => 'string', 'default_required' => false],
            'problem_need' => ['group' => 'enterprise', 'label' => 'Problem or need being addressed', 'type' => 'text', 'default_required' => true],
            'proposed_solution' => ['group' => 'enterprise', 'label' => 'Proposed product or service / solution', 'type' => 'text', 'default_required' => true],
            'target_customers' => ['group' => 'enterprise', 'label' => 'Target customers or beneficiaries', 'type' => 'text', 'default_required' => true],
            'market_evidence' => ['group' => 'enterprise', 'label' => 'Evidence of market demand or opportunity', 'type' => 'text', 'default_required' => false],
            'current_stage' => ['group' => 'enterprise', 'label' => 'Current stage', 'type' => 'select', 'default_required' => true],
            'business_model' => ['group' => 'enterprise', 'label' => 'Business model and potential revenue', 'type' => 'text', 'default_required' => false],
            'competitors' => ['group' => 'enterprise', 'label' => 'Competitors or alternatives', 'type' => 'text', 'default_required' => false],
            'operational_prospects' => ['group' => 'enterprise', 'label' => 'Operational requirements and growth prospects', 'type' => 'text', 'default_required' => false],

            'skills_needed' => ['group' => 'resources', 'label' => 'Skills or technical capacity needed', 'type' => 'text', 'default_required' => false],
            'equipment_needed' => ['group' => 'resources', 'label' => 'Equipment, tools or other resources required', 'type' => 'text', 'default_required' => false],
            'estimated_startup_costs' => ['group' => 'resources', 'label' => 'Estimated start-up costs', 'type' => 'string', 'default_required' => false],
            'estimated_operating_costs' => ['group' => 'resources', 'label' => 'Estimated operating costs', 'type' => 'string', 'default_required' => false],
            'support_types' => ['group' => 'resources', 'label' => 'Type of support requested', 'type' => 'multiselect', 'default_required' => true],
            'amount_requested' => ['group' => 'resources', 'label' => 'Amount requested', 'type' => 'decimal', 'default_required' => false],
            'support_justification' => ['group' => 'resources', 'label' => 'How requested support addresses the need', 'type' => 'text', 'default_required' => true],

            'known_risks' => ['group' => 'risk', 'label' => 'Known business or market risks', 'type' => 'text', 'default_required' => false],
            'legal_requirements' => ['group' => 'risk', 'label' => 'Legal or regulatory requirements', 'type' => 'text', 'default_required' => false],
            'implementation_barriers' => ['group' => 'risk', 'label' => 'Potential barriers to implementation', 'type' => 'text', 'default_required' => false],
        ];
    }

    /**
     * @return list<string>
     */
    public static function defaultSupportTypeOptions(): array
    {
        return [
            'funding',
            'equipment',
            'technical_assistance',
            'business_planning',
            'financial_management',
            'digital_tools',
            'registration_setup',
            'market_linkages',
        ];
    }

    /**
     * @return list<string>
     */
    public static function enterpriseStages(): array
    {
        return ['idea', 'planning', 'operating', 'other'];
    }

    /**
     * @return array{amount_field_enabled: bool, max_attachments: int, max_attachment_kb: int, allowed_mimes: list<string>, privacy_notice: string, mandatory_fields: list<string>}
     */
    public static function defaultSettings(): array
    {
        $mandatory = collect(self::fields())
            ->filter(fn (array $field) => $field['default_required'])
            ->keys()
            ->values()
            ->all();

        return [
            'amount_field_enabled' => false,
            'max_attachments' => 3,
            'max_attachment_kb' => 5120,
            'allowed_mimes' => ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'],
            'privacy_notice' => 'ME2 will process your personal and enterprise information to assess your submission. Submission does not constitute approval or a promise of funding. You may request access or correction according to ME2 privacy policy.',
            'mandatory_fields' => $mandatory,
            'support_type_options' => self::defaultSupportTypeOptions(),
            'retention_days' => null,
            'edit_window_hours' => 72,
        ];
    }
}
