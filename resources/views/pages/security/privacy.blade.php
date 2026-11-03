<x-layouts.site title="{{ __('security.your_data') }} | ME2 Foundation" description="Request a copy or deletion of your personal data." robots="noindex">
    <x-site.section>
        <div class="mx-auto max-w-xl">
            <h1 class="font-display text-3xl">{{ __('security.your_data') }}</h1>
            <p class="mt-4 text-sm leading-relaxed text-muted-foreground">{{ __('security.your_data_intro') }}</p>
            <p class="mt-3 text-sm">
                <a class="text-primary underline" href="{{ route('legal.privacy') }}">{{ __('security.privacy_policy') }}</a>
                ·
                <a class="text-primary underline" href="{{ route('legal.retention') }}">{{ __('security.data_retention') }}</a>
            </p>
            @if (session('status'))
                <p class="mt-4 rounded-2xl bg-secondary/12 px-4 py-3 text-sm">{{ session('status') }}</p>
            @endif
            @error('type') <p class="mt-4 text-sm text-red-600">{{ $message }}</p> @enderror
            <form method="POST" action="{{ route('account.privacy.requests.store') }}" class="mt-6 space-y-4">
                @csrf
                <label class="flex items-center gap-3 text-sm"><input type="radio" name="type" value="export" required @checked(old('type', 'export') === 'export')> {{ __('security.request_export') }}</label>
                <label class="flex items-center gap-3 text-sm"><input type="radio" name="type" value="deletion" @checked(old('type') === 'deletion')> {{ __('security.request_deletion') }}</label>
                <label class="block text-sm" for="note">{{ __('security.request_note') }}</label>
                <textarea id="note" name="note" rows="4" maxlength="2000" class="w-full rounded-2xl border border-border px-4 py-3 text-sm">{{ old('note') }}</textarea>
                <button type="submit" class="min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground">{{ __('security.request_submit') }}</button>
            </form>
            <h2 class="mt-10 text-lg font-medium">{{ __('security.request_status') }}</h2>
            @if ($requests->isEmpty())
                <p class="mt-3 text-sm text-muted-foreground">{{ __('security.no_requests') }}</p>
            @else
                <ul class="mt-4 space-y-3">
                    @foreach ($requests as $request)
                        <li class="rounded-2xl border border-border p-4 text-sm">
                            <p>{{ __('security.request_type') }}: {{ $request->type }}</p>
                            <p>{{ __('security.request_status') }}: {{ $request->status }}</p>
                            @if ($request->admin_note)
                                <p class="mt-2 text-muted-foreground">{{ $request->admin_note }}</p>
                            @endif
                            @if ($request->isExport() && $request->status === \App\Models\DataSubjectRequest::STATUS_COMPLETED && $request->export_path)
                                <a class="mt-2 inline-flex min-h-11 items-center text-primary underline" href="{{ route('account.privacy.requests.download', $request) }}">{{ __('security.request_download') }}</a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
            <p class="mt-8 text-sm"><a class="text-primary underline" href="{{ route('account.security') }}">{{ __('security.security_link') }}</a></p>
        </div>
    </x-site.section>
</x-layouts.site>
