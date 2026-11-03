<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ __('Certificate') }} {{ $certificate->certificate_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1c1917; margin: 0; }
        .sheet { border: 8px solid #7c2d12; margin: 18px; padding: 28px 36px; text-align: center; }
        .brand { letter-spacing: 2px; font-size: 12px; color: #7c2d12; margin: 8px 0 0; }
        h1 { font-size: 28px; margin: 12px 0; }
        .muted { color: #57534e; }
        .name { font-size: 26px; margin: 8px 0; }
        .course { font-size: 20px; margin: 8px 0; }
        table { width: 100%; margin-top: 18px; }
        td { vertical-align: top; font-size: 12px; }
        .qr { width: 120px; height: 120px; }
    </style>
</head>
<body>
    <div class="sheet">
        <p class="brand">{{ $brand }}</p>
        <h1>{{ __('Certificate of completion') }}</h1>
        <p class="muted">{{ __('This certifies that') }}</p>
        <p class="name">{{ $certificate->participant_name }}</p>
        <p class="muted">{{ __('has completed') }}</p>
        <p class="course">{{ $certificate->course_title }}</p>
        <p>{{ $certificate->programme_name }}</p>
        <p>{{ __('Issued') }} {{ $certificate->issued_at->format('j F Y') }}</p>
        <table>
            <tr>
                <td style="text-align: left;">
                    <p><strong>{{ __('Certificate number') }}</strong><br>{{ $certificate->certificate_number }}</p>
                    <p><strong>{{ __('Verification code') }}</strong><br>{{ $certificate->verification_code }}</p>
                    <p class="muted">{{ __('Verify at') }} {{ $certificate->verificationUrl() }}</p>
                </td>
                <td style="text-align: right; width: 140px;">
                    <img class="qr" src="{{ $qrDataUri }}" alt="{{ __('Verification QR code') }}">
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
