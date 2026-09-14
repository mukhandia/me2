<x-layouts.dashboard
    title="Intake · {{ $child->full_name }} | ME2 Foundation"
    description="Review and advance intake status."
    role="{{ $user->role?->portalLabel() ?? 'Staff' }}"
    :user-name="$user->name"
    :groups="$groups"
>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow text-primary">Intake record</p>
            <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">{{ $child->full_name }}</h1>
            <p class="mt-2 flex flex-wrap items-center gap-2 text-sm text-muted-foreground">
                Current status:
                <x-ui.status-badge :status="$child->status" />
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <x-ui.button href="{{ route('portal.admin.intake') }}" variant="outline">Back to pipeline</x-ui.button>
            @if ($child->public_slug)
                <x-ui.button href="{{ route('sponsorship.children.show', $child->public_slug) }}" variant="secondary">Public profile</x-ui.button>
            @endif
        </div>
    </div>

    @if (session('status'))
        <x-ui.alert class="mt-6">{{ session('status') }}</x-ui.alert>
    @endif

    <div class="mt-8 grid gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2">
            <x-slot:header>
                <h2 class="font-display text-xl">Child profiling</h2>
            </x-slot:header>
            <form method="POST" action="{{ route('portal.admin.intake.update', $child) }}" class="grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <x-ui.input name="first_name" label="First name" :value="old('first_name', $child->first_name)" required />
                <x-ui.input name="last_name" label="Last name" :value="old('last_name', $child->last_name)" required />
                <x-ui.input name="programme" label="Programme" :value="old('programme', $child->programme)" required />
                <x-ui.input name="school" label="School" :value="old('school', $child->school)" />
                <x-ui.input name="grade" label="Grade" :value="old('grade', $child->grade)" />
                <x-ui.input name="guardian_name" label="Guardian" :value="old('guardian_name', $child->guardian_name)" />
                <x-ui.input name="location" label="Location" :value="old('location', $child->location)" />
                <x-ui.input name="community_name" label="Community" :value="old('community_name', $child->community_name)" />
                <div class="sm:col-span-2">
                    <x-ui.textarea name="scout_notes" label="Scout notes" :value="old('scout_notes', $child->scout_notes)" rows="3" />
                </div>
                <div class="sm:col-span-2">
                    <x-ui.textarea name="needs_assessment" label="Needs assessment" :value="old('needs_assessment', $child->needs_assessment)" rows="3" />
                </div>
                <div class="sm:col-span-2">
                    <x-ui.textarea name="profile_notes" label="Profile notes" :value="old('profile_notes', $child->profile_notes)" rows="3" />
                </div>
                <div class="sm:col-span-2">
                    <x-ui.textarea name="public_story" label="Sponsor-friendly story" :value="old('public_story', $child->public_story)" rows="3" />
                </div>
                <div class="sm:col-span-2">
                    <x-ui.textarea name="bio" label="Internal bio" :value="old('bio', $child->bio)" rows="3" />
                </div>
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="photo_consent" value="1" @checked(old('photo_consent', $child->photo_consent))>
                    Photo consent on file
                </label>
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $child->is_featured))>
                    Feature when approved
                </label>
                <div class="sm:col-span-2">
                    <x-ui.button type="submit">Save profile</x-ui.button>
                </div>
            </form>
        </x-ui.card>

        <div class="space-y-6">
            <x-ui.card>
                <x-slot:header>
                    <h2 class="font-display text-xl">Advance workflow</h2>
                </x-slot:header>
                <form method="POST" action="{{ route('portal.admin.intake.transition', $child) }}" class="space-y-4">
                    @csrf
                    <x-ui.select name="status" label="Next status" required>
                        @foreach ($nextStatuses as $status)
                            <option value="{{ $status->value }}">{{ $status->label() }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.textarea name="needs_assessment" label="Needs assessment (required to leave scouting)" rows="3" :value="old('needs_assessment', $child->needs_assessment)" />
                    <x-ui.textarea name="profile_notes" label="Profile notes (required before profiled / review)" rows="3" :value="old('profile_notes', $child->profile_notes)" />
                    <x-ui.textarea name="intake_notes" label="Review notes" rows="3" />
                    <x-ui.input name="rejection_reason" label="Rejection reason (required when rejecting)" :value="old('rejection_reason')" />
                    <label class="inline-flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_featured" value="1">
                        Mark featured on approval
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm">
                        <input type="checkbox" name="photo_consent" value="1" @checked($child->photo_consent)>
                        Confirm photo consent
                    </label>
                    <x-ui.button type="submit" class="w-full">Update status</x-ui.button>
                </form>
            </x-ui.card>

            <x-ui.card>
                <x-slot:header>
                    <h2 class="font-display text-xl">Status timeline</h2>
                </x-slot:header>
                @if ($child->statusTransitions->isEmpty())
                    <p class="text-sm text-muted-foreground">No status history recorded yet.</p>
                @else
                    <ol class="space-y-4">
                        @foreach ($child->statusTransitions as $transition)
                            <li class="border-b border-border pb-4 last:border-0 last:pb-0">
                                <p class="text-sm font-medium">
                                    {{ $transition->from_status ? str_replace('_', ' ', $transition->from_status) : 'new' }}
                                    →
                                    {{ str_replace('_', ' ', $transition->to_status) }}
                                </p>
                                <p class="mt-1 text-xs text-muted-foreground">
                                    {{ $transition->created_at?->toDayDateTimeString() }}
                                    ·
                                    {{ $transition->actor?->name ?? 'System' }}
                                </p>
                                @if ($transition->notes)
                                    <p class="mt-2 text-sm">{{ $transition->notes }}</p>
                                @endif
                                @if ($transition->rejection_reason)
                                    <p class="mt-2 text-sm text-destructive">Why: {{ $transition->rejection_reason }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @endif

                <dl class="mt-6 space-y-3 border-t border-border pt-4 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-muted-foreground">Scouted</dt><dd>{{ optional($child->scouted_at)?->toDayDateTimeString() ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted-foreground">Assessed</dt><dd>{{ optional($child->assessed_at)?->toDayDateTimeString() ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted-foreground">Profiled</dt><dd>{{ optional($child->profiled_at)?->toDayDateTimeString() ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted-foreground">Reviewed</dt><dd>{{ optional($child->reviewed_at)?->toDayDateTimeString() ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted-foreground">Approved</dt><dd>{{ optional($child->approved_at)?->toDayDateTimeString() ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted-foreground">Matched</dt><dd>{{ optional($child->matched_at)?->toDayDateTimeString() ?: '—' }}</dd></div>
                </dl>
            </x-ui.card>
        </div>
    </div>
</x-layouts.dashboard>
