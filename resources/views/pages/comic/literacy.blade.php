<x-layouts.site
    :title="__('Literacy | CoMiC')"
    :description="__('How CoMiC equips churches to read media systems, culture, and digital behavior as part of faithful communication.')"
>
    <x-site.page-hero :eyebrow="__('CoMiC')" :title="__('Literacy')">
        <x-slot:intro>
            <p>
                {{ __('Literacy in CoMiC means understanding the environments in which churches communicate today: how platforms shape attention, how narratives move in public life, and how audiences interpret messages across media.') }}
            </p>
        </x-slot:intro>
    </x-site.page-hero>

    <x-site.section>
        <div class="mx-auto max-w-3xl space-y-8">
            <x-site.panel>
                <h2 class="font-display text-xl text-foreground sm:text-2xl">
                    {{ __('Media, culture, and public narratives') }}
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-muted-foreground sm:text-[0.95rem]">
                    {{ __('Churches need more than technical skills—they need discernment. CoMiC develops literacy around media systems (who produces, funds, and distributes content), cultural dynamics (values, symbols, and tensions in a given context), and the stories societies tell about faith, identity, and the common good.') }}
                </p>
                <p class="mt-4 text-sm leading-relaxed text-muted-foreground sm:text-[0.95rem]">
                    {{ __('This equips teams to ask better questions before publishing: who is heard, who is missing, and how might this message be received beyond the church walls?') }}
                </p>
            </x-site.panel>

            <x-site.panel>
                <h2 class="font-display text-xl text-foreground sm:text-2xl">
                    {{ __('Digital communication behavior') }}
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-muted-foreground sm:text-[0.95rem]">
                    {{ __('Digital channels reward speed, emotion, and repetition. Literacy includes recognizing how algorithms, norms, and habits shape engagement—so churches can communicate with clarity and care rather than chasing every trend.') }}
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
