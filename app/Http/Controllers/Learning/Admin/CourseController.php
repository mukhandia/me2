<?php

namespace App\Http\Controllers\Learning\Admin;

use App\Enums\Learning\CourseStatus;
use App\Enums\Learning\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\SaveCourseRequest;
use App\Models\ComicCategory;
use App\Models\Learning\AssignmentSubmission;
use App\Models\Learning\Course;
use App\Models\Learning\CourseCategory;
use App\Models\Learning\CourseTag;
use App\Models\Learning\Trainer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::query()
            ->with('category')
            ->withCount([
                'enrollments',
                'enrollments as completed_enrollments_count' => fn ($query) => $query->where('status', EnrollmentStatus::Completed),
            ])
            ->orderBy('title')
            ->get();

        return view('learning.admin.courses.index', [
            'courses' => $courses,
        ]);
    }

    public function create(): View
    {
        return view('learning.admin.courses.form', [
            'course' => new Course([
                'status' => CourseStatus::Draft,
                'lessons_required_percent' => 100,
                'quiz_pass_score' => 70,
                'require_quiz_pass' => true,
            ]),
            'categories' => CourseCategory::query()->orderBy('name')->get(),
            'tags' => CourseTag::query()->orderBy('name')->get(),
            'trainers' => Trainer::query()->orderBy('name')->get(),
        ]);
    }

    public function store(SaveCourseRequest $request): RedirectResponse
    {
        $course = new Course($this->attributes($request));
        $course->slug = Course::uniqueSlug($course->title);
        $course->created_by = $request->user()->id;
        $this->applyPublication($course, $request);
        $course->save();
        $this->syncTaxonomy($course, $request);

        return redirect()
            ->route('learning.admin.courses.edit', $course)
            ->with('status', 'Course created.');
    }

    public function edit(Course $course): View
    {
        $course->load([
            'tags',
            'trainers',
            'lessons.resources',
            'quizzes.questions',
            'assignments',
        ]);

        $submissions = AssignmentSubmission::query()
            ->whereIn('assignment_id', $course->assignments->modelKeys())
            ->with(['assignment', 'enrollment.user'])
            ->latest('submitted_at')
            ->get();

        return view('learning.admin.courses.form', [
            'course' => $course,
            'categories' => CourseCategory::query()->orderBy('name')->get(),
            'tags' => CourseTag::query()->orderBy('name')->get(),
            'trainers' => Trainer::query()->orderBy('name')->get(),
            'submissions' => $submissions,
        ]);
    }

    public function update(SaveCourseRequest $request, Course $course): RedirectResponse
    {
        $course->fill($this->attributes($request, $course));

        if ($course->status !== CourseStatus::Archived) {
            $this->applyPublication($course, $request);
        }

        $course->save();
        $this->syncTaxonomy($course, $request);

        return redirect()
            ->route('learning.admin.courses.edit', $course)
            ->with('status', 'Course updated.');
    }

    public function archive(Course $course): RedirectResponse
    {
        $course->archive();

        return redirect()
            ->route('learning.admin.courses.edit', $course)
            ->with('status', 'Course archived.');
    }

    public function restore(Course $course): RedirectResponse
    {
        $course->restoreToPublished();

        return redirect()
            ->route('learning.admin.courses.edit', $course)
            ->with('status', 'Course published again.');
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(SaveCourseRequest $request, ?Course $existing = null): array
    {
        $status = $existing?->status === CourseStatus::Archived
            ? CourseStatus::Archived
            : CourseStatus::from($request->string('status')->toString());

        return [
            'category_id' => $request->input('category_id') ?: null,
            'title' => $request->string('title')->toString(),
            'summary' => $request->input('summary'),
            'description' => $request->input('description'),
            'programme_label' => $request->input('programme_label'),
            'status' => $status,
            'delivery_mode' => $request->string('delivery_mode')->toString(),
            'duration_hours' => $request->input('duration_hours'),
            'lessons_required_percent' => $request->integer('lessons_required_percent'),
            'require_quiz_pass' => $request->boolean('require_quiz_pass'),
            'quiz_pass_score' => $request->integer('quiz_pass_score'),
            'require_assignments' => $request->boolean('require_assignments'),
            'require_attendance' => $request->boolean('require_attendance'),
            'attendance_required_percent' => $request->input('attendance_required_percent'),
            'church_id' => $request->input('church_id') ?: null,
            'hub_id' => $request->input('hub_id') ?: null,
            'is_paid' => $request->exists('is_paid') ? $request->boolean('is_paid') : (bool) ($existing?->is_paid ?? false),
            'price_amount' => $request->exists('price_amount') ? max(0, (int) $request->input('price_amount')) : (int) ($existing?->price_amount ?? 0),
            'price_currency' => $request->exists('price_currency')
                ? strtoupper($request->string('price_currency')->toString())
                : ($existing?->price_currency ?: 'KES'),
        ];
    }

    private function applyPublication(Course $course, SaveCourseRequest $request): void
    {
        if ($request->string('status')->toString() === CourseStatus::Published->value) {
            $course->status = CourseStatus::Published;
            $course->published_at ??= now();
            $course->archived_at = null;

            return;
        }

        $course->status = CourseStatus::Draft;
        $course->published_at = null;
    }

    private function syncTaxonomy(Course $course, SaveCourseRequest $request): void
    {
        if ($request->filled('new_category_name')) {
            $name = $request->string('new_category_name')->toString();
            $assessmentKey = $request->input('new_assessment_category_key');
            $category = CourseCategory::query()->updateOrCreate(
                ['slug' => Str::slug($name) ?: 'category'],
                [
                    'name' => $name,
                    'assessment_category_key' => $assessmentKey,
                    'comic_category_id' => $assessmentKey
                        ? ComicCategory::query()->where('slug', $assessmentKey)->value('id')
                        : null,
                ],
            );
            $course->category_id = $category->id;
            $course->save();
        }

        $tagIds = array_map('intval', $request->input('tags', []));

        if ($request->filled('new_tag_name')) {
            $name = $request->string('new_tag_name')->toString();
            $tag = CourseTag::query()->updateOrCreate(
                ['slug' => Str::slug($name) ?: 'tag'],
                [
                    'name' => $name,
                    'assessment_category_key' => $request->input('new_tag_assessment_category_key'),
                ],
            );
            $tagIds[] = $tag->id;
        }

        $course->tags()->sync($tagIds);
    }
}
