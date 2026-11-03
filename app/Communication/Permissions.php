<?php

namespace App\Communication;

final class Permissions
{
    public const PROJECTS_VIEW = 'communication_projects.view';

    public const PROJECTS_CREATE = 'communication_projects.create';

    public const PROJECTS_UPDATE = 'communication_projects.update';

    public const PROJECTS_DELETE = 'communication_projects.delete';

    public const CONTENT_VIEW = 'content.view';

    public const CONTENT_DRAFT = 'content.draft';

    public const CONTENT_REVIEW = 'content.review';

    public const CONTENT_APPROVE = 'content.approve';

    public const CONTENT_PUBLISH = 'content.publish';

    public const CONTENT_ANALYTICS = 'content.analytics';

    public const CONTENT_ARCHIVE = 'content.archive';

    public const CRISIS_VIEW = 'crisis.view';

    public const CRISIS_MANAGE = 'crisis.manage';

    public const CRISIS_INCIDENTS_LOG = 'crisis.incidents.log';

    public const CRISIS_REVIEW = 'crisis.review';

    public const TEAM_MANAGE = 'communication.team.manage';

    /**
     * @return list<string>
     */
    public static function all(): array
    {
        return array_column(self::catalog(), 'name');
    }

    /**
     * @return list<string>
     */
    public static function crisis(): array
    {
        return [
            self::CRISIS_VIEW,
            self::CRISIS_MANAGE,
            self::CRISIS_INCIDENTS_LOG,
            self::CRISIS_REVIEW,
        ];
    }

    /**
     * Church administrator workspace: projects and content. Crisis is a separate grant.
     *
     * @return list<string>
     */
    public static function churchAdministrator(): array
    {
        return array_values(array_filter(
            self::all(),
            fn (string $permission): bool => ! self::isCrisis($permission),
        ));
    }

    /**
     * Communication team member: drafts content and can read projects.
     *
     * @return list<string>
     */
    public static function teamMember(): array
    {
        return [
            self::PROJECTS_VIEW,
            self::CONTENT_VIEW,
            self::CONTENT_DRAFT,
        ];
    }

    /**
     * Reviewer: reviews and approves content. Publishing stays with the church administrator.
     *
     * @return list<string>
     */
    public static function reviewer(): array
    {
        return [
            self::PROJECTS_VIEW,
            self::CONTENT_VIEW,
            self::CONTENT_REVIEW,
            self::CONTENT_APPROVE,
        ];
    }

    /**
     * Designated crisis team. Sensitive crisis records require these explicit permissions.
     *
     * @return list<string>
     */
    public static function crisisTeam(): array
    {
        return self::crisis();
    }

    public static function isCrisis(string $permission): bool
    {
        return str_starts_with($permission, 'crisis.');
    }

    /**
     * Catalog registered with the shared role system when that registry is present.
     *
     * @return list<array{name: string, label: string, group: string}>
     */
    public static function catalog(): array
    {
        return [
            ['name' => self::PROJECTS_VIEW, 'label' => __('View communication projects'), 'group' => 'communication_projects'],
            ['name' => self::PROJECTS_CREATE, 'label' => __('Create communication projects'), 'group' => 'communication_projects'],
            ['name' => self::PROJECTS_UPDATE, 'label' => __('Update communication projects'), 'group' => 'communication_projects'],
            ['name' => self::PROJECTS_DELETE, 'label' => __('Delete communication projects'), 'group' => 'communication_projects'],
            ['name' => self::CONTENT_VIEW, 'label' => __('View content plans'), 'group' => 'content'],
            ['name' => self::CONTENT_DRAFT, 'label' => __('Draft content'), 'group' => 'content'],
            ['name' => self::CONTENT_REVIEW, 'label' => __('Review content'), 'group' => 'content'],
            ['name' => self::CONTENT_APPROVE, 'label' => __('Approve content'), 'group' => 'content'],
            ['name' => self::CONTENT_PUBLISH, 'label' => __('Schedule and publish content'), 'group' => 'content'],
            ['name' => self::CONTENT_ANALYTICS, 'label' => __('Record content analytics'), 'group' => 'content'],
            ['name' => self::CONTENT_ARCHIVE, 'label' => __('Archive content'), 'group' => 'content'],
            ['name' => self::CRISIS_VIEW, 'label' => __('View crisis communication'), 'group' => 'crisis'],
            ['name' => self::CRISIS_MANAGE, 'label' => __('Manage crisis plans and guidance'), 'group' => 'crisis'],
            ['name' => self::CRISIS_INCIDENTS_LOG, 'label' => __('Log crisis incidents'), 'group' => 'crisis'],
            ['name' => self::CRISIS_REVIEW, 'label' => __('Record post-crisis reviews'), 'group' => 'crisis'],
            ['name' => self::TEAM_MANAGE, 'label' => __('Manage communication team access'), 'group' => 'communication'],
        ];
    }

    public static function label(string $permission): string
    {
        foreach (self::catalog() as $entry) {
            if ($entry['name'] === $permission) {
                return $entry['label'];
            }
        }

        return $permission;
    }

    public static function registerWithRoleSystem(): void
    {
        foreach ([
            'App\\Authorization\\PermissionRegistry',
            'App\\Support\\Roles\\PermissionRegistry',
            'App\\Roles\\PermissionRegistry',
        ] as $class) {
            if (class_exists($class) && method_exists($class, 'register')) {
                $class::register(self::catalog());
            }
        }
    }
}
