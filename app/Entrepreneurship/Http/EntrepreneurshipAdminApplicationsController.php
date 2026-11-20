<?php

namespace App\Entrepreneurship\Http;

use App\Entrepreneurship\Enums\ApplicationStage;
use App\Entrepreneurship\Enums\ApplicationStatus;
use App\Entrepreneurship\Enums\AssessmentStatus;
use App\Entrepreneurship\Enums\CompletenessStatus;
use App\Entrepreneurship\Enums\DecisionAction;
use App\Entrepreneurship\Models\EntrepreneurshipApplication;
use App\Entrepreneurship\Models\EntrepreneurshipApplicationAttachment;
use App\Entrepreneurship\Models\EntrepreneurshipAssessmentLog;
use App\Entrepreneurship\Models\EntrepreneurshipEnterpriseDevelopmentPlan;
use App\Entrepreneurship\Models\EntrepreneurshipScoringConfig;
use App\Entrepreneurship\Models\EntrepreneurshipWorkflowEvent;
use App\Entrepreneurship\Notifications\EntrepreneurshipTemplateMailNotification;
use App\Entrepreneurship\Support\AccessAuditor;
use App\Entrepreneurship\Support\AssessmentScoreCalculator;
use App\Entrepreneurship\Support\EntrepreneurshipAdminNavigation;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EntrepreneurshipAdminApplicationsController extends EntrepreneurshipAdminController
{
    public function index(Request $request): View
    {
        $applications = $this->filteredApplications($request)
            ->with('assignedAssessor:id,name')
            ->latest('submitted_at')
            ->paginate(25)
            ->withQueryString();

        return view('entrepreneurship.admin.applications.index', [
            'user' => auth()->user(),
            'groups' => EntrepreneurshipAdminNavigation::groups('applications'),
            'applications' => $applications,
            'filters' => [
                'status' => $request->string('status')->toString(),
                'stage' => $request->string('stage')->toString(),
                'location' => $request->string('location')->toString(),
                'assessor' => $request->string('assessor')->toString(),
            ],
            'statuses' => ApplicationStatus::cases(),
            'stages' => ApplicationStage::cases(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filename = 'entrepreneurship-applications-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($request) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'reference', 'full_name', 'email', 'country', 'county_region', 'town_community',
                'status', 'stage', 'completeness_status', 'assigned_assessor_id', 'decision',
                'submitted_at',
            ]);

            $this->filteredApplications($request)
                ->orderBy('id')
                ->chunk(200, function ($chunk) use ($handle) {
                    foreach ($chunk as $application) {
                        fputcsv($handle, [
                            $application->reference,
                            $application->full_name,
                            $application->email,
                            $application->country,
                            $application->county_region,
                            $application->town_community,
                            $application->status?->value,
                            $application->stage?->value,
                            $application->completeness_status?->value,
                            $application->assigned_assessor_id,
                            $application->decision?->value,
                            optional($application->submitted_at)?->toIso8601String(),
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder<\App\Entrepreneurship\Models\EntrepreneurshipApplication>
     */
    private function filteredApplications(Request $request)
    {
        $location = $request->string('location')->toString();
        $assessor = $request->string('assessor')->toString();

        return EntrepreneurshipApplication::query()
            ->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status))
            ->when($request->string('stage')->toString(), fn ($q, $stage) => $q->where('stage', $stage))
            ->when($location !== '', function ($q) use ($location) {
                $q->where(function ($inner) use ($location) {
                    $inner->where('country', 'like', "%{$location}%")
                        ->orWhere('county_region', 'like', "%{$location}%")
                        ->orWhere('town_community', 'like', "%{$location}%");
                });
            })
            ->when($assessor === 'mine', fn ($q) => $q->where('assigned_assessor_id', auth()->id()))
            ->when($assessor === 'unassigned', fn ($q) => $q->whereNull('assigned_assessor_id'));
    }

    public function show(EntrepreneurshipApplication $application): View
    {
        $application->load([
            'attachments',
            'assignedAssessor:id,name,email',
            'decidedBy:id,name',
            'developmentPlan',
            'workflowEvents' => fn ($q) => $q->latest('created_at')->limit(20),
            'assessments' => fn ($q) => $q->latest()->with('logs'),
        ]);

        AccessAuditor::log($application, 'view');

        $scoringConfig = EntrepreneurshipScoringConfig::active();
        $assessment = $application->assessments->first();
        $admins = User::query()
            ->where('role', UserRole::Admin)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('entrepreneurship.admin.applications.show', [
            'user' => auth()->user(),
            'groups' => EntrepreneurshipAdminNavigation::groups('applications'),
            'application' => $application,
            'assessment' => $assessment,
            'scoringConfig' => $scoringConfig,
            'admins' => $admins,
            'edp' => $application->developmentPlan,
        ]);
    }

    public function updateCompleteness(Request $request, EntrepreneurshipApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'completeness_status' => ['required', Rule::enum(CompletenessStatus::class)],
        ]);

        $status = $data['completeness_status'] instanceof CompletenessStatus
            ? $data['completeness_status']
            : CompletenessStatus::from($data['completeness_status']);
        $fromStage = $application->stage;

        $application->completeness_status = $status;

        if ($status === CompletenessStatus::Complete) {
            $application->status = ApplicationStatus::InReview;
            $application->stage = ApplicationStage::Assessment;
        } elseif ($status === CompletenessStatus::FurtherInformationRequired) {
            $application->status = ApplicationStatus::InfoRequested;
            $application->stage = ApplicationStage::Completeness;
        } else {
            $application->status = ApplicationStatus::Submitted;
            $application->stage = ApplicationStage::Completeness;
        }

        $application->save();

        $this->recordWorkflow($application, $fromStage, $application->stage, 'Completeness: '.$status->value);
        AccessAuditor::log($application, 'completeness_update');

        if ($status === CompletenessStatus::FurtherInformationRequired) {
            $this->notifyApplicant($application, 'info_request', [
                'full_name' => $application->full_name,
                'reference' => $application->reference,
                'applicant_message' => __('Please review your submission and provide any missing details.'),
            ]);
        }

        return redirect()
            ->route('portal.admin.entrepreneurship.applications.show', $application)
            ->with('status', __('Completeness updated.'));
    }

    public function assignAssessor(Request $request, EntrepreneurshipApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'assigned_assessor_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('role', UserRole::Admin->value)),
            ],
        ]);

        $assessor = User::query()->findOrFail($data['assigned_assessor_id']);
        $previousId = $application->assigned_assessor_id;

        $application->assigned_assessor_id = $assessor->id;
        if ($application->status === ApplicationStatus::Submitted) {
            $application->status = ApplicationStatus::InReview;
        }
        if ($application->stage === ApplicationStage::Submission || $application->stage === ApplicationStage::Completeness) {
            if ($application->completeness_status === CompletenessStatus::Complete) {
                $application->stage = ApplicationStage::Assessment;
            }
        }
        $application->save();

        AccessAuditor::log($application, 'assessor_assigned');

        if ((int) $previousId !== (int) $assessor->id) {
            Notification::route('mail', $assessor->email)
                ->notify(new EntrepreneurshipTemplateMailNotification(
                    'assessor_assigned',
                    [
                        'reference' => $application->reference,
                        'full_name' => $assessor->name,
                    ],
                    __('Assessment assigned: :ref', ['ref' => $application->reference]),
                    __('You have been assigned to assess entrepreneurship application :ref.', ['ref' => $application->reference]),
                ));
        }

        return redirect()
            ->route('portal.admin.entrepreneurship.applications.show', $application)
            ->with('status', __('Assessor assigned.'));
    }

    public function downloadAttachment(
        EntrepreneurshipApplication $application,
        EntrepreneurshipApplicationAttachment $attachment,
    ): StreamedResponse {
        abort_unless((int) $attachment->application_id === (int) $application->id, 404);

        AccessAuditor::log($application, 'attachment_download');

        return Storage::disk($attachment->disk)->download(
            $attachment->path,
            $attachment->original_name,
        );
    }

    public function saveAssessment(Request $request, EntrepreneurshipApplication $application): RedirectResponse
    {
        $scoringConfig = EntrepreneurshipScoringConfig::active();
        abort_unless($scoringConfig !== null, 422, __('No active scoring configuration.'));

        $dimensionKeys = collect($scoringConfig->dimensions ?? [])->pluck('key')->filter()->all();

        $data = $request->validate([
            'status' => ['required', Rule::enum(AssessmentStatus::class)],
            'dimension_ratings' => ['nullable', 'array'],
            'dimension_ratings.*' => ['nullable', 'numeric'],
            'evidence' => ['nullable', 'array'],
            'evidence.*' => ['nullable', 'string', 'max:5000'],
            'comments' => ['nullable', 'array'],
            'comments.*' => ['nullable', 'string', 'max:5000'],
            'follow_ups' => ['nullable', 'array'],
            'follow_ups.*' => ['nullable', 'string', 'max:5000'],
            'recommendation' => ['nullable', 'string', 'max:5000'],
            'proposed_support' => ['nullable', 'array'],
            'proposed_support.*' => ['nullable', 'string', 'max:255'],
            'conditions' => ['nullable', 'string', 'max:5000'],
        ]);

        $ratings = collect($data['dimension_ratings'] ?? [])
            ->only($dimensionKeys)
            ->map(fn ($v) => $v === null || $v === '' ? null : (float) $v)
            ->all();

        $totalScore = AssessmentScoreCalculator::weightedTotal(
            $scoringConfig->dimensions ?? [],
            $ratings,
        );

        $assessmentStatus = $data['status'] instanceof AssessmentStatus
            ? $data['status']
            : AssessmentStatus::from($data['status']);

        $payload = [
            'scoring_config_id' => $scoringConfig->id,
            'assessor_id' => auth()->id(),
            'status' => $assessmentStatus,
            'dimension_ratings' => $ratings,
            'evidence' => collect($data['evidence'] ?? [])->only($dimensionKeys)->all(),
            'comments' => collect($data['comments'] ?? [])->only($dimensionKeys)->all(),
            'follow_ups' => collect($data['follow_ups'] ?? [])->only($dimensionKeys)->all(),
            'total_score' => $totalScore,
            'recommendation' => $data['recommendation'] ?? null,
            'proposed_support' => array_values(array_filter($data['proposed_support'] ?? [])),
            'conditions' => $data['conditions'] ?? null,
        ];

        DB::transaction(function () use ($application, $payload, $assessmentStatus) {
            $assessment = $application->assessments()->latest('id')->first();
            $action = $assessment ? 'updated' : 'created';
            $before = $assessment?->only(array_keys($payload));

            if ($assessment) {
                $assessment->fill($payload);
                $assessment->save();
            } else {
                $assessment = $application->assessments()->create($payload);
            }

            EntrepreneurshipAssessmentLog::query()->create([
                'assessment_id' => $assessment->id,
                'user_id' => auth()->id(),
                'action' => $action,
                'changes' => [
                    'before' => $before,
                    'after' => $assessment->only(array_keys($payload)),
                ],
                'created_at' => now(),
            ]);

            $fromStage = $application->stage;
            $application->status = ApplicationStatus::InReview;

            if ($assessmentStatus === AssessmentStatus::InfoRequested) {
                $application->status = ApplicationStatus::InfoRequested;
                $application->completeness_status = CompletenessStatus::FurtherInformationRequired;
                $application->stage = ApplicationStage::Assessment;
            } elseif ($assessmentStatus === AssessmentStatus::Complete) {
                $application->stage = ApplicationStage::Recommendation;
            } else {
                $application->stage = ApplicationStage::Assessment;
            }

            $application->save();

            if ($fromStage !== $application->stage) {
                $this->recordWorkflow($application, $fromStage, $application->stage, 'Assessment '.$assessmentStatus->value);
            }

            AccessAuditor::log($application, 'assessment_update');

            // Scoring never auto-approves or auto-rejects, even if a config flag is toggled.
            // auto_decision_enabled remains informational only for Phase 2.
        });

        if ($assessmentStatus === AssessmentStatus::InfoRequested) {
            $this->notifyApplicant($application->fresh(), 'info_request', [
                'full_name' => $application->full_name,
                'reference' => $application->reference,
                'applicant_message' => $data['follow_ups']
                    ? implode("\n", array_filter($data['follow_ups'] ?? []))
                    : __('Further information is required to continue assessment.'),
            ]);
        }

        return redirect()
            ->route('portal.admin.entrepreneurship.applications.show', $application)
            ->with('status', __('Assessment saved. Total score: :score (informational only).', [
                'score' => $totalScore,
            ]));
    }

    public function decide(Request $request, EntrepreneurshipApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', Rule::enum(DecisionAction::class)],
            'decision_rationale' => ['required', 'string', 'max:5000'],
            'internal_decision_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $decision = $data['decision'] instanceof DecisionAction
            ? $data['decision']
            : DecisionAction::from($data['decision']);
        $fromStage = $application->stage;

        DB::transaction(function () use ($application, $data, $decision, $fromStage) {
            $application->decision = $decision;
            $application->decision_rationale = $data['decision_rationale'];
            $application->internal_decision_notes = $data['internal_decision_notes'] ?? null;
            $application->decided_by = auth()->id();
            $application->decided_at = now();

            match ($decision) {
                DecisionAction::Approve => tap($application, function (EntrepreneurshipApplication $app) {
                    $app->status = ApplicationStatus::Approved;
                    $app->stage = ApplicationStage::Edp;
                }),
                DecisionAction::Decline => tap($application, function (EntrepreneurshipApplication $app) {
                    $app->status = ApplicationStatus::Declined;
                    $app->stage = ApplicationStage::Notify;
                }),
                DecisionAction::Defer => tap($application, function (EntrepreneurshipApplication $app) {
                    $app->status = ApplicationStatus::Deferred;
                    $app->stage = ApplicationStage::Notify;
                }),
                DecisionAction::FurtherInfo => tap($application, function (EntrepreneurshipApplication $app) {
                    $app->status = ApplicationStatus::InfoRequested;
                    $app->completeness_status = CompletenessStatus::FurtherInformationRequired;
                    $app->stage = ApplicationStage::Completeness;
                }),
            };

            $application->save();

            $this->recordWorkflow(
                $application,
                $fromStage,
                $application->stage,
                'Decision: '.$decision->value,
            );

            AccessAuditor::log($application, 'decision');
        });

        $applicantMessage = $data['decision_rationale'];
        // Never include internal_decision_notes in applicant-facing templates.

        if ($decision === DecisionAction::FurtherInfo) {
            $this->notifyApplicant($application, 'info_request', [
                'full_name' => $application->full_name,
                'reference' => $application->reference,
                'applicant_message' => $applicantMessage,
            ]);
        } else {
            $this->notifyApplicant($application, 'decision_outcome', [
                'full_name' => $application->full_name,
                'reference' => $application->reference,
                'decision' => $decision->value,
                'applicant_message' => $applicantMessage,
            ]);
        }

        return redirect()
            ->route('portal.admin.entrepreneurship.applications.show', $application)
            ->with('status', __('Decision recorded.'));
    }

    public function saveEdp(Request $request, EntrepreneurshipApplication $application): RedirectResponse
    {
        abort_unless($application->status === ApplicationStatus::Approved, 422);

        $data = $request->validate([
            'objectives' => ['nullable', 'string', 'max:10000'],
            'activities' => ['nullable', 'string', 'max:10000'],
            'support' => ['nullable', 'string', 'max:10000'],
            'responsibilities' => ['nullable', 'string', 'max:10000'],
            'milestones' => ['nullable', 'string', 'max:10000'],
            'review_dates' => ['nullable', 'string', 'max:10000'],
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        $lines = fn (?string $value): array => collect(preg_split("/\r\n|\n|\r/", (string) $value) ?: [])
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $payload = [
            'objectives' => $lines($data['objectives'] ?? null),
            'activities' => $lines($data['activities'] ?? null),
            'support' => $lines($data['support'] ?? null),
            'responsibilities' => $lines($data['responsibilities'] ?? null),
            'milestones' => $lines($data['milestones'] ?? null),
            'review_dates' => $lines($data['review_dates'] ?? null),
            'status' => $data['status'] ?? 'draft',
        ];

        EntrepreneurshipEnterpriseDevelopmentPlan::query()->updateOrCreate(
            ['application_id' => $application->id],
            $payload,
        );

        if ($application->stage === ApplicationStage::Edp) {
            $fromStage = $application->stage;
            $application->stage = ApplicationStage::Notify;
            $application->save();
            $this->recordWorkflow($application, $fromStage, $application->stage, 'EDP saved');
        }

        AccessAuditor::log($application, 'edp_update');

        return redirect()
            ->route('portal.admin.entrepreneurship.applications.show', $application)
            ->with('status', __('Enterprise Development Plan saved.'));
    }

    /**
     * @param  array<string, scalar|null>  $vars
     */
    private function notifyApplicant(EntrepreneurshipApplication $application, string $templateKey, array $vars): void
    {
        unset($vars['internal_decision_notes']);

        Notification::route('mail', $application->email)
            ->notify(new EntrepreneurshipTemplateMailNotification($templateKey, $vars));
    }

    private function recordWorkflow(
        EntrepreneurshipApplication $application,
        ?ApplicationStage $fromStage,
        ApplicationStage $toStage,
        string $note,
    ): void {
        EntrepreneurshipWorkflowEvent::query()->create([
            'application_id' => $application->id,
            'from_stage' => $fromStage?->value,
            'to_stage' => $toStage->value,
            'actor_id' => auth()->id(),
            'note' => $note,
            'created_at' => now(),
        ]);
    }
}
