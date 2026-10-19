<?php

namespace App\Comic\Access\Middleware;

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicRole;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureComicPermission
{
    /**
     * Allow the request when the user holds any of the named permissions.
     * Guests are allowed only for public visitor permissions. Everyone else
     * receives 404, matching the existing private portal.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $names = collect($permissions)
            ->flatMap(fn (string $permission) => explode(',', $permission))
            ->map(fn (string $permission) => trim($permission))
            ->filter()
            ->values();

        $user = $request->user();

        if (! $user instanceof User) {
            $guestAllowed = $names->contains(fn (string $permission) => ComicPermission::isNamed($permission)
                && ComicRole::guestAllows($permission));

            abort_unless($guestAllowed, 404);

            return $next($request);
        }

        $allowed = $names->contains(fn (string $permission) => $user->can($permission));

        abort_unless($allowed, 404);

        return $next($request);
    }
}
