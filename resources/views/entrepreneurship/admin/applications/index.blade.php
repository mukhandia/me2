<x-layouts.dashboard
    :title="__('Applications').' | ME2 Foundation'"
    :description="__('Entrepreneurship applications inbox.')"
    :role="__('Entrepreneurship')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Applications')"
        :description="__('Review submissions by status, stage, and location.')"
    >
        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button
                :href="route('portal.admin.entrepreneurship.applications.export', request()->query())"
                variant="secondary"
            >{{ __('Export CSV') }}</x-ui.button>
        </div>
    </x-ui.page-header>

    @if (session('status'))
        <p class="rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    <form method="GET" class="mb-6 grid gap-4 rounded-xl border border-border bg-card p-4 sm:grid-cols-2 lg:grid-cols-5">
        <div>
            <label class="mb-1 block text-xs font-medium" for="status">{{ __('Status') }}</label>
            <select id="status" name="status" class="min-h-11 w-full rounded-xl border border-input bg-background px-3 text-sm">
                <option value="">{{ __('All') }}</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->value }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium" for="stage">{{ __('Stage') }}</label>
            <select id="stage" name="stage" class="min-h-11 w-full rounded-xl border border-input bg-background px-3 text-sm">
                <option value="">{{ __('All') }}</option>
                @foreach ($stages as $stage)
                    <option value="{{ $stage->value }}" @selected(($filters['stage'] ?? '') === $stage->value)>{{ $stage->value }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium" for="location">{{ __('Location') }}</label>
            <input
                id="location"
                type="search"
                name="location"
                value="{{ $filters['location'] ?? '' }}"
                class="min-h-11 w-full rounded-xl border border-input bg-background px-3 text-sm"
                placeholder="{{ __('Country, county, town') }}"
            >
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium" for="assessor">{{ __('Assessor') }}</label>
            <select id="assessor" name="assessor" class="min-h-11 w-full rounded-xl border border-input bg-background px-3 text-sm">
                <option value="">{{ __('All') }}</option>
                <option value="mine" @selected(($filters['assessor'] ?? '') === 'mine')>{{ __('Assigned to me') }}</option>
                <option value="unassigned" @selected(($filters['assessor'] ?? '') === 'unassigned')>{{ __('Unassigned') }}</option>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <x-ui.button type="submit">{{ __('Filter') }}</x-ui.button>
            <a href="{{ route('portal.admin.entrepreneurship.applications.index') }}" class="text-sm underline-offset-4 hover:underline">{{ __('Reset') }}</a>
        </div>
    </form>

    <div class="overflow-x-auto rounded-xl border border-border">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-border bg-card">
                <tr>
                    <th class="px-4 py-3 font-medium">{{ __('Reference') }}</th>
                    <th class="px-4 py-3 font-medium">{{ __('Applicant') }}</th>
                    <th class="px-4 py-3 font-medium">{{ __('Location') }}</th>
                    <th class="px-4 py-3 font-medium">{{ __('Status') }}</th>
                    <th class="px-4 py-3 font-medium">{{ __('Stage') }}</th>
                    <th class="px-4 py-3 font-medium">{{ __('Submitted') }}</th>
                    <th class="px-4 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($applications as $application)
                    <tr class="border-b border-border last:border-b-0">
                        <td class="px-4 py-3 font-mono text-xs">{{ $application->reference }}</td>
                        <td class="px-4 py-3">{{ $application->full_name }}</td>
                        <td class="px-4 py-3">
                            {{ $application->town_community }},
                            {{ $application->county_region }},
                            {{ $application->country }}
                        </td>
                        <td class="px-4 py-3">{{ $application->status?->value }}</td>
                        <td class="px-4 py-3">{{ $application->stage?->value }}</td>
                        <td class="px-4 py-3">
                            {{ $application->submitted_at?->timezone(config('app.timezone'))->format('Y-m-d H:i') }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a
                                href="{{ route('portal.admin.entrepreneurship.applications.show', $application) }}"
                                class="text-sm font-medium underline"
                            >{{ __('Open') }}</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-muted-foreground">
                            {{ __('No applications yet.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $applications->links() }}
    </div>
</x-layouts.dashboard>
