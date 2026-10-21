<x-layouts.dashboard
    title="{{ __('Communication Passport') }} | ME2 Foundation"
    description="{{ __('The living communication record for this church.') }}"
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        title="{{ __('CoMiC Church Communication Passport') }}"
        :description="$church->name.' · '.__('A living record for authorized leaders.')"
    >
        <x-ui.button :href="route('portal.church.passport.pdf', ['church' => $church->id])" variant="outline">{{ __('Download PDF') }}</x-ui.button>
        <x-ui.button :href="route('portal.church.passport.print', ['church' => $church->id])" variant="outline">{{ __('Print') }}</x-ui.button>
    </x-ui.page-header>

    @php
        $profile = $passport['profile'];
        $capacity = $passport['capacity'];
        $maturity = $passport['maturity'];
        $scoreText = fn ($score) => $score === null ? '—' : number_format((float) $score, 1);
    @endphp

    <x-ui.card title="{{ __('Profile and communication environment') }}">
        <p class="font-medium">{{ $profile['name'] }}</p>
        @if ($profile['denomination'])<p class="text-sm">{{ $profile['denomination'] }}</p>@endif
        @if ($profile['place'])<p class="text-sm text-muted-foreground">{{ $profile['place'] }}</p>@endif
        @if ($profile['website'])<p class="text-sm">{{ $profile['website'] }}</p>@endif
        @if ($profile['contact_person'])<p class="mt-2 text-sm">{{ __('Contact') }}: {{ $profile['contact_person'] }}</p>@endif
        @if ($profile['communication_lead'])<p class="text-sm">{{ __('Communication lead') }}: {{ $profile['communication_lead'] }}</p>@endif
        @if ($profile['team_size'])<p class="text-sm">{{ __('Communication team size') }}: {{ $profile['team_size'] }}</p>@endif
        <p class="mt-3 text-sm">{{ $profile['channels'] === [] ? __('None recorded yet.') : implode(', ', $profile['channels']) }}</p>
    </x-ui.card>

    <div class="grid gap-4 md:grid-cols-3">
        <x-ui.card title="{{ __('Current score') }}">
            <p class="font-display text-3xl">{{ $scoreText($passport['score']) }} / 5</p>
        </x-ui.card>
        <x-ui.card title="{{ __('CoMiC Maturity Index') }}">
            @if (($maturity['score'] ?? null) === null)
                <p class="text-sm text-muted-foreground">{{ __('Not enough maturity data yet.') }}</p>
            @else
                <p class="font-display text-3xl">{{ $maturity['stage'] }}</p>
                <p class="text-sm text-muted-foreground">{{ number_format((float) $maturity['score'], 1) }} / 5</p>
            @endif
        </x-ui.card>
        <x-ui.card title="{{ __('Team capacity') }}">
            @if (($capacity['score'] ?? null) === null)
                <p class="text-sm text-muted-foreground">{{ __('No team capacity data yet.') }}</p>
            @else
                <p class="font-display text-3xl">{{ number_format((float) $capacity['score'], 1) }} / 5</p>
                <ul class="mt-2 space-y-1 text-sm text-muted-foreground">
                    @foreach ($capacity['dimensions'] as $dimension)
                        @if ($dimension['score'] !== null && $dimension['active'])
                            <li>{{ __($dimension['label']) }} · {{ number_format((float) $dimension['score'], 1) }}</li>
                        @endif
                    @endforeach
                </ul>
            @endif
        </x-ui.card>
    </div>

    <x-ui.card title="{{ __('Foundation, Systems, and Acceleration') }}">
        <x-comic.score-bars
            :items="collect($passport['levels'])->map(fn ($level) => ['label' => __($level['label']), 'score' => $level['score'] ?? 0])->all()"
            :caption="__('Level scores from the latest completed assessment')"
        />
    </x-ui.card>

    <x-ui.card title="{{ __('Progress over time') }}">
        @if ($passport['progress'] === [])
            <p class="text-sm text-muted-foreground">{{ __('No completed assessment yet.') }}</p>
        @else
            <x-comic.score-bars
                :items="collect($passport['progress'])->map(fn ($point) => ['label' => $point['label'], 'score' => $point['score'] ?? 0])->all()"
                :caption="__('Overall score across completed assessments')"
            />
        @endif
    </x-ui.card>

    <div class="grid gap-4 md:grid-cols-3">
        @foreach (['strengths' => __('Strengths'), 'gaps' => __('Gaps'), 'priorities' => __('Priority areas')] as $key => $title)
            <x-ui.card :title="$title">
                <ul class="space-y-2 text-sm">
                    @forelse ($passport[$key] as $item)
                        <li>{{ $item['label'] }}@if ($item['score'] !== null) · {{ number_format($item['score'], 1) }}@endif</li>
                    @empty
                        <li class="text-muted-foreground">{{ __('None recorded yet.') }}</li>
                    @endforelse
                </ul>
            </x-ui.card>
        @endforeach
    </div>

    <x-ui.card title="{{ __('Recommended next steps') }}">
        <ul class="space-y-2 text-sm">
            @forelse ($passport['next_steps'] as $step)
                <li>{{ $step }}</li>
            @empty
                <li class="text-muted-foreground">{{ __('None recorded yet.') }}</li>
            @endforelse
        </ul>
    </x-ui.card>

    <div class="grid gap-4 md:grid-cols-3">
        <x-ui.card title="{{ __('Training completed') }}">
            <ul class="space-y-2 text-sm">
                @forelse ($passport['training'] as $course)
                    <li>{{ $course['title'] }}@if ($course['completed_on']) · {{ $course['completed_on'] }}@endif</li>
                @empty
                    <li class="text-muted-foreground">{{ __('None recorded yet.') }}</li>
                @endforelse
            </ul>
        </x-ui.card>
        <x-ui.card title="{{ __('Certifications') }}">
            <ul class="space-y-2 text-sm">
                @forelse ($passport['certifications'] as $certificate)
                    <li>{{ $certificate['title'] }} · {{ $certificate['number'] }}</li>
                @empty
                    <li class="text-muted-foreground">{{ __('None recorded yet.') }}</li>
                @endforelse
            </ul>
        </x-ui.card>
        <x-ui.card title="{{ __('Interventions') }}">
            <ul class="space-y-2 text-sm">
                @forelse ($passport['interventions'] as $intervention)
                    <li>{{ $intervention['name'] }} · {{ __($intervention['status']) }}</li>
                @empty
                    <li class="text-muted-foreground">{{ __('None recorded yet.') }}</li>
                @endforelse
            </ul>
        </x-ui.card>
    </div>

    <x-ui.card title="{{ __('Compare assessments') }}">
        <div class="flex flex-wrap gap-3 text-sm">
            <a class="text-primary underline" href="{{ route('portal.church.passport', ['church' => $church->id, 'months' => 6]) }}">{{ __('6 months ago') }}</a>
            <a class="text-primary underline" href="{{ route('portal.church.passport', ['church' => $church->id, 'months' => 12]) }}">{{ __('12 months ago') }}</a>
        </div>
        @if (count($passport['progress']) >= 2)
            <form method="GET" action="{{ route('portal.church.passport') }}" class="mt-4 grid gap-3 md:grid-cols-3">
                <input type="hidden" name="church" value="{{ $church->id }}">
                <x-ui.select name="from" label="{{ __('Earlier assessment') }}">
                    @foreach ($passport['progress'] as $point)
                        <option value="{{ $point['id'] }}">{{ $point['label'] }} · {{ $scoreText($point['score']) }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select name="to" label="{{ __('Latest assessment') }}">
                    @foreach ($passport['progress'] as $point)
                        <option value="{{ $point['id'] }}" @selected($loop->last)>{{ $point['label'] }} · {{ $scoreText($point['score']) }}</option>
                    @endforeach
                </x-ui.select>
                <div class="flex items-end">
                    <x-ui.button type="submit">{{ __('Compare') }}</x-ui.button>
                </div>
            </form>
        @endif
        @if ($passport['comparison'])
            <div class="mt-4 text-sm">
                @if ($passport['comparison']['missing_earlier'])
                    <p>{{ __('No earlier assessment was found for that period.') }}</p>
                @elseif ($passport['comparison']['earlier'] && $passport['comparison']['later'])
                    <p>{{ $passport['comparison']['earlier']['label'] }} · {{ $scoreText($passport['comparison']['earlier']['score']) }}</p>
                    <p>{{ $passport['comparison']['later']['label'] }} · {{ $scoreText($passport['comparison']['later']['score']) }}</p>
                    @if ($passport['comparison']['overall_delta'] !== null)
                        <p class="mt-2 font-medium">{{ __('Change') }}: {{ number_format((float) $passport['comparison']['overall_delta'], 1) }}</p>
                    @endif
                @endif
            </div>
        @endif
    </x-ui.card>

    @if ($canShare)
        <x-ui.card title="{{ __('Share with authorized leaders') }}">
            <p class="text-sm text-muted-foreground">{{ __('Grant an existing portal account. The link does not open for anyone else, including someone who only has the address.') }}</p>
            <form method="POST" action="{{ route('portal.church.passport.shares.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                @csrf
                <x-ui.input name="email" type="email" label="{{ __('Leader\'s email') }}" :value="old('email')" required />
                <x-ui.input name="expires_at" type="datetime-local" label="{{ __('Link expires (optional)') }}" :value="old('expires_at')" />
                <div>
                    <x-ui.button type="submit">{{ __('Grant access') }}</x-ui.button>
                </div>
            </form>
            <ul class="mt-6 space-y-3 text-sm">
                @forelse ($shares as $share)
                    <li class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-border px-4 py-3">
                        <span>{{ $share->user->name }} · {{ $share->user->email }}</span>
                        <span class="flex flex-wrap items-center gap-3">
                            <span class="break-all text-xs text-muted-foreground">{{ route('portal.comic.passport.share.show', $share->token) }}</span>
                            <form method="POST" action="{{ route('portal.church.passport.shares.destroy', $share) }}">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" variant="outline" size="sm">{{ __('Revoke') }}</x-ui.button>
                            </form>
                        </span>
                    </li>
                @empty
                    <li class="text-muted-foreground">{{ __('No one else has access yet.') }}</li>
                @endforelse
            </ul>
        </x-ui.card>
    @endif
</x-layouts.dashboard>
