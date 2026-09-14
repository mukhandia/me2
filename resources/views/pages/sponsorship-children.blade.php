<x-layouts.site
    title="Sponsorship Opportunities — ME2 Foundation"
    description="Meet approved learners awaiting sponsorship support through the ME2 Education Pillar."
>
    <x-site.page-hero
        eyebrow="Child Sponsorship"
        title="Sponsorship opportunities"
        subtitle="Approved learners ready for matching"
        :image="asset('images/sponsorship.jpg')"
        image-alt="A learner ready for sponsorship support"
    >
        <x-slot:intro>
            <p>These sponsor-friendly profiles come only from approved beneficiaries in the matching pool.</p>
        </x-slot:intro>
        <x-slot:actions>
            <x-site.action-link :href="route('sponsorship')" variant="outline">About Child Sponsorship</x-site.action-link>
        </x-slot:actions>
    </x-site.page-hero>

    <x-site.section>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($children as $child)
                <a href="{{ route('sponsorship.children.show', $child->public_slug) }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-soft transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lift">
                    <div class="relative aspect-[4/3] overflow-hidden">
                        <img src="{{ $child->display_photo }}" alt="{{ $child->photo_consent ? $child->full_name : 'Learner photo pending consent' }}" class="size-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy">
                        @unless ($child->photo_consent)
                            <span class="absolute bottom-3 left-3 rounded-full bg-ink/80 px-3 py-1 text-xs text-ink-foreground">Photo pending consent</span>
                        @endunless
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h2 class="font-display text-2xl">{{ $child->first_name }}</h2>
                        <p class="mt-2 text-sm text-muted-foreground">{{ $child->grade ?: 'Learner' }} · {{ $child->location ?: 'Kenya' }}</p>
                        <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-muted-foreground">{{ $child->sponsor_friendly_story }}</p>
                        <span class="mt-auto pt-5 text-sm font-medium text-primary">View profile</span>
                    </div>
                </a>
            @empty
                <p class="sm:col-span-2 lg:col-span-3 text-muted-foreground">No approved sponsorship opportunities are published yet.</p>
            @endforelse
        </div>
        <div class="mt-10">{{ $children->links() }}</div>
    </x-site.section>
</x-layouts.site>
