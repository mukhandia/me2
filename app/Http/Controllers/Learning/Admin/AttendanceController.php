<?php

namespace App\Http\Controllers\Learning\Admin;

use App\Enums\Learning\AttendanceStatus;
use App\Http\Controllers\Controller;
use App\Models\Learning\AttendanceRecord;
use App\Models\Learning\AttendanceSession;
use App\Models\Learning\Course;
use App\Models\Learning\Enrollment;
use App\Services\Learning\LearningProgress;
use App\Support\Learning\LearningAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function __construct(private readonly LearningProgress $progress) {}

    public function show(Course $course): View
    {
        $course->load([
            'attendanceSessions.records',
            'attendanceSessions.trainer',
            'enrollments.user',
            'trainers',
        ]);

        return view('learning.admin.attendance', [
            'course' => $course,
            'statuses' => AttendanceStatus::cases(),
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'held_on' => ['required', 'date'],
            'trainer_id' => ['nullable', 'integer', 'exists:learning_trainers,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        AttendanceSession::query()->create([
            'course_id' => $course->id,
            'trainer_id' => $data['trainer_id'] ?? null,
            'title' => $data['title'],
            'held_on' => $data['held_on'],
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('status', 'Attendance session added.');
    }

    public function mark(Request $request, AttendanceSession $session): RedirectResponse
    {
        $session->load('course');
        abort_unless(
            LearningAccess::canTrainCourse($request->user(), $session->course),
            404,
        );

        $data = $request->validate([
            'records' => ['required', 'array'],
            'records.*' => ['required', Rule::enum(AttendanceStatus::class)],
        ]);

        $enrollments = Enrollment::query()
            ->where('course_id', $session->course_id)
            ->whereIn('id', array_keys($data['records']))
            ->get()
            ->keyBy('id');

        foreach ($data['records'] as $enrollmentId => $status) {
            $enrollment = $enrollments->get((int) $enrollmentId);
            abort_if($enrollment === null, 422);

            AttendanceRecord::query()->updateOrCreate(
                [
                    'session_id' => $session->id,
                    'enrollment_id' => $enrollment->id,
                ],
                ['status' => $status],
            );

            $this->progress->sync($enrollment);
        }

        return back()->with('status', 'Attendance saved.');
    }
}
