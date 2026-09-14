<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ChildUpdate;
use App\Support\SponsorChildAccess;
use Illuminate\View\View;

class SponsorUpdatesController extends Controller
{
    public function __invoke(SponsorChildAccess $access): View
    {
        $user = $this->authenticatedUser();
        $childIds = $access->childIdsFor($user);

        $updates = ChildUpdate::query()
            ->with(['child', 'author', 'photo.child'])
            ->published()
            ->when(
                $childIds === [],
                fn ($query) => $query->whereRaw('1 = 0'),
                fn ($query) => $query->whereIn('child_id', $childIds),
            )
            ->paginate(12);

        return view('pages.portal.sponsor-updates', [
            'user' => $user,
            'updates' => $updates,
            'groups' => SponsorDashboardController::navGroups('updates'),
        ]);
    }
}
