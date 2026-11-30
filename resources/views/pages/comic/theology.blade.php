<x-layouts.site
    :title="__('Theology | CoMiC')"
    :description="__('How CoMiC grounds church communication in biblical truth and the Church’s understanding of witness, proclamation, and mission.')"
>
    <x-site.page-hero :eyebrow="__('CoMiC')" :title="__('Theology')">
        <x-slot:intro>
            <p>
                {{ __('Theology in CoMiC is not an add-on topic—it is the foundation for every message, channel, and relationship a church cultivates in public. Communication that serves the Gospel is rooted in Scripture, the ecumenical witness of the Church, and a clear sense of mission.') }}
            </p>
        </x-slot:intro>
    </x-site.page-hero>

    <x-site.section>
        <div class="mx-auto max-w-3xl space-y-8">
            <x-site.panel>
                <h2 class="font-display text-xl text-foreground sm:text-2xl">
                    {{ __('Biblical witness and the Church’s voice') }}
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-muted-foreground sm:text-[0.95rem]">
                    {{ __('CoMiC helps churches align their communication with biblical truth: honest proclamation of the Gospel, truthful representation of community life, and humility before God and neighbor. That includes how leaders speak in crisis, how stories are told, and how priorities are expressed across platforms.') }}
                </p>
                <p class="mt-4 text-sm leading-relaxed text-muted-foreground sm:text-[0.95rem]">
                    {{ __('Witness here means the whole life of the Church—not only sermons and statements, but also consistency between what is said publicly and how the community lives. Proclamation and mission then become visible practices, not slogans.') }}
                </p>
            </x-site.panel>

            <x-site.panel>
                <h2 class="font-display text-xl text-foreground sm:text-2xl">
                    {{ __('Why it matters for communication') }}
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-muted-foreground sm:text-[0.95rem]">
                    {{ __('When communication is theologically grounded, congregations can resist reactive trends, avoid harmful shortcuts, and build trust over time. CoMiC treats this pillar as the first development level so that systems, capacity, and technology serve faithful purpose rather than driving it.') }}
                </p>
                <p class="mt-6 text-sm">
                    <a
                        href="{{ route('comic.home') }}#framework"
                        class="font-medium text-primary underline underline-offset-2 decoration-primary/30 hover:decoration-primary"
                    >
                        {{ __('Back to the CoMiC framework') }}
                    </a>
                </p>
            </x-site.panel>
        </div>
    </x-site.section>
</x-layouts.site>
