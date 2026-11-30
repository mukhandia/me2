<?php

namespace App\Entrepreneurship\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEntrepreneurshipAdmin
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            abort(404);
        }

        if (! $user->hasRole(UserRole::Admin)) {
            abort(403, __('Unauthorized'));
        }

        return $next($request);
    }
}
