<x-layouts.dashboard
    title="Messages | ME2 Foundation"
    description="Sponsor communication timeline."
    role="Sponsor"
    :user-name="$user->name"
    :groups="$groups"
>
    <div>
        <p class="eyebrow text-primary">Engagement</p>
        <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">Messages</h1>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <x-dashboard.card title="Timeline" class="xl:col-span-2">
            <div class="-mx-4 overflow-x-auto overscroll-x-contain px-4 sm:-mx-6 sm:px-6">
                <table class="w-full min-w-[36rem] border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-border text-left">
                            @foreach (['Date', 'Type', 'Summary', 'Status', ''] as $column)
                                <th scope="col" class="pb-3 pr-4 font-medium text-muted-foreground">{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($communications as $item)
                            <tr class="border-b border-border/60">
                                <td class="py-3.5 pr-4">{{ $item->occurred_at->format('d M Y') }}</td>
                                <td class="py-3.5 pr-4 capitalize">{{ $item->type }}</td>
                                <td class="py-3.5 pr-4">{{ $item->summary }}</td>
                                <td class="py-3.5 pr-4">
                                    <x-dashboard.pill :tone="$item->is_read ? 'good' : 'warn'">
                                        {{ $item->is_read ? ucfirst($item->status) : 'New' }}
                                    </x-dashboard.pill>
                                </td>
                                <td class="py-3.5 pr-4">
                                    @unless ($item->is_read)
                                        <form method="POST" action="{{ route('portal.sponsor.messages.read', $item) }}">
                                            @csrf
                                            <button type="submit" class="text-sm font-medium text-primary">Mark read</button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-3.5 text-muted-foreground">No messages yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $communications->links() }}</div>
        </x-dashboard.card>

        <x-dashboard.card title="Send a message">
            @if ($child)
                <form method="POST" action="{{ route('portal.sponsor.messages.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="type" class="eyebrow block text-muted-foreground">Type</label>
                        <select id="type" name="type" class="mt-2 min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm">
                            <option value="letter">Letter</option>
                            <option value="message">Message</option>
                        </select>
                    </div>
                    <div>
                        <label for="summary" class="eyebrow block text-muted-foreground">Message</label>
                        <textarea id="summary" name="summary" rows="5" required maxlength="500" class="mt-2 w-full rounded-2xl border border-border bg-background px-4 py-3 text-sm">{{ old('summary') }}</textarea>
                        @error('summary')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="min-h-11 w-full rounded-full bg-primary px-5 text-sm text-primary-foreground">Send</button>
                </form>
            @else
                <p class="text-sm text-muted-foreground">Messaging unlocks after you are matched to a child.</p>
            @endif
        </x-dashboard.card>
    </div>
</x-layouts.dashboard>
