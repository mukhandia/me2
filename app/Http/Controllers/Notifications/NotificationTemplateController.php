<?php

namespace App\Http\Controllers\Notifications;

use App\Comic\Access\ComicPermission;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\NotificationTemplate;
use App\Models\User;
use App\Notifications\Comic\ComicNotifier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NotificationTemplateController extends Controller
{
    public function index(): View
    {
        return view('notifications.templates', [
            'templates' => NotificationTemplate::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, NotificationTemplate $template): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $template->update($data);

        return back()->with('status', __('Notification template saved.'));
    }

    public function announce(Request $request, ComicNotifier $notifier): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:5000'],
            'audience' => ['required', Rule::in(['comic', 'all'])],
        ]);

        $query = User::query()->orderBy('id');

        if ($data['audience'] === 'comic') {
            $query->where(function ($inner) {
                $inner->where('role', UserRole::Admin->value)
                    ->orWhereHas('comicRoleAssignments');
            });
        }

        $query->chunkById(100, function ($users) use ($notifier, $data) {
            $notifier->announce($users, $data['title'], $data['body']);
        });

        return back()->with('status', __('Announcement sent.'));
    }

    public static function canManage(?User $user): bool
    {
        return $user?->can(ComicPermission::PLATFORM_MANAGE) ?? false;
    }
}
