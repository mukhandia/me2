<?php

namespace App\Http\Middleware;

use App\Support\Learning\LearningAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanManageLearning
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(LearningAccess::canManage($request->user()), 403);

        return $next($request);
    }
}
