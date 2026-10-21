<?php

namespace App\Support\Comic;

use App\Support\Admin\AdminTables;

class ComicNavigation
{
    /**
     * @return list<array{label: string, items: list<array{label: string, href: string, icon: string, active: bool}>}>
     */
    /**
     * Canonical navigation for the unified Church Dashboard hub
     * (`portal.church`): portal home/profile plus every CoMiC church
     * section that lives under the `portal/church` prefix. All church
     * controllers should use this instead of building their own nav.
     */
    public static function church(string $active): array
    {
        return [[
            'label' => __('Church Dashboard'),
            'items' => [
                [
                    'label' => __('Home'),
                    'href' => route('portal.church'),
                    'icon' => 'layout-dashboard',
                    'active' => $active === 'home',
                ],
                [
                    'label' => __('CoMiC Profile'),
                    'href' => route('portal.church.profile'),
                    'icon' => 'building-2',
                    'active' => $active === 'profile',
                ],
                [
                    'label' => __('Assessment'),
                    'href' => route('portal.church.assessments.index'),
                    'icon' => 'clipboard-list',
                    'active' => $active === 'assessment',
                ],
                [
                    'label' => __('Intervention plan'),
                    'href' => route('portal.church.interventions.index'),
                    'icon' => 'clipboard-list',
                    'active' => $active === 'interventions',
                ],
                [
                    'label' => __('Journey'),
                    'href' => route('portal.church.journey'),
                    'icon' => 'compass',
                    'active' => $active === 'journey',
                ],
                [
                    'label' => __('Infrastructure'),
                    'href' => route('portal.church.infrastructure'),
                    'icon' => 'laptop',
                    'active' => $active === 'infrastructure',
                ],
                [
                    'label' => __('Team'),
                    'href' => route('portal.church.team.index'),
                    'icon' => 'users',
                    'active' => $active === 'team',
                ],
                [
                    'label' => __('Technology readiness'),
                    'href' => route('portal.church.technology'),
                    'icon' => 'laptop',
                    'active' => $active === 'technology',
                ],
                [
                    'label' => __('Communication Passport'),
                    'href' => route('portal.church.passport'),
                    'icon' => 'file-text',
                    'active' => $active === 'passport',
                ],
            ],
        ]];
    }

    /**
     * @return list<array{label: string, items: list<array{label: string, icon: string, href: string, active?: bool}>}>
     */
    public static function admin(string $active = 'comic-assessment'): array
    {
        return AdminTables::navGroups($active);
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
