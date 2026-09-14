<x-layouts.dashboard
    title="Progress updates — ME2 Foundation"
    description="Chronological progress updates for your sponsored learners."
    role="Sponsor"
    :user-name="$user->name"
    :groups="$groups"
>
    <div>
        <p class="eyebrow text-primary">Updates</p>
        <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">Progress stream</h1>
        <p class="mt-3 max-w-2xl text-sm text-muted-foreground">Chronological updates from the programme team about your sponsored child.</p>
    </div>

    <div class="space-y-4">
        @forelse ($updates as $update)
            <x-dashboard.card :title="$update->title">
                <div class="mb-3 flex flex-wrap items-center gap-3 text-xs text-muted-foreground">
                    <span>{{ $update->child?->full_name }}</span>
                    <span>·</span>
                    <time datetime="{{ $update->published_at?->toIso8601String() }}">{{ $update->published_at?->format('d M Y') }}</time>
                    @if ($update->author)
                        <span>·</span>
                        <span>{{ $update->author->name }}</span>
                    @endif
                </div>
                <p class="text-sm leading-relaxed text-foreground/90 whitespace-pre-line">{{ $update->body }}</p>
                @if ($update->photo && $update->photo->isSponsorViewable())
                    <div class="mt-4 overflow-hidden rounded-xl border border-border">
                        <a href="{{ route('portal.child-photos.show', $update->photo) }}">
                            <img
                                src="{{ route('portal.child-photos.show', $update->photo) }}"
                                alt="{{ $update->photo->caption ?: 'Update photo' }}"
                                class="aspect-[16/10] w-full object-cover"
                                loading="lazy"
                            >
                        </a>
                    </div>
                @endif
            </x-dashboard.card>
        @empty
            <x-dashboard.card title="No updates yet">
                <p class="text-sm text-muted-foreground">When the programme team publishes progress updates for your sponsored child, they will appear here.</p>
            </x-dashboard.card>
        @endforelse
    </div>

    <div class="mt-2">{{ $updates->links() }}</div>
</x-layouts.dashboard>
