<?php

namespace App\Http\Controllers\Comic;

use App\Comic\Access\ComicNavigation;
use App\Comic\Access\ComicScope;
use App\Comic\Dashboards\ChurchDashboard;
use App\Http\Controllers\Controller;
use App\Models\Church;
use App\Support\Comic\ComicNavigation as ChurchPortalNavigation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChurchDashboardController extends Controller
{
    public function __invoke(Request $request, ComicScope $scope, ChurchDashboard $dashboard): View
    {
        $user = $this->authenticatedUser();
        $churches = $scope->churches($user)->orderBy('name')->get();
        $selected = null;

        if ($request->filled('church')) {
            $selected = $churches->firstWhere('id', $request->integer('church'));
            abort_unless($selected instanceof Church, 404);
        } elseif ($churches->count() === 1) {
            $selected = $churches->first();
        }

        return view('comic.dashboards.church', [
            'user' => $user,
            'groups' => ChurchPortalNavigation::preferChurch(
                $user,
                'metrics',
                fn (): array => ComicNavigation::groups($user, 'church-dashboard'),
            ),
            'churches' => $churches,
            'selected' => $selected,
            'widgets' => $selected ? $dashboard->widgets($selected) : [],
        ]);
    }
}
