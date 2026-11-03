<x-geography.shell :title="$hub->name" :user="$user" :groups="$groups">
    <x-ui.page-header :title="$hub->name" :description="$hub->description">
        <p class="text-sm text-muted-foreground">
            {{ $hub->region?->name ?? __('No region') }} · {{ $hub->country?->name ?? __('No country') }}
            {{ __('· Coordinator') }} {{ $hub->coordinator?->name ?? __('not assigned') }}
        </p>
    </x-ui.page-header>

    @if ($canManage)
        <x-ui.card :title="__('Hub details')">
            <form method="POST" action="{{ route('hubs.update', $hub) }}" class="grid gap-4 md:grid-cols-2">
                @csrf
                @method('PUT')
                <x-ui.input :label="__('Name')" name="name" :value="$hub->name" required />
                <x-ui.select :label="__('Coordinator')" name="coordinator_user_id">
                    <option value="">{{ __('No coordinator') }}</option>
                    @foreach ($coordinators as $coordinator)
                        <option value="{{ $coordinator->id }}" @selected($hub->coordinator_user_id === $coordinator->id)>{{ $coordinator->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Country')" name="country_id" required>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected($hub->country_id === $country->id)>{{ $country->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Region')" name="region_id" required>
                    @foreach ($countries as $country)
                        @foreach ($country->regions as $region)
                            <option value="{{ $region->id }}" @selected($hub->region_id === $region->id)>{{ $country->name }} — {{ $region->name }}</option>
                        @endforeach
                    @endforeach
                </x-ui.select>
                <div class="md:col-span-2">
                    <x-ui.textarea :label="__('Description')" name="description">{{ $hub->description }}</x-ui.textarea>
                </div>
                <input type="hidden" name="is_active" value="{{ $hub->is_active ? '1' : '0' }}">
                <div class="md:col-span-2">
                    <x-ui.button type="submit">{{ __('Update hub') }}</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card :title="__('Participating churches')">
            <ul class="space-y-2 text-sm">
                @forelse ($hub->churches as $church)
                    <li class="flex items-center justify-between gap-3">
                        <span>{{ $church->name }}</span>
                        @if ($canManage)
                            <form method="POST" action="{{ route('hubs.churches.destroy', [$hub, $church]) }}">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" variant="ghost" size="sm">{{ __('Remove') }}</x-ui.button>
                            </form>
                        @endif
                    </li>
                @empty
                    <li class="text-muted-foreground">{{ __('No churches are participating yet.') }}</li>
                @endforelse
            </ul>
            @if ($canManage)
                <form method="POST" action="{{ route('hubs.churches.store', $hub) }}" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    <div class="min-w-[16rem] flex-1">
                        <x-ui.select :label="__('Church')" name="church_id">
                            <option value="">{{ __('Select a church') }}</option>
                            @foreach ($churches as $church)
                                <option value="{{ $church->id }}">{{ $church->name }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>
                    <x-ui.button type="submit">{{ __('Add church') }}</x-ui.button>
                </form>
            @endif
        </x-ui.card>

        <x-ui.card :title="__('Trainers')">
            <ul class="space-y-2 text-sm">
                @forelse ($hub->trainers as $trainer)
                    <li class="flex items-center justify-between gap-3">
                        <span>{{ $trainer->name }}</span>
                        @if ($canManage)
                            <form method="POST" action="{{ route('hubs.trainers.destroy', [$hub, $trainer]) }}">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" variant="ghost" size="sm">{{ __('Remove') }}</x-ui.button>
                            </form>
                        @endif
                    </li>
                @empty
                    <li class="text-muted-foreground">{{ __('No trainers are assigned yet.') }}</li>
                @endforelse
            </ul>
            @if ($canManage)
                <form method="POST" action="{{ route('hubs.trainers.store', $hub) }}" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    <div class="min-w-[16rem] flex-1">
                        <x-ui.select :label="__('Trainer')" name="user_id">
                            <option value="">{{ __('Select a person') }}</option>
                            @foreach ($trainers as $trainer)
                                <option value="{{ $trainer->id }}">{{ $trainer->name }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>
                    <x-ui.button type="submit">{{ __('Add trainer') }}</x-ui.button>
                </form>
            @endif
        </x-ui.card>
    </div>

    <x-ui.card :title="__('Upcoming programmes')">
        <ul class="space-y-3 text-sm">
            @forelse ($hub->programmes as $programme)
                <li>
                    <span class="font-medium">{{ $programme->title }}</span>
                    <span class="text-muted-foreground">· {{ ucfirst($programme->status) }}</span>
                    @if ($programme->starts_on)
                        <span class="text-muted-foreground">· {{ $programme->starts_on->toFormattedDateString() }}</span>
                    @endif
                    @if ($programme->description)
                        <p class="mt-1 text-muted-foreground">{{ $programme->description }}</p>
                    @endif
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No programmes yet.') }}</li>
            @endforelse
        </ul>
        @if ($canManage)
            <form method="POST" action="{{ route('hubs.programmes.store', $hub) }}" class="mt-4 grid gap-4 md:grid-cols-2">
                @csrf
                <x-ui.input :label="__('Title')" name="title" required />
                <x-ui.select :label="__('Status')" name="status">
                    <option value="upcoming">{{ __('Upcoming') }}</option>
                    <option value="ongoing">{{ __('Ongoing') }}</option>
                    <option value="completed">{{ __('Completed') }}</option>
                </x-ui.select>
                <x-ui.input :label="__('Starts')" name="starts_on" type="date" />
                <x-ui.input :label="__('Ends')" name="ends_on" type="date" />
                <div class="md:col-span-2">
                    <x-ui.textarea :label="__('Description')" name="description" />
                </div>
                <div class="md:col-span-2">
                    <x-ui.button type="submit">{{ __('Save programme') }}</x-ui.button>
                </div>
            </form>
        @endif
    </x-ui.card>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card :title="__('Training calendar')">
            <ul class="space-y-3 text-sm">
                @forelse ($hub->calendarEntries as $entry)
                    <li>
                        <span class="font-medium">{{ $entry->title }}</span>
                        <span class="text-muted-foreground">· {{ $entry->starts_at->toDayDateTimeString() }}</span>
                        @if ($entry->programme)
                            <span class="text-muted-foreground">· {{ $entry->programme->title }}</span>
                        @endif
                    </li>
                @empty
                    <li class="text-muted-foreground">{{ __('The training calendar is empty.') }}</li>
                @endforelse
            </ul>
            @if ($canManage)
                <form method="POST" action="{{ route('hubs.calendar.store', $hub) }}" class="mt-4 space-y-4">
                    @csrf
                    <x-ui.input :label="__('Title')" name="title" required />
                    <x-ui.select :label="__('Programme')" name="hub_programme_id">
                        <option value="">{{ __('No programme') }}</option>
                        @foreach ($hub->programmes as $programme)
                            <option value="{{ $programme->id }}">{{ $programme->title }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.input :label="__('Starts')" name="starts_at" type="datetime-local" required />
                    <x-ui.input :label="__('Location')" name="location" />
                    <x-ui.button type="submit">{{ __('Save calendar entry') }}</x-ui.button>
                </form>
            @endif
        </x-ui.card>

        <x-ui.card :title="__('Events')">
            <ul class="space-y-3 text-sm">
                @forelse ($hub->events as $event)
                    <li>
                        <span class="font-medium">{{ $event->title }}</span>
                        <span class="text-muted-foreground">· {{ $event->starts_at->toDayDateTimeString() }}</span>
                        @if ($event->location)
                            <span class="text-muted-foreground">· {{ $event->location }}</span>
                        @endif
                    </li>
                @empty
                    <li class="text-muted-foreground">{{ __('No events yet.') }}</li>
                @endforelse
            </ul>
            @if ($canManage)
                <form method="POST" action="{{ route('hubs.events.store', $hub) }}" class="mt-4 space-y-4">
                    @csrf
                    <x-ui.input :label="__('Title')" name="title" required />
                    <x-ui.input :label="__('Starts')" name="starts_at" type="datetime-local" required />
                    <x-ui.input :label="__('Location')" name="location" />
                    <x-ui.textarea :label="__('Description')" name="description" />
                    <x-ui.button type="submit">{{ __('Save event') }}</x-ui.button>
                </form>
            @endif
        </x-ui.card>
    </div>

    <x-ui.card :title="__('Library resources')">
        <ul class="space-y-2 text-sm">
            @forelse ($hub->libraryResources as $resource)
                <li>
                    <a href="{{ route('resources.show', $resource) }}" class="font-medium hover:text-primary">{{ $resource->title }}</a>
                    <span class="text-muted-foreground">· {{ $resource->category?->name }}</span>
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No library resources are linked to this hub yet.') }}</li>
            @endforelse
        </ul>
        @if ($canManage)
            <form method="POST" action="{{ route('hubs.library.store', $hub) }}" class="mt-4 flex flex-wrap items-end gap-3">
                @csrf
                <div class="min-w-[16rem] flex-1">
                    <x-ui.select :label="__('Library resource')" name="library_resource_id">
                        <option value="">{{ __('Select a resource') }}</option>
                        @foreach ($libraryChoices as $choice)
                            <option value="{{ $choice->id }}">{{ $choice->title }}</option>
                        @endforeach
                    </x-ui.select>
                </div>
                <x-ui.button type="submit">{{ __('Link resource') }}</x-ui.button>
            </form>
        @endif
    </x-ui.card>

    <x-ui.card :title="__('Communication projects')">
        <ul class="space-y-2 text-sm">
            @forelse ($projects as $project)
                <li>{{ $project->title ?? $project->name ?? __('Project #').$project->getKey() }}</li>
            @empty
                <li class="text-muted-foreground">{{ __('Projects linked with this hub\'s id will show up here.') }}</li>
            @endforelse
        </ul>
    </x-ui.card>

    <x-ui.card :title="__('Reports')">
        <ul class="space-y-3 text-sm">
            @forelse ($hub->reports as $report)
                <li>
                    <span class="font-medium">{{ $report->title }}</span>
                    @if ($report->period)
                        <span class="text-muted-foreground">· {{ $report->period }}</span>
                    @endif
                    @if ($report->body)
                        <p class="mt-1 text-muted-foreground">{{ $report->body }}</p>
                    @endif
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No reports yet.') }}</li>
            @endforelse
        </ul>
        @if ($canManage)
            <form method="POST" action="{{ route('hubs.reports.store', $hub) }}" class="mt-4 space-y-4">
                @csrf
                <x-ui.input :label="__('Title')" name="title" required />
                <x-ui.input :label="__('Period')" name="period" :hint="__('For example 2026-Q4.')" />
                <x-ui.textarea :label="__('Report')" name="body" />
                <x-ui.button type="submit">{{ __('Save report') }}</x-ui.button>
            </form>
        @endif
    </x-ui.card>
</x-geography.shell>
