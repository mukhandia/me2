<x-layouts.site :title="$document->title.' | ME2 Foundation'" :description="$document->title">
    <x-site.section>
        <div class="mx-auto max-w-3xl">
            @if ($document->pending_legal_review)
                <p class="rounded-2xl border border-accent/40 bg-accent/10 px-4 py-3 text-sm leading-relaxed">{{ __('security.legal_review') }}</p>
            @endif
            <h1 class="mt-6 font-display text-3xl sm:text-4xl">{{ $document->title }}</h1>
            <p class="mt-2 text-sm text-muted-foreground">{{ __('security.legal_version', ['version' => $document->version]) }}</p>
            @if (session('status'))
                <p class="mt-4 text-sm text-secondary">{{ session('status') }}</p>
            @endif
            <article class="legal-copy mt-8 text-sm leading-relaxed text-foreground">
                {!! $body !!}
            </article>
            @auth
                @if (auth()->user()->isAdmin() || auth()->user()->can(\App\Comic\Access\ComicPermission::PLATFORM_MANAGE))
                    <p class="mt-8"><a class="text-sm text-primary underline" href="{{ route('admin.legal.edit', $document->slug) }}">{{ __('security.edit_policy') }}</a></p>
                @endif
            @endauth
        </div>
    </x-site.section>
    <style>
        .legal-copy h2 { margin-top: 1.75rem; font-size: 1.25rem; font-weight: 600; }
        .legal-copy p, .legal-copy li { margin-top: 0.75rem; }
        .legal-copy ul { margin-top: 0.75rem; list-style: disc; padding-left: 1.25rem; }
        .legal-copy table { display: block; width: 100%; overflow-x: auto; border-collapse: collapse; margin-top: 1rem; }
        .legal-copy th, .legal-copy td { border-bottom: 1px solid var(--border, #e5e7eb); padding: 0.5rem 0.75rem 0.5rem 0; text-align: left; vertical-align: top; }
    </style>
</x-layouts.site>
