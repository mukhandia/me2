<?php

namespace App\Http\Controllers\Portal\Concerns;

use App\Comic\Access\ComicScope;
use App\Models\Church;
use App\Models\User;

trait ResolvesComicChurch
{
    protected function churchFor(User $user): Church
    {
        $church = $user->churchProfile;

        if ($church !== null) {
            return $church;
        }

        $assignedId = app(ComicScope::class)->churchIds($user)[0] ?? null;

        if ($assignedId) {
            $assigned = Church::query()->find($assignedId);

            if ($assigned !== null) {
                return $assigned;
            }
        }

        return $user->churchProfile()->create([
            'name' => $user->name,
            'contact_person' => $user->name,
            'status' => 'active',
        ]);
    }
}
