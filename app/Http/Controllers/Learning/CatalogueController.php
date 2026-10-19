<?php

namespace App\Http\Controllers\Learning;

use App\Enums\Learning\CourseStatus;
use App\Http\Controllers\Controller;
use App\Models\Learning\Course;
use App\Models\Learning\CourseCategory;
use App\Models\Learning\Enrollment;
use App\Support\Learning\LearningAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = $request->string('category')->toString();
        $assessmentKey = $request->string('assessment')->toString();

        $courses = Course::query()
            ->published()
            ->with(['category', 'tags'])
            ->withCount('enrollments')
            ->when($categorySlug !== '', fn ($query) => $query->whereHas(
                'category',
                fn ($category) => $category->where('slug', $categorySlug),
            ))
            ->when($assessmentKey !== '', fn ($query) => $query->forAssessmentCategory($assessmentKey))
            ->orderBy('title')
            ->get();

        return view('learning.catalogue', [
            'courses' => $courses,
            'categories' => CourseCategory::query()->orderBy('name')->get(),
            'categorySlug' => $categorySlug,
            'assessmentKey' => $assessmentKey,
        ]);
    }

    public function show(Request $request, Course $course): View
    {
        $user = $this->user();
        $enrollment = $user
            ? Enrollment::query()->where('course_id', $course->id)->where('user_id', $user->id)->first()
            : null;

        $visible = $course->status === CourseStatus::Published
            || ($user && LearningAccess::canManage($user))
            || $enrollment !== null;

        abort_unless($visible, 404);

        $course->load(['category', 'tags', 'trainers', 'lessons', 'quizzes', 'assignments']);

        return view('learning.course', [
            'course' => $course,
            'enrollment' => $enrollment,
            'canRegister' => $user && LearningAccess::canParticipate($user) && $course->status === CourseStatus::Published,
        ]);
    }
}
