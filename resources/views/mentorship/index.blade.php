<x-geography.shell title="Mentorship and expert support" :user="$user" :groups="$groups">
    <x-ui.page-header
        title="Mentorship and expert support"
        description="Churches request help. Suggested experts are ordered by need, expertise, region, and availability. An administrator assigns the match."
    />

    @if ($canRequest)
        <x-ui.card title="Request help">
            <form method="POST" action="{{ route('mentorship.requests.store') }}" class="grid gap-4 md:grid-cols-2">
                @csrf
                <x-ui.select label="Need" name="area" required>
                    <option value="">Select a need</option>
                    @foreach ($areas as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select label="Region" name="region_id">
                    <option value="">Use the church placement</option>
                    @foreach ($regions as $region)
                        <option value="{{ $region->id }}">{{ $region->country?->name }} — {{ $region->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input label="Location" name="location" />
                <div class="md:col-span-2">
                    <x-ui.textarea label="Details" name="details" />
                </div>
                <div class="md:col-span-2">
                    <x-ui.button type="submit">Submit request</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    @endif

    @if ($canManageExperts)
        <x-ui.card title="Approved experts">
            <ul class="mb-4 space-y-2 text-sm">
                @forelse ($experts as $expert)
                    <li>
                        <span class="font-medium">{{ $expert->user?->name }}</span>
                        · {{ $expert->capacityLabel() }}
                        · {{ $availability[$expert->availability] ?? $expert->availability }}
                        · {{ $expert->region?->name ?? 'No region' }}
                        · {{ $expert->is_approved ? 'Approved' : 'Pending' }}
                    </li>
                @empty
                    <li class="text-muted-foreground">No expert profiles yet.</li>
                @endforelse
            </ul>
            <form method="POST" action="{{ route('mentorship.experts.store') }}" class="grid gap-4 md:grid-cols-2">
                @csrf
                <x-ui.select label="Account" name="user_id" required>
                    <option value="">Select a person</option>
                    @foreach ($accounts as $account)
                        <option value="{{ $account->id }}">{{ $account->name }} · {{ $account->role->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select label="Capacity" name="support_capacity" required>
                    @foreach ($capacities as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select label="Region" name="region_id">
                    <option value="">No region</option>
                    @foreach ($regions as $region)
                        <option value="{{ $region->id }}">{{ $region->country?->name }} — {{ $region->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select label="Availability" name="availability" required>
                    @foreach ($availability as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select label="Primary expertise" name="primary_area" required>
                    @foreach ($areas as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </x-ui.select>
                <fieldset class="space-y-2">
                    <legend class="text-sm font-medium">Expertise</legend>
                    @foreach ($areas as $value => $label)
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="areas[]" value="{{ $value }}">
                            {{ $label }}
                        </label>
                    @endforeach
                </fieldset>
                <input type="hidden" name="is_approved" value="1">
                <div class="md:col-span-2">
                    <x-ui.textarea label="Bio" name="bio" />
                </div>
                <div class="md:col-span-2">
                    <x-ui.button type="submit">Save expert</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    @endif

    <x-ui.card title="Requests">
        <ul class="space-y-2 text-sm">
            @forelse ($requests as $supportRequest)
                <li>
                    <a href="{{ route('mentorship.requests.show', $supportRequest) }}" class="font-medium hover:text-primary">
                        {{ $areas[$supportRequest->area] ?? $supportRequest->area }}
                    </a>
                    <span class="text-muted-foreground">
                        · {{ $supportRequest->church?->name }}
                        · {{ ucfirst($supportRequest->status) }}
                        @if ($supportRequest->assignee) · {{ $supportRequest->assignee->user?->name }} @endif
                    </span>
                </li>
            @empty
                <li class="text-muted-foreground">No support requests yet.</li>
            @endforelse
        </ul>
    </x-ui.card>
</x-geography.shell>
