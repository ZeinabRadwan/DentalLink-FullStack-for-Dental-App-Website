<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inventory Alerts Report</title>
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
    <h1>Inventory Alerts Report</h1>
    <p><strong>Low stock threshold:</strong> {{ $data['threshold'] }}</p>
    <table>
        <tr><th>Type</th><th>Name</th><th>SKU</th><th class="number">Stock</th><th>Alert</th></tr>
        @foreach($data['products'] as $p)
            <tr>
                <td>Product</td>
                <td>{{ $p['name'] }}</td>
                <td>{{ $p['sku'] ?? '—' }}</td>
                <td class="number">{{ $p['stock_quantity'] }}</td>
                <td>{{ $p['alert'] === 'out_of_stock' ? 'Out of stock' : 'Low stock' }}</td>
            </tr>
        @endforeach
        @foreach($data['variants'] as $v)
            <tr>
                <td>Variant</td>
                <td>{{ ($v['product_name'] ?? '') }} – {{ $v['name'] }}</td>
                <td>{{ $v['sku'] ?? '—' }}</td>
                <td class="number">{{ $v['stock_quantity'] }}</td>
                <td>{{ $v['alert'] === 'out_of_stock' ? 'Out of stock' : 'Low stock' }}</td>
            </tr>
        @endforeach
    </table>
    @if($data['total_count'] === 0)
        <p>No inventory alerts.</p>
    @endif
</body>
</html>
