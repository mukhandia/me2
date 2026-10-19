<x-layouts.site
    title="Set password | ME2 Foundation"
    description="Choose a password for your ME2 account."
    robots="noindex"
>
    <div class="flex justify-center bg-surface px-4 py-10 sm:py-14">
        <div class="w-full max-w-md">
            <x-site.panel class="h-auto">
                <h1 class="font-display text-3xl text-foreground sm:text-4xl">Set your password</h1>
                <p class="mt-2 text-sm text-muted-foreground">Then sign in at /signin to open your portal.</p>
                <form method="POST" action="{{ route('password.set.store') }}" class="mt-7 flex flex-col gap-5">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div>
                        <label for="email" class="eyebrow block text-muted-foreground">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm">
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="eyebrow block text-muted-foreground">New password</label>
                        <input id="password" name="password" type="password" required class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm">
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="eyebrow block text-muted-foreground">Confirm password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm">
                    </div>
                    <button type="submit" class="min-h-11 w-full rounded-full bg-primary px-6 text-sm font-medium text-primary-foreground">Save password</button>
                </form>
            </x-site.panel>
        </div>
    </div>
</x-layouts.site>
