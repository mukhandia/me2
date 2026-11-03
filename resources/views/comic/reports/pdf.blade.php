<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $report['title'] }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; margin: 28px; line-height: 1.45; }
        h1 { font-size: 20px; margin: 0 0 6px; }
        p { margin: 0 0 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 6px 4px; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>{{ $report['title'] }}</h1>
    <p>{{ $report['note'] }}</p>
    <table>
        @foreach ($report['summary'] as $item)
            <tr>
                <th>{{ $item['label'] }}</th>
                <td>{{ $item['value'] }}</td>
            </tr>
        @endforeach
    </table>
    @if ($report['rows'] !== [])
        <table style="margin-top: 18px;">
            <thead>
                <tr>
                    @foreach (array_keys($report['rows'][0]) as $header)
                        <th>{{ __($header) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($report['rows'] as $row)
                    <tr>
                        @foreach ($row as $value)
                            <td>{{ $value }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
