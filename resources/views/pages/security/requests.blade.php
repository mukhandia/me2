<x-layouts.site title="{{ __('security.admin_requests') }} | ME2 Foundation" description="Process data subject requests." robots="noindex">
    <x-site.section>
        <h1 class="font-display text-3xl">{{ __('security.admin_requests') }}</h1>
        <p class="mt-3 max-w-2xl text-sm text-muted-foreground">{{ __('security.admin_requests_intro') }}</p>
        @if (session('status'))
            <p class="mt-4 text-sm text-secondary">{{ session('status') }}</p>
        @endif
        <div class="mt-6 overflow-x-auto">
            <table class="w-full min-w-[40rem] text-left text-sm">
                <thead>
                    <tr class="border-b border-border">
                        <th class="py-3 pr-4">{{ __('security.request_type') }}</th>
                        <th class="py-3 pr-4">Person</th>
                        <th class="py-3 pr-4">{{ __('security.request_status') }}</th>
                        <th class="py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requests as $request)
                        <tr class="border-b border-border align-top">
                            <td class="py-3 pr-4">{{ $request->type }}</td>
                            <td class="py-3 pr-4">{{ $request->user?->email }}</td>
                            <td class="py-3 pr-4">{{ $request->status }}</td>
                            <td class="py-3">
                                @if ($request->isPending())
                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                        @if ($request->isExport())
                                            <form method="POST" action="{{ route('admin.data-requests.export', $request) }}">
                                                @csrf
                                                <button class="min-h-11 rounded-full bg-primary px-4 text-xs text-primary-foreground" type="submit">{{ __('security.complete_export') }}</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.data-requests.delete', $request) }}">
                                                @csrf
                                                <button class="min-h-11 rounded-full bg-primary px-4 text-xs text-primary-foreground" type="submit">{{ __('security.complete_deletion') }}</button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.data-requests.reject', $request) }}" class="flex flex-col gap-2 sm:flex-row">
                                            @csrf
                                            <input name="admin_note" required maxlength="2000" placeholder="{{ __('security.admin_note') }}" class="min-h-11 rounded-full border border-border px-3">
                                            <button class="min-h-11 rounded-full border border-border px-4 text-xs" type="submit">{{ __('security.reject') }}</button>
                                        </form>
                                    </div>
                                @elseif ($request->admin_note)
                                    <span class="text-muted-foreground">{{ $request->admin_note }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $requests->links() }}</div>
    </x-site.section>
</x-layouts.site>
