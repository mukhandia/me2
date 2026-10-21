<x-layouts.dashboard
    :title="__('Partnership applications').' | ME2 Foundation'"
    :description="__('Review CoMiC partnership applications.')"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Partnership applications')"
        :description="__('Set each application to pending, in review, approved, or rejected.')"
    />

    @if (session('status'))
        <div class="mb-6"><x-ui.alert variant="success">{{ session('status') }}</x-ui.alert></div>
    @endif

    <div class="space-y-4">
        @forelse ($applications as $application)
            <x-ui.card>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-medium">{{ $application->organization_name }}</h2>
                        <p class="text-sm text-muted-foreground">{{ $application->contact_name }} · {{ $application->email }}</p>
                    </div>
                    <p class="text-sm font-medium">{{ $application->partner_type->label() }}</p>
                </div>
                <p class="mt-3 text-sm">{{ $application->proposal }}</p>
                <form method="POST" action="{{ route('comic.partnerships.update', $application) }}" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    @method('PUT')
                    <x-ui.select :label="__('Status')" name="status">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($application->status === $status)>{{ $status->label() }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.button type="submit">{{ __('Update status') }}</x-ui.button>
                </form>
            </x-ui.card>
        @empty
            <p class="text-sm text-muted-foreground">{{ __('No partnership applications yet.') }}</p>
        @endforelse
    </div>
</x-layouts.dashboard>
