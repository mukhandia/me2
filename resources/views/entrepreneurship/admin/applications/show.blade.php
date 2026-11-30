@php
    use App\Entrepreneurship\Applications\ApplicationFieldCatalog;
    use App\Entrepreneurship\Enums\ApplicationStatus;
    use App\Entrepreneurship\Enums\AssessmentStatus;
    use App\Entrepreneurship\Enums\CompletenessStatus;
    use App\Entrepreneurship\Enums\DecisionAction;

    $fields = ApplicationFieldCatalog::fields();
    $dimensions = $scoringConfig?->dimensions ?? [];
    $ratings = old('dimension_ratings', $assessment?->dimension_ratings ?? []);
    $evidence = old('evidence', $assessment?->evidence ?? []);
    $comments = old('comments', $assessment?->comments ?? []);
    $followUps = old('follow_ups', $assessment?->follow_ups ?? []);
    $proposedSupport = old('proposed_support', $assessment?->proposed_support ?? []);
    $lines = fn (?array $items): string => collect($items ?? [])->implode("\n");
@endphp

<x-layouts.dashboard
    :title="$application->reference.' | ME2 Foundation'"
    :description="__('Application assessment workspace.')"
    :role="__('Entrepreneurship')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="$application->reference"
        :description="__(':name — :status / :stage', [
            'name' => $application->full_name,
            'status' => $application->status?->value,
            'stage' => $application->stage?->value,
        ])"
    >
        <p class="pt-1">
            <a href="{{ route('portal.admin.entrepreneurship.applications.index') }}" class="text-sm underline">
                {{ __('Back to inbox') }}
            </a>
        </p>
    </x-ui.page-header>

    @if (session('status'))
        <p class="mb-4 rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    <div class="space-y-6">
        <x-ui.card :title="__('Application')">
            <dl class="grid gap-4 md:grid-cols-2">
                @foreach ($fields as $key => $meta)
                    @php
                        $value = $application->{$key};
                        if (is_array($value)) {
                            $value = implode(', ', $value);
                        }
                    @endphp
                    <div @class(['md:col-span-2' => ($meta['type'] ?? '') === 'text'])>
                        <dt class="text-xs font-medium uppercase tracking-wide text-muted-foreground">{{ __($meta['label']) }}</dt>
                        <dd class="mt-1 whitespace-pre-wrap text-sm">{{ filled($value) ? $value : '—' }}</dd>
                    </div>
                @endforeach
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-muted-foreground">{{ __('Submitted at') }}</dt>
                    <dd class="mt-1 text-sm">{{ $application->submitted_at?->format('Y-m-d H:i') ?? '—' }}</dd>
                </div>
            </dl>

            @if ($application->attachments->isNotEmpty())
                <div class="mt-6 border-t border-border pt-4">
                    <h3 class="text-sm font-medium">{{ __('Attachments') }}</h3>
                    <ul class="mt-2 space-y-2">
                        @foreach ($application->attachments as $attachment)
                            <li>
                                <a
                                    class="text-sm underline"
                                    href="{{ route('portal.admin.entrepreneurship.applications.attachments.download', [$application, $attachment]) }}"
                                >{{ $attachment->original_name }}</a>
                                <span class="text-xs text-muted-foreground">({{ number_format($attachment->size / 1024, 1) }} KB)</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </x-ui.card>

        <x-ui.card :title="__('Completeness check')">
            <form method="POST" action="{{ route('portal.admin.entrepreneurship.applications.completeness', $application) }}" class="flex flex-wrap items-end gap-3">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium" for="completeness_status">{{ __('Status') }}</label>
                    <select id="completeness_status" name="completeness_status" class="mt-2 rounded-xl border border-border bg-card px-3 py-2 text-sm">
                        @foreach (CompletenessStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(old('completeness_status', $application->completeness_status?->value) === $status->value)>
                                {{ $status->value }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <x-ui.button type="submit">{{ __('Update completeness') }}</x-ui.button>
            </form>
        </x-ui.card>

        <x-ui.card :title="__('Assign assessor')">
            <form method="POST" action="{{ route('portal.admin.entrepreneurship.applications.assessor', $application) }}" class="flex flex-wrap items-end gap-3">
                @csrf
                @method('PUT')
                <div class="min-w-[16rem] flex-1">
                    <label class="block text-sm font-medium" for="assigned_assessor_id">{{ __('Assessor') }}</label>
                    <select id="assigned_assessor_id" name="assigned_assessor_id" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm" required>
                        <option value="">{{ __('Select admin') }}</option>
                        @foreach ($admins as $admin)
                            <option value="{{ $admin->id }}" @selected((int) old('assigned_assessor_id', $application->assigned_assessor_id) === (int) $admin->id)>
                                {{ $admin->name }} ({{ $admin->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <x-ui.button type="submit">{{ __('Save assessor') }}</x-ui.button>
            </form>
        </x-ui.card>

        <x-ui.card :title="__('Assessment workspace')">
            @if (! $scoringConfig)
                <p class="text-sm text-destructive">{{ __('No active scoring configuration.') }}</p>
            @else
                <p class="mb-4 text-sm text-muted-foreground">
                    {{ __('Config: :name (v:version). Scores inform decisions and never auto-approve or reject.', [
                        'name' => $scoringConfig->name,
                        'version' => $scoringConfig->version,
                    ]) }}
                    @if ($assessment?->total_score !== null)
                        {{ __('Current total score: :score', ['score' => $assessment->total_score]) }}
                    @endif
                </p>

                <form method="POST" action="{{ route('portal.admin.entrepreneurship.applications.assessment', $application) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @foreach ($dimensions as $dimension)
                        @php $key = $dimension['key']; @endphp
                        <div class="space-y-3 border-b border-border pb-5 last:border-b-0">
                            <h3 class="text-sm font-medium">{{ $dimension['label'] ?? $key }} <span class="text-muted-foreground">({{ __('weight') }} {{ $dimension['weight'] ?? 1 }})</span></h3>
                            <div class="grid gap-3 md:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium" for="rating-{{ $key }}">{{ __('Rating') }}</label>
                                    <select id="rating-{{ $key }}" name="dimension_ratings[{{ $key }}]" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm">
                                        <option value="">{{ __('Not set') }}</option>
                                        @foreach (($dimension['rating_values'] ?? []) as $i => $value)
                                            <option value="{{ $value }}" @selected((string) ($ratings[$key] ?? '') === (string) $value)>
                                                {{ ($dimension['rating_labels'][$i] ?? $value) }} ({{ $value }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium" for="evidence-{{ $key }}">{{ __('Evidence') }}</label>
                                    <textarea id="evidence-{{ $key }}" name="evidence[{{ $key }}]" rows="2" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm">{{ $evidence[$key] ?? '' }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium" for="comments-{{ $key }}">{{ __('Comments') }}</label>
                                    <textarea id="comments-{{ $key }}" name="comments[{{ $key }}]" rows="2" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm">{{ $comments[$key] ?? '' }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium" for="follow-{{ $key }}">{{ __('Follow-ups') }}</label>
                                    <textarea id="follow-{{ $key }}" name="follow_ups[{{ $key }}]" rows="2" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm">{{ $followUps[$key] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium" for="assessment_status">{{ __('Assessment status') }}</label>
                            <select id="assessment_status" name="status" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm" required>
                                @foreach (AssessmentStatus::cases() as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $assessment?->status?->value ?? AssessmentStatus::Incomplete->value) === $status->value)>
                                        {{ $status->value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium" for="recommendation">{{ __('Recommendation') }}</label>
                            <textarea id="recommendation" name="recommendation" rows="3" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm">{{ old('recommendation', $assessment?->recommendation) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium">{{ __('Proposed support') }}</label>
                            <div class="mt-2 space-y-2">
                                @foreach (ApplicationFieldCatalog::defaultSupportTypeOptions() as $option)
                                    <label class="flex items-center gap-2 text-sm">
                                        <input type="checkbox" name="proposed_support[]" value="{{ $option }}" @checked(in_array($option, $proposedSupport, true))>
                                        {{ $option }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium" for="conditions">{{ __('Conditions') }}</label>
                            <textarea id="conditions" name="conditions" rows="3" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm">{{ old('conditions', $assessment?->conditions) }}</textarea>
                        </div>
                    </div>

                    <x-ui.button type="submit">{{ __('Save assessment') }}</x-ui.button>
                </form>

                @if ($assessment?->logs?->isNotEmpty())
                    <div class="mt-6 border-t border-border pt-4">
                        <h3 class="text-sm font-medium">{{ __('Assessment change log') }}</h3>
                        <ul class="mt-2 space-y-1 text-xs text-muted-foreground">
                            @foreach ($assessment->logs->sortByDesc('created_at') as $log)
                                <li>{{ $log->created_at?->format('Y-m-d H:i') }} — {{ $log->action }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endif
        </x-ui.card>

        <x-ui.card :title="__('Decision')">
            <form method="POST" action="{{ route('portal.admin.entrepreneurship.applications.decision', $application) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium" for="decision">{{ __('Decision') }}</label>
                    <select id="decision" name="decision" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm" required>
                        @foreach (DecisionAction::cases() as $action)
                            <option value="{{ $action->value }}" @selected(old('decision', $application->decision?->value) === $action->value)>
                                {{ $action->value }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium" for="decision_rationale">{{ __('Applicant-visible rationale') }}</label>
                    <textarea id="decision_rationale" name="decision_rationale" rows="4" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm" required>{{ old('decision_rationale', $application->decision_rationale) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium" for="internal_decision_notes">{{ __('Internal notes (never emailed)') }}</label>
                    <textarea id="internal_decision_notes" name="internal_decision_notes" rows="3" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm">{{ old('internal_decision_notes', $application->internal_decision_notes) }}</textarea>
                </div>
                <x-ui.button type="submit">{{ __('Record decision') }}</x-ui.button>
            </form>
        </x-ui.card>

        @if ($application->status === ApplicationStatus::Approved)
            <x-ui.card :title="__('Enterprise Development Plan')">
                <form method="POST" action="{{ route('portal.admin.entrepreneurship.applications.edp', $application) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    @foreach ([
                        'objectives' => __('Objectives'),
                        'activities' => __('Activities'),
                        'support' => __('Support'),
                        'responsibilities' => __('Responsibilities'),
                        'milestones' => __('Milestones'),
                        'review_dates' => __('Review dates'),
                    ] as $field => $label)
                        <div>
                            <label class="block text-sm font-medium" for="edp-{{ $field }}">{{ $label }}</label>
                            <p class="text-xs text-muted-foreground">{{ __('One item per line') }}</p>
                            <textarea id="edp-{{ $field }}" name="{{ $field }}" rows="3" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm">{{ old($field, $lines($edp?->{$field})) }}</textarea>
                        </div>
                    @endforeach
                    <div>
                        <label class="block text-sm font-medium" for="edp-status">{{ __('EDP status') }}</label>
                        <input id="edp-status" type="text" name="status" value="{{ old('status', $edp?->status ?? 'draft') }}" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm">
                    </div>
                    <x-ui.button type="submit">{{ __('Save EDP') }}</x-ui.button>
                </form>

                <p class="mt-4 text-sm">
                    <a class="underline" href="{{ route('portal.admin.entrepreneurship.applications.support', $application) }}">
                        {{ __('Open support / funding record') }}
                    </a>
                </p>
            </x-ui.card>
        @endif

        @if ($application->workflowEvents->isNotEmpty())
            <x-ui.card :title="__('Workflow history')">
                <ul class="space-y-2 text-sm">
                    @foreach ($application->workflowEvents as $event)
                        <li>
                            <span class="font-mono text-xs">{{ $event->created_at?->format('Y-m-d H:i') }}</span>
                            — {{ $event->from_stage?->value ?? '—' }} → {{ $event->to_stage?->value }}
                            @if ($event->note)
                                <span class="text-muted-foreground">({{ $event->note }})</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        @endif
    </div>
</x-layouts.dashboard>
