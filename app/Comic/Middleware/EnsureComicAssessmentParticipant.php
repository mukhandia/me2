<?php

namespace App\Comic\Middleware;

use App\Comic\ComicAccess;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Church assessment routes accept assessments.submit, assessments.manage,
 * or an existing ME2 church account. Guests and other portal roles get 404.
 */
class EnsureComicAssessmentParticipant
{
    public function __construct(private ComicAccess $access) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user instanceof User && $this->access->takeAssessment($user), 404);

        return $next($request);
    }
}
