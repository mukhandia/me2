<?php

namespace App\Policies;

use App\Comic\ComicAccess;
use App\Comic\ComicProgrammeAccess;
use App\Models\ComicPassportShare;
use App\Models\User;

class ComicPassportSharePolicy
{
    public function __construct(private ComicAccess $access) {}

    public function view(User $user, ComicPassportShare $share): bool
    {
        return $this->access->viewPassportShare($user, $share);
    }

    public function delete(User $user, ComicPassportShare $share): bool
    {
        $share->loadMissing('church');

        return $share->church !== null && app(ComicProgrammeAccess::class)->sharePassport($user, $share->church);
    }
}
