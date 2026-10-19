<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Models\Learning\Enrollment;
use App\Models\Learning\Quiz;
use App\Models\Learning\QuizAttempt;
use App\Services\Learning\LearningProgress;
use App\Support\Learning\LearningAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function __construct(private readonly LearningProgress $progress) {}

    public function show(Request $request, Enrollment $enrollment, Quiz $quiz): View
    {
        $this->authorizeQuiz($request, $enrollment, $quiz);

        $quiz->load('questions');
        $attempts = $enrollment->quizAttempts()->where('quiz_id', $quiz->id)->latest('submitted_at')->get();

        return view('learning.quiz', [
            'enrollment' => $enrollment,
            'quiz' => $quiz,
            'attempts' => $attempts,
        ]);
    }

    public function store(Request $request, Enrollment $enrollment, Quiz $quiz): RedirectResponse
    {
        $this->authorizeQuiz($request, $enrollment, $quiz);
        $quiz->load('questions');

        $data = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['integer', 'min:0'],
        ]);

        $answers = [];
        $correct = 0;
        $total = $quiz->questions->count();

        foreach ($quiz->questions as $question) {
            $given = $data['answers'][$question->id] ?? null;
            abort_if($given === null, 422, 'Answer every question.');
            $index = (int) $given;
            abort_if($index < 0 || $index >= count($question->options), 422);
            $answers[$question->id] = $index;

            if ($index === (int) $question->correct_index) {
                $correct++;
            }
        }

        $score = $total === 0 ? 0 : (int) round($correct / $total * 100);
        $passed = $score >= $quiz->pass_score;

        QuizAttempt::query()->create([
            'enrollment_id' => $enrollment->id,
            'quiz_id' => $quiz->id,
            'score' => $score,
            'passed' => $passed,
            'answers' => $answers,
            'submitted_at' => now(),
        ]);

        $enrollment = $this->progress->sync($enrollment);

        return redirect()
            ->route('learning.quizzes.show', [$enrollment, $quiz])
            ->with('status', $passed
                ? "You passed with {$score}%."
                : "Score {$score}%. The pass mark is {$quiz->pass_score}%.");
    }

    private function authorizeQuiz(Request $request, Enrollment $enrollment, Quiz $quiz): void
    {
        $user = $request->user();

        abort_unless(LearningAccess::canParticipate($user) || LearningAccess::canManage($user), 403);
        abort_unless($enrollment->isAccessibleBy($user), 403);
        abort_unless($quiz->course_id === $enrollment->course_id, 404);
    }
}
