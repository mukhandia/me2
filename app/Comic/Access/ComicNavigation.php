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
                'label' => 'Workspace',
                'icon' => 'layout-dashboard',
                'href' => route('comic.workspace'),
                'active' => $active === 'workspace',
            ],
        ];

        if ($user->can(ComicPermission::CHURCHES_VIEW) || $user->can(ComicPermission::CHURCH_PROFILE_MANAGE)) {
            $items[] = [
                'label' => 'Churches',
                'icon' => 'building-2',
                'href' => route('comic.churches.index'),
                'active' => $active === 'churches',
            ];
        }

        if ($user->can(ComicPermission::ROLES_ASSIGN)) {
            $items[] = [
                'label' => 'Roles',
                'icon' => 'shield-check',
                'href' => route('comic.roles.index'),
                'active' => $active === 'roles',
            ];
        }

        $items[] = [
            'label' => 'Public page',
            'icon' => 'compass',
            'href' => route('comic.public'),
            'active' => $active === 'public',
        ];

        return [
            [
                'label' => 'CoMiC',
                'items' => $items,
            ],
        ];
    }
}
