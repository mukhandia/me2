<?php

namespace App\Partnerships\Http;

use App\Comic\Access\ComicPermission;
use App\Http\Controllers\Controller;
use App\Notifications\Comic\ComicNotifier;
use App\Notifications\Comic\PermissionRecipients;
use App\Partnerships\PartnershipApplication;
use App\Partnerships\PartnerType;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PartnershipApplicationController extends Controller
{
    public function create(): View
    {
        return view('partnerships.apply', [
            'types' => PartnerType::ordered(),
        ]);
    }

    public function store(StorePartnershipApplicationRequest $request): RedirectResponse
    {
        $application = PartnershipApplication::query()->create([
            ...$request->safe()->only([
                'organization_name',
                'contact_name',
                'email',
                'phone',
                'partner_type',
                'website',
                'country',
                'region',
                'proposal',
            ]),
            'status' => 'pending',
        ]);

        app(ComicNotifier::class)->announce(
            app(PermissionRecipients::class)->for(ComicPermission::PARTNERSHIPS_MANAGE),
            __('New partnership application'),
            __(':organization submitted a partnership application.', ['organization' => $application->organization_name]),
            route('comic.partnerships.index'),
        );

        return redirect()
            ->route('comic.partner')
            ->with('status', __('Partnership application received. A CoMiC administrator will review it.'));
    }
}
