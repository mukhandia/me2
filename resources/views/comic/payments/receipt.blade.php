<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $order->invoice?->number ?: $order->number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; margin: 28px; }
        h1 { font-size: 20px; margin: 0 0 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { text-align: left; padding: 6px 4px; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>{{ __('CoMiC receipt') }}</h1>
    <p>{{ $order->invoice?->number }} · {{ $order->number }}</p>
    <table>
        <tr><th>{{ __('Service') }}</th><td>{{ $order->offering?->name }}</td></tr>
        <tr><th>{{ __('Amount') }}</th><td>{{ $order->currency }} {{ number_format($order->amount) }}</td></tr>
        <tr><th>{{ __('Status') }}</th><td>{{ $order->statusLabel() }}</td></tr>
        <tr><th>{{ __('Method') }}</th><td>{{ $order->driver }}</td></tr>
        @if ($order->paid_at)
            <tr><th>{{ __('Paid') }}</th><td>{{ $order->paid_at->format('Y-m-d') }}</td></tr>
        @endif
        @if ($order->issuedVoucher)
            <tr><th>{{ __('Sponsor code') }}</th><td>{{ $order->issuedVoucher->code }} ({{ $order->issuedVoucher->seats_total }} {{ __('seats') }})</td></tr>
        @endif
        @if ($order->grant?->enrollment_id)
            <tr><th>{{ __('Access') }}</th><td>{{ __('Training enrolment unlocked') }}</td></tr>
        @endif
        @if ($order->grant?->support_request_id)
            <tr><th>{{ __('Access') }}</th><td>{{ __('Consultancy request opened') }}</td></tr>
        @endif
    </table>
    <p style="margin-top: 18px;">{{ __('This purchase is optional. The CoMiC assessment and core resources remain free.') }}</p>
</body>
</html>
