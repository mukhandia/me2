<?php

namespace App\Http\Controllers\Portal;

use App\Communication\Navigation;
use App\Http\Controllers\Controller;
use App\Support\Comic\ComicNavigation;
use Illuminate\View\View;

class RoleHomeController extends Controller
{
    public function donor(): View
    {
        $user = $this->authenticatedUser();

        return view('pages.portal.role-home', [
            'user' => $user,
            'roleLabel' => $user->role->portalLabel(),
            'headline' => 'Donor home',
            'summary' => 'Track your giving history and programme impact updates. Full donor analytics plug into the reporting engine in later milestones.',
            'groups' => $this->navGroups('home', 'Donor', [
                ['label' => 'Home', 'href' => route('portal.donor'), 'icon' => 'layout-dashboard', 'key' => 'home'],
            ]),
        ]);
    }

    public function beneficiary(): View
    {
        $user = $this->authenticatedUser();
        $child = $user->beneficiaryChild;

        return view('pages.portal.role-home', [
            'user' => $user,
            'roleLabel' => $user->role->portalLabel(),
            'headline' => 'Beneficiary home',
            'summary' => $child
                ? "Welcome, {$child->full_name}. Your education progress and programme updates will appear here."
                : 'Your beneficiary profile is being prepared by the programme team.',
            'groups' => $this->navGroups('home', 'Beneficiary', [
                ['label' => 'Home', 'href' => route('portal.beneficiary'), 'icon' => 'layout-dashboard', 'key' => 'home'],
            ]),
        ]);
    }

    public function youth(): View
    {
        $user = $this->authenticatedUser();
        $participant = $user->entrepreneurshipParticipant;

        return view('pages.portal.role-home', [
            'user' => $user,
            'roleLabel' => $user->role->portalLabel(),
            'headline' => 'Youth participant home',
            'summary' => $participant
                ? "Cohort {$participant->cohort} · {$participant->stage}. Entrepreneurship progress tracking expands in later milestones."
                : 'Your entrepreneurship programme profile will appear here once enrolled.',
            'groups' => $this->navGroups('home', 'Youth', [
                ['label' => 'Home', 'href' => route('portal.youth'), 'icon' => 'layout-dashboard', 'key' => 'home'],
            ]),
        ]);
    }

    public function church(): View
    {
        $user = $this->authenticatedUser();
        $church = $user->churchProfile;

        return view('pages.portal.role-home', [
            'user' => $user,
            'roleLabel' => $user->role->portalLabel(),
            'headline' => 'Church partner home',
            'summary' => $church
                ? "{$church->name}: complete the CoMiC Communication Status Assessment, then plan campaigns, content, and crisis communication from this workspace."
                : 'Start the CoMiC Communication Status Assessment for this church account. Campaign, content, and crisis tools appear when this account is authorized.',
            'groups' => array_merge(
                ComicNavigation::church('home'),
                array_values(array_filter(
                    Navigation::groups($user, 'home'),
                    fn (array $group): bool => $group['items'] !== [],
                )),
            ),
        ]);
    }

    public function partner(): View
    {
        $user = $this->authenticatedUser();
        $partner = $user->partnerOrganization;

        return view('pages.portal.role-home', [
            'user' => $user,
            'roleLabel' => $user->role->portalLabel(),
            'headline' => 'Partner organization home',
            'summary' => $partner
                ? "{$partner->name}: collaboration status and shared reports will plug into this space."
                : 'Partner collaboration tools will appear here.',
            'groups' => $this->navGroups('home', 'Partner', [
                ['label' => 'Home', 'href' => route('portal.partner'), 'icon' => 'layout-dashboard', 'key' => 'home'],
            ]),
        ]);
    }

    /**
     * @param  list<array{label: string, href: string, icon: string, key: string}>  $items
     * @return list<array{label: string, items: list<array{label: string, href: string, icon: string, active: bool}>}>
     */
    private function navGroups(string $active, string $groupLabel, array $items): array
    {
        return [[
            'label' => $groupLabel,
            'items' => collect($items)->map(fn (array $item) => [
                'label' => $item['label'],
                'href' => $item['href'],
                'icon' => $item['icon'],
                'active' => $item['key'] === $active,
            ])->all(),
        ]];
    }
}
