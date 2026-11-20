<?php

namespace App\Entrepreneurship\Support;

final class EntrepreneurshipAdminNavigation
{
    /**
     * @return list<array{label: string, items: list<array{label: string, icon: string, href: string, active: bool}>}>
     */
    public static function groups(string $active): array
    {
        return [[
            'label' => __('Entrepreneurship'),
            'items' => [
                [
                    'label' => __('Applications'),
                    'icon' => 'inbox',
                    'href' => route('portal.admin.entrepreneurship.applications.index'),
                    'active' => $active === 'applications' || $active === 'support',
                ],
                [
                    'label' => __('Scoring'),
                    'icon' => 'sparkles',
                    'href' => route('portal.admin.entrepreneurship.scoring'),
                    'active' => $active === 'scoring',
                ],
                [
                    'label' => __('Website content'),
                    'icon' => 'file-text',
                    'href' => route('portal.admin.entrepreneurship.content'),
                    'active' => $active === 'content',
                ],
                [
                    'label' => __('Impact indicators'),
                    'icon' => 'chart-bar',
                    'href' => route('portal.admin.entrepreneurship.impact'),
                    'active' => $active === 'impact',
                ],
                [
                    'label' => __('Application settings'),
                    'icon' => 'settings',
                    'href' => route('portal.admin.entrepreneurship.settings'),
                    'active' => $active === 'settings',
                ],
                [
                    'label' => __('Mentors'),
                    'icon' => 'users',
                    'href' => route('portal.admin.entrepreneurship.mentors.index'),
                    'active' => $active === 'mentors',
                ],
            ],
        ]];
    }
}
