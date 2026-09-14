<x-layouts.dashboard
    title="Education support | ME2 Foundation"
    description="School enrollment, fees, welfare, and termly evaluations."
    role="{{ $user?->role?->portalLabel() ?? 'Staff' }}"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="Education support" description="Case-worker desk for enrollments, fees, welfare, health, counselling, academic monitoring, and termly evaluations." />

    @if (session('status'))
        <x-ui.alert variant="info">{{ session('status') }}</x-ui.alert>
    @endif

    @if (count($deskLinks) > 0)
    <x-dashboard.card title="Education case desks">
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($deskLinks as $link)
                <a href="{{ $link['href'] }}" class="rounded-xl border border-border bg-background/60 p-4 transition hover:border-primary/40 hover:bg-muted/40">
                    <p class="font-medium text-foreground">{{ $link['label'] }}</p>
                    <p class="mt-1 text-sm text-muted-foreground">{{ $link['description'] }}</p>
                </a>
            @endforeach
        </div>
    </x-dashboard.card>
    @endif

    <div class="grid gap-6 xl:grid-cols-2">
        <x-dashboard.card title="Create education support">
            <form method="POST" action="{{ route('portal.admin.education.store') }}" class="space-y-3 text-sm">
                @csrf
                <x-ui.select id="create-child_id" name="child_id" label="Child" required>
                    <option value="">Select child</option>
                    @foreach ($children as $child)
                        <option value="{{ $child->id }}" @selected(old('child_id') == $child->id)>{{ $child->full_name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input id="create-school_name" name="school_name" label="School name" :value="old('school_name')" placeholder="e.g. Bright Future Academy" required />
                <x-ui.input id="create-grade_level" name="grade_level" label="Grade level" :value="old('grade_level')" placeholder="e.g. Grade 4" />
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <x-ui.select id="create-enrollment_status" name="enrollment_status" label="Enrollment status" required>
                        @foreach ($enrollmentStatuses as $status)
                            <option value="{{ $status }}" @selected(old('enrollment_status', 'enrolled') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.input id="create-enrollment_date" name="enrollment_date" type="date" label="Enrollment date" :value="old('enrollment_date', now()->toDateString())" />
                </div>
                <x-ui.textarea id="create-placement_notes" name="placement_notes" label="Placement notes" rows="2" :value="old('placement_notes')" placeholder="Placement context for the case worker" />
                <x-ui.input id="create-term_label" name="term_label" label="Term label" :value="old('term_label')" placeholder="e.g. 2026-T1" />
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <x-ui.input id="create-school_fees_amount" name="school_fees_amount" type="number" label="School fees amount" step="0.01" :value="old('school_fees_amount')" placeholder="0.00" />
                    <x-ui.select id="create-school_fees_status" name="school_fees_status" label="School fees status" required>
                        @foreach ($feeStatuses as $status)
                            <option value="{{ $status }}" @selected(old('school_fees_status', 'pending') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                        @endforeach
                    </x-ui.select>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <x-ui.select id="create-welfare_status" name="welfare_status" label="Welfare status">
                        <option value="">—</option>
                        @foreach ($supportStatuses as $status)
                            <option value="{{ $status }}" @selected(old('welfare_status') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.select id="create-health_status" name="health_status" label="Health status">
                        <option value="">—</option>
                        @foreach ($supportStatuses as $status)
                            <option value="{{ $status }}" @selected(old('health_status') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.select id="create-counselling_status" name="counselling_status" label="Counselling status">
                        <option value="">—</option>
                        @foreach ($supportStatuses as $status)
                            <option value="{{ $status }}" @selected(old('counselling_status') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                        @endforeach
                    </x-ui.select>
                </div>
                <x-ui.input id="create-academic_monitoring_percent" name="academic_monitoring_percent" type="number" label="Academic monitoring %" min="0" max="100" :value="old('academic_monitoring_percent', 70)" />
                <x-ui.textarea id="create-support_notes" name="support_notes" label="Notes" rows="3" :value="old('support_notes')" placeholder="Optional support notes" />
                <button class="min-h-11 rounded-full bg-primary px-5 text-primary-foreground">Create</button>
            </form>
        </x-dashboard.card>

        <x-dashboard.card title="Create termly evaluation">
            <form method="POST" action="{{ route('portal.admin.education.evaluations.store') }}" class="space-y-3 text-sm">
                @csrf
                <x-ui.select id="eval-child_id" name="child_id" label="Child" required>
                    <option value="">Select child</option>
                    @foreach ($children as $child)
                        <option value="{{ $child->id }}" @selected(old('child_id') == $child->id)>{{ $child->full_name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input id="eval-term_label" name="term_label" label="Term label" :value="old('term_label')" placeholder="e.g. 2026-T1" required />
                <x-ui.select id="eval-education_support_id" name="education_support_id" label="Education support">
                    <option value="">Link latest support automatically</option>
                    @foreach ($supports as $support)
                        <option value="{{ $support->id }}" @selected(old('education_support_id') == $support->id)>#{{ $support->id }} {{ $support->child?->full_name }} · {{ $support->term_label }}</option>
                    @endforeach
                </x-ui.select>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <x-ui.input id="eval-academic_score" name="academic_score" type="number" label="Academic score" min="0" max="100" :value="old('academic_score')" />
                    <x-ui.input id="eval-attendance_percent" name="attendance_percent" type="number" label="Attendance %" min="0" max="100" :value="old('attendance_percent')" />
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <x-ui.input id="eval-welfare_score" name="welfare_score" type="number" label="Welfare score" min="0" max="100" :value="old('welfare_score')" />
                    <x-ui.input id="eval-health_score" name="health_score" type="number" label="Health score" min="0" max="100" :value="old('health_score')" />
                    <x-ui.input id="eval-counselling_score" name="counselling_score" type="number" label="Counselling score" min="0" max="100" :value="old('counselling_score')" />
                </div>
                <x-ui.textarea id="eval-welfare_summary" name="welfare_summary" label="Welfare summary" rows="2" :value="old('welfare_summary')" placeholder="Editable welfare narrative" />
                <x-ui.textarea id="eval-health_summary" name="health_summary" label="Health summary" rows="2" :value="old('health_summary')" placeholder="Editable health narrative" />
                <x-ui.textarea id="eval-counselling_summary" name="counselling_summary" label="Counselling summary" rows="2" :value="old('counselling_summary')" placeholder="Editable counselling narrative" />
                <x-ui.textarea id="eval-summary" name="summary" label="Overall summary" rows="3" :value="old('summary')" placeholder="Optional overall summary" />
                <x-ui.textarea id="eval-recommendations" name="recommendations" label="Recommendations" rows="2" :value="old('recommendations')" placeholder="Optional recommendations" />
                <button class="min-h-11 rounded-full bg-primary px-5 text-primary-foreground">Save evaluation</button>
            </form>
        </x-dashboard.card>
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
        <x-dashboard.card title="Upload progress photo">
            <form method="POST" action="{{ route('portal.admin.education.photos.store') }}" enctype="multipart/form-data" class="space-y-3 text-sm">
                @csrf
                <x-ui.select id="photo-child_id" name="child_id" label="Child" required>
                    <option value="">Select child</option>
                    @foreach ($children as $child)
                        <option value="{{ $child->id }}" @selected(old('child_id') == $child->id)>{{ $child->full_name }}{{ $child->photo_consent ? '' : ' (no photo consent)' }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input id="photo-file" name="photo" type="file" label="Photo" accept="image/jpeg,image/png,image/webp" required />
                <x-ui.input id="photo-caption" name="caption" label="Caption" :value="old('caption')" placeholder="e.g. Mentoring day at school" />
                <x-ui.input id="photo-taken_on" name="taken_on" type="date" label="Taken on" :value="old('taken_on', now()->toDateString())" />
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="visible_to_sponsors" value="1" @checked(old('visible_to_sponsors', true))>
                    Visible to sponsors (also requires child photo consent)
                </label>
                <button class="min-h-11 rounded-full bg-primary px-5 text-primary-foreground">Upload photo</button>
            </form>
        </x-dashboard.card>

        <x-dashboard.card title="Publish progress update">
            <form method="POST" action="{{ route('portal.admin.education.updates.store') }}" class="space-y-3 text-sm">
                @csrf
                <x-ui.select id="update-child_id" name="child_id" label="Child" required>
                    <option value="">Select child</option>
                    @foreach ($children as $child)
                        <option value="{{ $child->id }}" @selected(old('child_id') == $child->id)>{{ $child->full_name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input id="update-title" name="title" label="Title" :value="old('title')" placeholder="e.g. Term 1 classroom update" required />
                <x-ui.textarea id="update-body" name="body" label="Body" rows="4" :value="old('body')" placeholder="Share progress for the sponsor" required />
                <x-ui.select id="update-child_photo_id" name="child_photo_id" label="Optional photo">
                    <option value="">No photo</option>
                    @foreach ($recentPhotos as $photo)
                        <option value="{{ $photo->id }}" @selected(old('child_photo_id') == $photo->id)>
                            {{ $photo->child?->full_name }} · {{ $photo->caption ?: $photo->original_name }}
                        </option>
                    @endforeach
                </x-ui.select>
                <x-ui.input id="update-published_at" name="published_at" type="datetime-local" label="Published at" :value="old('published_at')" />
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="notify_sponsors" value="1" @checked(old('notify_sponsors', true))>
                    Notify active sponsors
                </label>
                <button class="min-h-11 rounded-full bg-primary px-5 text-primary-foreground">Publish update</button>
            </form>
        </x-dashboard.card>
    </div>

    <x-dashboard.card title="Recent education supports">
        <div class="overflow-x-auto overscroll-x-contain [-webkit-overflow-scrolling:touch]">
            <table class="w-full min-w-[48rem] text-sm">
                <thead>
                    <tr class="border-b border-border text-left text-muted-foreground">
                        <th class="pb-3 pr-3">Child</th>
                        <th class="pb-3 pr-3">School</th>
                        <th class="pb-3 pr-3">Enrollment</th>
                        <th class="pb-3 pr-3">Term</th>
                        <th class="pb-3 pr-3">Fees</th>
                        <th class="pb-3">Update</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($supports as $support)
                        <tr class="border-b border-border/60 align-top">
                            <td class="py-3 pr-3">{{ $support->child?->full_name }}</td>
                            <td class="py-3 pr-3">
                                <div>{{ $support->school_name }}</div>
                                <div class="text-xs text-muted-foreground">{{ $support->placement_notes ?: 'No placement notes' }}</div>
                            </td>
                            <td class="py-3 pr-3">
                                <x-ui.status-badge :status="$support->enrollment_status" />
                                <div class="mt-1 text-xs text-muted-foreground">{{ optional($support->enrollment_date)->format('d M Y') ?: '—' }}</div>
                            </td>
                            <td class="py-3 pr-3">{{ $support->term_label ?: '—' }}</td>
                            <td class="py-3 pr-3"><x-ui.status-badge :status="$support->school_fees_status" /></td>
                            <td class="py-3">
                                <form method="POST" action="{{ route('portal.admin.education.update', $support) }}" class="grid max-w-xl gap-2 sm:grid-cols-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="school_name" value="{{ $support->school_name }}">
                                    <input type="hidden" name="grade_level" value="{{ $support->grade_level }}">
                                    <input type="hidden" name="enrollment_status" value="{{ $support->enrollment_status }}">
                                    <input type="hidden" name="enrollment_date" value="{{ optional($support->enrollment_date)?->toDateString() }}">
                                    <input type="hidden" name="placement_notes" value="{{ $support->placement_notes }}">
                                    <input type="hidden" name="academic_monitoring_percent" value="{{ $support->academic_monitoring_percent }}">
                                    <input type="hidden" name="term_label" value="{{ $support->term_label }}">
                                    <input type="hidden" name="support_notes" value="{{ $support->support_notes }}">
                                    <input type="hidden" name="school_fees_amount" value="{{ $support->school_fees_amount }}">
                                    <input type="hidden" name="health_status" value="{{ $support->health_status }}">
                                    <input type="hidden" name="counselling_status" value="{{ $support->counselling_status }}">
                                    <div>
                                        <x-ui.label :for="'support-fees-'.$support->id">Fees status</x-ui.label>
                                        <select id="support-fees-{{ $support->id }}" name="school_fees_status" class="mt-1 min-h-10 w-full rounded-lg border border-border bg-background px-3">
                                            @foreach ($feeStatuses as $status)
                                                <option value="{{ $status }}" @selected($support->school_fees_status === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <x-ui.label :for="'support-welfare-'.$support->id">Welfare</x-ui.label>
                                        <select id="support-welfare-{{ $support->id }}" name="welfare_status" class="mt-1 min-h-10 w-full rounded-lg border border-border bg-background px-3">
                                            <option value="">—</option>
                                            @foreach ($supportStatuses as $status)
                                                <option value="{{ $status }}" @selected($support->welfare_status === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button class="min-h-10 rounded-full border border-border px-4 sm:col-span-2">Save</button>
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
                    <span class="text-muted-foreground"> · {{ \Illuminate\Support\Str::limit($evaluation->summary, 100) }}</span>
                </li>
            @empty
                <li class="text-muted-foreground">No evaluations yet.</li>
            @endforelse
        </ul>
    </x-dashboard.card>
</x-layouts.dashboard>
