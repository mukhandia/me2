<x-layouts.site :title="__('Events and training calendar').' | CoMiC'" :description="__('Training, workshops, hub activities, and mentorship sessions.')">
    <x-site.section>
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold">{{ __('Events and training calendar') }}</h1>
                <p class="mt-2 text-sm text-muted-foreground">{{ $month->translatedFormat('F Y') }}</p>
            </div>
            <div class="flex gap-3 text-sm">
                <a class="text-primary" href="{{ route('events.index', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}">{{ __('Previous') }}</a>
                <a class="text-primary" href="{{ route('events.index', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}">{{ __('Next') }}</a>
                @auth
                    @if (auth()->user()->can(\App\Comic\Access\ComicPermission::PROGRAMMES_MANAGE) || auth()->user()->can(\App\Comic\Access\ComicPermission::HUBS_MANAGE) || auth()->user()->can(\App\Comic\Access\ComicPermission::TRAINING_MANAGE))
                        <a class="text-primary" href="{{ route('events.admin.index') }}">{{ __('Manage events') }}</a>
                    @endif
                @endauth
            </div>
        </div>
        @if (session('status'))
            <p class="mt-4 rounded-xl bg-secondary/12 px-4 py-3 text-sm">{{ session('status') }}</p>
        @endif
        <ul class="mt-8 grid gap-4">
            @forelse ($items as $item)
                <li class="rounded-2xl border border-border bg-card p-5">
                    <p class="text-sm text-primary">{{ $item['type_label'] }}</p>
                    <h2 class="mt-1 text-2xl font-semibold"><a href="{{ $item['show_url'] }}">{{ $item['title'] }}</a></h2>
                    <p class="mt-2 text-sm text-muted-foreground">{{ $item['starts_at']?->format('d M Y H:i') }}@if ($item['location']) · {{ $item['location'] }}@endif</p>
                    <div class="mt-3 flex flex-wrap gap-4 text-sm">
                        @if ($item['hub_name'])
                            <a class="text-primary" href="{{ $item['hub_url'] }}">{{ $item['hub_name'] }}</a>
                        @endif
                        @if ($item['course_title'])
                            <a class="text-primary" href="{{ $item['course_url'] }}">{{ $item['course_title'] }}</a>
                        @endif
                        @auth
                            <form method="POST" action="{{ $item['register_url'] }}">
                                @csrf
                                <button class="text-primary underline" type="submit">{{ __('Register') }}</button>
                            </form>
                        @else
                            <a class="text-primary" href="{{ route('login') }}">{{ __('Sign in to register') }}</a>
                        @endauth
                    </div>
                </li>
            @empty
                <li class="text-sm text-muted-foreground">{{ __('No events in this month.') }}</li>
            @endforelse
        </ul>
    </x-site.section>
</x-layouts.site>
