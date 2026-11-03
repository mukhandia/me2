@props(['church'])

@php
    $areas = \Illuminate\Support\Facades\Schema::hasTable('comic_infra_areas')
        ? \App\Models\ComicInfraArea::query()->with('guidance.partners.partnership', 'guidance.partners.expert.user')->where('is_active', true)->orderBy('sort_order')->get()
        : collect();
    $ratings = $areas->isEmpty()
        ? collect()
        : \App\Models\ComicInfraRating::query()->where('church_id', $church->id)->get()->keyBy('comic_infra_area_id');
    $user = auth()->user();
    $editUrl = null;
    if ($user instanceof \App\Models\User && $areas->isNotEmpty()) {
        $access = app(\App\Comic\ComicProgrammeAccess::class);
        if ($access->usesChurchPortal($user) && ($access->viewInfrastructure($user, $church) || $access->editInfrastructure($user, $church))) {
            $editUrl = route('portal.church.infrastructure');
        } elseif ($access->viewInfrastructure($user, $church) || $access->editInfrastructure($user, $church)) {
            $editUrl = route('portal.admin.comic.programme.churches.infrastructure', $church);
        }
    }
@endphp

@if ($areas->isNotEmpty())
    <section class="mt-8 rounded-2xl border border-border bg-card p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-display text-xl">{{ __('Infrastructure status') }}</h2>
            @if ($editUrl)
                <x-ui.button :href="$editUrl" size="sm" variant="outline">{{ __('Update grid') }}</x-ui.button>
            @endif
        </div>
        <dl class="mt-4 grid gap-3 sm:grid-cols-2">
            @foreach ($areas as $area)
                @php $rating = $ratings->get($area->id); @endphp
                <div class="rounded-xl border border-border px-4 py-3">
                    <dt class="text-sm font-medium">{{ $area->name }}</dt>
                    <dd class="mt-1 text-sm text-muted-foreground">
                        {{ $rating ? __($rating->status->label()) : __('Not rated') }}
                    </dd>
                    @if ($rating && $rating->status !== \App\Enums\ComicInfrastructureStatus::Existing && $area->guidance?->is_active)
                        <x-infrastructure.guidance :entries="[app(\App\Infrastructure\InfraGuidanceLibrary::class)->present($area->guidance)]" />
                    @endif
                </div>
            @endforeach
        </dl>
    </section>
@endif
