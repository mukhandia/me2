<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Reporting\ReportRegistry;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminReportController extends Controller
{
    public function index(ReportRegistry $registry): View
    {
        $user = $this->authenticatedUser();

        return view('pages.portal.admin-reports', [
            'reports' => $registry->forUser($user),
            'groups' => AdminDashboardController::navGroups('reports'),
            'user' => $user,
        ]);
    }

    public function show(Request $request, string $report, ReportRegistry $registry): View
    {
        $user = $this->authenticatedUser();
        $allowed = $registry->forUser($user);

        if (! $allowed->contains(fn ($item) => $item->key() === $report)) {
            abort(404);
        }

        $instance = $registry->get($report);
        $filters = [
            'user' => $user,
        ];

        if ($request->filled('year')) {
            $filters['year'] = $request->integer('year');
        }

        if ($request->filled('pillar')) {
            $filters['pillar'] = $request->string('pillar')->toString();
        }

        $data = $instance->generate($filters);

        return view('pages.portal.admin-report-show', [
            'report' => $instance,
            'data' => $data,
            'groups' => AdminDashboardController::navGroups('reports'),
            'user' => $user,
        ]);
    }
}
