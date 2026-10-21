<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class InboxController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authenticatedUser();

        return view('notifications.inbox', [
            'notifications' => $user->notifications()->latest()->paginate(20),
        ]);
    }

    public function read(Request $request, string $id): RedirectResponse
    {
        $notification = $this->findOwn($request, $id);
        $notification->markAsRead();

        return back()->with('status', __('Notification marked as read.'));
    }

    public function readAll(Request $request): RedirectResponse
    {
        $this->authenticatedUser()->unreadNotifications->markAsRead();

        return back()->with('status', __('Notifications marked as read.'));
    }

    private function findOwn(Request $request, string $id): DatabaseNotification
    {
        $notification = $this->authenticatedUser()->notifications()->whereKey($id)->first();

        abort_unless($notification instanceof DatabaseNotification, 404);

        return $notification;
    }
}
