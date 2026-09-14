<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SponsorNotificationController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();

        return view('pages.portal.sponsor-notifications', [
            'user' => $user,
            'notifications' => $user->notifications()->paginate(20),
            'groups' => SponsorDashboardController::navGroups('notifications'),
        ]);
    }

    public function markRead(string $id): RedirectResponse
    {
        $notification = $this->authenticatedUser()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        return back();
    }
}
