<x-layouts.dashboard
    title="Education support — ME2 Foundation"
    description="School enrollment, fees, welfare, and termly evaluations."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="Education support" description="Track enrollment, school fees, welfare/health/counselling, and termly evaluations." />

    @if (session('status'))
        <x-ui.alert variant="info">{{ session('status') }}</x-ui.alert>
    @endif

    <div class="grid gap-6 xl:grid-cols-2">
        <x-dashboard.card title="Create education support">
            <form method="POST" action="{{ route('portal.admin.education.store') }}" class="space-y-3 text-sm">
                @csrf
                <x-ui.select id="create-child_id" name="child_id" label="Child" required>
                    <option value="">Select child</option>
                    @foreach ($children as $child)
                        <option value="{{ $child->id }}">{{ $child->full_name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input id="create-school_name" name="school_name" label="School name" placeholder="e.g. Bright Future Academy" required />
                <x-ui.input id="create-grade_level" name="grade_level" label="Grade level" placeholder="e.g. Grade 4" />
                <x-ui.input id="create-term_label" name="term_label" label="Term label" placeholder="e.g. 2026-T1" />
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <x-ui.input id="create-enrollment_status" name="enrollment_status" label="Enrollment status" value="enrolled" placeholder="enrolled" />
                    <x-ui.input id="create-school_fees_status" name="school_fees_status" label="School fees status" value="pending" placeholder="pending" />
                </div>
                <x-ui.input id="create-school_fees_amount" name="school_fees_amount" type="number" label="School fees amount" step="0.01" placeholder="0.00" />
                <x-ui.input id="create-welfare_status" name="welfare_status" label="Welfare status" placeholder="e.g. monitoring" />
                <x-ui.input id="create-health_status" name="health_status" label="Health status" placeholder="e.g. good" />
                <x-ui.input id="create-counselling_status" name="counselling_status" label="Counselling status" placeholder="e.g. on_track" />
                <x-ui.input id="create-academic_monitoring_percent" name="academic_monitoring_percent" type="number" label="Academic monitoring %" min="0" max="100" value="70" />
                <x-ui.textarea id="create-support_notes" name="support_notes" label="Notes" rows="3" placeholder="Optional support notes" />
                <button class="min-h-11 rounded-full bg-primary px-5 text-primary-foreground">Create</button>
            </form>
        </x-dashboard.card>

        <x-dashboard.card title="Create termly evaluation">
            <form method="POST" action="{{ route('portal.admin.education.evaluations.store') }}" class="space-y-3 text-sm">
                @csrf
                <x-ui.select id="eval-child_id" name="child_id" label="Child" required>
                    <option value="">Select child</option>
                    @foreach ($children as $child)
                        <option value="{{ $child->id }}">{{ $child->full_name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input id="eval-term_label" name="term_label" label="Term label" placeholder="e.g. 2026-T1" required />
                <x-ui.select id="eval-education_support_id" name="education_support_id" label="Education support">
                    <option value="">Link latest support automatically</option>
                    @foreach ($supports as $support)
                        <option value="{{ $support->id }}">#{{ $support->id }} {{ $support->child?->full_name }} · {{ $support->term_label }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.textarea id="eval-summary" name="summary" label="Summary" rows="3" placeholder="Optional summary override" />
                <button class="min-h-11 rounded-full bg-primary px-5 text-primary-foreground">Save evaluation</button>
            </form>
        </x-dashboard.card>
    </div>

    <x-dashboard.card title="Recent education supports">
        <div class="overflow-x-auto overscroll-x-contain [-webkit-overflow-scrolling:touch]">
            <table class="w-full min-w-[40rem] text-sm">
                <thead>
                    <tr class="border-b border-border text-left text-muted-foreground">
                        <th class="pb-3 pr-3">Child</th>
                        <th class="pb-3 pr-3">School</th>
                        <th class="pb-3 pr-3">Term</th>
                        <th class="pb-3 pr-3">Fees</th>
                        <th class="pb-3">Update</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($supports as $support)
                        <tr class="border-b border-border/60 align-top">
                            <td class="py-3 pr-3">{{ $support->child?->full_name }}</td>
                            <td class="py-3 pr-3">{{ $support->school_name }}</td>
                            <td class="py-3 pr-3">{{ $support->term_label ?: '—' }}</td>
                            <td class="py-3 pr-3">{{ $support->school_fees_status }}</td>
                            <td class="py-3">
                                <form method="POST" action="{{ route('portal.admin.education.update', $support) }}" class="flex flex-wrap items-end gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="school_name" value="{{ $support->school_name }}">
                                    <input type="hidden" name="enrollment_status" value="{{ $support->enrollment_status }}">
                                    <input type="hidden" name="academic_monitoring_percent" value="{{ $support->academic_monitoring_percent }}">
                                    <div class="space-y-1">
                                        <x-ui.label :for="'support-fees-'.$support->id">Fees status</x-ui.label>
                                        <input id="support-fees-{{ $support->id }}" name="school_fees_status" value="{{ $support->school_fees_status }}" class="min-h-10 rounded-lg border border-border px-3">
                                    </div>
                                    <div class="space-y-1">
                                        <x-ui.label :for="'support-welfare-'.$support->id">Welfare</x-ui.label>
                                        <input id="support-welfare-{{ $support->id }}" name="welfare_status" value="{{ $support->welfare_status }}" placeholder="e.g. stable" class="min-h-10 rounded-lg border border-border px-3">
                                    </div>
                                    <button class="min-h-10 rounded-full border border-border px-4">Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $supports->links() }}</div>
    </x-dashboard.card>

    <x-dashboard.card title="Recent termly evaluations">
        <ul class="space-y-3 text-sm">
            @forelse ($evaluations as $evaluation)
                <li>
                    <a class="text-primary underline" href="{{ route('portal.admin.education.evaluations.show', $evaluation) }}">
                        {{ $evaluation->child?->full_name }} · {{ $evaluation->term_label }}
                    </a>
                    <span class="text-muted-foreground"> — {{ \Illuminate\Support\Str::limit($evaluation->summary, 100) }}</span>
                </li>
            @empty
                <li class="text-muted-foreground">No evaluations yet.</li>
            @endforelse
        </ul>
    </x-dashboard.card>
</x-layouts.dashboard>
