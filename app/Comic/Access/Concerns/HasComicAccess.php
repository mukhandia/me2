<?php

namespace App\Comic\Access\Concerns;

use App\Comic\Access\ComicAccessRole;
use App\Comic\Access\ComicRoleAssignment;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

trait HasComicAccess
{
    public function comicRoleAssignments(): HasMany
    {
        return $this->hasMany(ComicRoleAssignment::class);
    }

    public function allows(string $permission): bool
    {
        if ($this->role?->allows($permission) ?? false) {
            return true;
        }

        if (! Schema::hasTable('comic_role_assignments')) {
            return false;
        }

        foreach ($this->comicRoleAssignments as $assignment) {
            if ($assignment->role instanceof ComicAccessRole && $assignment->role->allows($permission)) {
                return true;
            }
        }

        return false;
    }

    public function homeRouteName(): string
    {
        if (Schema::hasTable('comic_role_assignments') && $this->comicRoleAssignments->isNotEmpty()) {
            return 'comic.workspace';
        }

        return $this->role?->homeRouteName() ?? 'home';
    }
}
