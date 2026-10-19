<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\RendersComicReport;
use App\Models\ComicAssessmentShare;
use App\Support\Comic\ComicNavigation;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ComicSharedReportController extends Controller
{
    use RendersComicReport;

    public function show(string $token): View
    {
        $share = $this->share($token);

        return $this->reportView($share->assessment, ComicNavigation::shared(), false);
    }

    public function pdf(string $token): Response
    {
        $share = $this->share($token);

        return $this->reportPdf($share->assessment);
    }

    public function print(string $token): View
    {
        $share = $this->share($token);

        return $this->reportPrint($share->assessment);
    }

    private function share(string $token): ComicAssessmentShare
    {
        $share = ComicAssessmentShare::query()->where('token', $token)->first();
        if ($share === null || $share->isExpired()) {
            abort(404);
        }

        $share->load('assessment.church');
        Gate::authorize('view', $share);

        return $share;
    }
}
