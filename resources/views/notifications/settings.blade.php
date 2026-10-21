<x-layouts.site :title="__('Notification settings').' | CoMiC'" :description="__('Choose how CoMiC reaches you.')">
    <x-site.section>
        <h1 class="text-3xl font-semibold">{{ __('Notification settings') }}</h1>
        <p class="mt-2 max-w-2xl text-sm text-muted-foreground">{{ __('Choose email and in-platform messages for each kind of notice. SMS and WhatsApp stay off until a paid gateway is switched on.') }}</p>

        @if (session('status'))
            <p class="mt-4 rounded-xl bg-secondary/12 px-4 py-3 text-sm">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('comic.notifications.settings.update') }}" class="mt-8 overflow-x-auto">
            @csrf
            @method('PUT')
            <table class="w-full min-w-[40rem] text-left text-sm">
                <thead>
                    <tr class="border-b border-border text-muted-foreground">
                        <th class="py-3 pr-4 font-medium">{{ __('Notice') }}</th>
                        <th class="py-3 pr-4 font-medium">{{ __('Email') }}</th>
                        <th class="py-3 pr-4 font-medium">{{ __('In-platform') }}</th>
                        <th class="py-3 pr-4 font-medium">{{ __('SMS') }}</th>
                        <th class="py-3 font-medium">{{ __('WhatsApp') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($types as $type)
                        @php $preference = $preferences[$type->value]; @endphp
                        <tr class="border-b border-border/70">
                            <th class="py-3 pr-4 font-medium">{{ $type->label() }}</th>
                            <td class="py-3 pr-4">
                                <input type="hidden" name="types[{{ $type->value }}][mail]" value="0">
                                <input type="checkbox" name="types[{{ $type->value }}][mail]" value="1" @checked($preference->mail_enabled)>
                            </td>
                            <td class="py-3 pr-4">
                                <input type="hidden" name="types[{{ $type->value }}][database]" value="0">
                                <input type="checkbox" name="types[{{ $type->value }}][database]" value="1" @checked($preference->database_enabled)>
                            </td>
                            <td class="py-3 pr-4">
                                @if ($smsEnabled)
                                    <input type="hidden" name="types[{{ $type->value }}][sms]" value="0">
                                    <input type="checkbox" name="types[{{ $type->value }}][sms]" value="1" @checked($preference->sms_enabled)>
                                @else
                                    <span class="text-muted-foreground">{{ __('Not active') }}</span>
                                @endif
                            </td>
                            <td class="py-3">
                                @if ($whatsappEnabled)
                                    <input type="hidden" name="types[{{ $type->value }}][whatsapp]" value="0">
                                    <input type="checkbox" name="types[{{ $type->value }}][whatsapp]" value="1" @checked($preference->whatsapp_enabled)>
                                @else
                                    <span class="text-muted-foreground">{{ __('Not active') }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="mt-4 text-sm text-muted-foreground">{{ __('SMS and WhatsApp are optional channels. Extra charges apply, and they are not active.') }}</p>
            <button class="mt-6 min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground" type="submit">{{ __('Save settings') }}</button>
        </form>
    </x-site.section>
</x-layouts.site>
