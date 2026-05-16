<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Orders Timeline Report</title>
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
    <h1>Orders Timeline Report</h1>
    <p><strong>Period:</strong> {{ $data['from'] }} to {{ $data['to'] }}</p>
    <table>
        <tr><th>Period</th><th class="number">Orders</th><th class="number">Revenue</th></tr>
        @foreach($data['timeline'] as $row)
            <tr>
                <td>{{ $row['period'] }}</td>
                <td class="number">{{ number_format($row['order_count']) }}</td>
                <td class="number">{{ number_format($row['total_revenue'], 2) }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
