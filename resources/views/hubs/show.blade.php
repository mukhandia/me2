<x-geography.shell :title="$hub->name" :user="$user" :groups="$groups">
    <x-ui.page-header :title="$hub->name" :description="$hub->description">
        <p class="text-sm text-muted-foreground">
            {{ $hub->region?->name ?? 'No region' }} · {{ $hub->country?->name ?? 'No country' }}
            · Coordinator {{ $hub->coordinator?->name ?? 'not assigned' }}
        </p>
    </x-ui.page-header>

    @if ($canManage)
        <x-ui.card title="Hub details">
            <form method="POST" action="{{ route('hubs.update', $hub) }}" class="grid gap-4 md:grid-cols-2">
                @csrf
                @method('PUT')
                <x-ui.input label="Name" name="name" :value="$hub->name" required />
                <x-ui.select label="Coordinator" name="coordinator_user_id">
                    <option value="">No coordinator</option>
                    @foreach ($coordinators as $coordinator)
                        <option value="{{ $coordinator->id }}" @selected($hub->coordinator_user_id === $coordinator->id)>{{ $coordinator->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select label="Country" name="country_id" required>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected($hub->country_id === $country->id)>{{ $country->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select label="Region" name="region_id" required>
                    @foreach ($countries as $country)
                        @foreach ($country->regions as $region)
                            <option value="{{ $region->id }}" @selected($hub->region_id === $region->id)>{{ $country->name }} — {{ $region->name }}</option>
                        @endforeach
                    @endforeach
                </x-ui.select>
                <div class="md:col-span-2">
                    <x-ui.textarea label="Description" name="description">{{ $hub->description }}</x-ui.textarea>
                </div>
                <input type="hidden" name="is_active" value="{{ $hub->is_active ? '1' : '0' }}">
                <div class="md:col-span-2">
                    <x-ui.button type="submit">Update hub</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card title="Participating churches">
            <ul class="space-y-2 text-sm">
                @forelse ($hub->churches as $church)
                    <li class="flex items-center justify-between gap-3">
                        <span>{{ $church->name }}</span>
                        @if ($canManage)
                            <form method="POST" action="{{ route('hubs.churches.destroy', [$hub, $church]) }}">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" variant="ghost" size="sm">Remove</x-ui.button>
                            </form>
                        @endif
                    </li>
                @empty
                    <li class="text-muted-foreground">No churches are participating yet.</li>
                @endforelse
            </ul>
            @if ($canManage)
                <form method="POST" action="{{ route('hubs.churches.store', $hub) }}" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    <div class="min-w-[16rem] flex-1">
                        <x-ui.select label="Church" name="church_id">
                            <option value="">Select a church</option>
                            @foreach ($churches as $church)
                                <option value="{{ $church->id }}">{{ $church->name }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>
                    <x-ui.button type="submit">Add church</x-ui.button>
                </form>
            @endif
        </x-ui.card>

        <x-ui.card title="Trainers">
            <ul class="space-y-2 text-sm">
                @forelse ($hub->trainers as $trainer)
                    <li class="flex items-center justify-between gap-3">
                        <span>{{ $trainer->name }}</span>
                        @if ($canManage)
                            <form method="POST" action="{{ route('hubs.trainers.destroy', [$hub, $trainer]) }}">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" variant="ghost" size="sm">Remove</x-ui.button>
                            </form>
                        @endif
                    </li>
                @empty
                    <li class="text-muted-foreground">No trainers are assigned yet.</li>
                @endforelse
            </ul>
            @if ($canManage)
                <form method="POST" action="{{ route('hubs.trainers.store', $hub) }}" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    <div class="min-w-[16rem] flex-1">
                        <x-ui.select label="Trainer" name="user_id">
                            <option value="">Select a person</option>
                            @foreach ($trainers as $trainer)
                                <option value="{{ $trainer->id }}">{{ $trainer->name }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>
                    <x-ui.button type="submit">Add trainer</x-ui.button>
                </form>
            @endif
        </x-ui.card>
    </div>

    <x-ui.card title="Upcoming programmes">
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
                <li class="text-muted-foreground">No programmes yet.</li>
            @endforelse
        </ul>
        @if ($canManage)
            <form method="POST" action="{{ route('hubs.programmes.store', $hub) }}" class="mt-4 grid gap-4 md:grid-cols-2">
                @csrf
                <x-ui.input label="Title" name="title" required />
                <x-ui.select label="Status" name="status">
                    <option value="upcoming">Upcoming</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="completed">Completed</option>
                </x-ui.select>
                <x-ui.input label="Starts" name="starts_on" type="date" />
                <x-ui.input label="Ends" name="ends_on" type="date" />
                <div class="md:col-span-2">
                    <x-ui.textarea label="Description" name="description" />
                </div>
                <div class="md:col-span-2">
                    <x-ui.button type="submit">Save programme</x-ui.button>
                </div>
            </form>
        @endif
    </x-ui.card>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card title="Training calendar">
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
                    <li class="text-muted-foreground">The training calendar is empty.</li>
                @endforelse
            </ul>
            @if ($canManage)
                <form method="POST" action="{{ route('hubs.calendar.store', $hub) }}" class="mt-4 space-y-4">
                    @csrf
                    <x-ui.input label="Title" name="title" required />
                    <x-ui.select label="Programme" name="hub_programme_id">
                        <option value="">No programme</option>
                        @foreach ($hub->programmes as $programme)
                            <option value="{{ $programme->id }}">{{ $programme->title }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.input label="Starts" name="starts_at" type="datetime-local" required />
                    <x-ui.input label="Location" name="location" />
                    <x-ui.button type="submit">Save calendar entry</x-ui.button>
                </form>
            @endif
        </x-ui.card>

        <x-ui.card title="Events">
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
                    <li class="text-muted-foreground">No events yet.</li>
                @endforelse
            </ul>
            @if ($canManage)
                <form method="POST" action="{{ route('hubs.events.store', $hub) }}" class="mt-4 space-y-4">
                    @csrf
                    <x-ui.input label="Title" name="title" required />
                    <x-ui.input label="Starts" name="starts_at" type="datetime-local" required />
                    <x-ui.input label="Location" name="location" />
                    <x-ui.textarea label="Description" name="description" />
                    <x-ui.button type="submit">Save event</x-ui.button>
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
                <li class="text-muted-foreground">No library resources are linked to this hub yet.</li>
            @endforelse
        </ul>
        @if ($canManage)
            <form method="POST" action="{{ route('hubs.library.store', $hub) }}" class="mt-4 flex flex-wrap items-end gap-3">
                @csrf
                <div class="min-w-[16rem] flex-1">
                    <x-ui.select label="Library resource" name="library_resource_id">
                        <option value="">Select a resource</option>
                        @foreach ($libraryChoices as $choice)
                            <option value="{{ $choice->id }}">{{ $choice->title }}</option>
                        @endforeach
                    </x-ui.select>
                </div>
                <x-ui.button type="submit">Link resource</x-ui.button>
            </form>
        @endif
    </x-ui.card>

    <x-ui.card title="Communication projects">
        <ul class="space-y-2 text-sm">
            @forelse ($projects as $project)
                <li>{{ $project->title ?? $project->name ?? 'Project #'.$project->getKey() }}</li>
            @empty
                <li class="text-muted-foreground">Projects linked with this hub's id will show up here.</li>
            @endforelse
        </ul>
    </x-ui.card>

    <x-ui.card title="Reports">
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
                <li class="text-muted-foreground">No reports yet.</li>
            @endforelse
        </ul>
        @if ($canManage)
            <form method="POST" action="{{ route('hubs.reports.store', $hub) }}" class="mt-4 space-y-4">
                @csrf
                <x-ui.input label="Title" name="title" required />
                <x-ui.input label="Period" name="period" hint="For example 2026-Q4." />
                <x-ui.textarea label="Report" name="body" />
                <x-ui.button type="submit">Save report</x-ui.button>
            </form>
        @endif
    </x-ui.card>
</x-geography.shell>
