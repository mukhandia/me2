<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case CaseWorker = 'case_worker';
    case Sponsor = 'sponsor';
    case Donor = 'donor';
    case Beneficiary = 'beneficiary';
    case YouthParticipant = 'youth_participant';
    case Church = 'church';
    case PartnerOrganization = 'partner_organization';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::CaseWorker => 'Case Worker',
            self::Sponsor => 'Sponsor',
            self::Donor => 'Donor',
            self::Beneficiary => 'Beneficiary',
            self::YouthParticipant => 'Youth Participant',
            self::Church => 'Church',
            self::PartnerOrganization => 'Partner Organization',
        };
    }

    /**
     * Short chrome label shown only inside authenticated dashboards.
     */
    public function portalLabel(): string
    {
        return $this->label();
    }

    public function homeRouteName(): string
    {
        return match ($this) {
            self::Admin => 'portal.admin',
            self::CaseWorker => 'portal.admin.education',
            self::Sponsor => 'portal.sponsor',
            self::Donor => 'portal.donor',
            self::Beneficiary => 'portal.beneficiary',
            self::YouthParticipant => 'portal.youth',
            self::Church => 'portal.church',
            self::PartnerOrganization => 'portal.partner',
        };
    }

    /**
     * @return list<string>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::Admin => ['*'],
            self::CaseWorker => [
                'portal.access',
                'intake.manage',
                'matching.manage',
                'education.manage',
                'children.view',
                'documents.view_own',
            ],
            self::Sponsor => [
                'portal.access',
                'sponsorship.view_own',
                'donations.view_own',
                'messages.own',
                'documents.view_own',
                'reports.sponsor',
            ],
            self::Donor => [
                'portal.access',
                'donations.view_own',
                'documents.view_own',
                'reports.donor',
            ],
            self::Beneficiary => [
                'portal.access',
                'beneficiary.view_own',
                'documents.view_own',
                'beneficiary.apply',
            ],
            self::YouthParticipant => [
                'portal.access',
                'youth.view_own',
                'documents.view_own',
            ],
            self::Church => [
                'portal.access',
                'church.view_own',
                'documents.view_own',
            ],
            self::PartnerOrganization => [
                'portal.access',
                'partner.view_own',
                'documents.view_own',
                'reports.partner',
            ],
        };
    }

    public function allows(string $permission): bool
    {
        $permissions = $this->permissions();

        return in_array('*', $permissions, true)
            || in_array($permission, $permissions, true);
    }

    /**
     * @return list<self>
     */
    public static function ordered(): array
    {
        return [
            self::Admin,
            self::CaseWorker,
            self::Sponsor,
            self::Donor,
            self::Beneficiary,
            self::YouthParticipant,
            self::Church,
            self::PartnerOrganization,
        ];
    }
}
