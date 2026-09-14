<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Communication;
use App\Models\Donation;
use App\Models\Sponsorship;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SponsorReportController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();

        $sponsorships = Sponsorship::query()
            ->with('child')
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'completed'])
            ->orderByDesc('started_at')
            ->get()
            ->filter(fn (Sponsorship $sponsorship) => $sponsorship->child !== null)
            ->values();

        return view('pages.portal.sponsor-reports', [
            'user' => $user,
            'sponsorships' => $sponsorships,
            'groups' => SponsorDashboardController::navGroups('report'),
        ]);
    }

    public function download(Sponsorship $sponsorship): Response
    {
        $user = $this->authenticatedUser();

        if ((int) $sponsorship->user_id !== (int) $user->id) {
            abort(404);
        }

        if (! in_array($sponsorship->status, ['active', 'completed'], true)) {
            abort(404);
        }

        $sponsorship->loadMissing(['child.academicScores', 'child.educationSupports', 'child.termlyEvaluations']);

        $child = $sponsorship->child;

        if ($child === null) {
            abort(404);
        }

        $donations = Donation::query()
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->orderByDesc('donated_at')
            ->limit(50)
            ->get();

        $communications = Communication::query()
            ->where('user_id', $user->id)
            ->where('child_id', $child->id)
            ->orderByDesc('occurred_at')
            ->limit(30)
            ->get();

        $filename = 'sponsorship-report-'.str($child->full_name)->slug().'-'.now()->format('Y-m-d').'.pdf';

        return Pdf::loadView('pages.portal.sponsor-report', [
            'user' => $user,
            'sponsorship' => $sponsorship,
            'child' => $child,
            'donations' => $donations,
            'communications' => $communications,
            'educationSupports' => $child->educationSupports,
            'evaluations' => $child->termlyEvaluations,
        ])
            ->setPaper('a4')
            ->download($filename);
    }
}
