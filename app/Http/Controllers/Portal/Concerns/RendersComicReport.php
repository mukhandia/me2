<?php

namespace App\Http\Controllers\Portal\Concerns;

use App\Comic\ComicMaturityIndex;
use App\Models\ComicAssessment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

trait RendersComicReport
{
    protected function reportView(ComicAssessment $assessment, array $groups, bool $canShare, ?string $shareStoreRoute = null, ?string $shareDestroyRoute = null): View
    {
        $assessment->loadMissing(['church', 'shares.user']);

        return view('pages.portal.comic.report', [
            'assessment' => $assessment,
            'report' => $assessment->report,
            'maturity' => $this->maturity($assessment),
            'church' => $assessment->church,
            'groups' => $groups,
            'user' => $this->authenticatedUser(),
            'canShare' => $canShare && $shareStoreRoute !== null,
            'shareStoreRoute' => $shareStoreRoute,
            'shareDestroyRoute' => $shareDestroyRoute,
        ]);
    }

    protected function reportPrint(ComicAssessment $assessment): View
    {
        $assessment->loadMissing('church');

        return view('pages.portal.comic.print', [
            'assessment' => $assessment,
            'report' => $assessment->report,
            'maturity' => $this->maturity($assessment),
            'church' => $assessment->church,
        ]);
    }

    protected function reportPdf(ComicAssessment $assessment): Response
    {
        $assessment->loadMissing('church');
        $name = str($assessment->church?->name ?? 'church')->slug();
        $filename = 'comic-assessment-'.$name.'-'.now()->format('Y-m-d').'.pdf';

        return Pdf::loadView('pages.portal.comic.pdf', [
            'assessment' => $assessment,
            'report' => $assessment->report,
            'maturity' => $this->maturity($assessment),
            'church' => $assessment->church,
        ])->setPaper('a4')->download($filename);
    }

    /**
     * @return array<string, mixed>|null
     */
    private function maturity(ComicAssessment $assessment): ?array
    {
        if ($assessment->church === null) {
            return null;
        }

        return app(ComicMaturityIndex::class)->forChurch($assessment->church);
    }
}
