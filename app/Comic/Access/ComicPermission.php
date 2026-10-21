<?php

namespace App\Comic\Access;

/**
 * Named CoMiC permissions. Other modules should check these with
 * `$user->can(ComicPermission::ASSESSMENTS_MANAGE)` or `can('assessments.manage')`.
 */
final class ComicPermission
{
    public const PLATFORM_MANAGE = 'platform.manage';

    public const ROLES_ASSIGN = 'roles.assign';

    public const USERS_MANAGE = 'users.manage';

    public const PROGRAMMES_VIEW = 'programmes.view';

    public const PROGRAMMES_MANAGE = 'programmes.manage';

    public const CHURCHES_VIEW = 'churches.view';

    public const CHURCHES_MANAGE = 'churches.manage';

    public const CHURCH_PROFILE_MANAGE = 'church.profile.manage';

    public const TEAM_MANAGE = 'team.manage';

    public const ASSESSMENTS_VIEW = 'assessments.view';

    public const ASSESSMENTS_MANAGE = 'assessments.manage';

    public const ASSESSMENTS_SUBMIT = 'assessments.submit';

    public const INTERVENTIONS_VIEW = 'interventions.view';

    public const INTERVENTIONS_MANAGE = 'interventions.manage';

    public const JOURNEY_VIEW = 'journey.view';

    public const JOURNEY_MANAGE = 'journey.manage';

    public const TRAINING_VIEW = 'training.view';

    public const TRAINING_MANAGE = 'training.manage';

    public const TRAINING_ACCESS = 'training.access';

    public const COURSES_VIEW = 'courses.view';

    public const COURSES_MANAGE = 'courses.manage';

    public const CERTIFICATIONS_VIEW = 'certifications.view';

    public const CERTIFICATIONS_ISSUE = 'certifications.issue';

    public const ASSIGNMENTS_VIEW = 'assignments.view';

    public const PARTICIPANTS_MANAGE = 'participants.manage';

    public const RESOURCES_VIEW = 'resources.view';

    public const RESOURCES_MANAGE = 'resources.manage';

    public const TOOLKIT_VIEW = 'toolkit.view';

    public const TOOLKIT_MANAGE = 'toolkit.manage';

    public const MENTORSHIP_VIEW = 'mentorship.view';

    public const MENTORSHIP_MANAGE = 'mentorship.manage';

    public const NETWORK_MANAGE = 'network.manage';

    public const PARTNERSHIPS_MANAGE = 'partnerships.manage';

    public const CASE_STUDIES_MANAGE = 'case_studies.manage';

    public const ACCELERATION_MANAGE = 'acceleration.manage';

    public const ENGAGEMENTS_MANAGE = 'engagements.manage';

    public const HUBS_VIEW = 'hubs.view';

    public const HUBS_MANAGE = 'hubs.manage';

    public const GEOGRAPHY_VIEW = 'geography.view';

    public const GEOGRAPHY_MANAGE = 'geography.manage';

    public const PROJECTS_VIEW = 'projects.view';

    public const PROJECTS_MANAGE = 'projects.manage';

    public const PROJECTS_PARTICIPATE = 'projects.participate';

    public const CONTENT_VIEW = 'content.view';

    public const CONTENT_DRAFT = 'content.draft';

    public const CONTENT_MANAGE = 'content.manage';

    public const AI_USE = 'ai.use';

    public const CRISIS_VIEW = 'crisis.view';

    public const CRISIS_MANAGE = 'crisis.manage';

    public const DASHBOARDS_CHURCH = 'dashboards.church';

    public const DASHBOARDS_COMIC = 'dashboards.comic';

    public const REPORTS_VIEW = 'reports.view';

    public const REPORTS_EXPORT = 'reports.export';

    public const REPORTS_CHURCH = 'reports.church';

    public const REPORTS_REGIONAL = 'reports.regional';

    public const REPORTS_DENOMINATIONAL = 'reports.denominational';

    public const REPORTS_PROGRAMME = 'reports.programme';

    public const REPORTS_NATIONAL = 'reports.national';

    public const PAYMENTS_MANAGE = 'payments.manage';

    public const PAYMENTS_REPORT = 'payments.report';

    public const PUBLIC_VIEW = 'public.view';

    public const REGISTRATION_APPLY = 'registration.apply';

    /**
     * @return list<string>
     */
    public static function names(): array
    {
        $names = [];

        foreach ((new \ReflectionClass(self::class))->getConstants() as $value) {
            if (is_string($value)) {
                $names[] = $value;
            }
        }

        sort($names);

        return $names;
    }

    public static function isNamed(string $permission): bool
    {
        return in_array($permission, self::names(), true);
    }
}
