<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Receipt {{ $donation->receipt_number }} — ME2 Foundation</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1a1a1a; margin: 28px; line-height: 1.45; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .meta { color: #555; margin: 0 0 18px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { text-align: left; padding: 6px 4px; border-bottom: 1px solid #ddd; vertical-align: top; }
        th { width: 32%; color: #333; font-weight: bold; }
        .actions { margin-top: 18px; }
        @media print { .actions { display: none; } }
    </style>
</head>
<body>
    <h1>ME2 Foundation donation receipt</h1>
    <p class="meta">Receipt {{ $donation->receipt_number }}</p>
    <table>
        <tr><th>Donor</th><td>{{ $donation->guest_name ?: $donation->donor?->name ?: 'Friend of ME2' }}</td></tr>
        <tr><th>Email</th><td>{{ $donation->guest_email ?: $donation->donor?->email ?: '—' }}</td></tr>
        <tr><th>Amount</th><td>{{ $donation->currency }} {{ number_format((float) $donation->amount, 2) }}</td></tr>
        <tr><th>Fund</th><td>{{ $donation->fund }}</td></tr>
        <tr><th>Frequency</th><td>{{ $donation->frequency }}</td></tr>
        <tr><th>Paid at</th><td>{{ optional($donation->paid_at)->format('d M Y H:i') ?: '—' }}</td></tr>
        <tr><th>Reference</th><td>{{ $donation->payment_reference ?: '—' }}</td></tr>
        <tr><th>Gateway</th><td>{{ $donation->payment_driver ?: '—' }}</td></tr>
    </table>
    @unless ($download ?? false)
        <p class="actions">
            <a href="{{ route('give.receipt', ['donation' => $donation, 'download' => 1]) }}">Download PDF</a>
            ·
            <a href="javascript:window.print()">Print</a>
        </p>
    @endunless
</body>
</html>
