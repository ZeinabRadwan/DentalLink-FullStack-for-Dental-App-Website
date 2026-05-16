<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
        h1 { font-size: 18px; }
    </style>
</head>
<body>
    <h1>Sales Report</h1>
    <p><strong>Period:</strong> {{ $from->format('Y-m-d') }} to {{ $to->format('Y-m-d') }}</p>
    <table>
        <tr><th>Metric</th><th>Value</th></tr>
        <tr><td>Order count</td><td>{{ number_format($sales['order_count']) }}</td></tr>
        <tr><td>Total revenue</td><td>{{ number_format($sales['total_revenue'], 2) }}</td></tr>
        <tr><td>Average order value</td><td>{{ number_format($sales['average_order_value'], 2) }}</td></tr>
    </table>
</body>
</html>
