<x-layouts.dashboard
    title="{{ $member->name }} | {{ __('Communication team') }}"
    description="{{ __('Skills, CPD, and performance for a communication team member.') }}"
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="$member->name" :description="($member->role->name ?? '').' · '.($member->church->name ?? '')">
        <x-ui.button :href="route('portal.church.team.index')" variant="outline">{{ __('Back to the team') }}</x-ui.button>
    </x-ui.page-header>

    <x-ui.card title="{{ __('Skills self-assessment') }}">
        @if ($canLog)
            <form method="POST" action="{{ route('portal.church.team.skills', $member) }}" class="grid gap-3 md:grid-cols-2">
                @csrf
                @method('PUT')
                @foreach ($skills as $skill)
                    @php $rating = $member->skillRatings->firstWhere('comic_skill_area_id', $skill->id); @endphp
                    <x-ui.select name="scores[{{ $skill->id }}]" :label="$skill->name">
                        <option value="">{{ __('Not rated') }}</option>
                        @for ($score = 1; $score <= 5; $score++)
                            <option value="{{ $score }}" @selected((int) ($rating->score ?? 0) === $score)>{{ $score }}</option>
                        @endfor
                    </x-ui.select>
                @endforeach
                <x-ui.button type="submit">{{ __('Save skills') }}</x-ui.button>
            </form>
        @else
            <ul class="space-y-2 text-sm">
                @forelse ($member->skillRatings as $rating)
                    <li>{{ $rating->area->name ?? __('Skill') }} · {{ $rating->score }}</li>
                @empty
                    <li class="text-muted-foreground">{{ __('No skills rated yet.') }}</li>
                @endforelse
            </ul>
        @endif
    </x-ui.card>

    <x-ui.card title="{{ __('Continuing professional development') }}">
        <ul class="space-y-2 text-sm">
            @forelse ($member->cpdRecords as $record)
                <li>{{ $record->title }}@if ($record->provider) · {{ $record->provider }}@endif @if ($record->hours) · {{ $record->hours }} {{ __('hours') }}@endif</li>
            @empty
                <li class="text-muted-foreground">{{ __('No CPD records yet.') }}</li>
            @endforelse
        </ul>
        @if ($canLog)
            <form method="POST" action="{{ route('portal.church.team.cpd.store', $member) }}" class="mt-4 grid gap-3 md:grid-cols-2">
                @csrf
                <x-ui.input name="title" label="{{ __('Title') }}" required />
                <x-ui.input name="provider" label="{{ __('Provider') }}" />
                <x-ui.input name="completed_on" type="date" label="{{ __('Completed on') }}" />
                <x-ui.input name="hours" type="number" label="{{ __('Hours') }}" />
                <x-ui.button type="submit">{{ __('Add CPD record') }}</x-ui.button>
            </form>
        @endif
    </x-ui.card>

    <x-ui.card title="{{ __('Goals') }}">
        <ul class="space-y-4 text-sm">
            @forelse ($member->goals as $goal)
                <li class="rounded-xl border border-border p-3">
                    <p class="font-medium">{{ $goal->title }} · {{ __($goal->status->label()) }}</p>
                    @if ($goal->detail)
                        <p class="mt-1 text-muted-foreground">{{ $goal->detail }}</p>
                    @endif
                    @if ($goal->review_notes)
                        <p class="mt-1">{{ __('Review') }}: {{ $goal->review_notes }}</p>
                    @endif
                    @if ($canReview)
                        <form method="POST" action="{{ route('portal.church.team.goals.review', $goal) }}" class="mt-3 grid gap-2 md:grid-cols-2">
                            @csrf
                            @method('PUT')
                            <x-ui.select name="status" label="{{ __('Status') }}">
                                @foreach ($goalStatuses as $status)
                                    <option value="{{ $status->value }}" @selected($goal->status === $status)>{{ __($status->label()) }}</option>
                                @endforeach
                            </x-ui.select>
                            <x-ui.input name="review_notes" label="{{ __('Review notes') }}" :value="$goal->review_notes" />
                            <x-ui.button type="submit" size="sm">{{ __('Save review') }}</x-ui.button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No goals logged yet.') }}</li>
            @endforelse
        </ul>
        @if ($canLog)
            <form method="POST" action="{{ route('portal.church.team.goals.store', $member) }}" class="mt-4 grid gap-3 md:grid-cols-2">
                @csrf
                <x-ui.input name="title" label="{{ __('Goal') }}" required />
                <x-ui.input name="target_date" type="date" label="{{ __('Target date') }}" />
                <x-ui.textarea name="detail" label="{{ __('Detail') }}" />
                <x-ui.button type="submit">{{ __('Log goal') }}</x-ui.button>
            </form>
        @endif
    </x-ui.card>

    <x-ui.card title="{{ __('Activities') }}">
        <ul class="space-y-4 text-sm">
            @forelse ($member->activities as $activity)
                <li class="rounded-xl border border-border p-3">
                    <p class="font-medium">{{ $activity->title }} · {{ __($activity->review_status->label()) }}</p>
                    @if ($activity->notes)
                        <p class="mt-1 text-muted-foreground">{{ $activity->notes }}</p>
                    @endif
                    @if ($activity->review_notes)
                        <p class="mt-1">{{ __('Review') }}: {{ $activity->review_notes }}</p>
                    @endif
                    @if ($canReview)
                        <form method="POST" action="{{ route('portal.church.team.activities.review', $activity) }}" class="mt-3 grid gap-2 md:grid-cols-2">
                            @csrf
                            @method('PUT')
                            <x-ui.select name="review_status" label="{{ __('Review') }}">
                                @foreach ($reviewStatuses as $status)
                                    <option value="{{ $status->value }}" @selected($activity->review_status === $status)>{{ __($status->label()) }}</option>
                                @endforeach
                            </x-ui.select>
                            <x-ui.input name="review_notes" label="{{ __('Review notes') }}" :value="$activity->review_notes" />
                            <x-ui.button type="submit" size="sm">{{ __('Save review') }}</x-ui.button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No activities logged yet.') }}</li>
            @endforelse
        </ul>
        @if ($canLog)
            <form method="POST" action="{{ route('portal.church.team.activities.store', $member) }}" class="mt-4 grid gap-3 md:grid-cols-2">
                @csrf
                <x-ui.input name="title" label="{{ __('Activity') }}" required />
                <x-ui.input name="occurred_on" type="date" label="{{ __('Date') }}" />
                <x-ui.textarea name="notes" label="{{ __('Notes') }}" />
                <x-ui.button type="submit">{{ __('Log activity') }}</x-ui.button>
            </form>
        @endif
    </x-ui.card>
</x-layouts.dashboard>
