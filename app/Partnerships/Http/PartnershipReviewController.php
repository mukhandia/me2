<?php

namespace App\Partnerships\Http;

use App\Comic\Access\ComicNavigation;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\Comic\ComicNotifier;
use App\Partnerships\PartnershipApplication;
use App\Partnerships\PartnershipStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PartnershipReviewController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();

        return view('partnerships.index', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'partnerships'),
            'applications' => PartnershipApplication::query()->latest()->get(),
            'statuses' => PartnershipStatus::ordered(),
        ]);
    }

    public function update(UpdatePartnershipStatusRequest $request, PartnershipApplication $application): RedirectResponse
    {
        $application->update([
            'status' => $request->string('status')->toString(),
            'reviewed_by' => $request->user()?->id,
            'reviewed_at' => now(),
        ]);

        $contact = User::query()->where('email', $application->email)->first();

        if ($contact instanceof User) {
            app(ComicNotifier::class)->announce(
                $contact,
                __('Partnership application update'),
                __('The partnership application for :organization is now :status.', [
                    'organization' => $application->organization_name,
                    'status' => $application->status->label(),
                ]),
                route('comic.partner'),
            );
        }

        return back()->with('status', __('Partnership status updated.'));
    }
}
