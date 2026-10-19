<?php

namespace App\Http\Middleware;

use App\Models\Learning\Course;
use App\Support\Learning\LearningAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanTrainCourse
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $course = $request->route('course');

        abort_unless($course instanceof Course, 404);
        abort_unless(LearningAccess::canTrainCourse($request->user(), $course), 403);

        return $next($request);
    }
}
