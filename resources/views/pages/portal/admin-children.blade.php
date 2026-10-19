<x-layouts.dashboard
    title="Children | ME2 Foundation"
    description="Manage sponsored children and matching."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <div>
        <p class="eyebrow text-primary">Programmes</p>
        <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">Children</h1>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <x-dashboard.card title="Add child" class="xl:col-span-1">
            <form method="POST" action="{{ route('portal.admin.children.store') }}" class="space-y-4">
                @csrf
                <x-ui.input id="create-first_name" name="first_name" label="First name" :value="old('first_name')" required />
                <x-ui.input id="create-last_name" name="last_name" label="Last name" :value="old('last_name')" required />
                <x-ui.input id="create-programme" name="programme" label="Programme" :value="old('programme', 'Education')" required />
                <x-ui.input id="create-school" name="school" label="School" :value="old('school')" />
                <x-ui.input id="create-grade" name="grade" label="Grade" :value="old('grade')" />
                <x-ui.select id="create-status" name="status" label="Status">
                    <option value="awaiting_match">Awaiting match</option>
                    <option value="under_review">Under review</option>
                    <option value="matched">Matched</option>
                </x-ui.select>
                <x-ui.textarea id="create-bio" name="bio" label="Bio" rows="3" :value="old('bio')" />
                <button type="submit" class="min-h-11 w-full rounded-full bg-primary px-5 text-sm text-primary-foreground">Create child</button>
            </form>
        </x-dashboard.card>

        <x-dashboard.card title="Matching queue" class="xl:col-span-2">
            <div class="space-y-6">
                @foreach ($children as $child)
                    <div class="rounded-2xl border border-border p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="font-display text-xl">{{ $child->full_name }}</h3>
                                <p class="mt-1 text-sm text-muted-foreground">{{ $child->programme }} · {{ $child->school ?: 'School TBD' }}</p>
                                <p class="mt-2 text-sm">Sponsor: {{ $child->sponsorship?->sponsor?->name ?? 'Unmatched' }}</p>
                            </div>
                            <x-dashboard.pill>{{ str_replace('_', ' ', $child->status) }}</x-dashboard.pill>
                        </div>

                        <form method="POST" action="{{ route('portal.admin.children.update', $child) }}" class="mt-4 grid gap-3 sm:grid-cols-2">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="first_name" value="{{ $child->first_name }}">
                            <input type="hidden" name="last_name" value="{{ $child->last_name }}">
                            <input type="hidden" name="programme" value="{{ $child->programme }}">
                            <x-ui.input :id="'child-school-'.$child->id" name="school" label="School" :value="$child->school" />
                            <x-ui.input :id="'child-grade-'.$child->id" name="grade" label="Grade" :value="$child->grade" />
                            <x-ui.input :id="'child-attendance-'.$child->id" name="attendance_percent" type="number" label="Attendance %" min="0" max="100" :value="$child->attendance_percent" />
                            <x-ui.input :id="'child-health-'.$child->id" name="health_percent" type="number" label="Health %" min="0" max="100" :value="$child->health_percent" />
                            <x-ui.input :id="'child-mentorship-'.$child->id" name="mentorship_percent" type="number" label="Mentorship %" min="0" max="100" :value="$child->mentorship_percent" />
                            <x-ui.select :id="'child-status-'.$child->id" name="status" label="Status">
                                @foreach (['awaiting_match', 'under_review', 'matched'] as $status)
                                    <option value="{{ $status }}" @selected($child->status === $status)>{{ str_replace('_', ' ', $status) }}</option>
                                @endforeach
                            </x-ui.select>
                            <div class="sm:col-span-2">
                                <x-ui.textarea :id="'child-bio-'.$child->id" name="bio" label="Bio" rows="2" :value="$child->bio" />
                            </div>
                            <button type="submit" class="min-h-11 rounded-full border border-border px-5 text-sm">Update child</button>
                        </form>

                        <form method="POST" action="{{ route('portal.admin.children.match', $child) }}" class="mt-3 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-end">
                            @csrf
                            <div class="w-full min-w-0 flex-1 sm:min-w-[14rem]">
                                <x-ui.select :id="'child-sponsor-'.$child->id" name="user_id" label="Sponsor" required>
                                    <option value="">Select sponsor</option>
                                    @foreach ($sponsors as $sponsor)
                                        <option value="{{ $sponsor->id }}" @selected($child->sponsorship?->user_id === $sponsor->id)>{{ $sponsor->name }}</option>
                                    @endforeach
                                </x-ui.select>
                            </div>
                            <button type="submit" class="min-h-11 w-full rounded-full bg-primary px-5 text-sm text-primary-foreground sm:w-auto">Match sponsor</button>
                        </form>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $children->links() }}</div>
        </x-dashboard.card>
    </div>
</x-layouts.dashboard>
