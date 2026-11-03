<?php

namespace App\Comic\Middleware;

use App\Comic\ComicProgrammeAccess;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Church intervention and journey pages. Guests and other portal roles get 404.
 */
class EnsureComicChurchProgramme
{
    public function __construct(private ComicProgrammeAccess $access) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user instanceof User && $this->access->usesChurchPortal($user), 404);

        return $next($request);
    }
}
