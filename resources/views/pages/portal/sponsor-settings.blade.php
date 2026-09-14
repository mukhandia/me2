<x-layouts.dashboard
    title="Settings — ME2 Foundation"
    description="Update your sponsor profile."
    role="Sponsor"
    :user-name="$user->name"
    :groups="$groups"
>
    <div>
        <p class="eyebrow text-primary">Account</p>
        <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">Settings</h1>
    </div>

    <x-dashboard.card title="Profile">
        <form method="POST" action="{{ route('portal.sponsor.settings.update') }}" class="max-w-lg space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="eyebrow block text-muted-foreground">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm">
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="eyebrow block text-muted-foreground">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm">
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="min-h-11 rounded-full bg-primary px-6 text-sm text-primary-foreground">Save changes</button>
        </form>
    </x-dashboard.card>
</x-layouts.dashboard>
