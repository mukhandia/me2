<?php

namespace App\Http\Controllers\Portal;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\StoreDonationRequest;
use App\Models\Donation;
use App\Models\User;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminDonationController extends Controller
{
    public function index(): View
    {
        abort_unless($this->user()?->isAdmin(), 403);

        $donations = Donation::query()
            ->with('donor')
            ->orderByDesc('donated_at')
            ->paginate(20);

        $sponsors = User::query()
            ->where('role', UserRole::Sponsor)
            ->orderBy('name')
            ->get();

        return view('pages.portal.admin-donations', [
            'donations' => $donations,
            'sponsors' => $sponsors,
            'groups' => AdminDashboardController::navGroups('donations'),
            'user' => $this->user(),
        ]);
    }

    public function store(StoreDonationRequest $request, RecordsAuditLog $auditLog): RedirectResponse
    {
        $donation = Donation::query()->create([
            ...$request->validated(),
            'currency' => $request->validated('currency') ?? 'KES',
            'donated_at' => $request->date('donated_at') ?? now(),
            'status' => 'completed',
            'payment_driver' => 'manual',
            'paid_at' => $request->date('donated_at') ?? now(),
            'receipt_number' => 'ME2-ADM-'.strtoupper(Str::random(6)),
        ]);

        $auditLog->record($this->user(), "Recorded donation #{$donation->id}");

        return back()->with('status', 'Donation recorded.');
    }

    public function sponsors(): View
    {
        abort_unless($this->user()?->isAdmin(), 403);

        $sponsors = User::query()
            ->where('role', UserRole::Sponsor)
            ->withCount(['sponsorships', 'donations'])
            ->withSum('donations', 'amount')
            ->orderBy('name')
            ->paginate(20);

        return view('pages.portal.admin-sponsors', [
            'sponsors' => $sponsors,
            'groups' => AdminDashboardController::navGroups('sponsors'),
            'user' => $this->user(),
        ]);
    }
}
