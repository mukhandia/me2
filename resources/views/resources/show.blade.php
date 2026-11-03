<x-geography.shell :title="$resource->title" :user="$user" :groups="$groups">
    <x-ui.page-header :title="$resource->title" :description="$resource->summary">
        <p class="text-sm text-muted-foreground">
            {{ $resource->category?->name }} · {{ $types[$resource->type] ?? $resource->type }}
            · {{ $resource->access_mode === 'restricted' ? __('Restricted') : __('Open to signed-in users') }}
        </p>
    </x-ui.page-header>

    @if ($resource->body)
        <x-ui.card :title="__('About this resource')">
            <p class="whitespace-pre-line text-sm">{{ $resource->body }}</p>
        </x-ui.card>
    @endif

    <x-ui.card :title="__('Access')">
        <div class="flex flex-wrap gap-2">
            @foreach ($resource->tags as $tag)
                <x-ui.badge>{{ $tag->name }}</x-ui.badge>
            @endforeach
        </div>
        <div class="mt-4">
            <x-ui.button :href="route('resources.download', $resource)">{{ __('Open or download') }}</x-ui.button>
        </div>
        @if ($resource->accessGrants->isNotEmpty())
            <ul class="mt-4 space-y-1 text-sm">
                @foreach ($resource->accessGrants as $grant)
                    <li>
                        @if ($grant->grant_type === 'role')
                            {{ __('Role:') }} {{ $grant->role }}
                        @elseif ($grant->grant_type === 'hub')
                            {{ __('Hub:') }} {{ $grant->hub?->name }}
                        @else
                            {{ __('Church:') }} {{ $grant->church?->name }}
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </x-ui.card>

    @if ($canManage)
        <x-ui.card :title="__('Edit resource')">
            <form method="POST" action="{{ route('resources.update', $resource) }}" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-2">
                @csrf
                @method('PUT')
                <x-ui.input :label="__('Title')" name="title" :value="$resource->title" required />
                <x-ui.select :label="__('Category')" name="library_category_id" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($resource->library_category_id === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Type')" name="type" required>
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected($resource->type === $value)>{{ $label }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Access')" name="access_mode" required>
                    @foreach (config('resources.access_modes') as $value => $label)
                        <option value="{{ $value }}" @selected($resource->access_mode === $value)>{{ $label }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input :label="__('Tags')" name="tags" :value="$resource->tags->pluck('name')->join(', ')" />
                <x-ui.input :label="__('External URL')" name="external_url" type="url" :value="$resource->external_url" />
                <x-ui.input :label="__('Replace file')" name="file" type="file" />
                <div class="md:col-span-2">
                    <x-ui.textarea :label="__('Summary')" name="summary">{{ $resource->summary }}</x-ui.textarea>
                </div>
                <input type="hidden" name="is_published" value="{{ $resource->is_published ? '1' : '0' }}">
                <div class="md:col-span-2">
                    <x-ui.button type="submit">{{ __('Update resource') }}</x-ui.button>
                </div>
            </form>
        </x-ui.card>

        <x-ui.card :title="__('Download and access permissions')">
            <form method="POST" action="{{ route('resources.grants.store', $resource) }}" class="grid gap-4 md:grid-cols-2">
                @csrf
                <x-ui.select :label="__('Grant type')" name="grant_type" required>
                    <option value="role">{{ __('Role') }}</option>
                    <option value="hub">{{ __('Hub') }}</option>
                    <option value="church">{{ __('Church') }}</option>
                </x-ui.select>
                <x-ui.select :label="__('Role')" name="role">
                    <option value="">{{ __('Select a role') }}</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}">{{ $role->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Hub')" name="hub_id">
                    <option value="">{{ __('Select a hub') }}</option>
                    @foreach ($hubs as $hub)
                        <option value="{{ $hub->id }}">{{ $hub->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Church')" name="church_id">
                    <option value="">{{ __('Select a church') }}</option>
                    @foreach ($churches as $church)
                        <option value="{{ $church->id }}">{{ $church->name }}</option>
                    @endforeach
                </x-ui.select>
                <div class="md:col-span-2">
                    <x-ui.button type="submit">{{ __('Add grant') }}</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    @endif
</x-geography.shell>
