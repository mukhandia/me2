<?php

namespace App\Http\Controllers\Portal;

use App\Comic\ComicPassport;
use App\Http\Controllers\Controller;
use App\Models\ComicPassportShare;
use App\Models\User;
use App\Security\SecureDownload;
use App\Security\SensitiveAudit;
use App\Support\Comic\ComicNavigation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ComicSharedPassportController extends Controller
{
    public function __construct(private ComicPassport $passports) {}

    public function show(string $token): View
    {
        $share = $this->share($token);

        return view('pages.portal.comic.passport', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::sharedPassport(),
            'church' => $share->church,
            'passport' => $this->passports->present($share->church),
            'shares' => collect(),
            'canShare' => false,
        ]);
    }

    public function print(string $token): View
    {
        $share = $this->share($token);

        return view('pages.portal.comic.passport-print', [
            'church' => $share->church,
            'passport' => $this->passports->present($share->church),
        ]);
    }

    public function pdf(string $token): Response
    {
        $share = $this->share($token);
        $church = $share->church;
        $filename = 'comic-passport-'.str($church->name)->slug().'-'.now()->format('Y-m-d').'.pdf';
        $actor = Auth::user();

        app(SensitiveAudit::class)->record(
            $actor instanceof User ? $actor : null,
            SensitiveAudit::REPORT_EXPORTED,
            'Exported shared CoMiC passport for church #'.$church->getKey().' as PDF',
            $church,
            ['format' => 'pdf', 'church_id' => $church->id],
        );

        return Pdf::loadView('pages.portal.comic.passport-pdf', [
            'church' => $church,
            'passport' => $this->passports->present($church),
        ])->setPaper('a4')->download($filename)->withHeaders(app(SecureDownload::class)->headers());
    }

    private function share(string $token): ComicPassportShare
    {
        $share = ComicPassportShare::query()->where('token', $token)->first();

        if ($share === null || $share->isExpired()) {
            abort(404);
        }

        $share->load('church');
        Gate::authorize('view', $share);

        return $share;
    }
}
