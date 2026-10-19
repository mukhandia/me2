<x-layouts.site
    title="Join CoMiC | ME2 Foundation"
    description="Apply for your church to join the CoMiC communication programme."
    robots="noindex"
>
    <div class="mx-auto w-full max-w-xl px-4 py-12 sm:px-6 sm:py-16">
        <h1 class="font-display text-4xl text-foreground">Join CoMiC</h1>
        <p class="mt-3 text-sm leading-relaxed text-muted-foreground">
            Tell us about your church. This application does not create a portal login.
            An administrator assigns roles after review.
        </p>

        @if (session('status'))
            <p class="mt-6 rounded-2xl bg-secondary/12 px-4 py-3 text-sm text-secondary">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('comic.join.store') }}" class="mt-8 space-y-5">
            @csrf
            <x-ui.input label="Your name" name="name" :value="old('name')" required autocomplete="name" />
            <x-ui.input label="Email" name="email" type="email" :value="old('email')" required autocomplete="email" />
            <x-ui.input label="Church name" name="church_name" :value="old('church_name')" required />
            <x-ui.textarea label="How can CoMiC help?" name="message">{{ old('message') }}</x-ui.textarea>
            <x-ui.button type="submit">Submit application</x-ui.button>
        </form>
    </div>
</x-layouts.site>
