<?php

namespace App\Support\Comic;

use App\Support\Admin\AdminTables;

class ComicNavigation
{
    /**
     * @return list<array{label: string, items: list<array{label: string, href: string, icon: string, active: bool}>}>
     */
    public static function church(string $active): array
    {
        return [[
            'label' => 'Church',
            'items' => [
                [
                    'label' => 'Home',
                    'href' => route('portal.church'),
                    'icon' => 'layout-dashboard',
                    'active' => $active === 'home',
                ],
                [
                    'label' => 'Assessment',
                    'href' => route('portal.church.assessments.index'),
                    'icon' => 'clipboard-list',
                    'active' => $active === 'assessment',
                ],
                [
                    'label' => 'Intervention plan',
                    'href' => route('portal.church.interventions.index'),
                    'icon' => 'clipboard-list',
                    'active' => $active === 'interventions',
                ],
                [
                    'label' => 'Journey',
                    'href' => route('portal.church.journey'),
                    'icon' => 'compass',
                    'active' => $active === 'journey',
                ],
                [
                    'label' => 'Infrastructure',
                    'href' => route('portal.church.infrastructure'),
                    'icon' => 'laptop',
                    'active' => $active === 'infrastructure',
                ],
                [
                    'label' => 'Team',
                    'href' => route('portal.church.team.index'),
                    'icon' => 'users',
                    'active' => $active === 'team',
                ],
                [
                    'label' => 'Technology readiness',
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
            'label' => 'CoMiC',
            'items' => [[
                'label' => 'Shared report',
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
