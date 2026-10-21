<?php

namespace App\Comic\Payments\Http;

use App\Comic\Access\ComicNavigation;
use App\Comic\Access\ComicScope;
use App\Comic\Payments\RevenueReport;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class RevenueController extends Controller
{
    public function index(Request $request, RevenueReport $report, ComicScope $scope): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 404);

        $churchIds = $scope->seesAll($user)
            ? null
            : $scope->churches($user)->pluck('id')->map(fn ($id) => (int) $id)->all();

        return view('comic.payments.admin.revenue', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'payments'),
            'report' => $report->build($churchIds),
        ]);
    }
}
