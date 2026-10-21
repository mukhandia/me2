<x-communication.layout :title="__('Crisis communication')" :user="$user" :groups="$groups" :description="__('Restricted crisis preparedness, response, and review.')">
    <x-ui.page-header :title="__('Crisis communication')" :description="__('Preparedness, the communication plan, contacts, approval hierarchy, templates, and response guidance. Only authorized people can see this.')">
        <div class="mt-4 flex flex-wrap gap-2">
            <x-ui.button href="{{ route('crisis.incidents.index', $scope['churchId'] ? ['church_id' => $scope['churchId']] : ['scope' => 'platform']) }}" variant="outline">{{ __('Incident log') }}</x-ui.button>
            @if ($canManage)
                <x-ui.button href="{{ route('crisis.incidents.create', $scope['churchId'] ? ['church_id' => $scope['churchId']] : ['scope' => 'platform']) }}">{{ __('Log an incident') }}</x-ui.button>
            @endif
        </div>
    </x-ui.page-header>

    @if ($scope['churches']->count() > 1 || $scope['showPlatform'])
        <form method="GET" action="{{ route('crisis.index') }}" class="flex flex-wrap items-end gap-3">
            <x-ui.select name="church_id" :label="__('Workspace')">
                @if ($scope['showPlatform'])
                    <option value="platform" @selected($scope['platform'])>{{ __('Platform') }}</option>
                @endif
                @foreach ($scope['churches'] as $church)
                    <option value="{{ $church->id }}" @selected(! $scope['platform'] && (int) $scope['churchId'] === (int) $church->id)>{{ $church->name }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.button type="submit" variant="outline">{{ __('Open') }}</x-ui.button>
        </form>
    @endif

    <x-ui.card :title="__('Crisis communication plan')">
        @if ($canManage)
            <form method="POST" action="{{ $plan ? route('crisis.plan.update', $plan) : route('crisis.plan.store') }}" class="grid gap-4">
                @csrf
                @if ($plan)
                    @method('PUT')
                @endif
                <input type="hidden" name="church_id" value="{{ $scope['churchId'] }}">
                <x-ui.input name="title" :label="__('Plan title')" :value="old('title', $plan->title ?? __('Crisis communication plan'))" required />
                <x-ui.select name="status" :label="__('Status')">
                    @foreach (App\Crisis\PlanStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(old('status', $plan->status->value ?? 'draft') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.textarea name="purpose" :label="__('Purpose')" rows="2">{{ old('purpose', $plan->purpose ?? '') }}</x-ui.textarea>
                <x-ui.input name="spokesperson" :label="__('Spokesperson')" :value="old('spokesperson', $plan->spokesperson ?? '')" />
                <x-ui.textarea name="holding_statement" :label="__('Holding statement')" rows="3">{{ old('holding_statement', $plan->holding_statement ?? '') }}</x-ui.textarea>
                <x-ui.textarea name="internal_alert_process" :label="__('Internal alert process')" rows="3">{{ old('internal_alert_process', $plan->internal_alert_process ?? '') }}</x-ui.textarea>
                <x-ui.textarea name="audience_notes" :label="__('Audiences')" rows="2">{{ old('audience_notes', $plan->audience_notes ?? '') }}</x-ui.textarea>
                <x-ui.button type="submit">{{ $plan ? __('Save plan') : __('Create plan') }}</x-ui.button>
            </form>
        @elseif ($plan)
            <dl class="space-y-3 text-sm">
                <div><dt class="font-medium">{{ __('Purpose') }}</dt><dd>{{ $plan->purpose }}</dd></div>
                <div><dt class="font-medium">{{ __('Spokesperson') }}</dt><dd>{{ $plan->spokesperson }}</dd></div>
                <div><dt class="font-medium">{{ __('Holding statement') }}</dt><dd class="whitespace-pre-line">{{ $plan->holding_statement }}</dd></div>
                <div><dt class="font-medium">{{ __('Internal alert process') }}</dt><dd class="whitespace-pre-line">{{ $plan->internal_alert_process }}</dd></div>
            </dl>
        @else
            <x-ui.alert>{{ __('No crisis plan has been prepared for this workspace.') }}</x-ui.alert>
        @endif
    </x-ui.card>

    <x-ui.card :title="__('Preparedness checklist')">
        @if ($plan === null)
            <p class="text-sm text-muted-foreground">{{ __('Create a plan to start the checklist.') }}</p>
        @else
            <ul class="space-y-3">
                @foreach ($plan->checklistItems as $item)
                    <li class="rounded-xl border border-border p-3">
                        <form method="POST" action="{{ route('crisis.checklist.update', $item) }}" class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            @csrf
                            @method('PUT')
                            <div>
                                <p class="font-medium">{{ $item->label }}</p>
                                <p class="text-sm text-muted-foreground">{{ $item->details }}</p>
                            </div>
                            @if ($canManage)
                                <input type="hidden" name="is_complete" value="0">
                                <label class="flex items-center gap-2 text-sm">
                                    <input type="checkbox" name="is_complete" value="1" @checked($item->is_complete) onchange="this.form.submit()">
                                    {{ __('Done') }}
                                </label>
                            @else
                                <x-ui.badge>{{ $item->is_complete ? __('Done') : __('Open') }}</x-ui.badge>
                            @endif
                        </form>
                    </li>
                @endforeach
            </ul>
            @if ($canManage)
                <form method="POST" action="{{ route('crisis.checklist.store', $plan) }}" class="mt-4 grid gap-3">
                    @csrf
                    <x-ui.input name="label" :label="__('Add a checklist item')" required />
                    <x-ui.input name="details" :label="__('Details')" />
                    <x-ui.button type="submit" variant="outline">{{ __('Add item') }}</x-ui.button>
                </form>
            @endif
        @endif
    </x-ui.card>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card :title="__('Emergency contacts')">
            <ul class="space-y-3 text-sm">
                @forelse ($contacts as $contact)
                    <li class="rounded-xl border border-border p-3">
                        <p class="font-medium">{{ $contact->name }} · {{ $contact->role }}</p>
                        <p class="text-muted-foreground">{{ $contact->phone }} @if($contact->email) · {{ $contact->email }} @endif</p>
                        @if ($canManage)
                            <form method="POST" action="{{ route('crisis.contacts.destroy', $contact) }}" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" size="sm" variant="outline">{{ __('Remove') }}</x-ui.button>
                            </form>
                        @endif
                    </li>
                @empty
                    <li class="text-muted-foreground">{{ __('No emergency contacts yet.') }}</li>
                @endforelse
            </ul>
            @if ($canManage)
                <form method="POST" action="{{ route('crisis.contacts.store') }}" class="mt-4 grid gap-3">
                    @csrf
                    <input type="hidden" name="church_id" value="{{ $scope['churchId'] }}">
                    <input type="hidden" name="crisis_plan_id" value="{{ $plan?->id }}">
                    <x-ui.input name="name" :label="__('Name')" required />
                    <x-ui.input name="role" :label="__('Role')" required />
                    <x-ui.input name="phone" :label="__('Phone')" required />
                    <x-ui.input type="email" name="email" :label="__('Email')" />
                    <x-ui.input type="number" name="priority" :label="__('Priority')" value="1" min="1" />
                    <x-ui.button type="submit" variant="outline">{{ __('Save contact') }}</x-ui.button>
                </form>
            @endif
        </x-ui.card>

        <x-ui.card :title="__('Approval hierarchy')">
            <ol class="space-y-3 text-sm">
                @forelse ($steps as $step)
                    <li class="rounded-xl border border-border p-3">
                        <p class="font-medium">{{ $step->level }}. {{ $step->title }}</p>
                        <p class="text-muted-foreground">{{ $step->responsibility }}</p>
                        @if ($canManage)
                            <form method="POST" action="{{ route('crisis.hierarchy.destroy', $step) }}" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" size="sm" variant="outline">{{ __('Remove') }}</x-ui.button>
                            </form>
                        @endif
                    </li>
                @empty
                    <li class="text-muted-foreground">{{ __('No approval steps yet.') }}</li>
                @endforelse
            </ol>
            @if ($canManage)
                <form method="POST" action="{{ route('crisis.hierarchy.store') }}" class="mt-4 grid gap-3">
                    @csrf
                    <input type="hidden" name="church_id" value="{{ $scope['churchId'] }}">
                    <input type="hidden" name="crisis_plan_id" value="{{ $plan?->id }}">
                    <x-ui.input type="number" name="level" :label="__('Level')" min="1" required />
                    <x-ui.input name="title" :label="__('Role title')" required />
                    <x-ui.textarea name="responsibility" :label="__('Responsibility')" rows="2" required></x-ui.textarea>
                    <x-ui.button type="submit" variant="outline">{{ __('Add step') }}</x-ui.button>
                </form>
            @endif
        </x-ui.card>
    </div>

    <x-ui.card :title="__('Response templates')">
        <ul class="space-y-3 text-sm">
            @forelse ($templates as $template)
                <li class="rounded-xl border border-border p-3">
                    <p class="font-medium">{{ $template->title }}</p>
                    <p class="text-muted-foreground">{{ $template->channel }} · {{ $template->scenario }}</p>
                    <p class="mt-2 whitespace-pre-line">{{ $template->body }}</p>
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No response templates yet.') }}</li>
            @endforelse
        </ul>
        @if ($canManage)
            <form method="POST" action="{{ route('crisis.templates.store') }}" class="mt-4 grid gap-3">
                @csrf
                <input type="hidden" name="church_id" value="{{ $scope['churchId'] }}">
                <x-ui.input name="title" :label="__('Template title')" required />
                <x-ui.input name="channel" :label="__('Channel')" required />
                <x-ui.input name="scenario" :label="__('Scenario')" required />
                <x-ui.textarea name="body" :label="__('Template')" rows="4" required></x-ui.textarea>
                <x-ui.button type="submit" variant="outline">{{ __('Save template') }}</x-ui.button>
            </form>
        @endif
    </x-ui.card>

    <x-ui.card :title="__('Media and social guidance')">
        <ul class="space-y-3 text-sm">
            @forelse ($guidelines as $guideline)
                <li class="rounded-xl border border-border p-3">
                    <p class="font-medium">{{ $guideline->title }}</p>
                    <p class="text-muted-foreground">{{ $guideline->kind->label() }}</p>
                    <p class="mt-2 whitespace-pre-line">{{ $guideline->body }}</p>
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No guidance has been written yet.') }}</li>
            @endforelse
        </ul>
        @if ($canManage)
            <form method="POST" action="{{ route('crisis.guidelines.store') }}" class="mt-4 grid gap-3">
                @csrf
                <input type="hidden" name="church_id" value="{{ $scope['churchId'] }}">
                <x-ui.select name="kind" :label="__('Kind')">
                    @foreach (App\Crisis\GuidelineKind::cases() as $kind)
                        <option value="{{ $kind->value }}">{{ $kind->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input name="title" :label="__('Title')" required />
                <x-ui.textarea name="body" :label="__('Guidance')" rows="4" required></x-ui.textarea>
                <x-ui.button type="submit" variant="outline">{{ __('Save guidance') }}</x-ui.button>
            </form>
        @endif
    </x-ui.card>
</x-communication.layout>
