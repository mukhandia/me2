<?php

namespace App\Comic\Access\Middleware;

use App\Comic\Access\ComicScope;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureComicMember
{
    public function __construct(private ComicScope $scope) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User) {
            abort(404);
        }

        if ($this->scope->seesAll($user) || $user->comicRoleAssignments()->exists()) {
            return $next($request);
        }

        abort(404);
    }
}
