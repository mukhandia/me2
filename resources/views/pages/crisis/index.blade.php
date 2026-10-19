<x-communication.layout title="Crisis communication" :user="$user" :groups="$groups" description="Restricted crisis preparedness, response, and review.">
    <x-ui.page-header title="Crisis communication" description="Preparedness, the communication plan, contacts, approval hierarchy, templates, and response guidance. Only authorized people can see this.">
        <div class="mt-4 flex flex-wrap gap-2">
            <x-ui.button href="{{ route('crisis.incidents.index', $scope['churchId'] ? ['church_id' => $scope['churchId']] : ['scope' => 'platform']) }}" variant="outline">Incident log</x-ui.button>
            @if ($canManage)
                <x-ui.button href="{{ route('crisis.incidents.create', $scope['churchId'] ? ['church_id' => $scope['churchId']] : ['scope' => 'platform']) }}">Log an incident</x-ui.button>
            @endif
        </div>
    </x-ui.page-header>

    @if ($scope['churches']->count() > 1 || $scope['showPlatform'])
        <form method="GET" action="{{ route('crisis.index') }}" class="flex flex-wrap items-end gap-3">
            <x-ui.select name="church_id" label="Workspace">
                @if ($scope['showPlatform'])
                    <option value="platform" @selected($scope['platform'])>Platform</option>
                @endif
                @foreach ($scope['churches'] as $church)
                    <option value="{{ $church->id }}" @selected(! $scope['platform'] && (int) $scope['churchId'] === (int) $church->id)>{{ $church->name }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.button type="submit" variant="outline">Open</x-ui.button>
        </form>
    @endif

    <x-ui.card title="Crisis communication plan">
        @if ($canManage)
            <form method="POST" action="{{ $plan ? route('crisis.plan.update', $plan) : route('crisis.plan.store') }}" class="grid gap-4">
                @csrf
                @if ($plan)
                    @method('PUT')
                @endif
                <input type="hidden" name="church_id" value="{{ $scope['churchId'] }}">
                <x-ui.input name="title" label="Plan title" :value="old('title', $plan->title ?? 'Crisis communication plan')" required />
                <x-ui.select name="status" label="Status">
                    @foreach (App\Crisis\PlanStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(old('status', $plan->status->value ?? 'draft') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.textarea name="purpose" label="Purpose" rows="2">{{ old('purpose', $plan->purpose ?? '') }}</x-ui.textarea>
                <x-ui.input name="spokesperson" label="Spokesperson" :value="old('spokesperson', $plan->spokesperson ?? '')" />
                <x-ui.textarea name="holding_statement" label="Holding statement" rows="3">{{ old('holding_statement', $plan->holding_statement ?? '') }}</x-ui.textarea>
                <x-ui.textarea name="internal_alert_process" label="Internal alert process" rows="3">{{ old('internal_alert_process', $plan->internal_alert_process ?? '') }}</x-ui.textarea>
                <x-ui.textarea name="audience_notes" label="Audiences" rows="2">{{ old('audience_notes', $plan->audience_notes ?? '') }}</x-ui.textarea>
                <x-ui.button type="submit">{{ $plan ? 'Save plan' : 'Create plan' }}</x-ui.button>
            </form>
        @elseif ($plan)
            <dl class="space-y-3 text-sm">
                <div><dt class="font-medium">Purpose</dt><dd>{{ $plan->purpose }}</dd></div>
                <div><dt class="font-medium">Spokesperson</dt><dd>{{ $plan->spokesperson }}</dd></div>
                <div><dt class="font-medium">Holding statement</dt><dd class="whitespace-pre-line">{{ $plan->holding_statement }}</dd></div>
                <div><dt class="font-medium">Internal alert process</dt><dd class="whitespace-pre-line">{{ $plan->internal_alert_process }}</dd></div>
            </dl>
        @else
            <x-ui.alert>No crisis plan has been prepared for this workspace.</x-ui.alert>
        @endif
    </x-ui.card>

    <x-ui.card title="Preparedness checklist">
        @if ($plan === null)
            <p class="text-sm text-muted-foreground">Create a plan to start the checklist.</p>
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
                                    Done
                                </label>
                            @else
                                <x-ui.badge>{{ $item->is_complete ? 'Done' : 'Open' }}</x-ui.badge>
                            @endif
                        </form>
                    </li>
                @endforeach
            </ul>
            @if ($canManage)
                <form method="POST" action="{{ route('crisis.checklist.store', $plan) }}" class="mt-4 grid gap-3">
                    @csrf
                    <x-ui.input name="label" label="Add a checklist item" required />
                    <x-ui.input name="details" label="Details" />
                    <x-ui.button type="submit" variant="outline">Add item</x-ui.button>
                </form>
            @endif
        @endif
    </x-ui.card>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card title="Emergency contacts">
            <ul class="space-y-3 text-sm">
                @forelse ($contacts as $contact)
                    <li class="rounded-xl border border-border p-3">
                        <p class="font-medium">{{ $contact->name }} · {{ $contact->role }}</p>
                        <p class="text-muted-foreground">{{ $contact->phone }} @if($contact->email) · {{ $contact->email }} @endif</p>
                        @if ($canManage)
                            <form method="POST" action="{{ route('crisis.contacts.destroy', $contact) }}" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" size="sm" variant="outline">Remove</x-ui.button>
                            </form>
                        @endif
                    </li>
                @empty
                    <li class="text-muted-foreground">No emergency contacts yet.</li>
                @endforelse
            </ul>
            @if ($canManage)
                <form method="POST" action="{{ route('crisis.contacts.store') }}" class="mt-4 grid gap-3">
                    @csrf
                    <input type="hidden" name="church_id" value="{{ $scope['churchId'] }}">
                    <input type="hidden" name="crisis_plan_id" value="{{ $plan?->id }}">
                    <x-ui.input name="name" label="Name" required />
                    <x-ui.input name="role" label="Role" required />
                    <x-ui.input name="phone" label="Phone" required />
                    <x-ui.input type="email" name="email" label="Email" />
                    <x-ui.input type="number" name="priority" label="Priority" value="1" min="1" />
                    <x-ui.button type="submit" variant="outline">Save contact</x-ui.button>
                </form>
            @endif
        </x-ui.card>

        <x-ui.card title="Approval hierarchy">
            <ol class="space-y-3 text-sm">
                @forelse ($steps as $step)
                    <li class="rounded-xl border border-border p-3">
                        <p class="font-medium">{{ $step->level }}. {{ $step->title }}</p>
                        <p class="text-muted-foreground">{{ $step->responsibility }}</p>
                        @if ($canManage)
                            <form method="POST" action="{{ route('crisis.hierarchy.destroy', $step) }}" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" size="sm" variant="outline">Remove</x-ui.button>
                            </form>
                        @endif
                    </li>
                @empty
                    <li class="text-muted-foreground">No approval steps yet.</li>
                @endforelse
            </ol>
            @if ($canManage)
                <form method="POST" action="{{ route('crisis.hierarchy.store') }}" class="mt-4 grid gap-3">
                    @csrf
                    <input type="hidden" name="church_id" value="{{ $scope['churchId'] }}">
                    <input type="hidden" name="crisis_plan_id" value="{{ $plan?->id }}">
                    <x-ui.input type="number" name="level" label="Level" min="1" required />
                    <x-ui.input name="title" label="Role title" required />
                    <x-ui.textarea name="responsibility" label="Responsibility" rows="2" required></x-ui.textarea>
                    <x-ui.button type="submit" variant="outline">Add step</x-ui.button>
                </form>
            @endif
        </x-ui.card>
    </div>

    <x-ui.card title="Response templates">
        <ul class="space-y-3 text-sm">
            @forelse ($templates as $template)
                <li class="rounded-xl border border-border p-3">
                    <p class="font-medium">{{ $template->title }}</p>
                    <p class="text-muted-foreground">{{ $template->channel }} · {{ $template->scenario }}</p>
                    <p class="mt-2 whitespace-pre-line">{{ $template->body }}</p>
                </li>
            @empty
                <li class="text-muted-foreground">No response templates yet.</li>
            @endforelse
        </ul>
        @if ($canManage)
            <form method="POST" action="{{ route('crisis.templates.store') }}" class="mt-4 grid gap-3">
                @csrf
                <input type="hidden" name="church_id" value="{{ $scope['churchId'] }}">
                <x-ui.input name="title" label="Template title" required />
                <x-ui.input name="channel" label="Channel" required />
                <x-ui.input name="scenario" label="Scenario" required />
                <x-ui.textarea name="body" label="Template" rows="4" required></x-ui.textarea>
                <x-ui.button type="submit" variant="outline">Save template</x-ui.button>
            </form>
        @endif
    </x-ui.card>

    <x-ui.card title="Media and social guidance">
        <ul class="space-y-3 text-sm">
            @forelse ($guidelines as $guideline)
                <li class="rounded-xl border border-border p-3">
                    <p class="font-medium">{{ $guideline->title }}</p>
                    <p class="text-muted-foreground">{{ $guideline->kind->label() }}</p>
                    <p class="mt-2 whitespace-pre-line">{{ $guideline->body }}</p>
                </li>
            @empty
                <li class="text-muted-foreground">No guidance has been written yet.</li>
            @endforelse
        </ul>
        @if ($canManage)
            <form method="POST" action="{{ route('crisis.guidelines.store') }}" class="mt-4 grid gap-3">
                @csrf
                <input type="hidden" name="church_id" value="{{ $scope['churchId'] }}">
                <x-ui.select name="kind" label="Kind">
                    @foreach (App\Crisis\GuidelineKind::cases() as $kind)
                        <option value="{{ $kind->value }}">{{ $kind->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input name="title" label="Title" required />
                <x-ui.textarea name="body" label="Guidance" rows="4" required></x-ui.textarea>
                <x-ui.button type="submit" variant="outline">Save guidance</x-ui.button>
            </form>
        @endif
    </x-ui.card>
</x-communication.layout>
