@php
use App\Http\Requests\Site\StoreContactMessageRequest;

$interests = StoreContactMessageRequest::INTERESTS;
@endphp

<x-layouts.site
    title="Contact ME2 Foundation"
    description="Get in touch with ME2 Foundation to volunteer, partner, sponsor a child, or strengthen your church's communication."
>
    <x-site.page-hero eyebrow="Contact" title="Let’s build something lasting together">
        <x-slot:intro>
            <p>
                Tell us how you would like to get involved and the right team member will respond to
                you.
            </p>
        </x-slot:intro>
    </x-site.page-hero>

    <x-site.section>
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <x-site.panel>
                    <x-site.heading as="h2" size="sm">Send a message</x-site.heading>

                    @if (session('status'))
                        <div class="mt-6">
                            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-6">
                            <x-ui.alert variant="danger">
                                {{ $errors->first() }}
                            </x-ui.alert>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="mt-7 grid gap-6 sm:grid-cols-2">
                        @csrf
                        <div class="sm:col-span-1">
                            <label for="name" class="text-sm font-medium">Full name</label>
                            <input id="name" name="name" type="text" required maxlength="120" autocomplete="name" value="{{ old('name') }}" placeholder="e.g. Jane Mwangi" class="mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-5 text-[0.95rem] placeholder:text-muted-foreground focus:border-primary focus:outline-none">
                        </div>
                        <div class="sm:col-span-1">
                            <label for="email" class="text-sm font-medium">Email address</label>
                            <input id="email" name="email" type="email" required maxlength="255" autocomplete="email" value="{{ old('email') }}" placeholder="e.g. you@example.com" class="mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-5 text-[0.95rem] placeholder:text-muted-foreground focus:border-primary focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="interest" class="text-sm font-medium">I am interested in</label>
                            <select id="interest" name="interest" class="mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-5 text-[0.95rem] focus:border-primary focus:outline-none">
                                @foreach ($interests as $interest)
                                    <option value="{{ $interest }}" @selected(old('interest', request('interest')) === $interest)>{{ $interest }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="message" class="text-sm font-medium">Message</label>
                            <textarea id="message" name="message" rows="6" required maxlength="2000" placeholder="Tell us how we can help — e.g. I would like to volunteer, partner, or sponsor a child…" class="mt-2 w-full rounded-xl border border-border bg-surface px-5 py-4 text-[0.95rem] placeholder:text-muted-foreground focus:border-primary focus:outline-none">{{ old('message') }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <x-site.action-button variant="primary">Send message</x-site.action-button>
                        </div>
                    </form>
                </x-site.panel>
            </div>

            <div class="lg:col-span-5">
                <x-site.panel class="bg-ink text-ink-foreground">
                    <h2 class="eyebrow text-accent">Foundation Office</h2>
                    <ul class="mt-6 space-y-4 text-[0.95rem] text-ink-foreground/85">
                        <li class="flex gap-3">
                            <x-icon name="map-pin" class="mt-0.5 size-5 shrink-0 text-accent" />
                            Nairobi, Kenya
                        </li>
                        <li class="flex gap-3">
                            <x-icon name="mail" class="mt-0.5 size-5 shrink-0 text-accent" />
                            <a href="mailto:info@me2foundation.org" class="hover:text-accent">info@me2foundation.org</a>
                        </li>
                    </ul>
                    <p class="mt-8 font-display text-2xl leading-snug text-accent">
                        Volunteer. Mentor. Partner. Give. Inspire Change.
                    </p>
                </x-site.panel>
            </div>
        </div>
    </x-site.section>
</x-layouts.site>
