<?php

namespace App\Http\Controllers\Portal\Church;

use App\Comic\Access\ComicScope;
use App\Comic\ComicAccess;
use App\Comic\ComicAssessmentPublisher;
use App\Comic\ComicReportBuilder;
use App\Enums\ComicAssessmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\RendersComicReport;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\ComicAssessmentResponse;
use App\Models\ComicLevel;
use App\Models\ComicQuestion;
use App\Models\ComicScaleOption;
use App\Models\User;
use App\Support\Comic\ComicNavigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ComicAssessmentController extends Controller
{
    use RendersComicReport;

    public function __construct(
        private ComicAccess $access,
        private ComicScope $scope,
        private ComicReportBuilder $reports,
        private ComicAssessmentPublisher $publisher,
    ) {}

    public function index(): View
    {
        $user = $this->authenticatedUser();
        $this->ensureCanTake($user);
        $church = $this->churchFor($user);

        return view('pages.portal.comic.assessments', [
            'user' => $user,
            'church' => $church,
            'assessments' => $church->hasMany(ComicAssessment::class)->latest()->get(),
            'groups' => ComicNavigation::church('assessment'),
        ]);
    }

    public function store(): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $this->ensureCanTake($user);
        $church = $this->churchFor($user);

        $draft = ComicAssessment::query()
            ->where('church_id', $church->id)
            ->where('status', ComicAssessmentStatus::Draft)
            ->latest()
            ->first();

        if ($draft !== null) {
            return redirect()
                ->route('portal.church.assessments.edit', $draft)
                ->with('status', 'Continue your draft Communication Status Assessment.');
        }

        $assessment = ComicAssessment::query()->create([
            'church_id' => $church->id,
            'user_id' => $user->id,
            'status' => ComicAssessmentStatus::Draft,
            'started_at' => now(),
        ]);

        return redirect()->route('portal.church.assessments.edit', $assessment);
    }

    public function edit(ComicAssessment $assessment): View
    {
        Gate::authorize('update', $assessment);
        $assessment->load('responses');

        return view('pages.portal.comic.form', [
            'user' => $this->authenticatedUser(),
            'assessment' => $assessment,
            'levels' => $this->framework(),
            'scale' => ComicScaleOption::query()->orderBy('sort_order')->orderBy('value')->get(),
            'answers' => $assessment->responses->mapWithKeys(fn (ComicAssessmentResponse $response) => [
                $response->comic_question_id => (float) $response->score,
            ]),
            'groups' => ComicNavigation::church('assessment'),
        ]);
    }

    public function update(Request $request, ComicAssessment $assessment): RedirectResponse
    {
        Gate::authorize('update', $assessment);
        $intent = $request->string('intent')->toString();
        if (! in_array($intent, ['draft', 'complete'], true)) {
            throw ValidationException::withMessages(['intent' => 'Save a draft or complete the assessment.']);
        }

        $answers = $this->validatedAnswers($request);
        $this->storeAnswers($assessment, $answers);

        if ($intent === 'draft') {
            return redirect()
                ->route('portal.church.assessments.edit', $assessment)
                ->with('status', 'Draft saved.');
        }

        $missing = array_diff($this->activeQuestionIds(), array_keys($answers));
        if ($missing !== []) {
            throw ValidationException::withMessages([
                'answers' => 'Answer every question before CoMiC generates the report.',
            ]);
        }

        $assessment->load('responses');
        $report = $this->reports->forAssessment($assessment);
        if ($report['overall'] === null) {
            throw ValidationException::withMessages([
                'answers' => 'This assessment has no active scored questions yet.',
            ]);
        }

        $this->publisher->publish($assessment, $report);

        return redirect()
            ->route('portal.church.assessments.report', $assessment)
            ->with('status', 'Your CoMiC Communication Status Assessment report is ready.');
    }

    public function report(ComicAssessment $assessment): View
    {
        Gate::authorize('view', $assessment);

        return $this->reportView(
            $assessment,
            ComicNavigation::church('assessment'),
            $this->access->manageAssessment($this->authenticatedUser(), $assessment),
            'portal.church.assessments.shares.store',
            'portal.church.assessments.shares.destroy',
        );
    }

    public function pdf(ComicAssessment $assessment): Response
    {
        Gate::authorize('view', $assessment);

        return $this->reportPdf($assessment);
    }

    public function print(ComicAssessment $assessment): View
    {
        Gate::authorize('view', $assessment);

        return $this->reportPrint($assessment);
    }

    private function ensureCanTake(User $user): void
    {
        if (! $this->access->takeAssessment($user)) {
            abort(404);
        }
    }

    private function churchFor(User $user): Church
    {
        $church = $user->churchProfile;
        if ($church !== null) {
            return $church;
        }

        $assignedId = $this->scope->churchIds($user)[0] ?? null;
        if ($assignedId) {
            $assigned = Church::query()->find($assignedId);
            if ($assigned !== null) {
                return $assigned;
            }
        }

        return $user->churchProfile()->create([
            'name' => $user->name,
            'contact_person' => $user->name,
            'status' => 'active',
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function validatedAnswers(Request $request): array
    {
        $incoming = $request->input('answers', []);
        if (! is_array($incoming)) {
            throw ValidationException::withMessages(['answers' => 'Answers could not be read.']);
        }

        $active = $this->activeQuestionIds();
        $allowed = ComicScaleOption::query()
            ->pluck('value')
            ->map(fn ($value) => number_format((float) $value, 2, '.', ''))
            ->all();
        $clean = [];

        foreach ($incoming as $questionId => $value) {
            $questionId = (int) $questionId;
            if (! in_array($questionId, $active, true) || $value === null || $value === '') {
                continue;
            }

            $normalized = number_format((float) $value, 2, '.', '');
            if (! in_array($normalized, $allowed, true)) {
                throw ValidationException::withMessages([
                    "answers.$questionId" => 'Choose a score on the configured scale.',
                ]);
            }

            $clean[$questionId] = $normalized;
        }

        return $clean;
    }

    /**
     * @param  array<int, string>  $answers
     */
    private function storeAnswers(ComicAssessment $assessment, array $answers): void
    {
        foreach ($answers as $questionId => $score) {
            ComicAssessmentResponse::query()->updateOrCreate(
                [
                    'comic_assessment_id' => $assessment->id,
                    'comic_question_id' => $questionId,
                ],
                ['score' => $score],
            );
        }
    }

    /**
     * @return list<int>
     */
    private function activeQuestionIds(): array
    {
        return ComicQuestion::query()
            ->where('is_active', true)
            ->whereHas('category', function ($query): void {
                $query->where('is_active', true)->whereHas('level', fn ($level) => $level->where('is_active', true));
            })
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    private function framework()
    {
        return ComicLevel::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->with(['categories' => function ($query): void {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->with(['questions' => function ($query): void {
                        $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
                    }]);
            }])
            ->get();
    }
}
