@php
use App\Entrepreneurship\Content\EntrepreneurshipPage;

$ctaHrefs = [
    'skills_camp' => '#skills-camps',
    'submit_idea' => route('entrepreneurship.apply'),
    'book_mentor' => route('entrepreneurship.mentors.index'),
    'become_mentor' => route('contact', ['interest' => 'Become a Mentor']),
    'become_expert' => route('partner'),
    'partner' => route('partner'),
    'explore_partnerships' => route('partner'),
    'explore_impact' => '#impact',
    'support' => route('give'),
];

$resolveHref = static fn (string $key): string => $ctaHrefs[$key] ?? '#';

$why = EntrepreneurshipPage::why();
$who = EntrepreneurshipPage::whoWeSupport();
$launch = EntrepreneurshipPage::launchSupportTypes();
$grow = EntrepreneurshipPage::growSupports();
$sustain = EntrepreneurshipPage::sustainMonitoredAreas();
$impact = EntrepreneurshipPage::impactGroups();

$ecosystemNodes = collect(EntrepreneurshipPage::ecosystemNodes())
    ->map(fn (array $node) => [
        'name' => $node['name'],
        'purpose' => $node['purpose'],
        'subtopics' => $node['subtopics'],
        'ctaLabel' => $node['cta'],
        'ctaHref' => $resolveHref($node['ctaHrefKey']),
    ])
    ->all();

$ctaActions = collect(EntrepreneurshipPage::callsToAction())
    ->map(fn (array $action) => [
        'label' => $action['label'],
        'href' => $action['hrefKey'] === 'partner' && $action['label'] === __('Support Young Entrepreneurs')
            ? $resolveHref('support')
            : $resolveHref($action['hrefKey']),
    ])
    ->all();

foreach ($ctaActions as $i => $action) {
    if ($action['label'] === __('Support Young Entrepreneurs')) {
        $ctaActions[$i]['href'] = route('give');
    }
}
@endphp

<x-layouts.site
    :title="__('Entrepreneurship').' | ME2 Foundation'"
    :description="EntrepreneurshipPage::subCopy()"
    palette="entrepreneurship"
    :navy-hero="true"
>
    <x-entrepreneurship.hero
        :headline="EntrepreneurshipPage::headline()"
        :sub-copy="EntrepreneurshipPage::subCopy()"
        :image="asset('images/entrepreneurship.jpg')"
        :image-alt="__('A young entrepreneur reviewing her products with a business mentor')"
    />

    <div class="border-b border-border bg-background">
        <x-site.container class="py-3">
            <nav aria-label="{{ __('Breadcrumb') }}">
                <ol class="flex flex-wrap items-center gap-2 text-[0.8rem] text-muted-foreground">
                    <li><a href="{{ route('home') }}" class="hover:text-primary">{{ __('ME2 Foundation') }}</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('pillars.index') }}" class="hover:text-primary">{{ __('Our Pillars') }}</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="font-medium text-foreground">{{ __('Entrepreneurship') }}</li>
                </ol>
            </nav>
        </x-site.container>
    </div>

    <x-entrepreneurship.cta-strip :actions="$ctaActions" />

    <x-site.section id="why-entrepreneurship" class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_left,color-mix(in_oklch,var(--color-primary)_12%,transparent),transparent_55%)]" aria-hidden="true"></div>
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16 lg:items-end">
            <div class="max-w-3xl lg:col-span-5">
                <x-site.eyebrow tone="primary">{{ __('Why Entrepreneurship?') }}</x-site.eyebrow>
                <x-site.heading as="h2" size="md" class="mt-5">{{ $why['explanation'] }}</x-site.heading>
                <p class="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                    {{ __('It helps young people identify problems, recognise opportunities, develop solutions, build enterprises and create livelihoods and employment.') }}
                </p>
                <p class="mt-6 rounded-2xl border border-primary/15 bg-primary/[0.04] px-5 py-4 text-[0.95rem] font-medium leading-relaxed text-primary">
                    {{ __('ME2 is an enterprise development partner—building capacity, assessing need, and matching support—not merely a source of start-up funding.') }}
                </p>
            </div>
            <ol class="grid gap-3 sm:grid-cols-2 lg:col-span-7" role="list">
                @foreach ($why['outcomes'] as $index => $outcome)
                    <li class="reveal group flex gap-4 rounded-2xl border border-primary/10 bg-background/80 p-5 shadow-soft transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/25 hover:shadow-lift sm:p-6">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-ink text-[0.8rem] font-semibold tracking-wide text-ink-foreground" aria-hidden="true">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <p class="pt-1.5 font-display text-xl leading-snug text-foreground sm:text-2xl">{{ $outcome }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </x-site.section>

    <x-site.section id="journey" tone="surface">
        <x-entrepreneurship.journey :stages="EntrepreneurshipPage::journeyStages()" />
        <p class="mt-8 text-center text-sm text-muted-foreground">{{ EntrepreneurshipPage::impactOutcome() }}</p>
    </x-site.section>

    <x-site.section id="who-we-support">
        <div class="max-w-3xl">
            <x-site.eyebrow tone="primary">{{ __('Who Can Get Involved') }}</x-site.eyebrow>
            <x-site.heading as="h2" size="md" class="mt-5">{{ __('Young people ready to create opportunity') }}</x-site.heading>
        </div>
        <ul class="mt-12 grid gap-3 sm:grid-cols-2" role="list">
            @foreach ($who['criteria'] as $index => $criterion)
                <li class="reveal flex items-start gap-4 rounded-2xl border border-primary/10 bg-surface/70 p-5 transition-colors duration-200 hover:border-primary/25 hover:bg-primary/[0.04] sm:p-6">
                    <span class="mt-0.5 grid size-9 shrink-0 place-items-center rounded-full bg-ink text-[0.75rem] font-semibold text-ink-foreground" aria-hidden="true">
                        {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <p class="text-[1.02rem] leading-relaxed text-foreground">{{ $criterion }}</p>
                </li>
            @endforeach
        </ul>
        <p class="mt-8 max-w-3xl rounded-2xl border border-primary/15 bg-[linear-gradient(135deg,color-mix(in_oklch,var(--color-primary)_8%,transparent),transparent)] px-5 py-4 text-sm leading-relaxed text-muted-foreground sm:px-6">
            {{ $who['progressionNote'] }}
        </p>
    </x-site.section>

    <x-site.section id="ecosystem" tone="surface">
        <div class="max-w-3xl">
            <x-site.eyebrow tone="primary">{{ __('Entrepreneurship Ecosystem') }}</x-site.eyebrow>
            <x-site.heading as="h2" size="md" class="mt-5">{{ __('Connection, development and opportunity') }}</x-site.heading>
            <p class="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                {{ __('ME2 connects young entrepreneurs with skills, mentors, experts, finance, markets and partners—emphasising development, not funding alone.') }}
            </p>
        </div>
        <div class="mt-12">
            <x-entrepreneurship.ecosystem :nodes="$ecosystemNodes" />
        </div>
    </x-site.section>

    <x-entrepreneurship.skills-camps
        :capabilities="EntrepreneurshipPage::skillsCampCapabilities()"
        :community-problems="[
            __('Participants work on real community problems and develop possible solutions.'),
        ]"
        cta-href="#skills-camps"
    />

    <x-entrepreneurship.assessment
        :areas="collect(EntrepreneurshipPage::assessmentAreas())->map(fn ($area) => [
            'title' => $area['area'],
            'description' => $area['prompt'],
        ])->all()"
        cta-href="#assessment"
    />

    <x-entrepreneurship.launch
        :support-types="$launch['types']"
        cta-href="#launch"
    />
    <x-site.container class="-mt-8 pb-8">
        <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{{ $launch['notAutomaticGrant'] }}</p>
    </x-site.container>

    <x-entrepreneurship.grow
        :supports="$grow['supports']"
        :progression="$grow['progression']"
        cta-href="#grow"
    />

    <x-entrepreneurship.sustain
        :monitoring-areas="$sustain['areas']"
        :interventions="$sustain['interventionExamples']"
        cta-href="#sustain"
    />

    <x-entrepreneurship.impact
        eyebrow="How We Create Impact"
        :central-question="$impact['centralQuestion']"
        :groups="$impact['groups']"
    />

    <x-site.section id="submit-idea" tone="surface" class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_bottom_right,color-mix(in_oklch,var(--color-primary)_14%,transparent),transparent_50%)]" aria-hidden="true"></div>
        <div class="mx-auto max-w-3xl rounded-[1.75rem] border border-primary/15 bg-background/90 px-6 py-12 text-center shadow-soft sm:px-10 sm:py-14">
            <x-site.eyebrow tone="primary" class="justify-center">{{ __('Get involved') }}</x-site.eyebrow>
            <x-site.heading as="h2" size="md" class="mt-5">{{ __('Submit an Enterprise Idea') }}</x-site.heading>
            <p class="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                {{ __('Young people who wish to pursue an enterprise beyond Skills Camp can submit through a secure application. Submission does not guarantee approval or funding.') }}
            </p>
            <div class="mt-9 flex flex-wrap items-center justify-center gap-3 sm:gap-4">
                <x-site.action-link :href="route('entrepreneurship.apply')" variant="primary" class="!bg-ink !text-ink-foreground transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink">{{ __('Submit an Enterprise Idea') }}</x-site.action-link>
                <x-site.action-link href="#skills-camps" variant="outline" class="!border-ink transition-all duration-200 hover:-translate-y-0.5 hover:bg-primary/5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink">{{ __('Join a Skills Camp') }}</x-site.action-link>
                <x-site.action-link :href="route('contact', ['interest' => 'Become a Mentor'])" variant="outline" class="!border-ink transition-all duration-200 hover:-translate-y-0.5 hover:bg-primary/5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink">{{ __('Become a Mentor') }}</x-site.action-link>
                <x-site.action-link :href="route('partner')" variant="primary" class="transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ __('Partner With ME2') }}</x-site.action-link>
            </div>
        </div>
    </x-site.section>

    <x-entrepreneurship.cta-strip :actions="$ctaActions" />
</x-layouts.site>
