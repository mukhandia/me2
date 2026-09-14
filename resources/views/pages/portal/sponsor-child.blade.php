<x-layouts.dashboard
    title="Sponsored Child | ME2 Foundation"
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
                src="{{ $child->display_photo }}"
                alt="{{ $child->photo_consent ? $child->full_name : 'Learner photo pending consent' }}"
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
                                    · {{ \Illuminate\Support\Str::limit($evaluation->summary, 120) }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </x-dashboard.card>
        </div>

        <x-dashboard.card title="Photo gallery">
            @if ($child->photo_consent)
                @if ($gallery->isNotEmpty())
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($gallery as $photo)
                            <figure class="overflow-hidden rounded-xl border border-border bg-surface">
                                <a href="{{ route('portal.child-photos.show', $photo) }}" class="block">
                                    <img
                                        src="{{ route('portal.child-photos.show', $photo) }}"
                                        alt="{{ $photo->caption ?: 'Progress photo of '.$child->first_name }}"
                                        class="aspect-[4/3] w-full object-cover"
                                        loading="lazy"
                                    >
                                </a>
                                <figcaption class="space-y-1 p-3 text-sm">
                                    <p class="font-medium">{{ $photo->caption ?: 'Progress photo' }}</p>
                                    <p class="text-muted-foreground">{{ $photo->taken_on?->format('d M Y') ?? $photo->created_at->format('d M Y') }}</p>
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-muted-foreground">No progress photos have been shared yet.</p>
                @endif
            @else
                <p class="text-sm text-muted-foreground">Photo gallery is unavailable until guardian photo consent is on file. Profile uses a placeholder image.</p>
            @endif
        </x-dashboard.card>

        <x-dashboard.card title="Recent progress updates">
            <ul class="space-y-4 text-sm">
                @forelse ($updates as $update)
                    <li class="rounded-xl border border-border p-4">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <h3 class="font-medium">{{ $update->title }}</h3>
                            <time class="text-xs text-muted-foreground">{{ $update->published_at?->format('d M Y') }}</time>
                        </div>
                        <p class="mt-2 text-muted-foreground">{{ \Illuminate\Support\Str::limit($update->body, 180) }}</p>
                    </li>
                @empty
                    <li class="text-muted-foreground">No published updates yet.</li>
                @endforelse
            </ul>
            <div class="mt-4">
                <a href="{{ route('portal.sponsor.updates') }}" class="text-sm font-medium text-primary">Open updates stream</a>
            </div>
        </x-dashboard.card>

        <x-dashboard.card title="Welfare & education records">
            <p class="mb-6 text-sm text-muted-foreground">Read-only summaries from the education module for your sponsored learner. Internal case notes are not shown.</p>

            <div class="grid gap-8 lg:grid-cols-2">
                <section>
                    <h3 class="font-display text-lg">School enrollments</h3>
                    <ul class="mt-3 space-y-3 text-sm">
                        @forelse ($enrollments as $enrollment)
                            <li class="rounded-xl border border-border p-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-medium">{{ $enrollment->school_name }}</span>
                                    <x-ui.status-badge :status="$enrollment->status" />
                                </div>
                                <p class="mt-1 text-muted-foreground">{{ $enrollment->grade_level ?: '—' }} · {{ $enrollment->enrollment_date?->format('d M Y') ?: '—' }} · {{ $enrollment->term_label ?: 'Ongoing' }}</p>
                            </li>
                        @empty
                            <li class="text-muted-foreground">No enrollments recorded.</li>
                        @endforelse
                    </ul>
                </section>

                <section>
                    <h3 class="font-display text-lg">Fee supports</h3>
                    <ul class="mt-3 space-y-3 text-sm">
                        @forelse ($feeSupports as $fee)
                            <li class="rounded-xl border border-border p-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-medium">{{ $fee->currency }} {{ number_format((float) $fee->amount, 0) }}</span>
                                    <x-ui.status-badge :status="$fee->status" />
                                </div>
                                <p class="mt-1 text-muted-foreground">{{ $fee->term_label ?: '—' }} · Paid {{ $fee->paid_at?->format('d M Y') ?: '—' }}</p>
                            </li>
                        @empty
                            <li class="text-muted-foreground">No fee supports recorded.</li>
                        @endforelse
                    </ul>
                </section>

                <section>
                    <h3 class="font-display text-lg">Welfare support</h3>
                    <ul class="mt-3 space-y-3 text-sm">
                        @forelse ($welfareRecords as $record)
                            <li class="rounded-xl border border-border p-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-medium capitalize">{{ str_replace('_', ' ', $record->category) }}</span>
                                    <x-ui.status-badge :status="$record->status" />
                                </div>
                                <p class="mt-1 text-muted-foreground">{{ $record->recorded_on?->format('d M Y') }} · {{ $record->term_label ?: '—' }}</p>
                            </li>
                        @empty
                            <li class="text-muted-foreground">No welfare records.</li>
                        @endforelse
                    </ul>
                </section>

                <section>
                    <h3 class="font-display text-lg">Health support</h3>
                    <ul class="mt-3 space-y-3 text-sm">
                        @forelse ($healthRecords as $record)
                            <li class="rounded-xl border border-border p-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-medium capitalize">{{ str_replace('_', ' ', $record->category) }}</span>
                                    <x-ui.status-badge :status="$record->status" />
                                </div>
                                <p class="mt-1 text-muted-foreground">{{ $record->recorded_on?->format('d M Y') }} · {{ $record->term_label ?: '—' }}</p>
                            </li>
                        @empty
                            <li class="text-muted-foreground">No health records.</li>
                        @endforelse
                    </ul>
                </section>

                <section>
                    <h3 class="font-display text-lg">Counselling</h3>
                    <ul class="mt-3 space-y-3 text-sm">
                        @forelse ($counsellingRecords as $record)
                            <li class="rounded-xl border border-border p-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-medium">{{ $record->counsellor ?: 'Counsellor' }}</span>
                                    <x-ui.status-badge :status="$record->status" />
                                </div>
                                <p class="mt-1 text-muted-foreground">Session {{ $record->session_date?->format('d M Y') }} · Follow-up {{ $record->follow_up_date?->format('d M Y') ?: '—' }}</p>
                            </li>
                        @empty
                            <li class="text-muted-foreground">No counselling records.</li>
                        @endforelse
                    </ul>
                </section>

                <section>
                    <h3 class="font-display text-lg">Academic monitoring</h3>
                    <ul class="mt-3 space-y-3 text-sm">
                        @forelse ($academicMonitoring as $entry)
                            <li class="rounded-xl border border-border p-3">
                                <p class="font-medium">{{ $entry->subject }} · {{ $entry->term_label }}</p>
                                <p class="mt-1 text-muted-foreground">Score {{ $entry->score ?? '—' }} · Attendance {{ $entry->attendance_percent ?? '—' }}% · Monitoring {{ $entry->monitoring_percent ?? '—' }}%</p>
                            </li>
                        @empty
                            <li class="text-muted-foreground">No academic monitoring entries.</li>
                        @endforelse
                    </ul>
                </section>
            </div>
        </x-dashboard.card>
    @else
        <x-dashboard.card title="Awaiting match">
            <p class="text-sm text-muted-foreground">An administrator will match you to a child in the sponsorship programme.</p>
        </x-dashboard.card>
    @endif
</x-layouts.dashboard>
