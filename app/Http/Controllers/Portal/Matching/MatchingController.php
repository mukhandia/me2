<?php

namespace App\Http\Controllers\Portal\Matching;

use App\Enums\SponsorshipStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\Matching\ActivateSponsorshipRequest;
use App\Http\Requests\Portal\Matching\AdminMatchRequest;
use App\Models\Child;
use App\Models\Sponsorship;
use App\Models\User;
use App\Services\Matching\SponsorshipMatching;
use App\Support\Admin\AdminTables;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MatchingController extends Controller
{
    public function index(Request $request, SponsorshipMatching $matching): View
    {
        Gate::authorize('viewAny', Child::class);

        $pool = Child::query()
            ->matchable()
            ->with(['sponsorship'])
            ->orderByDesc('approved_at')
            ->paginate(10, ['*'], 'pool_page');

        $statusFilter = $request->string('status')->toString() ?: SponsorshipStatus::Pending->value;

        $applications = Sponsorship::query()
            ->with(['child', 'sponsor'])
            ->where('status', $statusFilter)
            ->latest()
            ->paginate(10, ['*'], 'apps_page');

        $sponsors = User::query()
            ->where('role', UserRole::Sponsor)
            ->with('sponsorProfile')
            ->orderBy('name')
            ->get();

        $agreementStatuses = [
            SponsorshipStatus::Pending->value,
            SponsorshipStatus::Active->value,
            SponsorshipStatus::Completed->value,
            SponsorshipStatus::Cancelled->value,
        ];

        $statusCounts = Sponsorship::query()
            ->whereIn('status', $agreementStatuses)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return view('pages.portal.matching.index', [
            'pool' => $pool,
            'applications' => $applications,
            'sponsors' => $sponsors,
            'suggestions' => $pool->getCollection()->mapWithKeys(
                fn (Child $child) => [$child->id => $matching->suggestSponsors($child, 5)],
            ),
            'statusFilter' => $statusFilter,
            'agreementStatuses' => $agreementStatuses,
            'statusCounts' => $statusCounts,
            'groups' => AdminTables::staffNavGroups('matching', $this->authenticatedUser()),
            'user' => $this->authenticatedUser(),
        ]);
    }

    public function match(AdminMatchRequest $request, Child $child, SponsorshipMatching $matching): RedirectResponse
    {
        Gate::authorize('match', $child);

        $sponsor = User::query()->findOrFail($request->integer('user_id'));
        $matching->matchNow($child, $sponsor, $this->authenticatedUser());

        return back()->with('status', 'Learner matched to sponsor.');
    }

    public function activate(ActivateSponsorshipRequest $request, Sponsorship $sponsorship, SponsorshipMatching $matching): RedirectResponse
    {
        Gate::authorize('match', $sponsorship->child);

        $matching->activate($sponsorship, $this->authenticatedUser());

        return back()->with('status', 'Sponsorship agreement activated.');
    }

    public function cancel(Request $request, Sponsorship $sponsorship, SponsorshipMatching $matching): RedirectResponse
    {
        Gate::authorize('match', $sponsorship->child);

        $matching->cancel(
            $sponsorship,
            $this->authenticatedUser(),
            $request->string('admin_notes')->toString() ?: null,
        );

        return back()->with('status', 'Sponsorship cancelled.');
    }

    public function complete(Sponsorship $sponsorship, SponsorshipMatching $matching): RedirectResponse
    {
        Gate::authorize('match', $sponsorship->child);

        $matching->complete($sponsorship, $this->authenticatedUser());

        return back()->with('status', 'Sponsorship marked completed.');
    }
}
