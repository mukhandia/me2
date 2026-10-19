<?php

namespace App\Http\Controllers\Learning\Admin;

use App\Enums\Learning\LessonType;
use App\Enums\Learning\ResourceKind;
use App\Http\Controllers\Controller;
use App\Models\Learning\Assignment;
use App\Models\Learning\Course;
use App\Models\Learning\LearningResource;
use App\Models\Learning\Lesson;
use App\Models\Learning\Quiz;
use App\Models\Learning\QuizQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseContentController extends Controller
{
    public function storeLesson(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', Rule::enum(LessonType::class)],
            'video_url' => ['nullable', 'url', 'max:500'],
            'body' => ['nullable', 'string', 'max:20000'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
            'is_required' => ['nullable', 'boolean'],
            'resource_title' => ['nullable', 'string', 'max:180'],
            'resource_url' => ['nullable', 'url', 'max:500'],
            'resource_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $position = (int) $course->lessons()->max('position') + 1;

        $lesson = Lesson::query()->create([
            'course_id' => $course->id,
            'title' => $data['title'],
            'slug' => Lesson::uniqueSlug($course->id, $data['title']),
            'position' => $position,
            'type' => $data['type'],
            'video_url' => $data['video_url'] ?? null,
            'body' => $data['body'] ?? null,
            'duration_minutes' => $data['duration_minutes'] ?? null,
            'is_required' => $request->boolean('is_required'),
        ]);

        $this->storeResource($request, $course, $lesson, $data);

        return back()->with('status', 'Lesson added.');
    }

    public function storeQuiz(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'pass_score' => ['required', 'integer', 'min:1', 'max:100'],
            'is_required' => ['nullable', 'boolean'],
        ]);

        Quiz::query()->create([
            'course_id' => $course->id,
            'title' => $data['title'],
            'pass_score' => $data['pass_score'],
            'is_required' => $request->boolean('is_required', true),
        ]);

        return back()->with('status', 'Quiz added.');
    }

    public function storeQuestion(Request $request, Quiz $quiz): RedirectResponse
    {
        $data = $request->validate([
            'prompt' => ['required', 'string', 'max:2000'],
            'options' => ['required', 'string', 'max:5000'],
            'correct_option' => ['required', 'integer', 'min:1'],
        ]);

        $options = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $data['options']) ?: [])));
        abort_if(count($options) < 2, 422, 'Add at least two options.');
        abort_if($data['correct_option'] > count($options), 422, 'The correct option is out of range.');

        QuizQuestion::query()->create([
            'quiz_id' => $quiz->id,
            'prompt' => $data['prompt'],
            'options' => $options,
            'correct_index' => $data['correct_option'] - 1,
            'position' => (int) $quiz->questions()->max('position') + 1,
        ]);

        return back()->with('status', 'Question added.');
    }

    public function storeAssignment(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'instructions' => ['nullable', 'string', 'max:10000'],
            'max_score' => ['required', 'integer', 'min:1', 'max:1000'],
            'is_required' => ['nullable', 'boolean'],
        ]);

        Assignment::query()->create([
            'course_id' => $course->id,
            'title' => $data['title'],
            'instructions' => $data['instructions'] ?? null,
            'max_score' => $data['max_score'],
            'is_required' => $request->boolean('is_required'),
        ]);

        return back()->with('status', 'Assignment added.');
    }

    public function syncTrainers(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'trainer_ids' => ['nullable', 'array'],
            'trainer_ids.*' => ['integer', 'exists:learning_trainers,id'],
        ]);

        $sync = [];
        foreach ($data['trainer_ids'] ?? [] as $id) {
            $sync[(int) $id] = ['role' => 'lead'];
        }

        $course->trainers()->sync($sync);

        return back()->with('status', 'Trainers updated.');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function storeResource(Request $request, Course $course, Lesson $lesson, array $data): void
    {
        if ($request->hasFile('resource_file')) {
            $file = $request->file('resource_file');
            $path = $file->store('learning/resources', 'local');

            LearningResource::query()->create([
                'course_id' => $course->id,
                'lesson_id' => $lesson->id,
                'title' => $data['resource_title'] ?: $lesson->title.' notes',
                'kind' => ResourceKind::Pdf,
                'disk' => 'local',
                'path' => $path,
                'mime_type' => 'application/pdf',
                'position' => 1,
            ]);

            return;
        }

        if (! empty($data['resource_url'])) {
            LearningResource::query()->create([
                'course_id' => $course->id,
                'lesson_id' => $lesson->id,
                'title' => $data['resource_title'] ?: 'Resource',
                'kind' => ResourceKind::Link,
                'external_url' => $data['resource_url'],
                'position' => 1,
            ]);
        }
    }
}
