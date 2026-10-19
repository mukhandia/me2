<x-communication.layout title="Log a crisis incident" :user="$user" :groups="$groups">
    <x-ui.page-header title="Log a crisis incident" description="Write what is known. Do not include rumour." />

    <x-ui.card title="Incident">
        <form method="POST" action="{{ route('crisis.incidents.store') }}" class="grid gap-4">
            @csrf
            @if ($allowPlatform || $churches->count() > 1)
                <x-ui.select name="church_id" label="Church">
                    @if ($allowPlatform)
                        <option value="">Platform</option>
                    @endif
                    @foreach ($churches as $church)
                        <option value="{{ $church->id }}" @selected((string) old('church_id', $churchId) === (string) $church->id)>{{ $church->name }}</option>
                    @endforeach
                </x-ui.select>
            @elseif ($churchId)
                <input type="hidden" name="church_id" value="{{ $churchId }}">
            @endif
            <x-ui.input name="title" label="Title" :value="old('title')" required />
            <x-ui.textarea name="description" label="What happened" rows="4" required>{{ old('description') }}</x-ui.textarea>
            <x-ui.select name="severity" label="Severity">
                @foreach (App\Crisis\IncidentSeverity::cases() as $severity)
                    <option value="{{ $severity->value }}" @selected(old('severity') === $severity->value)>{{ $severity->label() }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.input type="datetime-local" name="occurred_at" label="When it happened" :value="old('occurred_at', now()->format('Y-m-d\TH:i'))" required />
            <x-ui.input name="location" label="Location" :value="old('location')" />
            <x-ui.textarea name="channels_affected" label="Channels affected" hint="One channel on each line." rows="2">{{ old('channels_affected') }}</x-ui.textarea>
            <x-ui.textarea name="actions_taken" label="Actions already taken" rows="3">{{ old('actions_taken') }}</x-ui.textarea>
            <x-ui.select name="crisis_plan_id" label="Crisis plan">
                <option value="">No plan</option>
                @foreach ($plans as $plan)
                    <option value="{{ $plan->id }}">{{ $plan->title }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.button type="submit">Log incident</x-ui.button>
        </form>
    </x-ui.card>
</x-communication.layout>
