<?php

namespace App\Communication;

use App\Comic\Access\ComicPermission;
use App\Models\User;
use App\Support\Comic\ComicNavigation;

class Navigation
{
    /**
     * @return list<array{label: string, items: list<array{label: string, href: string, icon: string, active: bool}>}>
     */
    public static function groups(User $user, string $active): array
    {
        return ComicNavigation::preferChurch($user, $active, fn (): array => [[
            'label' => __('Communication'),
            'items' => collect(self::items($user))
                ->map(fn (array $item): array => [
                    'label' => $item['label'],
                    'href' => $item['href'],
                    'icon' => $item['icon'],
                    'active' => $item['key'] === $active,
                ])
                ->all(),
        ]]);
    }

    /**
     * @return list<array{label: string, href: string, icon: string, key: string}>
     */
    public static function churchHomeItems(User $user): array
    {
        return array_merge([
            [
                'label' => __('Home'),
                'href' => route('portal.church'),
                'icon' => 'layout-dashboard',
                'key' => 'home',
            ],
        ], self::items($user));
    }

    /**
     * @return list<array{label: string, href: string, icon: string, key: string}>
     */
    public static function items(User $user): array
    {
        $items = [];

        if (Access::canAny($user, Permissions::PROJECTS_VIEW)) {
            $items[] = [
                'label' => __('Projects'),
                'href' => route('communication.projects.index'),
                'icon' => 'briefcase',
                'key' => 'projects',
            ];
        }

        if (Access::canAny($user, Permissions::CONTENT_VIEW)) {
            $items[] = [
                'label' => __('Content'),
                'href' => route('communication.content.index'),
                'icon' => 'file-text',
                'key' => 'content',
            ];
            $items[] = [
                'label' => __('Calendar'),
                'href' => route('communication.content.calendar'),
                'icon' => 'calendar-check',
                'key' => 'calendar',
            ];
            $items[] = [
                'label' => __('Archive'),
                'href' => route('communication.content.archive'),
                'icon' => 'clipboard-list',
                'key' => 'archive',
            ];
        }

        if (Access::canAnyCrisis($user)) {
            $items[] = [
                'label' => __('Crisis'),
                'href' => route('crisis.index'),
                'icon' => 'shield-check',
                'key' => 'crisis',
            ];
        }

        if (config('ai.assistant_enabled') && $user->can(ComicPermission::AI_USE)) {
            $items[] = [
                'label' => __('AI assistant'),
                'href' => route('communication.ai.index'),
                'icon' => 'sparkles',
                'key' => 'ai',
            ];
        }

        if (Access::canAny($user, Permissions::CONTENT_VIEW)) {
            $items[] = [
                'label' => __('Audience analysis'),
                'href' => route('communication.audience.index'),
                'icon' => 'users',
                'key' => 'audience',
            ];
        }

        if (Access::canAny($user, Permissions::TEAM_MANAGE)) {
            $items[] = [
                'label' => __('Team access'),
                'href' => route('communication.team.index'),
                'icon' => 'users',
                'key' => 'team',
            ];
        }

        return $items;
    }
}
