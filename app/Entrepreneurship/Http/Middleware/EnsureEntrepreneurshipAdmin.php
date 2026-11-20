<?php

namespace App\Entrepreneurship\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEntrepreneurshipAdmin
{
    /**
     * Entrepreneurship admin tools return 403 Unauthorized instead of a
     * disguised 404, so staff links are honest about access control.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->hasRole(UserRole::Admin)) {
            abort(403, __('Unauthorized'));
        }

        return $next($request);
    }
}
