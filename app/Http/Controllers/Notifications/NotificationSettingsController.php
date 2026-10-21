<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use App\Models\NotificationPreference;
use App\Notifications\Comic\ComicNoticeType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationSettingsController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $this->authenticatedUser();
        $preferences = [];

        foreach (ComicNoticeType::ordered() as $type) {
            $preferences[$type->value] = NotificationPreference::resolveFor($user, $type);
        }

        return view('notifications.settings', [
            'types' => ComicNoticeType::ordered(),
            'preferences' => $preferences,
            'smsEnabled' => (bool) config('comic-notifications.sms.enabled'),
            'whatsappEnabled' => (bool) config('comic-notifications.whatsapp.enabled'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $smsEnabled = (bool) config('comic-notifications.sms.enabled');
        $whatsappEnabled = (bool) config('comic-notifications.whatsapp.enabled');

        foreach (ComicNoticeType::ordered() as $type) {
            $row = $request->input('types.'.$type->value, []);
            $row = is_array($row) ? $row : [];

            NotificationPreference::query()->updateOrCreate(
                ['user_id' => $user->id, 'type' => $type->value],
                [
                    'mail_enabled' => (bool) ($row['mail'] ?? false),
                    'database_enabled' => (bool) ($row['database'] ?? false),
                    'sms_enabled' => $smsEnabled && (bool) ($row['sms'] ?? false),
                    'whatsapp_enabled' => $whatsappEnabled && (bool) ($row['whatsapp'] ?? false),
                ],
            );
        }

        return redirect()
            ->route('comic.notifications.settings')
            ->with('status', __('Notification settings saved.'));
    }
}
