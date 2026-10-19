<?php

namespace App\Comic\Access;

use App\Comic\Access\Middleware\EnsureComicMember;
use App\Comic\Access\Middleware\EnsureComicPermission;
use App\Models\Church;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class ComicAccessServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app['router']->aliasMiddleware('comic.permission', EnsureComicPermission::class);
        $this->app['router']->aliasMiddleware('comic.member', EnsureComicMember::class);

        Gate::before(function ($user, string $ability) {
            if (! $user instanceof User || ! ComicPermission::isNamed($ability)) {
                return null;
            }

            return $user->allows($ability);
        });

        Gate::define('comic.scope.church', function (User $user, Church $church): bool {
            if (! $user->can(ComicPermission::CHURCHES_VIEW) && ! $user->can(ComicPermission::CHURCH_PROFILE_MANAGE)) {
                return false;
            }

            return app(ComicScope::class)->allowsChurch($user, (int) $church->id);
        });

        Gate::define('comic.scope.region', function (User $user, int $regionId): bool {
            return app(ComicScope::class)->allowsRegion($user, $regionId);
        });
    }
}
