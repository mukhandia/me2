<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\UpdateSponsorProfileRequest;
use App\Models\Donation;
use App\Models\Sponsorship;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SponsorProfileController extends Controller
{
    public function child(): View
    {
        $user = $this->authenticatedUser();

        $sponsorship = Sponsorship::query()
            ->with([
                'child.academicScores',
                'child.educationSupports',
                'child.termlyEvaluations',
                'child.communications',
                'child.schoolEnrollments',
                'child.schoolFeeSupports',
                'child.welfareSupportRecords',
                'child.healthSupportRecords',
                'child.counsellingRecords',
                'child.academicMonitoringEntries',
                'child.photos' => fn ($query) => $query->forSponsors()->limit(12),
                'child.updates' => fn ($query) => $query->published()->limit(5),
            ])
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->latest('started_at')
            ->first();

        $child = $sponsorship?->child;

        return view('pages.portal.sponsor-child', [
            'user' => $user,
            'child' => $child,
            'sponsorship' => $sponsorship,
            'gallery' => $child?->photos ?? collect(),
            'updates' => $child?->updates ?? collect(),
            'enrollments' => $child?->schoolEnrollments ?? collect(),
            'feeSupports' => $child?->schoolFeeSupports ?? collect(),
            'welfareRecords' => $child?->welfareSupportRecords ?? collect(),
            'healthRecords' => $child?->healthSupportRecords ?? collect(),
            'counsellingRecords' => $child?->counsellingRecords ?? collect(),
            'academicMonitoring' => $child?->academicMonitoringEntries ?? collect(),
            'groups' => SponsorDashboardController::navGroups('child'),
        ]);
    }

    public function donations(): View
    {
        $user = $this->authenticatedUser();

        $donations = Donation::query()
            ->where('user_id', $user->id)
            ->orderByDesc('donated_at')
            ->paginate(20);

        return view('pages.portal.sponsor-donations', [
            'user' => $user,
            'donations' => $donations,
            'groups' => SponsorDashboardController::navGroups('donations'),
        ]);
    }

    public function edit(): View
    {
        return view('pages.portal.sponsor-settings', [
            'user' => $this->authenticatedUser(),
            'groups' => SponsorDashboardController::navGroups('settings'),
        ]);
    }

    public function update(UpdateSponsorProfileRequest $request, RecordsAuditLog $auditLog): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $user->update($request->validated());

        $auditLog->record($user, 'Updated sponsor profile');

        return back()->with('status', 'Profile updated.');
    }
}
