<x-layouts.dashboard
    title="Termly evaluation — ME2 Foundation"
    description="Education support termly evaluation report."
    :role="$user->isAdmin() ? 'Administrator' : 'Sponsor'"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="'Termly evaluation · '.$evaluation->term_label"
        :description="$evaluation->child->full_name"
    />

    <x-dashboard.card title="Summary">
        <p class="text-[0.95rem] leading-relaxed">{{ $evaluation->summary }}</p>
        @if ($evaluation->recommendations)
            <p class="mt-4 text-sm text-muted-foreground"><strong>Recommendations:</strong> {{ $evaluation->recommendations }}</p>
        @endif
    </x-dashboard.card>

    <div class="grid gap-4 sm:grid-cols-2 sm:gap-6 xl:grid-cols-4">
        <x-dashboard.kpi-card label="Academic" :value="(string) ($evaluation->academic_score ?? '—')" delta="Score" icon="graduation-cap" />
        <x-dashboard.kpi-card label="Attendance" :value="(string) ($evaluation->attendance_percent ?? '—').'%'" delta="Presence" icon="calendar-check" />
        <x-dashboard.kpi-card label="Welfare" :value="(string) ($evaluation->welfare_score ?? '—')" delta="Score" icon="heart-pulse" />
        <x-dashboard.kpi-card label="Health" :value="(string) ($evaluation->health_score ?? '—')" delta="Score" icon="activity" />
    </div>

    @if ($evaluation->educationSupport)
        <x-dashboard.card title="Linked education support">
            <dl class="grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-muted-foreground">School</dt><dd>{{ $evaluation->educationSupport->school_name }}</dd></div>
                <div><dt class="text-muted-foreground">Fees</dt><dd>{{ $evaluation->educationSupport->school_fees_status }}</dd></div>
                <div><dt class="text-muted-foreground">Welfare</dt><dd>{{ $evaluation->educationSupport->welfare_status ?: '—' }}</dd></div>
                <div><dt class="text-muted-foreground">Counselling</dt><dd>{{ $evaluation->educationSupport->counselling_status ?: '—' }}</dd></div>
            </dl>
        </x-dashboard.card>
    @endif
</x-layouts.dashboard>
