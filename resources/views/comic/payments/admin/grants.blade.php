<x-layouts.dashboard
    title="{{ __('Grants') }} | ME2 Foundation"
    description="{{ __('Non-transactional CoMiC grants and partnerships.') }}"
    role="CoMiC"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="__('Grants and partnerships')" :description="__('Record support that is not a payment. Nothing here is charged.')" />
    @if (session('status'))
        <p class="mb-4 rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif
    <form method="POST" action="{{ route('comic.payments.grants.store') }}" class="grid max-w-xl gap-4">
        @csrf
        <label class="text-sm">{{ __('Partner') }}
            <input name="partner_name" value="{{ old('partner_name') }}" required class="mt-2 block min-h-12 w-full rounded-xl border border-border px-4">
        </label>
        <label class="text-sm">{{ __('Title') }}
            <input name="title" value="{{ old('title') }}" required class="mt-2 block min-h-12 w-full rounded-xl border border-border px-4">
        </label>
        <label class="text-sm">{{ __('Notes') }}
            <textarea name="notes" rows="3" class="mt-2 block w-full rounded-xl border border-border px-4 py-3">{{ old('notes') }}</textarea>
        </label>
        <label class="text-sm">{{ __('Tracked amount') }}
            <input name="amount" type="number" min="0" value="{{ old('amount', 0) }}" class="mt-2 block min-h-12 w-full rounded-xl border border-border px-4">
        </label>
        <input type="hidden" name="currency" value="{{ $currency }}">
        <label class="text-sm">{{ __('Churches covered') }}
            <input name="churches_covered" type="number" min="0" value="{{ old('churches_covered', 0) }}" class="mt-2 block min-h-12 w-full rounded-xl border border-border px-4">
        </label>
        @if ($offerings->isNotEmpty())
            <label class="text-sm">{{ __('Related service') }}
                <select name="offering_id" class="mt-2 block min-h-12 w-full rounded-xl border border-border px-4">
                    <option value="">{{ __('None') }}</option>
                    @foreach ($offerings as $offering)
                        <option value="{{ $offering->id }}">{{ $offering->name }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <button class="rounded-full bg-primary px-5 py-3 text-sm text-primary-foreground" type="submit">{{ __('Record grant') }}</button>
    </form>
    <ul class="mt-8 space-y-3 text-sm">
        @foreach ($grants as $grant)
            <li class="rounded-2xl border border-border p-4">{{ $grant->partner_name }} · {{ $grant->title }} · {{ $grant->currency }} {{ number_format($grant->amount) }}</li>
        @endforeach
    </ul>
</x-layouts.dashboard>
