<?php

namespace App\Http\Controllers\Portal\Admin;

use App\Comic\Access\ComicScope;
use App\Comic\ComicAccess;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\RendersComicReport;
use App\Models\ComicAssessment;
use App\Support\Comic\ComicNavigation;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ComicAssessmentAdminController extends Controller
{
    use RendersComicReport;

    public function __construct(
        private ComicAccess $access,
        private ComicScope $scope,
    ) {}

    public function index(): View
    {
        $user = $this->authenticatedUser();
        abort_unless($this->access->viewAnyAssessments($user), 404);

        $assessments = ComicAssessment::query()->with('church')->latest();

        if (! $this->scope->seesAll($user)) {
            $assessments->whereIn('church_id', $this->scope->churches($user)->select('churches.id'));
        }

        return view('pages.portal.comic.admin-assessments', [
            'user' => $user,
            'groups' => ComicNavigation::admin('comic-assessments'),
            'assessments' => $assessments->paginate(20),
        ]);
    }

    public function show(ComicAssessment $assessment): View
    {
        Gate::authorize('view', $assessment);

        return $this->reportView(
            $assessment,
            ComicNavigation::admin('comic-assessments'),
            $this->access->manageAssessment($this->authenticatedUser(), $assessment),
            'portal.admin.comic.assessments.shares.store',
            'portal.admin.comic.assessments.shares.destroy',
        );
    }

    public function pdf(ComicAssessment $assessment): Response
    {
        Gate::authorize('view', $assessment);

        return $this->reportPdf($assessment);
    }

    public function print(ComicAssessment $assessment): View
    {
        Gate::authorize('view', $assessment);

        return $this->reportPrint($assessment);
    }
}
