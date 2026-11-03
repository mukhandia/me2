<?php

namespace App\Partnerships;

enum PartnerType: string
{
    case Church = 'church';
    case Denomination = 'denomination';
    case ChristianOrganization = 'christian_organization';
    case MediaOrganization = 'media_organization';
    case TechnologyCompany = 'technology_company';
    case University = 'university';
    case TrainingInstitution = 'training_institution';
    case CommunicationProfessional = 'communication_professional';
    case AiTechnologyOrganization = 'ai_technology_organization';
    case Donor = 'donor';
    case Foundation = 'foundation';

    public function label(): string
    {
        return match ($this) {
            self::Church => __('Church'),
            self::Denomination => __('Denomination'),
            self::ChristianOrganization => __('Christian organization'),
            self::MediaOrganization => __('Media organization'),
            self::TechnologyCompany => __('Technology company'),
            self::University => __('University'),
            self::TrainingInstitution => __('Training institution'),
            self::CommunicationProfessional => __('Communication professional'),
            self::AiTechnologyOrganization => __('AI/technology organization'),
            self::Donor => __('Donor'),
            self::Foundation => __('Foundation'),
        };
    }

    /**
     * @return list<self>
     */
    public static function ordered(): array
    {
        return self::cases();
    }
}
