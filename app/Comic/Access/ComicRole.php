<?php

namespace App\Comic\Access;

enum ComicRole: string implements ComicAccessRole
{
    case SuperAdministrator = 'super_administrator';
    case ComicAdministrator = 'comic_administrator';
    case RegionalCoordinator = 'regional_coordinator';
    case ChurchAdministrator = 'church_administrator';
    case CommunicationTeamMember = 'communication_team_member';
    case Trainer = 'trainer';
    case MentorConsultant = 'mentor_consultant';
    case Participant = 'participant';
    case PublicVisitor = 'public_visitor';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdministrator => __('Super Administrator'),
            self::ComicAdministrator => __('CoMiC Administrator'),
            self::RegionalCoordinator => __('Regional Coordinator'),
            self::ChurchAdministrator => __('Church Administrator'),
            self::CommunicationTeamMember => __('Communication Team Member'),
            self::Trainer => __('Trainer'),
            self::MentorConsultant => __('Mentor/Consultant'),
            self::Participant => __('Participant'),
            self::PublicVisitor => __('Public Visitor'),
        };
    }

    public function summary(): string
    {
        return match ($this) {
            self::SuperAdministrator => __('Full platform access.'),
            self::ComicAdministrator => __('Oversees CoMiC programmes, churches, assessments, resources, and reports.'),
            self::RegionalCoordinator => __('Manages churches and activities within the assigned region.'),
            self::ChurchAdministrator => __('Manages the church CoMiC profile, communication projects, and content.'),
            self::CommunicationTeamMember => __('Drafts church content and uses assigned training, resources, and projects.'),
            self::Trainer => __('Manages assigned courses and participants.'),
            self::MentorConsultant => __('Manages assigned support engagements.'),
            self::Participant => __('Accesses courses, resources, assignments, and certificates.'),
            self::PublicVisitor => __('Accesses public CoMiC information and registration or application functions.'),
        };
    }

    /**
     * @return list<string>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::SuperAdministrator => ['*'],
            self::ComicAdministrator => [
                ComicPermission::PLATFORM_MANAGE,
                ComicPermission::ROLES_ASSIGN,
                ComicPermission::USERS_MANAGE,
                ComicPermission::PROGRAMMES_VIEW,
                ComicPermission::PROGRAMMES_MANAGE,
                ComicPermission::CHURCHES_VIEW,
                ComicPermission::CHURCHES_MANAGE,
                ComicPermission::TEAM_MANAGE,
                ComicPermission::ASSESSMENTS_VIEW,
                ComicPermission::ASSESSMENTS_MANAGE,
                ComicPermission::INTERVENTIONS_VIEW,
                ComicPermission::INTERVENTIONS_MANAGE,
                ComicPermission::JOURNEY_VIEW,
                ComicPermission::JOURNEY_MANAGE,
                ComicPermission::TRAINING_VIEW,
                ComicPermission::TRAINING_MANAGE,
                ComicPermission::COURSES_VIEW,
                ComicPermission::CERTIFICATIONS_VIEW,
                ComicPermission::CERTIFICATIONS_ISSUE,
                ComicPermission::RESOURCES_VIEW,
                ComicPermission::RESOURCES_MANAGE,
                ComicPermission::TOOLKIT_VIEW,
                ComicPermission::TOOLKIT_MANAGE,
                ComicPermission::MENTORSHIP_VIEW,
                ComicPermission::NETWORK_MANAGE,
                ComicPermission::PARTNERSHIPS_MANAGE,
                ComicPermission::CASE_STUDIES_MANAGE,
                ComicPermission::ACCELERATION_MANAGE,
                ComicPermission::HUBS_VIEW,
                ComicPermission::HUBS_MANAGE,
                ComicPermission::GEOGRAPHY_VIEW,
                ComicPermission::GEOGRAPHY_MANAGE,
                ComicPermission::PROJECTS_VIEW,
                ComicPermission::PROJECTS_MANAGE,
                ComicPermission::CONTENT_VIEW,
                ComicPermission::CONTENT_MANAGE,
                ComicPermission::AI_USE,
                ComicPermission::CRISIS_VIEW,
                ComicPermission::CRISIS_MANAGE,
                ComicPermission::DASHBOARDS_COMIC,
                ComicPermission::REPORTS_VIEW,
                ComicPermission::REPORTS_EXPORT,
                ComicPermission::REPORTS_CHURCH,
                ComicPermission::REPORTS_REGIONAL,
                ComicPermission::REPORTS_DENOMINATIONAL,
                ComicPermission::REPORTS_PROGRAMME,
                ComicPermission::REPORTS_NATIONAL,
                ComicPermission::PAYMENTS_MANAGE,
                ComicPermission::PAYMENTS_REPORT,
            ],
            self::RegionalCoordinator => [
                ComicPermission::CHURCHES_VIEW,
                ComicPermission::CHURCHES_MANAGE,
                ComicPermission::ASSESSMENTS_VIEW,
                ComicPermission::INTERVENTIONS_VIEW,
                ComicPermission::JOURNEY_VIEW,
                ComicPermission::TRAINING_VIEW,
                ComicPermission::RESOURCES_VIEW,
                ComicPermission::HUBS_VIEW,
                ComicPermission::GEOGRAPHY_VIEW,
                ComicPermission::PROJECTS_VIEW,
                ComicPermission::DASHBOARDS_COMIC,
                ComicPermission::REPORTS_VIEW,
                ComicPermission::REPORTS_EXPORT,
                ComicPermission::REPORTS_CHURCH,
                ComicPermission::REPORTS_REGIONAL,
                ComicPermission::PAYMENTS_REPORT,
            ],
            self::ChurchAdministrator => [
                ComicPermission::CHURCHES_VIEW,
                ComicPermission::CHURCH_PROFILE_MANAGE,
                ComicPermission::TEAM_MANAGE,
                ComicPermission::ASSESSMENTS_VIEW,
                ComicPermission::ASSESSMENTS_SUBMIT,
                ComicPermission::INTERVENTIONS_VIEW,
                ComicPermission::JOURNEY_VIEW,
                ComicPermission::TRAINING_VIEW,
                ComicPermission::TRAINING_ACCESS,
                ComicPermission::CERTIFICATIONS_VIEW,
                ComicPermission::RESOURCES_VIEW,
                ComicPermission::PROJECTS_VIEW,
                ComicPermission::PROJECTS_MANAGE,
                ComicPermission::CONTENT_VIEW,
                ComicPermission::CONTENT_MANAGE,
                ComicPermission::AI_USE,
                ComicPermission::DASHBOARDS_CHURCH,
                ComicPermission::REPORTS_VIEW,
                ComicPermission::REPORTS_EXPORT,
                ComicPermission::REPORTS_CHURCH,
            ],
            self::CommunicationTeamMember => [
                ComicPermission::TRAINING_ACCESS,
                ComicPermission::RESOURCES_VIEW,
                ComicPermission::PROJECTS_VIEW,
                ComicPermission::PROJECTS_PARTICIPATE,
                ComicPermission::CONTENT_VIEW,
                ComicPermission::CONTENT_DRAFT,
                ComicPermission::AI_USE,
                ComicPermission::ASSIGNMENTS_VIEW,
                ComicPermission::DASHBOARDS_CHURCH,
            ],
            self::Trainer => [
                ComicPermission::COURSES_VIEW,
                ComicPermission::COURSES_MANAGE,
                ComicPermission::TRAINING_VIEW,
                ComicPermission::TRAINING_MANAGE,
                ComicPermission::PARTICIPANTS_MANAGE,
                ComicPermission::CERTIFICATIONS_VIEW,
                ComicPermission::RESOURCES_VIEW,
                ComicPermission::ASSIGNMENTS_VIEW,
            ],
            self::MentorConsultant => [
                ComicPermission::MENTORSHIP_VIEW,
                ComicPermission::MENTORSHIP_MANAGE,
                ComicPermission::ENGAGEMENTS_MANAGE,
                ComicPermission::RESOURCES_VIEW,
                ComicPermission::CHURCHES_VIEW,
            ],
            self::Participant => [
                ComicPermission::COURSES_VIEW,
                ComicPermission::TRAINING_ACCESS,
                ComicPermission::RESOURCES_VIEW,
                ComicPermission::ASSIGNMENTS_VIEW,
                ComicPermission::CERTIFICATIONS_VIEW,
            ],
            self::PublicVisitor => [
                ComicPermission::PUBLIC_VIEW,
                ComicPermission::REGISTRATION_APPLY,
            ],
        };
    }

    /**
     * @return list<string>
     */
    public function granted(): array
    {
        return app(ComicPermissionMap::class)->granted($this->value, $this->permissions());
    }

    public function allows(string $permission): bool
    {
        return app(ComicPermissionMap::class)->allows($this->value, $permission, $this->permissions());
    }

    public function isUnscoped(): bool
    {
        return $this === self::SuperAdministrator || $this === self::ComicAdministrator;
    }

    /**
     * @return list<self>
     */
    public static function ordered(): array
    {
        return [
            self::SuperAdministrator,
            self::ComicAdministrator,
            self::RegionalCoordinator,
            self::ChurchAdministrator,
            self::CommunicationTeamMember,
            self::Trainer,
            self::MentorConsultant,
            self::Participant,
            self::PublicVisitor,
        ];
    }

    /**
     * Guests hold the public visitor permissions and nothing else.
     */
    public static function guestAllows(string $permission): bool
    {
        return self::PublicVisitor->allows($permission);
    }
}
