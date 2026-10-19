<?php

namespace App\Policies\Communication\Concerns;

use App\Communication\Access;
use App\Models\User;

trait AuthorizesScopedRecord
{
    protected function allows(User $user, string $permission, object $record): bool
    {
        $churchId = isset($record->church_id) ? ($record->church_id === null ? null : (int) $record->church_id) : null;
        $hubId = isset($record->hub_id) ? ($record->hub_id === null ? null : (int) $record->hub_id) : null;

        return Access::allows($user, $permission, $churchId, $hubId);
    }
}
