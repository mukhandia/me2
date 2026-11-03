<x-layouts.dashboard
    title="{{ __('Infrastructure guidance') }} | ME2 Foundation"
    description="{{ __('Edit the actionable recommendation for each infrastructure area.') }}"
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        title="{{ __('Infrastructure guidance') }}"
        description="{{ __('Each area explains the communication need, a minimum checklist, use cases, equipment and skills, and an ordered pathway.') }}"
    >
        <x-ui.button :href="route('portal.admin.comic.programme.index')" variant="outline">{{ __('Programme settings') }}</x-ui.button>
    </x-ui.page-header>

    <x-ui.card title="{{ __('CoMiC is not an equipment supplier') }}">
        <p class="text-sm text-muted-foreground">{{ __('CoMiC does not sell or supply equipment. Churches use this catalogue to decide. A trusted partner appears only after an administrator approves that link, and only while the partnership or expert profile itself stays approved.') }}</p>
    </x-ui.card>

    @foreach ($areas as $area)
        @php $guidance = $area->guidance; @endphp
        <x-ui.card :title="__($area->name)">
            @if (! $guidance)
                <p class="text-sm text-muted-foreground">{{ __('This area has no guidance yet.') }}</p>
            @else
                <form method="POST" action="{{ route('portal.admin.comic.programme.guidance.update', $guidance) }}" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="is_active" value="0">
                    <x-ui.textarea name="purpose" :label="__('Communication need')" rows="3" :value="old('purpose', $guidance->purpose)" />
                    <x-ui.textarea name="checklist" :label="__('Minimum specification')" rows="4" :value="implode(PHP_EOL, $guidance->checklist ?? [])" />
                    <x-ui.textarea name="use_cases" :label="__('Possible use cases')" rows="3" :value="implode(PHP_EOL, $guidance->use_cases ?? [])" />
                    <x-ui.textarea name="equipment" :label="__('Supporting equipment')" rows="3" :value="implode(PHP_EOL, $guidance->equipment ?? [])" />
                    <x-ui.textarea name="skills" :label="__('Skills required')" rows="3" :value="implode(PHP_EOL, $guidance->skills ?? [])" />
                    <x-ui.textarea name="pathway" :label="__('Implementation pathway')" rows="4" :value="implode(PHP_EOL, $guidance->pathway ?? [])" />
                    <x-ui.input name="match_slugs" :label="__('Category and technology slugs')" :value="implode(', ', $guidance->match_slugs ?? [])" />
                    <p class="text-xs text-muted-foreground">{{ __('One item per line. Slugs are comma-separated. The assessment report and technology readiness use them.') }}</p>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($guidance->is_active)> {{ __('Active') }}</label>
                    <x-ui.button type="submit" size="sm">{{ __('Save guidance') }}</x-ui.button>
                </form>

                <div class="mt-6 border-t border-border pt-4">
                    <h3 class="text-sm font-medium">{{ __('Trusted service partners') }}</h3>
                    <ul class="mt-3 space-y-2 text-sm">
                        @forelse ($guidance->partners as $link)
                            <li class="flex flex-wrap items-center gap-3">
                                <span>
                                    {{ $link->partnership?->organization_name ?? $link->expert?->user?->name }}
                                    · {{ $link->is_approved ? __('Approved for churches') : __('Waiting for approval') }}
                                </span>
                                @unless ($link->is_approved)
                                    <form method="POST" action="{{ route('portal.admin.comic.programme.guidance.partners.approve', $link) }}">
                                        @csrf
                                        <x-ui.button type="submit" size="sm">{{ __('Approve for churches') }}</x-ui.button>
                                    </form>
                                @endunless
                                <form method="POST" action="{{ route('portal.admin.comic.programme.guidance.partners.destroy', $link) }}">
                                    @csrf
                                    @method('DELETE')
                                    <x-ui.button type="submit" size="sm" variant="outline">{{ __('Remove') }}</x-ui.button>
                                </form>
                            </li>
                        @empty
                            <li class="text-muted-foreground">{{ __('No trusted partner is approved for this area.') }}</li>
                        @endforelse
                    </ul>

                    <form method="POST" action="{{ route('portal.admin.comic.programme.guidance.partners.store', $guidance) }}" class="mt-4 grid gap-3 md:grid-cols-2">
                        @csrf
                        <label class="text-sm">
                            <span class="mb-1 block">{{ __('Approved partnership') }}</span>
                            <select name="partnership_application_id" class="w-full rounded-xl border border-input bg-card px-3 py-2 text-sm">
                                <option value="">{{ __('None') }}</option>
                                @foreach ($partnerships as $partnership)
                                    <option value="{{ $partnership->id }}">{{ $partnership->organization_name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="text-sm">
                            <span class="mb-1 block">{{ __('Approved expert') }}</span>
                            <select name="expert_profile_id" class="w-full rounded-xl border border-input bg-card px-3 py-2 text-sm">
                                <option value="">{{ __('None') }}</option>
                                @foreach ($experts as $expert)
                                    <option value="{{ $expert->id }}">{{ $expert->user?->name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <x-ui.button type="submit" size="sm" variant="outline">{{ __('Add partner link') }}</x-ui.button>
                    </form>
                </div>
            @endif
        </x-ui.card>
    @endforeach
</x-layouts.dashboard>
