<x-layouts.dashboard
    title="Beneficiary portal | ME2 Foundation"
    description="Your education progress and sponsorship status."
    role="Beneficiary"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="Beneficiary home" :description="$child ? 'Updates for '.$child->full_name : 'Your profile is being prepared.'" />

    @if (session('status'))
        <x-ui.alert variant="info">{{ session('status') }}</x-ui.alert>
    @endif

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
        <a href="{{ route('portal.beneficiary.applications') }}" class="min-h-11 rounded-full border border-border px-5 text-sm leading-[2.75rem]">
            Sponsorship application
        </a>
        <a href="{{ route('portal.beneficiary.notifications') }}" class="min-h-11 rounded-full border border-border px-5 text-sm leading-[2.75rem]">
            @if (($unreadCount ?? 0) > 0)
                Notifications ({{ $unreadCount }})
            @else
                Notifications
            @endif
        </a>
    </div>

    @if (($notifications ?? collect())->isNotEmpty())
        <x-dashboard.card title="Recent notifications">
            <ul class="space-y-3 text-sm">
                @foreach ($notifications as $notification)
                    <li class="flex items-start justify-between gap-3 border-b border-border/60 pb-3 last:border-0 last:pb-0">
                        <div>
                            <p>{{ $notification->data['message'] ?? $notification->type }}</p>
                            <p class="mt-1 text-xs text-muted-foreground">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                        @if (is_null($notification->read_at))
                            <span class="text-xs font-medium text-primary">New</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </x-dashboard.card>
    @endif

    @if ($child)
        <div class="grid gap-6 xl:grid-cols-2">
            <x-dashboard.card title="Sponsorship status">
                <dl class="grid gap-3 text-sm">
                    <div><dt class="text-muted-foreground">Status</dt><dd class="font-medium capitalize">{{ $child->status }}</dd></div>
                    <div><dt class="text-muted-foreground">School</dt><dd class="font-medium">{{ $child->school ?: '-' }}</dd></div>
                    <div><dt class="text-muted-foreground">Grade</dt><dd class="font-medium">{{ $child->grade ?: '-' }}</dd></div>
                    <div><dt class="text-muted-foreground">Sponsor</dt><dd class="font-medium">{{ $sponsorship?->sponsor?->name ?: 'Awaiting match' }}</dd></div>
                </dl>
            </x-dashboard.card>

            <x-dashboard.card title="Update profile">
                <form method="POST" action="{{ route('portal.beneficiary.profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="text-sm text-muted-foreground">School</label>
                        <input name="school" value="{{ old('school', $child->school) }}" class="mt-1 min-h-11 w-full rounded-xl border border-border px-4 text-sm">
                    </div>
                    <div>
                        <label class="text-sm text-muted-foreground">Grade</label>
                        <input name="grade" value="{{ old('grade', $child->grade) }}" class="mt-1 min-h-11 w-full rounded-xl border border-border px-4 text-sm">
                    </div>
                    <div>
                        <label class="text-sm text-muted-foreground">Public story</label>
                        <textarea name="public_story" rows="3" class="mt-1 w-full rounded-xl border border-border px-4 py-3 text-sm">{{ old('public_story', $child->public_story) }}</textarea>
                    </div>
                    <button class="min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground">Save</button>
                </form>
            </x-dashboard.card>
        </div>

        <x-dashboard.card title="Supporting documents">
            <form method="POST" action="{{ route('portal.beneficiary.documents.store') }}" enctype="multipart/form-data" class="mb-6 flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:items-end">
                @csrf
                <div class="min-w-0 w-full sm:w-auto">
                    <label class="text-sm text-muted-foreground">Upload file</label>
                    <input type="file" name="document" required class="mt-1 block w-full max-w-full text-sm">
                </div>
                <div class="w-full sm:w-auto">
                    <label class="text-sm text-muted-foreground">Category</label>
                    <input name="category" value="supporting" class="mt-1 min-h-11 w-full rounded-xl border border-border px-4 text-sm sm:w-auto">
                </div>
                <button class="min-h-11 w-full rounded-full border border-border px-5 text-sm sm:w-auto">Upload</button>
            </form>
            <ul class="space-y-2 text-sm">
                @forelse ($child->documents as $document)
                    <li>
                        <a class="text-primary underline" href="{{ route('portal.documents.download', $document) }}">{{ $document->original_name }}</a>
                        <span class="text-muted-foreground"> · {{ $document->category }}</span>
                    </li>
                @empty
                    <li class="text-muted-foreground">No documents uploaded yet.</li>
                @endforelse
            </ul>
        </x-dashboard.card>

        <x-dashboard.card title="Education support & evaluations">
            <div class="space-y-4 text-sm">
                @forelse ($child->educationSupports as $support)
                    <div class="rounded-xl border border-border p-4">
                        <p class="font-medium">{{ $support->school_name }} · {{ $support->term_label ?: 'Ongoing' }}</p>
                        <p class="mt-1 text-muted-foreground">Fees: {{ $support->school_fees_status }} · Welfare: {{ $support->welfare_status ?: '-' }}</p>
                    </div>
                @empty
                    <p class="text-muted-foreground">No education support records yet.</p>
                @endforelse
                @foreach ($child->termlyEvaluations as $evaluation)
                    <p>{{ $evaluation->term_label }}: {{ $evaluation->summary }}</p>
                @endforeach
            </div>
        </x-dashboard.card>
    @else
        <x-dashboard.card title="Profile pending">
            <p class="text-sm text-muted-foreground">
                No linked case yet.
                <a href="{{ route('portal.beneficiary.applications') }}" class="text-primary underline">Submit a sponsorship application</a>
                so staff can begin intake review.
            </p>
        </x-dashboard.card>
    @endif
</x-layouts.dashboard>
