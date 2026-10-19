<x-geography.shell title="Learning hubs" :user="$user" :groups="$groups">
    <x-ui.page-header
        title="Regional learning hubs"
        description="Each hub belongs to a country and a region. Coordinators, churches, trainers, programmes, and the training calendar are managed on the hub."
    />

    @if ($canManage)
        <x-ui.card title="Add a hub">
            <form method="POST" action="{{ route('hubs.store') }}" class="grid gap-4 md:grid-cols-2">
                @csrf
                <x-ui.input label="Name" name="name" value="{{ old('name') }}" required />
                <x-ui.select label="Coordinator" name="coordinator_user_id">
                    <option value="">No coordinator yet</option>
                    @foreach ($coordinators as $coordinator)
                        <option value="{{ $coordinator->id }}">{{ $coordinator->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select label="Country" name="country_id" required>
                    <option value="">Select a country</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select label="Region" name="region_id" required>
                    <option value="">Select a region</option>
                    @foreach ($countries as $country)
                        @foreach ($country->regions as $region)
                            <option value="{{ $region->id }}">{{ $country->name }} — {{ $region->name }}</option>
                        @endforeach
                    @endforeach
                </x-ui.select>
                <div class="md:col-span-2">
                    <x-ui.textarea label="Description" name="description">{{ old('description') }}</x-ui.textarea>
                </div>
                <input type="hidden" name="is_active" value="1">
                <div class="md:col-span-2">
                    <x-ui.button type="submit">Save hub</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    @endif

    <div class="grid gap-4">
        @forelse ($hubs as $hub)
            <x-ui.card>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-xl">
                            <a href="{{ route('hubs.show', $hub) }}" class="hover:text-primary">{{ $hub->name }}</a>
                        </h2>
                        <p class="mt-1 text-sm text-muted-foreground">
                            {{ $hub->region?->name }} · {{ $hub->country?->name }}
                            @if ($hub->coordinator) · Coordinator {{ $hub->coordinator->name }} @endif
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <x-ui.badge>{{ $hub->churches_count }} churches</x-ui.badge>
                        <x-ui.badge>{{ $hub->trainers_count }} trainers</x-ui.badge>
                        <x-ui.badge>{{ $hub->programmes_count }} programmes</x-ui.badge>
                    </div>
                </div>
            </x-ui.card>
        @empty
            <x-ui.alert>No learning hubs are available for this account yet.</x-ui.alert>
        @endforelse
    </div>
</x-geography.shell>
