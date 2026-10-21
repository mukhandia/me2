<x-layouts.site :title="__('security.edit_policy').' | ME2 Foundation'" description="Edit a CoMiC legal notice." robots="noindex">
    <x-site.section>
        <div class="mx-auto max-w-3xl">
            <h1 class="font-display text-3xl">{{ __('security.edit_policy') }}</h1>
            <p class="mt-3 text-sm text-muted-foreground">{{ $document->title }}</p>
            <form method="POST" action="{{ route('admin.legal.update', $document->slug) }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')
                <label class="block text-sm" for="title">Title</label>
                <input id="title" name="title" value="{{ old('title', $document->title) }}" required maxlength="160" class="min-h-11 w-full rounded-xl border border-border px-4">
                <label class="block text-sm" for="version">Version</label>
                <input id="version" name="version" value="{{ old('version', $document->version) }}" required maxlength="40" class="min-h-11 w-full rounded-xl border border-border px-4">
                <label class="block text-sm" for="body">Body (Markdown)</label>
                <textarea id="body" name="body" required rows="18" class="w-full rounded-2xl border border-border px-4 py-3 text-sm">{{ old('body', $document->body) }}</textarea>
                <label class="flex items-start gap-3 text-sm">
                    <input type="checkbox" name="pending_legal_review" value="1" class="mt-1 size-5" @checked(old('pending_legal_review', $document->pending_legal_review))>
                    <span>{{ __('security.pending_review_label') }}</span>
                </label>
                <button type="submit" class="min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground">{{ __('security.save_policy') }}</button>
            </form>
        </div>
    </x-site.section>
</x-layouts.site>
