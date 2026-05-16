<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Revenue Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
        .number { text-align: right; }
        h1 { font-size: 18px; }
    </style>
</head>
<body>
    <h1>Revenue Report</h1>
    <p><strong>Period:</strong> {{ $from->format('Y-m-d') }} – {{ $to->format('Y-m-d') }}</p>
    <p><strong>Summary:</strong> {{ $revenue['summary']['order_count'] }} orders, {{ number_format($revenue['summary']['total_revenue'], 2) }} total revenue</p>
    <table>
        <tr><th>Date</th><th class="number">Revenue</th><th class="number">Orders</th></tr>
        @foreach($revenue['by_date'] as $row)
            <tr>
                <td>{{ $row['date'] }}</td>
                <td class="number">{{ number_format($row['total'], 2) }}</td>
                <td class="number">{{ $row['order_count'] }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
