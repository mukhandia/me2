<x-layouts.dashboard
    :title="__('CoMiC assessment report | ME2 Foundation')"
    :description="__('Communication Status Assessment report for an authorized church.')"
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    @php
        $pdfUrl = null;
        $printUrl = null;
        $planUrl = null;
        $journeyUrl = null;
        if (request()->routeIs('portal.admin.comic.assessments.*')) {
            $pdfUrl = route('portal.admin.comic.assessments.pdf', $assessment);
            $printUrl = route('portal.admin.comic.assessments.print', $assessment);
            $planUrl = route('portal.admin.comic.interventions.index', ['church_id' => $assessment->church_id]);
            $journeyUrl = route('portal.admin.comic.journey.show', $assessment->church_id);
        } elseif (request()->routeIs('portal.church.assessments.*')) {
            $pdfUrl = route('portal.church.assessments.pdf', $assessment);
            $printUrl = route('portal.church.assessments.print', $assessment);
            $planUrl = route('portal.church.interventions.index');
            $journeyUrl = route('portal.church.journey');
        } else {
            $share = $assessment->shares->firstWhere('user_id', $user->id);
            if ($share) {
                $pdfUrl = route('portal.comic.share.pdf', $share->token);
                $printUrl = route('portal.comic.share.print', $share->token);
            }
        }
    @endphp

    <x-ui.page-header
        :title="__('Communication Status Assessment')"
        :description="__(':name · completed :date', ['name' => $church->name ?? __('Church'), 'date' => optional($assessment->completed_at)->format('d M Y')])"
    >
        @if ($pdfUrl && $printUrl)
            <div class="flex flex-wrap gap-2 pt-3">
                <x-ui.button :href="$pdfUrl" variant="primary">{{ __('Download PDF') }}</x-ui.button>
                <x-ui.button :href="$printUrl" variant="outline">{{ __('Print') }}</x-ui.button>
                @if ($planUrl && $journeyUrl)
                    <x-ui.button :href="$planUrl" variant="outline">{{ __('Intervention plan') }}</x-ui.button>
                    <x-ui.button :href="$journeyUrl" variant="outline">{{ __('Journey') }}</x-ui.button>
                @endif
            </div>
        @endif
    </x-ui.page-header>

    <x-comic.report-body :report="$report" :church-name="$church->name ?? __('Church')" />
    <x-comic.maturity-index :maturity="$maturity ?? null" />

    @if ($canShare)
        <x-ui.card :title="__('Share with authorized leaders')">
            <p class="text-sm text-muted-foreground">
                {{ __('Grant an existing portal account. The link does not open for anyone else, including someone who only has the address.') }}
            </p>
            <form method="POST" action="{{ route($shareStoreRoute, $assessment) }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                @csrf
                <x-ui.input name="email" type="email" :label="__('Leader\'s email')" :value="old('email')" required />
                <x-ui.input name="expires_at" type="datetime-local" :label="__('Link expires (optional)')" :value="old('expires_at')" />
                <div>
                    <x-ui.button type="submit">{{ __('Grant access') }}</x-ui.button>
                </div>
            </form>

            <ul class="mt-6 space-y-3 text-sm">
                @forelse ($assessment->shares as $share)
                    <li class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-border px-4 py-3">
                        <span>
                            {{ $share->user->name }} · {{ $share->user->email }}
                            @if ($share->expires_at)
                                {{ __('· expires') }} {{ $share->expires_at->format('d M Y H:i') }}
                            @endif
                        </span>
                        <span class="flex flex-wrap items-center gap-3">
                            <span class="break-all text-xs text-muted-foreground">{{ route('portal.comic.share.show', $share->token) }}</span>
                            <form method="POST" action="{{ route($shareDestroyRoute, [$assessment, $share]) }}">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" variant="outline" size="sm">{{ __('Revoke') }}</x-ui.button>
                            </form>
                        </span>
                    </li>
                @empty
                    <li class="text-muted-foreground">{{ __('No one else has access yet.') }}</li>
                @endforelse
            </ul>
        </x-ui.card>
    @endif
</x-layouts.dashboard>
