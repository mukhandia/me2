<x-layouts.dashboard
    :title="(__('Programme stages')).__(' | ME2 Foundation')"
    description="{{ __('Rename the six CoMiC implementation stages.') }}"
    :role="__('Administrator')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="{{ __('Programme stages') }}" description="{{ __('Stage names appear on the journey tracker. The infrastructure threshold is the percent of areas that must be Existing or Partially Developed.') }}" />
    <ul class="space-y-4">
        @foreach ($stages as $stage)
            <li>
                <x-ui.card :title="$stage->phase_number.'. '.$stage->name">
                    <form method="POST" action="{{ route('portal.admin.comic.journey.stages.update', $stage) }}" class="grid gap-3">
                        @csrf
                        @method('PUT')
                        <x-ui.input name="name" label="{{ __('Name') }}" :value="$stage->name" />
                        <x-ui.textarea name="description" label="{{ __('Description') }}" :value="$stage->description" />
                        <x-ui.input name="threshold" type="number" label="{{ __('Completion threshold') }}" :value="$stage->threshold" />
                        <x-ui.button type="submit" size="sm">{{ __('Save stage') }}</x-ui.button>
                    </form>
                </x-ui.card>
            </li>
        @endforeach
    </ul>
</x-layouts.dashboard>
