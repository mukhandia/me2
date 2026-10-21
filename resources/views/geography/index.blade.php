<x-geography.shell :title="__('Geography')" :user="$user" :groups="$groups">
    <x-ui.page-header
        :title="__('Geography and organisation')"
        :description="__('Countries, counties, regions, denominations, and church placements are stored as data. Add another country here when CoMiC expands.')"
    />

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card :title="__('Add a country')">
            <form method="POST" action="{{ route('geography.countries.store') }}" class="space-y-4">
                @csrf
                <x-ui.input :label="__('Name')" name="name" value="{{ old('name') }}" required />
                <x-ui.input :label="__('ISO code')" name="iso_code" value="{{ old('iso_code') }}" maxlength="2" required :hint="__('Two letters, for example UG.')" />
                <input type="hidden" name="is_active" value="1">
                <x-ui.button type="submit">{{ __('Save country') }}</x-ui.button>
            </form>
        </x-ui.card>

        <x-ui.card :title="__('Add a region')">
            <form method="POST" action="{{ route('geography.regions.store') }}" class="space-y-4">
                @csrf
                <x-ui.select :label="__('Country')" name="country_id" required>
                    <option value="">{{ __('Select a country') }}</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected(old('country_id') == $country->id)>{{ $country->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input :label="__('Region name')" name="name" value="{{ old('name') }}" required />
                <x-ui.input :label="__('Code')" name="code" value="{{ old('code') }}" />
                <input type="hidden" name="is_active" value="1">
                <x-ui.button type="submit">{{ __('Save region') }}</x-ui.button>
            </form>
        </x-ui.card>

        <x-ui.card :title="__('Add a county')">
            <form method="POST" action="{{ route('geography.counties.store') }}" class="space-y-4">
                @csrf
                <x-ui.select :label="__('Country')" name="country_id" required>
                    <option value="">{{ __('Select a country') }}</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected(old('country_id') == $country->id)>{{ $country->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Region')" name="region_id">
                    <option value="">{{ __('No region yet') }}</option>
                    @foreach ($countries as $country)
                        @foreach ($country->regions as $region)
                            <option value="{{ $region->id }}" @selected(old('region_id') == $region->id)>{{ $country->name }} — {{ $region->name }}</option>
                        @endforeach
                    @endforeach
                </x-ui.select>
                <x-ui.input :label="__('County name')" name="name" value="{{ old('name') }}" required />
                <x-ui.input :label="__('Code')" name="code" value="{{ old('code') }}" />
                <input type="hidden" name="is_active" value="1">
                <x-ui.button type="submit">{{ __('Save county') }}</x-ui.button>
            </form>
        </x-ui.card>

        <x-ui.card :title="__('Add a denomination')">
            <form method="POST" action="{{ route('geography.denominations.store') }}" class="space-y-4">
                @csrf
                <x-ui.input :label="__('Name')" name="name" value="{{ old('name') }}" required />
                <input type="hidden" name="is_active" value="1">
                <x-ui.button type="submit">{{ __('Save denomination') }}</x-ui.button>
            </form>
        </x-ui.card>
    </div>

    <x-ui.card :title="__('Place a church')">
        <form method="POST" action="{{ route('geography.placements.store') }}" class="grid gap-4 md:grid-cols-2">
            @csrf
            <x-ui.select :label="__('Church')" name="church_id" required>
                <option value="">{{ __('Select a church') }}</option>
                @foreach ($churches as $church)
                    <option value="{{ $church->id }}">{{ $church->name }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.select :label="__('Country')" name="country_id">
                <option value="">{{ __('Select a country') }}</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.select :label="__('Region')" name="region_id">
                <option value="">{{ __('Select a region') }}</option>
                @foreach ($countries as $country)
                    @foreach ($country->regions as $region)
                        <option value="{{ $region->id }}">{{ $country->name }} — {{ $region->name }}</option>
                    @endforeach
                @endforeach
            </x-ui.select>
            <x-ui.select :label="__('County')" name="county_id">
                <option value="">{{ __('Select a county') }}</option>
                @foreach ($countries as $country)
                    @foreach ($country->counties as $county)
                        <option value="{{ $county->id }}">{{ $country->name }} — {{ $county->name }}</option>
                    @endforeach
                @endforeach
            </x-ui.select>
            <x-ui.select :label="__('Denomination')" name="denomination_id">
                <option value="">{{ __('Select a denomination') }}</option>
                @foreach ($denominations as $denomination)
                    <option value="{{ $denomination->id }}">{{ $denomination->name }}</option>
                @endforeach
            </x-ui.select>
            <div class="md:col-span-2">
                <x-ui.button type="submit">{{ __('Save placement') }}</x-ui.button>
            </div>
        </form>
    </x-ui.card>

    @foreach ($countries as $country)
        <x-ui.card :title="$country->name.($country->iso_code ? ' ('.$country->iso_code.')' : '')">
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <h3 class="text-sm font-medium">{{ __('Regions') }}</h3>
                    <ul class="mt-2 space-y-1 text-sm">
                        @forelse ($country->regions as $region)
                            <li>{{ $region->name }}</li>
                        @empty
                            <li class="text-muted-foreground">{{ __('No regions yet.') }}</li>
                        @endforelse
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-medium">{{ __('Counties') }}</h3>
                    <ul class="mt-2 space-y-1 text-sm">
                        @forelse ($country->counties as $county)
                            <li>{{ $county->name }}@if ($county->region) <span class="text-muted-foreground">· {{ $county->region->name }}</span>@endif</li>
                        @empty
                            <li class="text-muted-foreground">{{ __('No counties yet.') }}</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </x-ui.card>
    @endforeach

    <x-ui.card :title="__('Denominations')">
        <ul class="space-y-1 text-sm">
            @forelse ($denominations as $denomination)
                <li>{{ $denomination->name }}</li>
            @empty
                <li class="text-muted-foreground">{{ __('No denominations yet.') }}</li>
            @endforelse
        </ul>
    </x-ui.card>

    <x-ui.card :title="__('Church placements')">
        <ul class="space-y-2 text-sm">
            @forelse ($placements as $placement)
                <li>
                    <span class="font-medium">{{ $placement->church?->name }}</span>
                    — {{ $placement->country?->name ?? __('No country') }}
                    @if ($placement->region) · {{ $placement->region->name }} @endif
                    @if ($placement->county) · {{ $placement->county->name }} @endif
                    @if ($placement->denomination) · {{ $placement->denomination->name }} @endif
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No churches have been placed yet.') }}</li>
            @endforelse
        </ul>
    </x-ui.card>
</x-geography.shell>
