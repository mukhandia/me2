<?php

namespace App\Services\Learning;

use App\Models\Learning\Certificate;
use App\Models\Learning\Enrollment;
use App\Notifications\Comic\ComicNotifier;
use App\Support\Learning\LearningCentre;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CertificateIssuer
{
    public function __construct(private readonly QrCodeRenderer $qrCodes) {}

    public function issue(Enrollment $enrollment): Certificate
    {
        $existing = $enrollment->certificate()->first();

        if ($existing instanceof Certificate) {
            return $existing;
        }

        $enrollment->loadMissing('user', 'course');

        $certificate = Certificate::query()->create([
            'enrollment_id' => $enrollment->id,
            'user_id' => $enrollment->user_id,
            'course_id' => $enrollment->course_id,
            'church_id' => $enrollment->church_id,
            'certificate_number' => 'PENDING-'.Str::upper(Str::random(12)),
            'verification_code' => $this->verificationCode(),
            'participant_name' => $enrollment->user->name,
            'course_title' => $enrollment->course->title,
            'programme_name' => $enrollment->course->programme_label ?: LearningCentre::PROGRAMME,
            'issued_at' => now(),
        ]);

        $certificate->certificate_number = sprintf(
            'COMIC-LC-%s-%06d',
            $certificate->issued_at->format('Y'),
            $certificate->id,
        );
        $certificate->save();

        $this->storePdf($certificate);

        $certificate = $certificate->refresh();

        app(ComicNotifier::class)->certification(
            $enrollment->user,
            __('Certificate issued'),
            __('Your certificate for :course is ready.', ['course' => $certificate->course_title]),
            route('learning.certificates.show', $certificate),
            [
                'course' => $certificate->course_title,
                'certificate_number' => $certificate->certificate_number,
            ],
        );

        return $certificate;
    }

    public function storePdf(Certificate $certificate): Certificate
    {
        $binary = Pdf::loadView('learning.certificates.pdf', [
            'certificate' => $certificate,
            'qrDataUri' => $this->qrCodes->dataUri($certificate->verificationUrl()),
            'brand' => LearningCentre::BRAND,
        ])->setPaper('a4', 'landscape')->output();

        $path = 'learning/certificates/'.$certificate->certificate_number.'.pdf';
        Storage::disk('local')->put($path, $binary);

        $certificate->pdf_path = $path;
        $certificate->save();

        return $certificate;
    }

    public function pdfBinary(Certificate $certificate): string
    {
        if ($certificate->pdf_path && Storage::disk('local')->exists($certificate->pdf_path)) {
            return Storage::disk('local')->get($certificate->pdf_path);
        }

        return Storage::disk('local')->get($this->storePdf($certificate)->pdf_path);
    }

    private function verificationCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $code = '';
            for ($i = 0; $i < 10; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (Certificate::query()->where('verification_code', $code)->exists());

        return $code;
    }
}
