<?php

namespace App\Http\Controllers\Comic;

use App\Comic\Access\ComicNavigation;
use App\Comic\Dashboards\AdministratorDashboard;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AdministratorDashboardController extends Controller
{
    public function __invoke(AdministratorDashboard $dashboard): View
    {
        $user = $this->authenticatedUser();

        return view('comic.dashboards.administrator', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'admin-dashboard'),
            'widgets' => $dashboard->widgets($user),
        ]);
    }
}
