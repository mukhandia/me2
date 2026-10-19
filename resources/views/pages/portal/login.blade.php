<x-layouts.site
    title="Sign in | ME2 Foundation"
    description="Sign in to continue."
    robots="noindex"
>
    <div class="flex justify-center bg-surface px-4 py-10 sm:py-14">
        <div class="w-full max-w-md">
            <x-site.panel class="h-auto">
                <div class="flex flex-col gap-2">
                    <h1 class="font-display text-3xl text-foreground sm:text-4xl">Sign in</h1>
                    <p class="text-sm leading-relaxed text-muted-foreground">
                        Enter your email and password to continue.
                    </p>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="mt-7 flex flex-col gap-5">
                    @csrf

                    <div>
                        <label for="email" class="eyebrow block text-muted-foreground">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-ring/25"
                        >
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="eyebrow block text-muted-foreground">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-ring/25"
                        >
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-3 text-sm text-muted-foreground">
                        <input type="checkbox" name="remember" class="size-4 rounded border-border">
                        Remember me
                    </label>

                    <button
                        type="submit"
                        class="min-h-11 w-full rounded-full bg-primary px-6 text-sm font-medium text-primary-foreground transition-transform hover:-translate-y-0.5"
                    >
                        Sign in
                    </button>
                </form>
            </x-site.panel>
        </div>
    </div>
</x-layouts.site>
