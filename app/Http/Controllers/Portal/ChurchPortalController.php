<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\UpdateChurchProfileRequest;
use App\Models\Church;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ChurchPortalController extends Controller
{
    public function home(): View
    {
        $user = $this->authenticatedUser();
        $church = $user->churchProfile;

        return view('pages.portal.church', [
            'user' => $user,
            'church' => $church,
            'groups' => self::navGroups('home'),
            'activeChannels' => $church?->activeCommunicationChannelCount() ?? 0,
            'channelTotal' => count(Church::COMMUNICATION_CHANNEL_KEYS),
        ]);
    }

    public function profile(): View
    {
        $user = $this->authenticatedUser();
        $church = $user->churchProfile;

        abort_unless($church, 404);

        return view('pages.portal.church-profile', [
            'user' => $user,
            'church' => $church,
            'groups' => self::navGroups('profile'),
            'channelLabels' => Church::communicationChannelLabels(),
            'channels' => $church->communicationChannelChecklist(),
        ]);
    }

    public function edit(): View
    {
        $user = $this->authenticatedUser();
        $church = $user->churchProfile;

        abort_unless($church, 404);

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

        abort_unless($church, 404);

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
    public static function navGroups(string $active): array
    {
        return [
            [
                'label' => 'CoMiC',
                'items' => [
                    ['label' => 'Home', 'icon' => 'layout-dashboard', 'href' => route('portal.church'), 'active' => $active === 'home'],
                    ['label' => 'CoMiC Profile', 'icon' => 'building-2', 'href' => route('portal.church.profile'), 'active' => $active === 'profile'],
                ],
            ],
        ];
    }
}
