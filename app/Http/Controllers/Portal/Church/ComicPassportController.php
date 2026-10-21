<?php

namespace App\Http\Controllers\Portal\Church;

use App\Comic\ComicPassport;
use App\Comic\ComicProgrammeAccess;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\ResolvesComicChurch;
use App\Models\Church;
use App\Models\ComicPassportShare;
use App\Models\User;
use App\Security\SecureDownload;
use App\Security\SensitiveAudit;
use App\Support\Comic\ComicNavigation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ComicPassportController extends Controller
{
    use ResolvesComicChurch;

    public function __construct(
        private ComicProgrammeAccess $access,
        private ComicPassport $passports,
    ) {}

    public function show(Request $request): View
    {
        [$user, $church, $passport] = $this->payload($request);

        return view('pages.portal.comic.passport', [
            'user' => $user,
            'groups' => ComicNavigation::church('passport'),
            'church' => $church,
            'passport' => $passport,
            'shares' => ComicPassportShare::query()->with('user')->where('church_id', $church->id)->orderBy('id')->get(),
            'canShare' => $this->access->sharePassport($user, $church),
        ]);
    }

    public function print(Request $request): View
    {
        [, $church, $passport] = $this->payload($request);

        return view('pages.portal.comic.passport-print', [
            'church' => $church,
            'passport' => $passport,
        ]);
    }

    public function pdf(Request $request): Response
    {
        [$user, $church, $passport] = $this->payload($request);
        $filename = 'comic-passport-'.str($church->name)->slug().'-'.now()->format('Y-m-d').'.pdf';
        $actor = Auth::user();

        app(SensitiveAudit::class)->record(
            $actor instanceof User ? $actor : null,
            SensitiveAudit::REPORT_EXPORTED,
            'Exported CoMiC passport for church #'.$church->getKey().' as PDF',
            $church,
            ['format' => 'pdf', 'church_id' => $church->id],
        );

        return Pdf::loadView('pages.portal.comic.passport-pdf', [
            'church' => $church,
            'passport' => $passport,
        ])->setPaper('a4')->download($filename)->withHeaders(app(SecureDownload::class)->headers());
    }

    /**
     * @return array{0: User, 1: Church, 2: array<string, mixed>}
     */
    private function payload(Request $request): array
    {
        $user = $this->authenticatedUser();
        $church = $this->church($request, $user);
        $months = $request->filled('months') ? (int) $request->query('months') : null;
        $from = $request->filled('from') ? (int) $request->query('from') : null;
        $to = $request->filled('to') ? (int) $request->query('to') : null;
        $comparison = $this->passports->comparisonFromRequest($church, $from, $to, $months);

        return [
            $user,
            $church,
            $this->passports->present(
                $church,
                $comparison['earlier'],
                $comparison['later'],
                $comparison['missing_earlier'],
                $comparison['months'],
            ),
        ];
    }

    private function church(Request $request, User $user): Church
    {
        $requested = (int) $request->query('church', 0);

        if ($requested > 0) {
            $church = Church::query()->find($requested);
            abort_unless($church instanceof Church && $this->access->viewPassport($user, $church), 404);

            return $church;
        }

        $church = $this->churchFor($user);
        abort_unless($this->access->viewPassport($user, $church), 404);

        return $church;
    }
}
