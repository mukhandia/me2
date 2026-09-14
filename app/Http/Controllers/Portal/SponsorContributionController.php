<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreDonationCheckoutRequest;
use App\Models\Sponsorship;
use App\Services\Donations\DonationCheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SponsorContributionController extends Controller
{
    public function create(): View
    {
        $user = $this->authenticatedUser();
        $sponsorships = Sponsorship::query()
            ->with('child')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->get();

        return view('pages.portal.sponsor-contribute', [
            'user' => $user,
            'sponsorships' => $sponsorships,
            'groups' => SponsorDashboardController::navGroups('contribute'),
            'paymentDriver' => config('payments.driver'),
        ]);
    }

    public function store(StoreDonationCheckoutRequest $request, DonationCheckoutService $checkout): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $data = $request->validated();
        $data['fund'] = $data['fund'] ?: 'Monthly sponsorship';
        $data['name'] = $user->name;
        $data['email'] = $user->email;

        if (! empty($data['sponsorship_id'])) {
            abort_unless(
                Sponsorship::query()->whereKey($data['sponsorship_id'])->where('user_id', $user->id)->exists(),
                403,
            );
        }

        try {
            $result = $checkout->initiate($data, $user);
        } catch (\RuntimeException $exception) {
            return back()
                ->withInput()
                ->withErrors(['payment' => $exception->getMessage()]);
        }

        return redirect()->to($result['checkout']->redirectUrl)
            ->with('status', $result['checkout']->message ?? 'Contribution submitted.');
    }
}
