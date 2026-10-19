<?php

namespace App\Geography\Support;

use App\Geography\Authorization\StructureAccess;
use App\Models\User;

class StructureNav
{
    /**
     * @return list<array{label: string, items: list<array{label: string, href: string, icon: string, active: bool}>}>
     */
    public static function groups(User $user, string $active): array
    {
        $items = [
            [
                'label' => 'Learning hubs',
                'href' => route('hubs.index'),
                'icon' => 'building-2',
                'key' => 'hubs',
            ],
            [
                'label' => 'Resource library',
                'href' => route('resources.index'),
                'icon' => 'book-open',
                'key' => 'resources',
            ],
            [
                'label' => 'Toolkit',
                'href' => route('toolkit.index'),
                'icon' => 'clipboard-list',
                'key' => 'toolkit',
            ],
            [
                'label' => 'Mentorship',
                'href' => route('mentorship.index'),
                'icon' => 'users',
                'key' => 'mentorship',
            ],
        ];

        if (app(StructureAccess::class)->manage($user)) {
            array_unshift($items, [
                'label' => 'Geography',
                'href' => route('geography.index'),
                'icon' => 'map-pin',
                'key' => 'geography',
            ]);
        }

        return [[
            'label' => 'CoMiC structure',
            'items' => array_map(fn (array $item) => [
                'label' => $item['label'],
                'href' => $item['href'],
                'icon' => $item['icon'],
                'active' => $item['key'] === $active,
            ], $items),
        ]];
    }
}
