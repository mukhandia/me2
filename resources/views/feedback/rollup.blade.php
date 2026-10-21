<x-layouts.site :title="__('Programme effectiveness').' | CoMiC'" :description="__('Feedback rollup and areas needing improvement.')">
    <x-site.section>
        <h1 class="text-3xl font-semibold">{{ __('Programme effectiveness') }}</h1>
        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-border p-5">
                <p class="text-sm text-muted-foreground">{{ __('Responses') }}</p>
                <p class="mt-2 text-3xl font-semibold">{{ $count }}</p>
            </div>
            <div class="rounded-2xl border border-border p-5">
                <p class="text-sm text-muted-foreground">{{ __('Average rating') }}</p>
                <p class="mt-2 text-3xl font-semibold">{{ $count ? $averageRating : '—' }}</p>
            </div>
            <div class="rounded-2xl border border-border p-5">
                <p class="text-sm text-muted-foreground">{{ __('Average effectiveness') }}</p>
                <p class="mt-2 text-3xl font-semibold">{{ $count ? $averageEffectiveness : '—' }}</p>
            </div>
        </div>
        <h2 class="mt-10 text-xl font-semibold">{{ __('By programme area') }}</h2>
        <ul class="mt-4 space-y-2 text-sm">
            @forelse ($bySubject as $row)
                <li>{{ $row->subject_type->label() }} · {{ $row->total }} · {{ number_format((float) $row->effectiveness, 1) }}</li>
            @empty
                <li class="text-muted-foreground">{{ __('No feedback yet.') }}</li>
            @endforelse
        </ul>
        <h2 class="mt-10 text-xl font-semibold">{{ __('Areas needing improvement') }}</h2>
        <ul class="mt-4 space-y-4">
            @forelse ($improvements as $item)
                <li class="rounded-2xl border border-border p-4 text-sm">
                    <p class="font-medium">{{ $item->role->label() }} · {{ $item->subject_type->label() }}</p>
                    <p class="mt-2 whitespace-pre-line">{{ $item->improvement_areas }}</p>
                </li>
            @empty
                <li class="text-sm text-muted-foreground">{{ __('No improvement notes yet.') }}</li>
            @endforelse
        </ul>
    </x-site.section>
</x-layouts.site>
