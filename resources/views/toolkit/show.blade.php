<x-geography.shell :title="$item->name" :user="$user" :groups="$groups">
    <x-ui.page-header :title="$item->name" :description="$item->description">
        <p class="text-sm text-muted-foreground">{{ $item->isInteractive() ? __('Interactive form') : __('Downloadable file') }}</p>
    </x-ui.page-header>

    @if ($canManage)
        <x-ui.card :title="__('Configure delivery')">
            <form method="POST" action="{{ route('toolkit.update', $item) }}" class="flex flex-wrap items-end gap-3">
                @csrf
                @method('PUT')
                <x-ui.select :label="__('Delivery')" name="delivery">
                    <option value="download" @selected($item->delivery === 'download')>{{ __('Downloadable file') }}</option>
                    <option value="interactive" @selected($item->delivery === 'interactive')>{{ __('Interactive form') }}</option>
                </x-ui.select>
                <x-ui.button type="submit">{{ __('Save configuration') }}</x-ui.button>
            </form>
        </x-ui.card>
    @endif

    @if ($item->isInteractive())
        <x-ui.card :title="__('Church response')">
            @if ($canSubmit)
                <form method="POST" action="{{ route('toolkit.submissions.store', $item) }}" class="space-y-4">
                    @csrf
                    @foreach ($item->schema['fields'] ?? [] as $field)
                        @if (($field['type'] ?? '') === 'checklist')
                            <fieldset class="space-y-2">
                                <legend class="text-sm font-medium">{{ $field['label'] }}</legend>
                                @foreach ($field['options'] ?? [] as $option)
                                    <label class="flex items-center gap-2 text-sm">
                                        <input
                                            type="checkbox"
                                            name="answers[{{ $field['key'] }}][]"
                                            value="{{ $option['key'] }}"
                                            @checked(in_array($option['key'], data_get($submission, 'answers.'.$field['key'], []), true))
                                        >
                                        {{ $option['label'] }}
                                    </label>
                                @endforeach
                            </fieldset>
                        @elseif (($field['type'] ?? '') === 'text')
                            <x-ui.input
                                :label="$field['label']"
                                :name="'answers['.$field['key'].']'"
                                :value="data_get($submission, 'answers.'.$field['key'], '')"
                            />
                        @else
                            <x-ui.textarea :label="$field['label']" :name="'answers['.$field['key'].']'">{{ data_get($submission, 'answers.'.$field['key'], '') }}</x-ui.textarea>
                        @endif
                    @endforeach
                    <x-ui.button type="submit">{{ __('Save response') }}</x-ui.button>
                </form>
            @else
                <x-ui.alert>{{ __('A church account saves this form for its own congregation.') }}</x-ui.alert>
            @endif
        </x-ui.card>
    @else
        <x-ui.card :title="__('Download')">
            <x-ui.button :href="route('toolkit.download', $item)">{{ __('Download file') }}</x-ui.button>
        </x-ui.card>
    @endif
</x-geography.shell>
