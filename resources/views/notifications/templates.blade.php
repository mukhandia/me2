<x-layouts.site :title="__('Notification templates').' | CoMiC'" :description="__('Edit notification wording and send announcements.')">
    <x-site.section>
        <h1 class="text-3xl font-semibold">{{ __('Notification templates') }}</h1>
        <p class="mt-2 max-w-2xl text-sm text-muted-foreground">{{ __('Placeholders use double curly braces around name, title, body, url, and any extra key a module passes.') }}</p>

        @if (session('status'))
            <p class="mt-4 rounded-xl bg-secondary/12 px-4 py-3 text-sm">{{ session('status') }}</p>
        @endif

        <div class="mt-8 grid gap-6">
            @foreach ($templates as $template)
                <form method="POST" action="{{ route('comic.notifications.templates.update', $template) }}" class="rounded-2xl border border-border bg-card p-5">
                    @csrf
                    @method('PUT')
                    <h2 class="text-xl font-semibold">{{ $template->name }}</h2>
                    <label class="mt-4 block text-sm font-medium" for="subject-{{ $template->id }}">{{ __('Subject') }}</label>
                    <input id="subject-{{ $template->id }}" name="subject" value="{{ old('subject', $template->subject) }}" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4" required>
                    <label class="mt-4 block text-sm font-medium" for="body-{{ $template->id }}">{{ __('Message') }}</label>
                    <textarea id="body-{{ $template->id }}" name="body" rows="4" class="mt-2 w-full rounded-xl border border-border px-4 py-3" required>{{ old('body', $template->body) }}</textarea>
                    <button class="mt-4 min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground" type="submit">{{ __('Save template') }}</button>
                </form>
            @endforeach
        </div>

        <form method="POST" action="{{ route('comic.notifications.announce') }}" class="mt-10 rounded-2xl border border-border bg-card p-5">
            @csrf
            <h2 class="text-xl font-semibold">{{ __('System announcement') }}</h2>
            <label class="mt-4 block text-sm font-medium" for="announcement-title">{{ __('Title') }}</label>
            <input id="announcement-title" name="title" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4" required>
            <label class="mt-4 block text-sm font-medium" for="announcement-body">{{ __('Message') }}</label>
            <textarea id="announcement-body" name="body" rows="4" class="mt-2 w-full rounded-xl border border-border px-4 py-3" required></textarea>
            <label class="mt-4 block text-sm font-medium" for="announcement-audience">{{ __('Audience') }}</label>
            <select id="announcement-audience" name="audience" class="mt-2 min-h-11 rounded-xl border border-border px-4">
                <option value="comic">{{ __('CoMiC members and ME2 administrators') }}</option>
                <option value="all">{{ __('Every account') }}</option>
            </select>
            <button class="mt-4 min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground" type="submit">{{ __('Send announcement') }}</button>
        </form>
    </x-site.section>
</x-layouts.site>
