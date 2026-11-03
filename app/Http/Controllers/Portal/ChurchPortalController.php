<?php

namespace App\Http\Controllers\Portal;

use App\Comic\Dashboards\ChurchDashboard;
use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\UpdateChurchProfileRequest;
use App\Models\Church;
use App\Support\Comic\ComicNavigation;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ChurchPortalController extends Controller
{
    public function home(ChurchDashboard $dashboard): View
    {
        $user = $this->authenticatedUser();
        $church = $user->churchProfile;

        return view('pages.portal.church', [
            'user' => $user,
            'church' => $church,
            'groups' => self::navGroups('home'),
            'hubLinks' => ComicNavigation::churchHubLinks($user),
            'kpis' => $church ? self::homeKpis($dashboard, $church) : [],
            'activeChannels' => $church?->activeCommunicationChannelCount() ?? 0,
            'channelTotal' => count(Church::COMMUNICATION_CHANNEL_KEYS),
        ]);
    }

    /**
     * Spec church-dashboard KPIs sourced from ChurchDashboard widgets.
     *
     * @return list<array{label: string, value: string, detail: string, icon: string}>
     */
    private static function homeKpis(ChurchDashboard $dashboard, Church $church): array
    {
        $widgets = collect($dashboard->widgets($church))->keyBy('key');
        $icons = [
            'training_progress' => 'book-open',
            'intervention_progress' => 'clipboard-list',
            'development_level' => 'compass',
            'team_capacity' => 'users',
            'recommended_actions' => 'sparkles',
            'communication_performance' => 'chart-bar',
        ];

        $kpis = [];

        foreach (ComicNavigation::churchHomeKpiLabels() as $key => $label) {
            $widget = $widgets->get($key);

            $kpis[] = [
                'label' => $label,
                'value' => $widget?->ready() ? (string) ($widget->value ?? '—') : '—',
                'detail' => (string) ($widget?->detail ?? __('Not available yet.')),
                'icon' => $icons[$key] ?? 'layout-dashboard',
            ];
        }

        return $kpis;
    }

    public function profile(): View|RedirectResponse
    {
        $user = $this->authenticatedUser();
        $church = $user->churchProfile;

        if ($church === null) {
            return redirect()
                ->route('portal.church')
                ->with('status', __('Complete your church registration to open the CoMiC Profile.'));
        }

        return view('pages.portal.church-profile', [
            'user' => $user,
            'church' => $church,
            'groups' => self::navGroups('profile'),
            'channelLabels' => Church::communicationChannelLabels(),
            'channels' => $church->communicationChannelChecklist(),
        ]);
    }

    public function edit(): View|RedirectResponse
    {
        $user = $this->authenticatedUser();
        $church = $user->churchProfile;

        if ($church === null) {
            return redirect()
                ->route('portal.church')
                ->with('status', __('Complete your church registration to open the CoMiC Profile.'));
        }

        return view('pages.portal.church-profile-edit', [
            'user' => $user,
            'church' => $church,
            'groups' => self::navGroups('profile'),
            'channelLabels' => Church::communicationChannelLabels(),
            'channels' => $church->communicationChannelChecklist(),
        ]);
    }

    public function update(UpdateChurchProfileRequest $request, RecordsAuditLog $auditLog): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $church = $user->churchProfile;

        if ($church === null) {
            return redirect()
                ->route('portal.church')
                ->with('status', __('Complete your church registration to open the CoMiC Profile.'));
        }

        $attributes = $request->churchAttributes();

        DB::transaction(function () use ($user, $church, $attributes): void {
            $church->update($attributes);

            $user->update([
                'name' => $attributes['contact_person'],
                'email' => $attributes['email'],
            ]);
        });

        $auditLog->record($user, 'Updated church CoMiC profile');

        return redirect()
            ->route('portal.church.profile')
            ->with('status', 'Your Church CoMiC Profile has been updated.');
    }

    /**
     * @return list<array{label: string, items: list<array{label: string, icon: string, href: string, active?: bool}>}>
     */
    /** Delegates to the canonical unified Church Dashboard navigation. */
    public static function navGroups(string $active): array
    {
        return ComicNavigation::church($active);
    }
}
