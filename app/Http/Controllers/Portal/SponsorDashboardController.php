<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ChildUpdate;
use App\Models\Communication;
use App\Models\Donation;
use App\Models\Sponsorship;
use App\Support\SponsorChildAccess;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class SponsorDashboardController extends Controller
{
    public function __invoke(SponsorChildAccess $access): View
    {
        $user = $this->authenticatedUser();

        $sponsorship = Sponsorship::query()
            ->with([
                'child.academicScores',
                'child.educationSupports',
                'child.termlyEvaluations',
                'child.photos' => fn ($query) => $query->forSponsors()->limit(6),
            ])
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->latest('started_at')
            ->first();

        $child = $sponsorship?->child;
        $childIds = $access->childIdsFor($user);

        $latestUpdates = ChildUpdate::query()
            ->with(['child', 'photo.child'])
            ->published()
            ->when(
                $childIds === [],
                fn ($query) => $query->whereRaw('1 = 0'),
                fn ($query) => $query->whereIn('child_id', $childIds),
            )
            ->limit(5)
            ->get();

        $history = Sponsorship::query()
            ->with('child')
            ->where('user_id', $user->id)
            ->orderByDesc('started_at')
            ->get();

        $donations = Donation::query()
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->orderByDesc('donated_at')
            ->get();

        $communications = Communication::query()
            ->where('user_id', $user->id)
            ->when($child, fn ($query) => $query->where('child_id', $child->id))
            ->orderByDesc('occurred_at')
            ->limit(10)
            ->get();

        $totalGiven = (float) $donations->sum('amount');
        $unreadMessages = Communication::query()
            ->where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        $reportsReceived = Communication::query()
            ->where('user_id', $user->id)
            ->where('type', 'report')
            ->count();

        $sponsorshipMonths = $sponsorship
            ? max(1, (int) $sponsorship->started_at->diffInMonths(Carbon::now()) + 1)
            : 0;

        $givingByFund = $donations
            ->groupBy('fund')
            ->map(fn ($items) => (float) $items->sum('amount'));

        $academicChart = $child
            ? $child->academicScores->map(fn ($score) => [
                'label' => $score->term_label,
                'value' => $score->score,
            ])->all()
            : [];

        $groups = $this->navGroups('dashboard');

        return view('pages.portal.sponsor', [
            'user' => $user,
            'child' => $child,
            'sponsorship' => $sponsorship,
            'history' => $history,
            'communications' => $communications,
            'givingByFund' => $givingByFund,
            'academicChart' => $academicChart,
            'educationSupports' => $child?->educationSupports ?? collect(),
            'evaluations' => $child?->termlyEvaluations ?? collect(),
            'gallery' => $child?->photos ?? collect(),
            'latestUpdates' => $latestUpdates,
            'unreadNotifications' => $user->unreadNotifications()->count(),
            'sponsorshipMonths' => $sponsorshipMonths,
            'totalGiven' => $totalGiven,
            'reportsReceived' => $reportsReceived,
            'unreadMessages' => $unreadMessages,
            'groups' => $groups,
            'activeSection' => 'dashboard',
        ]);
    }

    /**
     * @return list<array{label: string, items: list<array{label: string, icon: string, href: string, active?: bool}>}>
     */
    public static function navGroups(string $active): array
    {
        return [
            [
                'label' => 'Overview',
                'items' => [
                    ['label' => 'Dashboard', 'icon' => 'home', 'href' => route('portal.sponsor'), 'active' => $active === 'dashboard'],
                    ['label' => 'Sponsored Child', 'icon' => 'user', 'href' => route('portal.sponsor.child'), 'active' => $active === 'child'],
                    ['label' => 'Updates', 'icon' => 'file-text', 'href' => route('portal.sponsor.updates'), 'active' => $active === 'updates'],
                    ['label' => 'Messages', 'icon' => 'message-square', 'href' => route('portal.sponsor.messages'), 'active' => $active === 'messages'],
                    ['label' => 'Notifications', 'icon' => 'bell', 'href' => route('portal.sponsor.notifications'), 'active' => $active === 'notifications'],
                ],
            ],
            [
                'label' => 'Account',
                'items' => [
                    ['label' => 'Donation History', 'icon' => 'credit-card', 'href' => route('portal.sponsor.donations'), 'active' => $active === 'donations'],
                    ['label' => 'Contribute', 'icon' => 'heart-handshake', 'href' => route('portal.sponsor.contribute'), 'active' => $active === 'contribute'],
                    ['label' => 'Sponsorship reports', 'icon' => 'file-text', 'href' => route('portal.sponsor.report'), 'active' => $active === 'report'],
                    ['label' => 'Settings', 'icon' => 'settings', 'href' => route('portal.sponsor.settings'), 'active' => $active === 'settings'],
                ],
            ],
        ];
    }
}
