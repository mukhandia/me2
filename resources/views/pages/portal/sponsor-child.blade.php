<x-layouts.dashboard
    title="Sponsored Child — ME2 Foundation"
    description="Details for your sponsored child."
    role="Sponsor"
    :user-name="$user->name"
    :groups="$groups"
>
    <div>
        <p class="eyebrow text-primary">Sponsored Child</p>
        <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">{{ $child?->full_name ?? 'No match yet' }}</h1>
    </div>

    @if ($child)
        <div class="grid gap-6 lg:grid-cols-[240px_minmax(0,1fr)]">
            <img
                src="{{ asset($child->photo_path ?: 'images/sponsorship.jpg') }}"
                alt="{{ $child->full_name }}"
                class="aspect-[4/5] w-full rounded-2xl object-cover"
            >
            <x-dashboard.card title="Profile">
                <dl class="grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-muted-foreground">Programme</dt>
                        <dd class="mt-1 font-medium">{{ $child->programme }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">School</dt>
                        <dd class="mt-1 font-medium">{{ $child->school ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Grade</dt>
                        <dd class="mt-1 font-medium">{{ $child->grade ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Sponsorship started</dt>
                        <dd class="mt-1 font-medium">{{ $sponsorship?->started_at?->format('d M Y') ?? '—' }}</dd>
                    </div>
                </dl>
                <p class="mt-6 text-[0.95rem] leading-relaxed text-muted-foreground">{{ $child->bio }}</p>

                <div class="mt-8 space-y-5">
                    <x-dashboard.progress-row label="Attendance" :value="$child->attendance_percent" />
                    <x-dashboard.progress-row label="Health check-ups" :value="$child->health_percent" />
                    <x-dashboard.progress-row label="Mentorship sessions" :value="$child->mentorship_percent" />
                </div>

                @if ($child->academicScores->isNotEmpty())
                    <div class="mt-8">
                        <h3 class="font-display text-xl">Academic scores</h3>
                        <x-dashboard.bar-chart
                            class="mt-4"
                            caption="Term scores"
                            :data="$child->academicScores->map(fn ($score) => ['label' => $score->term_label, 'value' => $score->score])->all()"
                        />
                    </div>
                @endif

                @if ($child->educationSupports->isNotEmpty())
                    <div class="mt-8">
                        <h3 class="font-display text-xl">Education support</h3>
                        <ul class="mt-4 space-y-3 text-sm">
                            @foreach ($child->educationSupports as $support)
                                <li class="rounded-xl border border-border p-4">
                                    <p class="font-medium">{{ $support->school_name }} · {{ $support->term_label ?: 'Ongoing' }}</p>
                                    <p class="mt-1 text-muted-foreground">Fees {{ $support->school_fees_status }} · Welfare {{ $support->welfare_status ?: '—' }} · Health {{ $support->health_status ?: '—' }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($child->termlyEvaluations->isNotEmpty())
                    <div class="mt-8">
                        <h3 class="font-display text-xl">Termly evaluations</h3>
                        <ul class="mt-4 space-y-2 text-sm">
                            @foreach ($child->termlyEvaluations as $evaluation)
                                <li>
                                    <a class="text-primary underline" href="{{ route('portal.sponsor.evaluations.show', $evaluation) }}">{{ $evaluation->term_label }}</a>
                                    — {{ \Illuminate\Support\Str::limit($evaluation->summary, 120) }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </x-dashboard.card>
        </div>
    @else
        <x-dashboard.card title="Awaiting match">
            <p class="text-sm text-muted-foreground">An administrator will match you to a child in the sponsorship programme.</p>
        </x-dashboard.card>
    @endif
</x-layouts.dashboard>
