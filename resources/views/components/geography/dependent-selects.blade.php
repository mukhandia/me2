@props([
    'countries',
    'regions',
    'counties',
    'denominations' => null,
    'includeDenomination' => true,
    'countryRequired' => true,
    'regionRequired' => true,
    'countyRequired' => false,
])

@php
    $countryValue = old('country');
    $regionValue = old('region');
    $countyValue = old('county');
    $denominationValue = old('denomination');
    $hasLists = $countries->isNotEmpty();
@endphp

@if ($includeDenomination)
    @if ($denominations && $denominations->isNotEmpty())
        <x-ui.select :label="__('Denomination / church family')" name="denomination" required>
            <option value="">{{ __('Select a denomination') }}</option>
            @foreach ($denominations as $denomination)
                <option value="{{ $denomination->name }}" @selected($denominationValue === $denomination->name)>{{ $denomination->name }}</option>
            @endforeach
            @if ($denominationValue && $denominations->where('name', $denominationValue)->isEmpty())
                <option value="{{ $denominationValue }}" selected>{{ $denominationValue }}</option>
            @endif
        </x-ui.select>
    @else
        <x-ui.input :label="__('Denomination / church family')" name="denomination" :value="$denominationValue" required maxlength="120" :placeholder="__('e.g. Pentecostal')" />
    @endif
@endif

@if ($hasLists)
    <x-ui.select :label="__('Country')" name="country" data-geo="country" :required="$countryRequired">
        <option value="">{{ __('Select a country') }}</option>
        @foreach ($countries as $country)
            <option value="{{ $country->name }}" data-id="{{ $country->id }}" @selected($countryValue === $country->name)>{{ $country->name }}</option>
        @endforeach
        @if ($countryValue && $countries->where('name', $countryValue)->isEmpty())
            <option value="{{ $countryValue }}" selected>{{ $countryValue }}</option>
        @endif
    </x-ui.select>
    <x-ui.select :label="__('Region')" name="region" data-geo="region" :required="$regionRequired">
        <option value="">{{ __('Select a region') }}</option>
        @foreach ($regions as $region)
            <option value="{{ $region->name }}" data-id="{{ $region->id }}" data-country="{{ $region->country_id }}" @selected($regionValue === $region->name)>{{ $region->name }}</option>
        @endforeach
        @if ($regionValue && $regions->where('name', $regionValue)->isEmpty())
            <option value="{{ $regionValue }}" selected>{{ $regionValue }}</option>
        @endif
    </x-ui.select>
    <x-ui.select :label="__('County')" name="county" data-geo="county" :required="$countyRequired">
        <option value="">{{ __('Select a county') }}</option>
        @foreach ($counties as $county)
            <option value="{{ $county->name }}" data-country="{{ $county->country_id }}" data-region="{{ $county->region_id }}" @selected($countyValue === $county->name)>{{ $county->name }}</option>
        @endforeach
        @if ($countyValue && $counties->where('name', $countyValue)->isEmpty())
            <option value="{{ $countyValue }}" selected>{{ $countyValue }}</option>
        @endif
    </x-ui.select>
@else
    <x-ui.input :label="__('Country')" name="country" :value="$countryValue ?: __('Kenya')" :required="$countryRequired" maxlength="80" />
    <x-ui.input :label="__('County')" name="county" :value="$countyValue" :required="$countyRequired" maxlength="80" :placeholder="__('e.g. Nairobi')" />
    <x-ui.input :label="__('Region')" name="region" :value="$regionValue" :required="$regionRequired" maxlength="80" :placeholder="__('e.g. Nairobi Metro')" />
@endif

@once
    <script>
        document.querySelectorAll('[data-geo="country"]').forEach((country) => {
            const form = country.closest('form');
            if (!form) {
                return;
            }

            const region = form.querySelector('[data-geo="region"]');
            const county = form.querySelector('[data-geo="county"]');
            if (!region || !county) {
                return;
            }

            const apply = () => {
                const countryId = country.selectedOptions[0]?.dataset.id || '';

                Array.from(region.options).forEach((option) => {
                    if (!option.value || !option.dataset.country) {
                        return;
                    }

                    const visible = !countryId || option.dataset.country === countryId;
                    option.hidden = !visible;
                    if (!visible && option.selected) {
                        region.value = '';
                    }
                });

                const regionId = region.selectedOptions[0]?.dataset.id || '';

                Array.from(county.options).forEach((option) => {
                    if (!option.value || !option.dataset.country) {
                        return;
                    }

                    const visible = (!countryId || option.dataset.country === countryId)
                        && (!regionId || option.dataset.region === regionId);
                    option.hidden = !visible;
                    if (!visible && option.selected) {
                        county.value = '';
                    }
                });
            };

            country.addEventListener('change', () => {
                region.value = '';
                county.value = '';
                apply();
            });
            region.addEventListener('change', () => {
                county.value = '';
                apply();
            });
            apply();
        });
    </script>
@endonce
