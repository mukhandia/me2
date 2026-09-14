<x-layouts.site
    title="Create sponsor account — ME2 Foundation"
    description="Register for a discreet ME2 sponsor account."
    robots="noindex"
>
    <div class="flex justify-center bg-surface px-4 py-10 sm:py-14">
        <div class="w-full max-w-md">
            <x-site.panel class="h-auto">
                <div class="flex flex-col gap-2">
                    <h1 class="font-display text-3xl text-foreground sm:text-4xl">Sponsor registration</h1>
                    <p class="text-sm leading-relaxed text-muted-foreground">
                        Create an account to manage sponsorships. Already registered?
                        <a href="{{ route('login') }}" class="text-primary underline">Sign in</a>.
                    </p>
                </div>

                <form method="POST" action="{{ route('register.sponsor.store') }}" class="mt-7 flex flex-col gap-5">
                    @csrf
                    <div>
                        <label for="name" class="eyebrow block text-muted-foreground">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-ring/25">
                        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="eyebrow block text-muted-foreground">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-ring/25">
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="eyebrow block text-muted-foreground">Password</label>
                        <input id="password" name="password" type="password" required class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-ring/25">
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="eyebrow block text-muted-foreground">Confirm password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-ring/25">
                    </div>
                    <div>
                        <label for="phone" class="eyebrow block text-muted-foreground">Phone (optional)</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-ring/25">
                    </div>
                    <div>
                        <label for="country" class="eyebrow block text-muted-foreground">Country (optional)</label>
                        <input id="country" name="country" type="text" value="{{ old('country') }}" class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-ring/25">
                    </div>
                    <button type="submit" class="min-h-11 w-full rounded-full bg-primary px-6 text-sm font-medium text-primary-foreground transition-transform hover:-translate-y-0.5">
                        Create account
                    </button>
                </form>
            </x-site.panel>
        </div>
    </div>
</x-layouts.site>
