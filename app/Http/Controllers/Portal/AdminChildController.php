<?php

namespace App\Http\Controllers\Portal;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\MatchSponsorshipRequest;
use App\Http\Requests\Portal\StoreChildRequest;
use App\Http\Requests\Portal\UpdateChildRequest;
use App\Models\Child;
use App\Models\User;
use App\Services\Matching\SponsorshipMatching;
use App\Support\Admin\AdminTables;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminChildController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Child::class);

        $children = Child::query()
            ->with(['sponsorship.sponsor'])
            ->orderBy('last_name')
            ->paginate(15);

        $sponsors = User::query()
            ->where('role', UserRole::Sponsor)
            ->orderBy('name')
            ->get();

        return view('pages.portal.admin-children', [
            'children' => $children,
            'sponsors' => $sponsors,
            'groups' => AdminTables::navGroups('children'),
            'user' => $this->user(),
        ]);
    }

    public function store(StoreChildRequest $request): RedirectResponse
    {
        Gate::authorize('create', Child::class);

        Child::query()->create([
            ...$request->validated(),
            'attendance_percent' => $request->integer('attendance_percent', 0),
            'health_percent' => $request->integer('health_percent', 0),
            'mentorship_percent' => $request->integer('mentorship_percent', 0),
            'photo_path' => 'images/sponsorship.jpg',
        ]);

        return back()->with('status', 'Child record created.');
    }

    public function update(UpdateChildRequest $request, Child $child): RedirectResponse
    {
        Gate::authorize('update', $child);

        $child->update([
            ...$request->validated(),
            'attendance_percent' => $request->integer('attendance_percent', $child->attendance_percent),
            'health_percent' => $request->integer('health_percent', $child->health_percent),
            'mentorship_percent' => $request->integer('mentorship_percent', $child->mentorship_percent),
        ]);

        return back()->with('status', 'Child record updated.');
    }

    public function match(MatchSponsorshipRequest $request, Child $child, SponsorshipMatching $matching): RedirectResponse
    {
        Gate::authorize('match', $child);

        $sponsor = User::query()->findOrFail($request->integer('user_id'));
        $matching->matchNow($child, $sponsor, $this->authenticatedUser());

        return back()->with('status', 'Sponsorship matched.');
    }
}
