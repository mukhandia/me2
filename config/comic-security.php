<?php

$roles = static function (string $value): array {
    return array_values(array_filter(array_map(
        trim(...),
        explode(',', $value),
    )));
};

return [

    /*
    | Two-factor authentication is optional until a role is listed here.
    | COMIC_2FA_REQUIRED_ROLES makes TOTP mandatory for those CoMiC roles
    | (for example super_administrator,comic_administrator).
    | COMIC_2FA_REQUIRED_PORTAL_ROLES does the same for users.role values
    | such as admin.
    */
    'two_factor' => [
        'issuer' => env('TWO_FACTOR_ISSUER', 'CoMiC'),
        'required_comic_roles' => $roles((string) env('COMIC_2FA_REQUIRED_ROLES', 'super_administrator,comic_administrator')),
        'required_portal_roles' => $roles((string) env('COMIC_2FA_REQUIRED_PORTAL_ROLES', '')),
        'digits' => 6,
        'period' => 30,
        'window' => 1,
    ],

    'login' => [
        'max_attempts' => (int) env('LOGIN_MAX_ATTEMPTS', 5),
        'decay_seconds' => (int) env('LOGIN_DECAY_SECONDS', 60),
    ],

    'policies' => [
        'privacy_version' => env('PRIVACY_POLICY_VERSION', '2026-10-21'),
        'processing_version' => env('DATA_PROCESSING_VERSION', '2026-10-21'),
    ],

    'locales' => ['en', 'sw'],

];
