<?php

namespace App\Comic\Content;

use Illuminate\Support\Facades\Route;

class ComicCallsToAction
{
    /**
     * @return list<array{label: string, href: string, icon: string}>
     */
    public static function primary(): array
    {
        return [
            self::action('Assess Your Church', self::assessmentHref(), 'clipboard-list'),
            self::action('Register Your Church', route('register.church'), 'building-2'),
            self::action('Join a Training', route('learning.catalogue'), 'graduation-cap'),
            self::action('Access Resources', route('resources.index'), 'book-open'),
            self::action('Partner with CoMiC', self::partnershipHref(), 'handshake'),
        ];
    }

    /**
     * @return list<array{label: string, href: string, icon: string}>
     */
    public static function supporting(): array
    {
        return [
            self::action('Request Support', route('mentorship.index'), 'heart-handshake'),
            self::action('Become a Mentor', route('mentorship.index').'#mentor', 'users'),
            self::action('Join the CoMiC Network', route('comic.join'), 'compass'),
            self::action('Internships', route('comic.internships.create'), 'briefcase'),
        ];
    }

    /**
     * @return list<array{label: string, href: string, icon: string}>
     */
    public static function all(): array
    {
        return [...self::primary(), ...self::supporting()];
    }

    /**
     * @return array{label: string, href: string, icon: string}
     */
    private static function action(string $label, string $href, string $icon): array
    {
        return [
            'label' => __($label),
            'href' => $href,
            'icon' => $icon,
        ];
    }

    private static function assessmentHref(): string
    {
        return route('comic.assess');
    }

    private static function partnershipHref(): string
    {
        foreach (['comic.partnerships.create', 'comic.partner', 'partnerships.create', 'comic.partnership.create'] as $name) {
            if (Route::has($name)) {
                return route($name);
            }
        }

        return route('partner');
    }
}
