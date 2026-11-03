<?php

namespace App\Http\Controllers\Portal\Concerns;

use App\Comic\ComicMaturityIndex;
use App\Models\ComicAssessment;
use App\Models\User;
use App\Security\SecureDownload;
use App\Security\SensitiveAudit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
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
        $actor = Auth::user();

        app(SensitiveAudit::class)->record(
            $actor instanceof User ? $actor : null,
            SensitiveAudit::REPORT_EXPORTED,
            'Exported CoMiC assessment #'.$assessment->getKey().' as PDF',
            $assessment,
            ['format' => 'pdf', 'church_id' => $assessment->church_id],
        );

        return Pdf::loadView('pages.portal.comic.pdf', [
            'assessment' => $assessment,
            'report' => $assessment->report,
            'maturity' => $this->maturity($assessment),
            'church' => $assessment->church,
        ])->setPaper('a4')->download($filename)->withHeaders(app(SecureDownload::class)->headers());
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
