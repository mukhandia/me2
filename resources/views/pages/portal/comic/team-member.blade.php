<x-layouts.dashboard
    title="{{ $member->name }} | {{ __('Communication team') }}"
    description="{{ __('Skills and continuing professional development for a communication team member.') }}"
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
</x-layouts.dashboard>
