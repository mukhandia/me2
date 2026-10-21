<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Models\Learning\Certificate;
use App\Security\SecureDownload;
use App\Services\Learning\CertificateIssuer;
use App\Services\Learning\QrCodeRenderer;
use App\Support\Learning\LearningAccess;
use App\Support\Learning\LearningCentre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CertificateController extends Controller
{
    public function __construct(
        private readonly CertificateIssuer $issuer,
        private readonly QrCodeRenderer $qrCodes,
    ) {}

    public function index(Request $request): View
    {
        abort_unless(LearningAccess::canParticipate($request->user()) || LearningAccess::canManage($request->user()), 404);

        $certificates = Certificate::query()
            ->where('user_id', $request->user()->id)
            ->with('course')
            ->latest('issued_at')
            ->get();

        return view('learning.certificates.index', [
            'certificates' => $certificates,
        ]);
    }

    public function show(Request $request, Certificate $certificate): View
    {
        $this->authorizeCertificate($request, $certificate);

        return view('learning.certificates.show', [
            'certificate' => $certificate,
            'qrDataUri' => $this->qrCodes->dataUri($certificate->verificationUrl()),
            'brand' => LearningCentre::BRAND,
        ]);
    }

    public function download(Request $request, Certificate $certificate, SecureDownload $downloads): Response
    {
        $this->authorizeCertificate($request, $certificate);

        return response(
            $this->issuer->pdfBinary($certificate),
            200,
            $downloads->attachment($certificate->certificate_number.'.pdf', 'application/pdf'),
        );
    }

    private function authorizeCertificate(Request $request, Certificate $certificate): void
    {
        $user = $request->user();

        abort_unless(
            $certificate->user_id === $user?->id || LearningAccess::canManage($user),
            404,
        );
    }
}
