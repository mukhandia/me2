<x-layouts.dashboard
    title="Volunteers — ME2 Foundation"
    description="Review volunteer applications."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <div>
        <p class="eyebrow text-primary">Programmes</p>
        <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">Volunteers</h1>
    </div>

    <x-dashboard.card title="Applications">
        <div class="space-y-5">
            @foreach ($volunteers as $volunteer)
                <div class="flex flex-col gap-4 rounded-2xl border border-border p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-display text-xl">{{ $volunteer->name }}</h3>
                        <p class="mt-1 text-sm text-muted-foreground">{{ $volunteer->email }} · {{ $volunteer->area_of_interest ?: 'General' }}</p>
                        <p class="mt-1 text-xs text-muted-foreground">Applied {{ $volunteer->applied_at->format('d M Y') }}</p>
                    </div>
                    <form method="POST" action="{{ route('portal.admin.volunteers.update', $volunteer) }}" class="flex flex-wrap items-end gap-3">
                        @csrf
                        @method('PUT')
                        <x-ui.select :id="'volunteer-status-'.$volunteer->id" name="status" label="Status">
                            @foreach (['pending', 'engaged', 'declined'] as $status)
                                <option value="{{ $status }}" @selected($volunteer->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </x-ui.select>
                        <button type="submit" class="min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground">Update</button>
                    </form>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $volunteers->links() }}</div>
    </x-dashboard.card>
</x-layouts.dashboard>
