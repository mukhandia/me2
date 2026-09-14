<x-layouts.dashboard
    title="Contribute — ME2 Foundation"
    description="Make a sponsorship contribution."
    role="Sponsor"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="Sponsorship contribution" description="Support your sponsored child or a programme fund via secure checkout." />

    <x-dashboard.card title="New contribution">
        @if ($errors->any())
            <x-ui.alert variant="danger" class="mb-4">{{ $errors->first() }}</x-ui.alert>
        @endif
        <form method="POST" action="{{ route('portal.sponsor.contribute.store') }}" class="max-w-lg space-y-5">
            @csrf
            <div>
                <label class="text-sm text-muted-foreground">Amount (KES)</label>
                <input name="amount" type="number" min="1" value="5500" required class="mt-1 min-h-11 w-full rounded-xl border border-border px-4 text-sm">
            </div>
            <div>
                <label class="text-sm text-muted-foreground">Fund</label>
                <input name="fund" value="Monthly sponsorship" required class="mt-1 min-h-11 w-full rounded-xl border border-border px-4 text-sm">
            </div>
            <input type="hidden" name="frequency" value="one-time">
            <div>
                <label class="text-sm text-muted-foreground">Sponsorship</label>
                <select name="sponsorship_id" class="mt-1 min-h-11 w-full rounded-xl border border-border px-4 text-sm">
                    <option value="">General / unlinked</option>
                    @foreach ($sponsorships as $item)
                        <option value="{{ $item->id }}">{{ $item->child?->full_name }}</option>
                    @endforeach
                </select>
            </div>
            @if (($paymentDriver ?? config('payments.driver')) === 'mpesa')
                <div>
                    <label class="text-sm text-muted-foreground">M-Pesa phone</label>
                    <input name="phone" required placeholder="07XXXXXXXX" class="mt-1 min-h-11 w-full rounded-xl border border-border px-4 text-sm">
                </div>
            @endif
            <button class="min-h-11 rounded-full bg-primary px-6 text-sm text-primary-foreground">Continue to payment</button>
        </form>
    </x-dashboard.card>
</x-layouts.dashboard>
