<?php

namespace App\Comic\Access;

use App\Models\User;

class ComicNavigation
{
    /**
     * @return list<array{label: string, items: list<array{label: string, icon: string, href: string, active?: bool}>}>
     */
    public static function groups(User $user, string $active): array
    {
        $items = [
            [
                'label' => __('Workspace'),
                'icon' => 'layout-dashboard',
                'href' => route('comic.workspace'),
                'active' => $active === 'workspace',
            ],
        ];

        if ($user->can(ComicPermission::DASHBOARDS_CHURCH)) {
            $items[] = [
                'label' => __('Church dashboard'),
                'icon' => 'layout-dashboard',
                'href' => route('comic.church.dashboard'),
                'active' => $active === 'church-dashboard',
            ];
        }

        if ($user->can(ComicPermission::DASHBOARDS_COMIC)) {
            $items[] = [
                'label' => __('Administrator dashboard'),
                'icon' => 'chart-bar',
                'href' => route('comic.admin.dashboard'),
                'active' => $active === 'admin-dashboard',
            ];
        }

        if ($user->can(ComicPermission::CHURCHES_VIEW) || $user->can(ComicPermission::CHURCH_PROFILE_MANAGE)) {
            $items[] = [
                'label' => __('Churches'),
                'icon' => 'building-2',
                'href' => route('comic.churches.index'),
                'active' => $active === 'churches',
            ];
        }

        if ($user->can(ComicPermission::REPORTS_VIEW)) {
            $items[] = [
                'label' => __('Reports'),
                'icon' => 'file-text',
                'href' => route('comic.reports.index'),
                'active' => $active === 'reports',
            ];
        }

        if ($user->can(ComicPermission::PLATFORM_MANAGE)) {
            $items[] = [
                'label' => __('CoMiC Settings'),
                'icon' => 'settings',
                'href' => route('comic.settings'),
                'active' => $active === 'settings',
            ];
        }

        if ($user->can(ComicPermission::NETWORK_MANAGE)) {
            $items[] = [
                'label' => __('Network applications'),
                'icon' => 'users',
                'href' => route('comic.network.index'),
                'active' => $active === 'network',
            ];
        }

        if ($user->can(ComicPermission::PARTNERSHIPS_MANAGE)) {
            $items[] = [
                'label' => __('Partnerships'),
                'icon' => 'handshake',
                'href' => route('comic.partnerships.index'),
                'active' => $active === 'partnerships',
            ];
        }

        if ($user->can(ComicPermission::CASE_STUDIES_MANAGE)) {
            $items[] = [
                'label' => __('Case studies'),
                'icon' => 'file-text',
                'href' => route('comic.case-studies.manage'),
                'active' => $active === 'case-studies',
            ];
        }

        if ($user->can(ComicPermission::ACCELERATION_MANAGE)) {
            $items[] = [
                'label' => __('Acceleration'),
                'icon' => 'sparkles',
                'href' => route('comic.acceleration.manage'),
                'active' => $active === 'acceleration',
            ];
        }

        if ($user->can(ComicPermission::PAYMENTS_MANAGE) || $user->can(ComicPermission::PAYMENTS_REPORT)) {
            $items[] = [
                'label' => __('Paid services'),
                'icon' => 'file-text',
                'href' => $user->can(ComicPermission::PAYMENTS_MANAGE)
                    ? route('comic.payments.offerings.index')
                    : route('comic.payments.revenue'),
                'active' => $active === 'payments',
            ];
        }

        $items[] = [
            'label' => __('My purchases'),
            'icon' => 'file-text',
            'href' => route('comic.purchases.index'),
            'active' => $active === 'purchases',
        ];

        if ($user->can(ComicPermission::ROLES_ASSIGN)) {
            $items[] = [
                'label' => __('Roles'),
                'icon' => 'shield-check',
                'href' => route('comic.roles.index'),
                'active' => $active === 'roles',
            ];
        }

        $items[] = [
            'label' => __('Public page'),
            'icon' => 'compass',
            'href' => route('comic.public'),
            'active' => $active === 'public',
        ];

        return [
            [
                'label' => __('CoMiC'),
                'items' => $items,
            ],
        ];
    }
}
