<?php

namespace App\Mentorship\Support;

use App\Comic\Access\ComicRole;

class SupportRoles
{
    /**
     * Directory capacities that already exist as CoMiC roles.
     *
     * @return list<string>
     */
    public static function available(): array
    {
        $defined = config('mentorship.support_roles', []);
        $cases = array_map(fn (ComicRole $role) => $role->value, ComicRole::cases());

        return array_values(array_intersect($defined, $cases));
    }
}
