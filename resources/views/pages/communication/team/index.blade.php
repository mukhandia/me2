<x-communication.layout title="Team access" :user="$user" :groups="$groups">
    <x-ui.page-header title="Team access" description="Give communication team members, reviewers, and the crisis team only the permissions their role needs." />

    <x-ui.card title="Grant access">
        <form method="POST" action="{{ route('communication.team.store') }}" class="grid gap-4">
            @csrf
            <x-ui.input type="email" name="email" label="Person's email" :value="old('email')" required />
            @if ($allowPlatform || $churches->count() > 1)
                <x-ui.select name="church_id" label="Church">
                    @if ($allowPlatform)
                        <option value="">Platform</option>
                    @endif
                    @foreach ($churches as $church)
                        <option value="{{ $church->id }}" @selected((string) old('church_id') === (string) $church->id)>{{ $church->name }}</option>
                    @endforeach
                </x-ui.select>
            @elseif ($churches->count() === 1)
                <input type="hidden" name="church_id" value="{{ $churches->first()->id }}">
            @endif
            <fieldset class="space-y-2">
                <legend class="text-sm font-medium">Permissions</legend>
                @foreach ($permissions as $permission)
                    <label class="flex min-h-11 items-center gap-2 text-sm">
                        <input type="checkbox" name="permissions[]" value="{{ $permission['name'] }}" @checked(in_array($permission['name'], old('permissions', []), true))>
                        {{ $permission['label'] }}
                    </label>
                @endforeach
                @error('permissions')
                    <p class="text-xs text-destructive" role="alert">{{ $message }}</p>
                @enderror
            </fieldset>
            <x-ui.button type="submit">Save access</x-ui.button>
        </form>
    </x-ui.card>

    <x-ui.card title="Current grants">
        @if ($grants->isEmpty())
            <x-ui.alert>No communication grants yet.</x-ui.alert>
        @else
            <ul class="divide-y divide-border">
                @foreach ($grants as $grant)
                    <li class="flex flex-col gap-2 py-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="font-medium">{{ $grant->user?->name }}</p>
                            <p class="text-sm text-muted-foreground">{{ $grant->user?->email }} · {{ $grant->church?->name ?? ucfirst($grant->scope) }}</p>
                            <p class="mt-1 text-sm">{{ collect($grant->permissions)->map(fn ($name) => App\Communication\Permissions::label($name))->join(', ') }}</p>
                        </div>
                        <form method="POST" action="{{ route('communication.team.destroy', $grant) }}">
                            @csrf
                            @method('DELETE')
                            <x-ui.button type="submit" variant="outline" size="sm">Remove</x-ui.button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-ui.card>
</x-communication.layout>
