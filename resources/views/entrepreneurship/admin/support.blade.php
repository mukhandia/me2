@php
    $selectedTypes = old('support_types', $record?->support_types ?? []);
    $milestonesText = old('milestones', collect($record?->milestones ?? [])->map(fn ($item) => is_array($item) ? json_encode($item) : $item)->implode("\n"));
    $disbursement = $record?->disbursement ?? [];
@endphp

<x-layouts.dashboard
    :title="__('Support record').' | ME2 Foundation'"
    :description="__('Manage funding and support terms for an application.')"
    :role="__('Entrepreneurship')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Support / funding record')"
        :description="__('Application').' '.$application->reference.' — '.__('values are internal until ME2 publishes approved wording.')"
    />

    <p class="text-sm">
        <a href="{{ route('portal.admin.entrepreneurship.applications.show', $application) }}" class="underline">
            {{ __('Back to application') }}
        </a>
    </p>

    @if (session('status'))
        <p class="rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    <form
        method="POST"
        action="{{ route('portal.admin.entrepreneurship.applications.support.update', $application) }}"
        enctype="multipart/form-data"
        class="space-y-6"
    >
        @csrf
        @method('PUT')

        <x-ui.card :title="__('Support terms')">
            <fieldset>
                <legend class="text-sm font-medium">{{ __('Support types') }}</legend>
                <div class="mt-3 grid gap-2 sm:grid-cols-2">
                    @foreach ($supportOptions as $option)
                        <label class="flex items-center gap-2 text-sm">
                            <input
                                type="checkbox"
                                name="support_types[]"
                                value="{{ $option }}"
                                @checked(in_array($option, $selectedTypes, true))
                            >
                            {{ str_replace('_', ' ', $option) }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium" for="amount">{{ __('Approved amount / value') }}</label>
                    <input
                        id="amount"
                        type="number"
                        step="0.01"
                        name="amount"
                        value="{{ old('amount', $record?->amount) }}"
                        class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
                    >
                    @error('amount')
                        <p class="mt-2 text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium" for="currency">{{ __('Currency') }}</label>
                    <input
                        id="currency"
                        type="text"
                        name="currency"
                        maxlength="3"
                        value="{{ old('currency', $record?->currency ?? 'USD') }}"
                        class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm uppercase"
                    >
                    @error('currency')
                        <p class="mt-2 text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium" for="disbursement_method">{{ __('Disbursement method') }}</label>
                    <input
                        id="disbursement_method"
                        type="text"
                        name="disbursement_method"
                        value="{{ old('disbursement_method', $disbursement['method'] ?? '') }}"
                        class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium" for="disbursement_schedule">{{ __('Disbursement schedule') }}</label>
                    <input
                        id="disbursement_schedule"
                        type="text"
                        name="disbursement_schedule"
                        value="{{ old('disbursement_schedule', $disbursement['schedule'] ?? '') }}"
                        class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
                    >
                </div>
            </div>

            <label class="mt-4 block text-sm font-medium" for="conditions">{{ __('Use of funds / conditions') }}</label>
            <textarea
                id="conditions"
                name="conditions"
                rows="4"
                class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
            >{{ old('conditions', $record?->conditions) }}</textarea>

            <label class="mt-4 block text-sm font-medium" for="milestones">{{ __('Milestones') }}</label>
            <textarea
                id="milestones"
                name="milestones"
                rows="4"
                class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
            >{{ $milestonesText }}</textarea>
            <p class="mt-2 text-xs text-muted-foreground">{{ __('One milestone per line.') }}</p>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium" for="repayment_status">{{ __('Repayment status') }}</label>
                    <input
                        id="repayment_status"
                        type="text"
                        name="repayment_status"
                        value="{{ old('repayment_status', $record?->repayment_status) }}"
                        class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
                        placeholder="{{ __('Leave blank until ME2 defines policy') }}"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium" for="status">{{ __('Record status') }}</label>
                    <select
                        id="status"
                        name="status"
                        class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
                        required
                    >
                        @foreach (['active', 'suspended', 'closed', 'changed'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $record?->status ?? 'active') === $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <label class="mt-4 block text-sm font-medium" for="change_note">{{ __('Change note') }}</label>
            <input
                id="change_note"
                type="text"
                name="change_note"
                value="{{ old('change_note') }}"
                class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
            >

            <label class="mt-4 block text-sm font-medium" for="agreement">{{ __('Support agreement upload') }}</label>
            <input
                id="agreement"
                type="file"
                name="agreement"
                class="mt-2 block w-full text-sm"
            >
            @if ($record?->agreement_path)
                <p class="mt-2 text-xs text-muted-foreground">{{ __('Current file') }}: {{ $record->agreement_path }}</p>
            @endif
            <label class="mt-3 flex items-center gap-2 text-sm">
                <input
                    type="checkbox"
                    name="agreement_accepted"
                    value="1"
                    @checked(old('agreement_accepted', (bool) $record?->agreement_accepted_at))
                >
                <span>{{ __('Agreement accepted by entrepreneur (record acceptance timestamp)') }}</span>
            </label>
            @if ($record?->agreement_accepted_at)
                <p class="mt-1 text-xs text-muted-foreground">{{ __('Accepted at') }}: {{ $record->agreement_accepted_at }}</p>
            @endif
        </x-ui.card>

        <x-ui.button type="submit">{{ __('Save support record') }}</x-ui.button>
    </form>

    @if ($edp)
        <x-ui.card :title="__('EDP check-ins')" class="mt-8">
            @if (! empty($overdueReviewDates))
                <div class="mb-4 rounded-xl border border-destructive/30 bg-destructive/5 px-4 py-3 text-sm">
                    <p class="font-medium">{{ __('Overdue review dates') }}</p>
                    <ul class="mt-2 list-disc pl-5">
                        @foreach ($overdueReviewDates as $date)
                            <li>{{ $date }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('portal.admin.entrepreneurship.applications.edp.checkins.store', $application) }}"
                class="space-y-4"
            >
                @csrf
                <div>
                    <label class="block text-sm font-medium" for="checked_at">{{ __('Checked at') }}</label>
                    <input
                        id="checked_at"
                        type="datetime-local"
                        name="checked_at"
                        value="{{ old('checked_at', now()->format('Y-m-d\TH:i')) }}"
                        class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
                        required
                    >
                    @error('checked_at')
                        <p class="mt-2 text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium" for="progress_notes">{{ __('Progress notes') }}</label>
                    <textarea id="progress_notes" name="progress_notes" rows="3" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm">{{ old('progress_notes') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium" for="changes">{{ __('Changes') }}</label>
                    <textarea id="changes" name="changes" rows="2" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm">{{ old('changes') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium" for="intervention_notes">{{ __('Intervention notes') }}</label>
                    <textarea id="intervention_notes" name="intervention_notes" rows="2" class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm">{{ old('intervention_notes') }}</textarea>
                </div>
                <x-ui.button type="submit">{{ __('Add check-in') }}</x-ui.button>
            </form>

            @if ($edp->checkins->isNotEmpty())
                <ul class="mt-6 space-y-3 border-t border-border pt-4 text-sm">
                    @foreach ($edp->checkins->sortByDesc('checked_at') as $checkin)
                        <li>
                            <p class="font-medium">{{ $checkin->checked_at?->toDayDateTimeString() }}</p>
                            @if (filled($checkin->progress_notes))
                                <p class="mt-1 text-muted-foreground whitespace-pre-wrap">{{ $checkin->progress_notes }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-ui.card>
    @endif
</x-layouts.dashboard>
