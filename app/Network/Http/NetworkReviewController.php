<?php

namespace App\Network\Http;

use App\Comic\Access\ComicApplication;
use App\Comic\Access\ComicNavigation;
use App\Http\Controllers\Controller;
use App\Network\NetworkApproval;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NetworkReviewController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();

        return view('network.index', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'network'),
            'applications' => ComicApplication::query()->latest()->get(),
        ]);
    }

    public function approve(ComicApplication $application, NetworkApproval $approval): RedirectResponse
    {
        $approval->approve($application, $this->authenticatedUser());

        return back()->with('status', __('Applicant approved and the mentorship profile is active.'));
    }

    public function reject(ComicApplication $application, NetworkApproval $approval): RedirectResponse
    {
        $approval->reject($application, $this->authenticatedUser());

        return back()->with('status', __('Application rejected.'));
    }
}
