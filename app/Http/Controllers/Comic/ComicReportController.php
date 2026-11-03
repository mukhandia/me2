<?php

namespace App\Http\Controllers\Comic;

use App\Comic\Access\ComicNavigation;
use App\Comic\Access\ComicPermission;
use App\Comic\Reporting\ComicReport;
use App\Comic\Reporting\ReportLevel;
use App\Comic\Reporting\ReportSettings;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Security\SecureDownload;
use App\Security\SensitiveAudit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ComicReportController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();

        return view('comic.reports.index', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'reports'),
            'levels' => $this->levels($user),
        ]);
    }

    public function show(Request $request, string $level, ComicReport $reports): View
    {
        $user = $this->authenticatedUser();
        $reportLevel = $this->level($user, $level);
        $report = $reports->build(
            $user,
            $reportLevel,
            $request->filled('church') ? $request->integer('church') : null,
            $request->filled('region') ? $request->integer('region') : null,
        );

        return view('comic.reports.show', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'reports'),
            'level' => $reportLevel,
            'report' => $report,
        ]);
    }

    public function csv(Request $request, string $level, ComicReport $reports, SensitiveAudit $audit, SecureDownload $downloads): Response
    {
        $user = $this->authenticatedUser();
        abort_unless($user->can(ComicPermission::REPORTS_EXPORT), 404);
        $reportLevel = $this->level($user, $level);
        $report = $reports->build(
            $user,
            $reportLevel,
            $request->filled('church') ? $request->integer('church') : null,
            $request->filled('region') ? $request->integer('region') : null,
        );

        $audit->record($user, SensitiveAudit::REPORT_EXPORTED, 'Exported CoMiC '.$reportLevel->value.' report as CSV', null, [
            'level' => $reportLevel->value,
            'format' => 'csv',
        ]);

        return response($reports->toCsv($report), 200, $downloads->attachment(
            'comic-'.$reportLevel->value.'.csv',
            'text/csv; charset=UTF-8',
        ));
    }

    public function xlsx(Request $request, string $level, ComicReport $reports, SensitiveAudit $audit, SecureDownload $downloads): Response
    {
        $user = $this->authenticatedUser();
        abort_unless($user->can(ComicPermission::REPORTS_EXPORT), 404);
        $reportLevel = $this->level($user, $level);
        $report = $reports->build(
            $user,
            $reportLevel,
            $request->filled('church') ? $request->integer('church') : null,
            $request->filled('region') ? $request->integer('region') : null,
        );

        $audit->record($user, SensitiveAudit::REPORT_EXPORTED, 'Exported CoMiC '.$reportLevel->value.' report as Excel', null, [
            'level' => $reportLevel->value,
            'format' => 'xlsx',
        ]);

        return response($reports->toXlsx($report), 200, $downloads->attachment(
            'comic-'.$reportLevel->value.'.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ));
    }

    public function pdf(Request $request, string $level, ComicReport $reports, SensitiveAudit $audit, SecureDownload $downloads): Response
    {
        $user = $this->authenticatedUser();
        abort_unless($user->can(ComicPermission::REPORTS_EXPORT), 404);
        $reportLevel = $this->level($user, $level);
        $report = $reports->build(
            $user,
            $reportLevel,
            $request->filled('church') ? $request->integer('church') : null,
            $request->filled('region') ? $request->integer('region') : null,
        );

        $audit->record($user, SensitiveAudit::REPORT_EXPORTED, 'Exported CoMiC '.$reportLevel->value.' report as PDF', null, [
            'level' => $reportLevel->value,
            'format' => 'pdf',
        ]);

        return Pdf::loadView('comic.reports.pdf', ['report' => $report])
            ->download('comic-'.$reportLevel->value.'.pdf')
            ->withHeaders($downloads->headers());
    }

    /**
     * @return list<ReportLevel>
     */
    private function levels(User $user): array
    {
        return array_values(array_filter(
            ReportLevel::cases(),
            fn (ReportLevel $level) => $user->can($level->permission()) && ReportSettings::enabled($level),
        ));
    }

    private function level(User $user, string $level): ReportLevel
    {
        $reportLevel = ReportLevel::tryFrom($level);
        abort_unless($reportLevel instanceof ReportLevel, 404);
        abort_unless($user->can(ComicPermission::REPORTS_VIEW), 404);
        abort_unless($user->can($reportLevel->permission()), 404);
        abort_unless(ReportSettings::enabled($reportLevel), 404);

        return $reportLevel;
    }
}
