<x-layouts.site :title="__('Events and training calendar').' | CoMiC'" :description="__('Training, workshops, hub activities, and mentorship sessions.')">
    <x-site.section>
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold">{{ __('Events and training calendar') }}</h1>
                <p class="mt-2 text-sm text-muted-foreground">{{ $month->translatedFormat('F Y') }}</p>
            </div>
            <div class="flex flex-wrap gap-3 text-sm">
                <a class="text-primary" href="{{ route('events.index', ['month' => $month->copy()->subMonth()->format('Y-m'), 'filter' => $filter->value, 'view' => $view]) }}">{{ __('Previous') }}</a>
                <a class="text-primary" href="{{ route('events.index', ['month' => $month->copy()->addMonth()->format('Y-m'), 'filter' => $filter->value, 'view' => $view]) }}">{{ __('Next') }}</a>
                <a class="text-primary" href="{{ route('events.export', ['month' => $month->format('Y-m'), 'filter' => $filter->value]) }}">{{ __('Download iCal') }}</a>
                @auth
                    @if (auth()->user()->can(\App\Comic\Access\ComicPermission::PROGRAMMES_MANAGE) || auth()->user()->can(\App\Comic\Access\ComicPermission::HUBS_MANAGE) || auth()->user()->can(\App\Comic\Access\ComicPermission::TRAINING_MANAGE))
                        <a class="text-primary" href="{{ route('events.admin.index') }}">{{ __('Manage events') }}</a>
                    @endif
                    @if ($canAddChurch)
                        <a class="text-primary" href="{{ route('events.church.create') }}">{{ __('Add a church event') }}</a>
                    @endif
                @endauth
            </div>
        </div>

        <nav class="mt-6 flex flex-wrap gap-2" aria-label="{{ __('Calendar filters') }}">
            @foreach ($filters as $chip)
                <a
                    href="{{ route('events.index', ['filter' => $chip->value, 'view' => $view, 'month' => $month->format('Y-m')]) }}"
                    class="rounded-full border px-3 py-1 text-sm {{ $filter === $chip ? 'border-primary bg-primary text-primary-foreground' : 'border-border text-muted-foreground' }}"
                >{{ $chip->label() }}</a>
            @endforeach
        </nav>

        <div class="mt-4 flex gap-3 text-sm">
            <a class="{{ $view === 'list' ? 'font-medium text-primary' : 'text-muted-foreground' }}" href="{{ route('events.index', ['filter' => $filter->value, 'view' => 'list', 'month' => $month->format('Y-m')]) }}">{{ __('List') }}</a>
            <a class="{{ $view === 'month' ? 'font-medium text-primary' : 'text-muted-foreground' }}" href="{{ route('events.index', ['filter' => $filter->value, 'view' => 'month', 'month' => $month->format('Y-m')]) }}">{{ __('Month') }}</a>
        </div>

        @if (session('status'))
            <p class="mt-4 rounded-xl bg-secondary/12 px-4 py-3 text-sm">{{ session('status') }}</p>
        @endif

        @if ($view === 'month')
            <div class="mt-8 grid grid-cols-7 gap-2 text-xs font-medium text-muted-foreground">
                @foreach ($weekdays as $weekday)
                    <div>{{ $weekday }}</div>
                @endforeach
            </div>
            <div class="mt-2 grid grid-cols-7 gap-2">
                @foreach ($cells as $cell)
                    <div class="min-h-28 rounded-xl border border-border p-2 {{ $cell['in_month'] ? 'bg-card' : 'opacity-50' }}">
                        <p class="text-xs text-muted-foreground">{{ $cell['date']->day }}</p>
                        @foreach ($cell['items'] as $item)
                            <a class="mt-1 block text-sm font-medium text-primary" href="{{ $item['show_url'] }}">{{ $item['title'] }}</a>
                            @auth
                                @if ($item['register_url'])
                                    <form method="POST" action="{{ $item['register_url'] }}">
                                        @csrf
                                        <button class="text-xs text-primary underline" type="submit">{{ __('Register') }}</button>
                                    </form>
                                @endif
                            @endauth
                        @endforeach
                    </div>
                @endforeach
            </div>
        @else
            <ul class="mt-8 grid gap-4">
                @forelse ($items as $item)
                    <li class="rounded-2xl border border-border bg-card p-5">
                        <p class="text-sm text-primary">{{ $item['layer_label'] }} · {{ $item['type_label'] }}</p>
                        <h2 class="mt-1 text-2xl font-semibold"><a href="{{ $item['show_url'] }}">{{ $item['title'] }}</a></h2>
                        <p class="mt-2 text-sm text-muted-foreground">{{ $item['starts_at']?->format('d M Y H:i') }}@if ($item['location']) · {{ $item['location'] }}@endif</p>
                        <div class="mt-3 flex flex-wrap gap-4 text-sm">
                            @if ($item['church_name'])
                                <span>{{ $item['church_name'] }}</span>
                            @endif
                            @if ($item['hub_name'])
                                <a class="text-primary" href="{{ $item['hub_url'] }}">{{ $item['hub_name'] }}</a>
                            @endif
                            @if ($item['course_title'])
                                <a class="text-primary" href="{{ $item['course_url'] }}">{{ $item['course_title'] }}</a>
                            @endif
                            @auth
                                @if ($item['register_url'])
                                    <form method="POST" action="{{ $item['register_url'] }}">
                                        @csrf
                                        <button class="text-primary underline" type="submit">{{ __('Register') }}</button>
                                    </form>
                                @endif
                            @else
                                @if ($item['register_url'])
                                    <a class="text-primary" href="{{ route('login') }}">{{ __('Sign in to register') }}</a>
                                @endif
                            @endauth
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-muted-foreground">{{ __('No events in this month.') }}</li>
                @endforelse
            </ul>
        @endif
    </x-site.section>
</x-layouts.site>
