<?php

namespace App\Support\Comic;

use App\Comic\Access\ComicPermission;
use App\Communication\Access as CommunicationAccess;
use App\Communication\Permissions as CommunicationPermissions;
use App\Models\User;
use App\Support\Learning\LearningAccess;

class ComicNavigation
{
    /**
     * Canonical navigation for the unified Church Dashboard hub
     * (`portal.church`): portal home/profile plus every CoMiC church
     * section that lives under the `portal/church` prefix, plus church-facing
     * programme modules (training, resources, toolkit, etc.) that already
     * exist elsewhere in the app.
     *
     * @return list<array{label: string, items: list<array{label: string, href: string, icon: string, active: bool}>}>
     */
    public static function church(string $active, ?User $user = null): array
    {
        $user ??= auth()->user();

        $groups = [[
            'label' => __('Church Dashboard'),
            'items' => self::withActive(self::coreItems(), $active),
        ]];

        $modules = self::moduleItems($user instanceof User ? $user : null);

        if ($modules !== []) {
            $groups[] = [
                'label' => __('Programmes & tools'),
                'items' => self::withActive($modules, $active),
            ];
        }

        return $groups;
    }

    /**
     * Keep church-role users inside the Church Dashboard shell when they open
     * shared programme modules (resources, learning, communication, etc.).
     * Non-church audiences keep their module-specific navigation.
     *
     * @param  callable(): list<array{label: string, items: list<array{label: string, href: string, icon: string, active: bool}>}>  $fallback
     * @return list<array{label: string, items: list<array{label: string, href: string, icon: string, active: bool}>}>
     */
    public static function preferChurch(User $user, string $active, callable $fallback): array
    {
        if ($user->isChurch()) {
            return self::church($active, $user);
        }

        return $fallback();
    }

    /**
     * Hub cards on `portal.church` — core CoMiC sections plus accessible modules.
     *
     * @return list<array{label: string, href: string, key: string}>
     */
    public static function churchHubLinks(?User $user = null): array
    {
        $user ??= auth()->user();

        return array_map(
            fn (array $item): array => [
                'label' => $item['label'],
                'href' => $item['href'],
                'key' => $item['key'],
            ],
            array_merge(
                self::coreItems(),
                self::moduleItems($user instanceof User ? $user : null),
            ),
        );
    }

    /**
     * Spec KPI keys shown on the church account home, mapped to ChurchDashboard widget keys.
     *
     * @return array<string, string>
     */
    public static function churchHomeKpiLabels(): array
    {
        return [
            'training_progress' => __('Training Progress'),
            'intervention_progress' => __('Intervention progress'),
            'development_level' => __('Current Level'),
            'team_capacity' => __('Team Capacity'),
            'recommended_actions' => __('Recommended actions'),
            'communication_performance' => __('Communication Performance'),
        ];
    }

    /**
     * @return list<array{label: string, href: string, icon: string, key: string}>
     */
    private static function coreItems(): array
    {
        return [
            [
                'label' => __('Home'),
                'href' => route('portal.church'),
                'icon' => 'layout-dashboard',
                'key' => 'home',
            ],
            [
                'label' => __('CoMiC Profile'),
                'href' => route('portal.church.profile'),
                'icon' => 'building-2',
                'key' => 'profile',
            ],
            [
                'label' => __('Assessment'),
                'href' => route('portal.church.assessments.index'),
                'icon' => 'clipboard-list',
                'key' => 'assessment',
            ],
            [
                'label' => __('Intervention plan'),
                'href' => route('portal.church.interventions.index'),
                'icon' => 'clipboard-list',
                'key' => 'interventions',
            ],
            [
                'label' => __('Journey'),
                'href' => route('portal.church.journey'),
                'icon' => 'compass',
                'key' => 'journey',
            ],
            [
                'label' => __('Infrastructure'),
                'href' => route('portal.church.infrastructure'),
                'icon' => 'laptop',
                'key' => 'infrastructure',
            ],
            [
                'label' => __('Team'),
                'href' => route('portal.church.team.index'),
                'icon' => 'users',
                'key' => 'team',
            ],
            [
                'label' => __('Technology readiness'),
                'href' => route('portal.church.technology'),
                'icon' => 'laptop',
                'key' => 'technology',
            ],
            [
                'label' => __('Communication Passport'),
                'href' => route('portal.church.passport'),
                'icon' => 'file-text',
                'key' => 'passport',
            ],
        ];
    }

    /**
     * Existing church-facing modules under learning / structure / communication.
     *
     * @return list<array{label: string, href: string, icon: string, key: string}>
     */
    private static function moduleItems(?User $user): array
    {
        if ($user === null) {
            return [];
        }

        $items = [
            [
                'label' => __('Training'),
                'href' => route('learning.catalogue'),
                'icon' => 'book-open',
                'key' => 'training',
            ],
            [
                'label' => __('Certification'),
                'href' => route('learning.certificates.index'),
                'icon' => 'file-text',
                'key' => 'certification',
            ],
            [
                'label' => __('Resource Library'),
                'href' => route('resources.index'),
                'icon' => 'book-open',
                'key' => 'resources',
            ],
            [
                'label' => __('Communication toolkit'),
                'href' => route('toolkit.index'),
                'icon' => 'clipboard-list',
                'key' => 'toolkit',
            ],
            [
                'label' => __('Expert support'),
                'href' => route('mentorship.index'),
                'icon' => 'users',
                'key' => 'mentorship',
            ],
            [
                'label' => __('Regional Learning hubs'),
                'href' => route('hubs.index'),
                'icon' => 'building-2',
                'key' => 'hubs',
            ],
        ];

        if (CommunicationAccess::canAny($user, CommunicationPermissions::PROJECTS_VIEW)) {
            $items[] = [
                'label' => __('Communication projects'),
                'href' => route('communication.projects.index'),
                'icon' => 'briefcase',
                'key' => 'projects',
            ];
        }

        if (CommunicationAccess::canAny($user, CommunicationPermissions::CONTENT_VIEW)) {
            $items[] = [
                'label' => __('Content management'),
                'href' => route('communication.content.index'),
                'icon' => 'file-text',
                'key' => 'content',
            ];
        }

        if (CommunicationAccess::canAnyCrisis($user)) {
            $items[] = [
                'label' => __('Crisis management'),
                'href' => route('crisis.index'),
                'icon' => 'shield-check',
                'key' => 'crisis',
            ];
        }

        if ($user->can(ComicPermission::DASHBOARDS_CHURCH)) {
            $items[] = [
                'label' => __('Full CoMiC metrics'),
                'href' => route('comic.church.dashboard'),
                'icon' => 'chart-bar',
                'key' => 'metrics',
            ];
        }

        return $items;
    }

    /**
     * @param  list<array{label: string, href: string, icon: string, key: string}>  $items
     * @return list<array{label: string, href: string, icon: string, active: bool}>
     */
    private static function withActive(array $items, string $active): array
    {
        return array_map(fn (array $item): array => [
            'label' => $item['label'],
            'href' => $item['href'],
            'icon' => $item['icon'],
            'active' => $item['key'] === $active,
        ], $items);
    }

    /**
     * Navigation for CoMiC programme administration pages under portal/admin/comic-*.
     * Oversight first (monitor churches, assessments, reports, programmes); management
     * tools (training courses, assessment framework settings) sit under Tools.
     * Intentionally separate from ME2 Foundation AdminTables (portal.admin), which
     * 404 for CoMiC administrators who are not UserRole::Admin.
     *
     * @return list<array{label: string, items: list<array{label: string, icon: string, href: string, active?: bool}>}>
     */
    public static function admin(string $active = 'home'): array
    {
        $oversight = [
            [
                'label' => __('Home'),
                'icon' => 'layout-dashboard',
                'href' => route('comic.admin.dashboard'),
                'key' => 'home',
            ],
            [
                'label' => __('Churches'),
                'icon' => 'building-2',
                'href' => route('comic.churches.index'),
                'key' => 'churches',
            ],
            [
                'label' => __('Assessments'),
                'icon' => 'clipboard-list',
                'href' => route('portal.admin.comic.assessments.index'),
                'key' => 'comic-assessments',
            ],
            [
                'label' => __('Reports'),
                'icon' => 'file-text',
                'href' => route('comic.reports.index'),
                'key' => 'reports',
            ],
            [
                'label' => __('Programme'),
                'icon' => 'clipboard-list',
                'href' => route('portal.admin.comic.programme.index'),
                'key' => 'comic-programme',
            ],
            [
                'label' => __('Journey'),
                'icon' => 'compass',
                'href' => route('portal.admin.comic.journey.index'),
                'key' => 'comic-journey',
            ],
            [
                'label' => __('Interventions'),
                'icon' => 'clipboard-list',
                'href' => route('portal.admin.comic.interventions.index'),
                'key' => 'comic-interventions',
            ],
        ];

        $tools = [
            [
                'label' => __('Training'),
                'icon' => 'book-open',
                'href' => route('learning.admin.courses.index'),
                'key' => 'training',
            ],
            [
                'label' => __('Assessment settings'),
                'icon' => 'settings',
                'href' => route('portal.admin.comic.framework'),
                'key' => 'comic-assessment',
            ],
            [
                'label' => __('Workspace'),
                'icon' => 'layout-dashboard',
                'href' => route('comic.workspace'),
                'key' => 'workspace',
            ],
        ];

        // Hide Training when the signed-in user cannot open course management.
        $user = auth()->user();
        if ($user instanceof User && ! LearningAccess::canManage($user)) {
            $tools = array_values(array_filter(
                $tools,
                fn (array $item): bool => $item['key'] !== 'training',
            ));
        }

        $markActive = function (array $items) use ($active): array {
            return array_map(fn (array $item): array => [
                'label' => $item['label'],
                'icon' => $item['icon'],
                'href' => $item['href'],
                'active' => $item['key'] === $active
                    || ($active === 'dashboard' && $item['key'] === 'home'),
            ], $items);
        };

        return [
            [
                'label' => __('Oversight'),
                'items' => $markActive($oversight),
            ],
            [
                'label' => __('Tools'),
                'items' => $markActive($tools),
            ],
        ];
    }

    /**
     * @return list<array{label: string, items: list<array{label: string, href: string, icon: string, active: bool}>}>
     */
    public static function shared(): array
    {
        return [[
            'label' => __('CoMiC'),
            'items' => [[
                'label' => __('Shared report'),
                'href' => url()->current(),
                'icon' => 'file-text',
                'active' => true,
            ]],
        ]];
    }

    /**
     * @return list<array{label: string, items: list<array{label: string, href: string, icon: string, active: bool}>}>
     */
    public static function sharedPassport(): array
    {
        return [[
            'label' => 'CoMiC',
            'items' => [[
                'label' => __('Communication Passport'),
                'href' => url()->current(),
                'icon' => 'file-text',
                'active' => true,
            ]],
        ]];
    }
}
