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

    @if (session('status'))
        <x-ui.alert variant="info">{{ session('status') }}</x-ui.alert>
    @endif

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

    <div class="grid gap-6 xl:grid-cols-3">
        <x-dashboard.card title="Welfare narrative">
            <p class="text-sm leading-relaxed">{{ $evaluation->welfare_summary ?: '—' }}</p>
        </x-dashboard.card>
        <x-dashboard.card title="Health narrative">
            <p class="text-sm leading-relaxed">{{ $evaluation->health_summary ?: '—' }}</p>
        </x-dashboard.card>
        <x-dashboard.card title="Counselling narrative">
            <p class="text-sm leading-relaxed">{{ $evaluation->counselling_summary ?: '—' }}</p>
        </x-dashboard.card>
    </div>

    @if ($evaluation->educationSupport || data_get($evaluation->snapshot, 'school_enrollment') || data_get($evaluation->snapshot, 'school_fee_support'))
        <x-dashboard.card title="Linked support snapshot">
            <dl class="grid gap-3 text-sm sm:grid-cols-2">
                @if ($evaluation->educationSupport)
                    <div><dt class="text-muted-foreground">School (hub)</dt><dd>{{ $evaluation->educationSupport->school_name }}</dd></div>
                    <div><dt class="text-muted-foreground">Fees (hub)</dt><dd><x-ui.status-badge :status="$evaluation->educationSupport->school_fees_status" /></dd></div>
                    <div><dt class="text-muted-foreground">Placement notes</dt><dd>{{ $evaluation->educationSupport->placement_notes ?: '—' }}</dd></div>
                    <div><dt class="text-muted-foreground">Enrollment date</dt><dd>{{ optional($evaluation->educationSupport->enrollment_date)->format('d M Y') ?: '—' }}</dd></div>
                @endif
                @if ($enrollment = data_get($evaluation->snapshot, 'school_enrollment'))
                    <div><dt class="text-muted-foreground">Enrollment record</dt><dd>{{ $enrollment['school_name'] ?? '—' }} · {{ $enrollment['status'] ?? '—' }}</dd></div>
                @endif
                @if ($fee = data_get($evaluation->snapshot, 'school_fee_support'))
                    <div><dt class="text-muted-foreground">Fee support</dt><dd>{{ ($fee['currency'] ?? 'KES').' '.($fee['amount'] ?? '—') }} · {{ $fee['status'] ?? '—' }}</dd></div>
                @endif
                @if ($welfare = data_get($evaluation->snapshot, 'welfare_record'))
                    <div><dt class="text-muted-foreground">Latest welfare</dt><dd>{{ ($welfare['category'] ?? '').' · '.($welfare['status'] ?? '') }}</dd></div>
                @endif
                @if ($health = data_get($evaluation->snapshot, 'health_record'))
                    <div><dt class="text-muted-foreground">Latest health</dt><dd>{{ ($health['category'] ?? '').' · '.($health['status'] ?? '') }}</dd></div>
                @endif
                @if ($counselling = data_get($evaluation->snapshot, 'counselling_record'))
                    <div><dt class="text-muted-foreground">Latest counselling</dt><dd>{{ ($counselling['counsellor'] ?? 'Counsellor').' · '.($counselling['status'] ?? '') }}</dd></div>
                @endif
                @if ($academic = data_get($evaluation->snapshot, 'academic_monitoring'))
                    <div><dt class="text-muted-foreground">Academic monitoring</dt><dd>{{ ($academic['subject'] ?? 'Overall').' · score '.($academic['score'] ?? '—') }}</dd></div>
                @endif
            </dl>
        </x-dashboard.card>
    @endif

    @if ($user->isAdmin())
        <x-dashboard.card title="Edit evaluation">
            <form method="POST" action="{{ route('portal.admin.education.evaluations.update', $evaluation) }}" class="space-y-3 text-sm">
                @csrf
                @method('PUT')
                <x-ui.input id="edit-term_label" name="term_label" label="Term label" :value="old('term_label', $evaluation->term_label)" required />
                <input type="hidden" name="education_support_id" value="{{ $evaluation->education_support_id }}">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <x-ui.input id="edit-academic_score" name="academic_score" type="number" label="Academic score" min="0" max="100" :value="old('academic_score', $evaluation->academic_score)" />
                    <x-ui.input id="edit-attendance_percent" name="attendance_percent" type="number" label="Attendance %" min="0" max="100" :value="old('attendance_percent', $evaluation->attendance_percent)" />
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <x-ui.input id="edit-welfare_score" name="welfare_score" type="number" label="Welfare score" min="0" max="100" :value="old('welfare_score', $evaluation->welfare_score)" />
                    <x-ui.input id="edit-health_score" name="health_score" type="number" label="Health score" min="0" max="100" :value="old('health_score', $evaluation->health_score)" />
                    <x-ui.input id="edit-counselling_score" name="counselling_score" type="number" label="Counselling score" min="0" max="100" :value="old('counselling_score', $evaluation->counselling_score)" />
                </div>
                <x-ui.textarea id="edit-welfare_summary" name="welfare_summary" label="Welfare summary" rows="2" :value="old('welfare_summary', $evaluation->welfare_summary)" />
                <x-ui.textarea id="edit-health_summary" name="health_summary" label="Health summary" rows="2" :value="old('health_summary', $evaluation->health_summary)" />
                <x-ui.textarea id="edit-counselling_summary" name="counselling_summary" label="Counselling summary" rows="2" :value="old('counselling_summary', $evaluation->counselling_summary)" />
                <x-ui.textarea id="edit-summary" name="summary" label="Overall summary" rows="3" :value="old('summary', $evaluation->summary)" />
                <x-ui.textarea id="edit-recommendations" name="recommendations" label="Recommendations" rows="2" :value="old('recommendations', $evaluation->recommendations)" />
                <button class="min-h-11 rounded-full bg-primary px-5 text-primary-foreground">Update evaluation</button>
            </form>
        </x-dashboard.card>
    @endif
</x-layouts.dashboard>
