<?php

use Illuminate\Support\Facades\Lang;

test('every CoMiC interface translation key exists in Kiswahili', function () {
    $directories = [
        'resources/views/comic',
        'resources/views/pages/comic',
        'resources/views/pages/portal/comic',
        'resources/views/learning',
        'resources/views/resources',
        'resources/views/toolkit',
        'resources/views/mentorship',
        'resources/views/hubs',
        'resources/views/geography',
        'resources/views/components/geography',
        'resources/views/components/comic',
        'resources/views/components/communication',
        'resources/views/components/notifications',
        'resources/views/pages/communication',
        'resources/views/pages/crisis',
        'resources/views/acceleration',
        'resources/views/notifications',
        'resources/views/events',
        'resources/views/feedback',
        'resources/views/impact',
        'resources/views/partnerships',
        'resources/views/network',
        'resources/views/search',
    ];
    $files = [
        'resources/views/pages/portal/church.blade.php',
        'resources/views/pages/portal/church-profile.blade.php',
        'resources/views/pages/portal/church-profile-edit.blade.php',
        'resources/views/pages/portal/register-church.blade.php',
    ];

    foreach ($directories as $directory) {
        $root = base_path($directory);
        if (! is_dir($root)) {
            continue;
        }
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
        foreach ($iterator as $file) {
            if ($file->isFile() && str_ends_with($file->getFilename(), '.blade.php')) {
                $files[] = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname());
            }
        }
    }

    $phpRoots = [
        app_path('Comic'),
        app_path('Crisis'),
        app_path('Communication'),
        app_path('Mentorship'),
        app_path('Partnerships'),
        app_path('Enums'),
        app_path('Notifications/Comic'),
        app_path('Ai'),
        app_path('Search'),
        app_path('Infrastructure'),
    ];
    foreach ($phpRoots as $root) {
        if (! is_dir($root)) {
            continue;
        }
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
        foreach ($iterator as $file) {
            if (! $file->isFile() || ! str_ends_with($file->getFilename(), '.php')) {
                continue;
            }
            $relative = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname());
            if (preg_match('/UserRole|ChildStatus|DonationStatus|SponsorshipStatus|Sponsor|Donor|Donation|Beneficiary/', $relative)) {
                continue;
            }
            $files[] = $relative;
        }
    }

    $pattern = '/__\(\s*\'((?:\\\\\'|[^\'])*)\'|__\(\s*"((?:\\\\"|[^"])*)"/s';
    $missing = [];

    foreach (array_unique($files) as $relative) {
        $contents = file_get_contents(base_path($relative));
        if ($contents === false || ! preg_match_all($pattern, $contents, $matches, PREG_SET_ORDER)) {
            continue;
        }
        foreach ($matches as $match) {
            $raw = ($match[1] ?? '') !== '' ? $match[1] : ($match[2] ?? '');
            $key = str_replace(['\\\'', '\\"', '\\\\'], ["'", '"', '\\'], $raw);
            if ($key === '' || Lang::has($key, 'sw')) {
                continue;
            }
            $missing[] = $key.' ('.$relative.')';
        }
    }

    foreach (array_merge(
        config('mentorship.areas'),
        config('mentorship.capacities'),
        config('mentorship.availability'),
    ) as $label) {
        if (! Lang::has($label, 'sw')) {
            $missing[] = $label.' (config/mentorship.php)';
        }
    }

    foreach ([
        'Hello!',
        'Whoops!',
        'Regards,',
        'All rights reserved.',
        "If you're having trouble clicking the \":actionText\" button, copy and paste the URL below\ninto your web browser:",
    ] as $key) {
        if (! Lang::has($key, 'sw')) {
            $missing[] = $key.' (mail)';
        }
    }

    expect($missing)->toBe([]);
});
