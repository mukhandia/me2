<?php

namespace App\Comic\Access;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Built-in roles use their code defaults until an administrator saves a profile.
 * A saved profile, including an empty permission list, replaces those defaults.
 * The super administrator stays on full access so the platform cannot be locked.
 */
class ComicPermissionMap
{
    /**
     * @param  list<string>  $defaults
     */
    public function allows(string $roleKey, string $permission, array $defaults): bool
    {
        $granted = $this->granted($roleKey, $defaults);

        return in_array('*', $granted, true) || in_array($permission, $granted, true);
    }

    /**
     * @param  list<string>  $defaults
     * @return list<string>
     */
    public function granted(string $roleKey, array $defaults): array
    {
        if ($roleKey === ComicRole::SuperAdministrator->value) {
            return ['*'];
        }

        $configured = $this->configured($roleKey);

        return $configured ?? array_values($defaults);
    }

    /**
     * @return list<string>|null
     */
    public function configured(string $roleKey): ?array
    {
        if (! Schema::hasTable('comic_role_profiles')) {
            return null;
        }

        $permissions = DB::table('comic_role_profiles')->where('role_key', $roleKey)->value('permissions');

        if (is_array($permissions)) {
            $decoded = $permissions;
        } elseif (is_string($permissions)) {
            $decoded = json_decode($permissions, true);
        } else {
            return null;
        }

        if (! is_array($decoded)) {
            return [];
        }

        return array_values(array_filter($decoded, is_string(...)));
    }
}
