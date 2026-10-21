<x-layouts.site
    :title="__('Partner with CoMiC').' | ME2 Foundation'"
    :description="__('Apply to partner with the CoMiC church communication programme.')"
>
    <div class="mx-auto w-full max-w-2xl px-4 py-12 sm:px-6 sm:py-16">
        <h1 class="font-display text-4xl text-foreground">{{ __('Partner with CoMiC') }}</h1>
        <p class="mt-3 text-sm leading-relaxed text-muted-foreground">
            {{ __('Churches, denominations, media organisations, universities, donors, and technology partners can apply online. An administrator reviews each application.') }}
        </p>

        @if (session('status'))
            <p class="mt-6 rounded-2xl bg-secondary/12 px-4 py-3 text-sm text-secondary">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('comic.partner.store') }}" class="mt-8 space-y-5">
            @csrf
            <x-ui.input :label="__('Organisation name')" name="organization_name" :value="old('organization_name')" required />
            <x-ui.input :label="__('Contact name')" name="contact_name" :value="old('contact_name')" required />
            <x-ui.input :label="__('Email')" name="email" type="email" :value="old('email')" required />
            <x-ui.input :label="__('Phone')" name="phone" :value="old('phone')" />
            <x-ui.select :label="__('Partner type')" name="partner_type" required>
                <option value="">{{ __('Select a partner type') }}</option>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}" @selected(old('partner_type') === $type->value)>{{ $type->label() }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.input :label="__('Website')" name="website" type="url" :value="old('website')" :placeholder="__('https://')" />
            <x-ui.input :label="__('Country')" name="country" :value="old('country')" />
            <x-ui.input :label="__('Region')" name="region" :value="old('region')" />
            <x-ui.textarea :label="__('How would you like to partner?')" name="proposal" required>{{ old('proposal') }}</x-ui.textarea>
            <x-ui.button type="submit">{{ __('Submit partnership application') }}</x-ui.button>
        </form>
    </div>
</x-layouts.site>
