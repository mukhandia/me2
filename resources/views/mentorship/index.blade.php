<x-geography.shell :title="__('Mentorship and expert support')" :user="$user" :groups="$groups">
    <x-ui.page-header
        :title="__('Mentorship and expert support')"
        :description="__('Churches request help. Suggested experts are ordered by need, expertise, region, and availability. An administrator assigns the match.')"
    />

    @if ($canRequest)
        <x-ui.card :title="__('Request help')">
            <form method="POST" action="{{ route('mentorship.requests.store') }}" class="grid gap-4 md:grid-cols-2">
                @csrf
                <x-ui.select :label="__('Need')" name="area" required>
                    <option value="">{{ __('Select a need') }}</option>
                    @foreach ($areas as $value => $label)
                        <option value="{{ $value }}">{{ __($label) }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Region')" name="region_id">
                    <option value="">{{ __('Use the church placement') }}</option>
                    @foreach ($regions as $region)
                        <option value="{{ $region->id }}">{{ $region->country?->name }} — {{ $region->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input :label="__('Location')" name="location" />
                <div class="md:col-span-2">
                    <x-ui.textarea :label="__('Details')" name="details" />
                </div>
                <div class="md:col-span-2">
                    <x-ui.button type="submit">{{ __('Submit request') }}</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    @endif

    @if ($canManageExperts)
        <x-ui.card :title="__('Approved experts')">
            <ul class="mb-4 space-y-2 text-sm">
                @forelse ($experts as $expert)
                    <li>
                        <span class="font-medium">{{ $expert->user?->name }}</span>
                        · {{ $expert->capacityLabel() }}
                        · {{ __($availability[$expert->availability] ?? $expert->availability) }}
                        · {{ $expert->region?->name ?? __('No region') }}
                        · {{ $expert->is_approved ? __('Approved') : __('Pending') }}
                    </li>
                @empty
                    <li class="text-muted-foreground">{{ __('No expert profiles yet.') }}</li>
                @endforelse
            </ul>
            <form method="POST" action="{{ route('mentorship.experts.store') }}" class="grid gap-4 md:grid-cols-2">
                @csrf
                <x-ui.select :label="__('Account')" name="user_id" required>
                    <option value="">{{ __('Select a person') }}</option>
                    @foreach ($accounts as $account)
                        <option value="{{ $account->id }}">{{ $account->name }} · {{ $account->role->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Capacity')" name="support_capacity" required>
                    @foreach ($capacities as $value => $label)
                        <option value="{{ $value }}">{{ __($label) }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Region')" name="region_id">
                    <option value="">{{ __('No region') }}</option>
                    @foreach ($regions as $region)
                        <option value="{{ $region->id }}">{{ $region->country?->name }} — {{ $region->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Availability')" name="availability" required>
                    @foreach ($availability as $value => $label)
                        <option value="{{ $value }}">{{ __($label) }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Primary expertise')" name="primary_area" required>
                    @foreach ($areas as $value => $label)
                        <option value="{{ $value }}">{{ __($label) }}</option>
                    @endforeach
                </x-ui.select>
                <fieldset class="space-y-2">
                    <legend class="text-sm font-medium">{{ __('Expertise') }}</legend>
                    @foreach ($areas as $value => $label)
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="areas[]" value="{{ $value }}">
                            {{ __($label) }}
                        </label>
                    @endforeach
                </fieldset>
                <input type="hidden" name="is_approved" value="1">
                <div class="md:col-span-2">
                    <x-ui.textarea :label="__('Bio')" name="bio" />
                </div>
                <div class="md:col-span-2">
                    <x-ui.button type="submit">{{ __('Save expert') }}</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    @endif

    <x-ui.card :title="__('Requests')">
        <ul class="space-y-2 text-sm">
            @forelse ($requests as $supportRequest)
                <li>
                    <a href="{{ route('mentorship.requests.show', $supportRequest) }}" class="font-medium hover:text-primary">
                        {{ __($areas[$supportRequest->area] ?? $supportRequest->area) }}
                    </a>
                    <span class="text-muted-foreground">
                        · {{ $supportRequest->church?->name }}
                        · {{ ucfirst($supportRequest->status) }}
                        @if ($supportRequest->assignee) · {{ $supportRequest->assignee->user?->name }} @endif
                    </span>
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No support requests yet.') }}</li>
            @endforelse
        </ul>
    </x-ui.card>
</x-geography.shell>
