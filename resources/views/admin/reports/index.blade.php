@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Reports & Analytics</h1>

    <form method="GET" class="mb-6 flex flex-wrap gap-2 items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">From</label>
            <input type="date" name="from" value="{{ $from }}" class="rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">To</label>
            <input type="date" name="to" value="{{ $to }}" class="rounded border border-slate-300 px-3 py-2">
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Apply</button>
    </form>

    {{-- Summary cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-slate-500">Orders (period)</p>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($sales['order_count']) }}</p>
            <p class="text-xs text-slate-400">{{ $from }} – {{ $to }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-slate-500">Revenue</p>
            <p class="text-2xl font-bold text-green-700">{{ number_format($sales['total_revenue'], 2) }}</p>
            <p class="text-xs text-slate-400">AOV: {{ number_format($sales['average_order_value'], 2) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-slate-500">Inventory alerts</p>
            <p class="text-2xl font-bold {{ $inventoryAlerts['total_count'] > 0 ? 'text-amber-600' : 'text-slate-600' }}">{{ $inventoryAlerts['total_count'] }}</p>
            <p class="text-xs text-slate-400">Low/out of stock</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 flex flex-col justify-center">
            <p class="text-sm text-slate-500 mb-2">Export</p>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.reports.export.excel', ['type' => 'sales'] + request()->query()) }}" class="text-sm px-3 py-1.5 bg-emerald-100 text-emerald-800 rounded hover:bg-emerald-200">Excel</a>
                <a href="{{ route('admin.reports.export.pdf', ['type' => 'sales'] + request()->query()) }}" class="text-sm px-3 py-1.5 bg-red-100 text-red-800 rounded hover:bg-red-200">PDF</a>
            </div>
        </div>
    </div>

    {{-- Revenue over time chart --}}
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-slate-800">Revenue over time</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.reports.export.excel', ['type' => 'revenue'] + request()->query()) }}" class="text-sm px-2 py-1 bg-slate-100 rounded hover:bg-slate-200">Excel</a>
                <a href="{{ route('admin.reports.export.pdf', ['type' => 'revenue'] + request()->query()) }}" class="text-sm px-2 py-1 bg-slate-100 rounded hover:bg-slate-200">PDF</a>
            </div>
        </div>
        <div class="h-64">
            <canvas id="chartRevenue" aria-label="Revenue by date"></canvas>
        </div>
    </div>

    {{-- Orders timeline chart --}}
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-slate-800">Orders timeline</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.reports.export.excel', ['type' => 'orders-timeline'] + request()->query()) }}" class="text-sm px-2 py-1 bg-slate-100 rounded hover:bg-slate-200">Excel</a>
                <a href="{{ route('admin.reports.export.pdf', ['type' => 'orders-timeline'] + request()->query()) }}" class="text-sm px-2 py-1 bg-slate-100 rounded hover:bg-slate-200">PDF</a>
            </div>
        </div>
        <div class="h-64">
            <canvas id="chartOrders" aria-label="Orders by date"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Top products --}}
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-slate-800">Top products</h2>
                <div class="flex gap-2">
                    <a href="{{ route('admin.reports.export.excel', ['type' => 'top-products'] + request()->query()) }}" class="text-sm px-2 py-1 bg-slate-100 rounded hover:bg-slate-200">Excel</a>
                    <a href="{{ route('admin.reports.export.pdf', ['type' => 'top-products'] + request()->query()) }}" class="text-sm px-2 py-1 bg-slate-100 rounded hover:bg-slate-200">PDF</a>
                </div>
            </div>
            <div class="h-64">
                <canvas id="chartTopProducts" aria-label="Top products"></canvas>
            </div>
            <table class="w-full mt-4 text-sm">
                <thead>
                    <tr class="border-b text-left text-slate-500">
                        <th class="py-2">Product</th>
                        <th class="py-2 text-right">Qty</th>
                        <th class="py-2 text-right">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topProducts['items'] as $row)
                        <tr class="border-b border-slate-100">
                            <td class="py-2">{{ Str::limit($row['product_name'], 30) }}</td>
                            <td class="py-2 text-right">{{ number_format($row['total_quantity']) }}</td>
                            <td class="py-2 text-right">{{ number_format($row['total_revenue'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-4 text-slate-400 text-center">No data in period</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Top clinics --}}
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-slate-800">Top clinics</h2>
                <div class="flex gap-2">
                    <a href="{{ route('admin.reports.export.excel', ['type' => 'top-clinics'] + request()->query()) }}" class="text-sm px-2 py-1 bg-slate-100 rounded hover:bg-slate-200">Excel</a>
                    <a href="{{ route('admin.reports.export.pdf', ['type' => 'top-clinics'] + request()->query()) }}" class="text-sm px-2 py-1 bg-slate-100 rounded hover:bg-slate-200">PDF</a>
                </div>
            </div>
            <div class="h-64">
                <canvas id="chartTopClinics" aria-label="Top clinics"></canvas>
            </div>
            <table class="w-full mt-4 text-sm">
                <thead>
                    <tr class="border-b text-left text-slate-500">
                        <th class="py-2">Clinic</th>
                        <th class="py-2 text-right">Orders</th>
                        <th class="py-2 text-right">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topClinics['items'] as $row)
                        <tr class="border-b border-slate-100">
                            <td class="py-2">{{ Str::limit($row['clinic_name'], 25) }}</td>
                            <td class="py-2 text-right">{{ number_format($row['order_count']) }}</td>
                            <td class="py-2 text-right">{{ number_format($row['total_revenue'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-4 text-slate-400 text-center">No data in period</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Inventory alerts --}}
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-slate-800">Inventory alerts</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.reports.export.excel', ['type' => 'inventory-alerts']) }}" class="text-sm px-2 py-1 bg-slate-100 rounded hover:bg-slate-200">Excel</a>
                <a href="{{ route('admin.reports.export.pdf', ['type' => 'inventory-alerts']) }}" class="text-sm px-2 py-1 bg-slate-100 rounded hover:bg-slate-200">PDF</a>
            </div>
        </div>
        <p class="text-sm text-slate-500 mb-2">Threshold: {{ $inventoryAlerts['threshold'] }} (low/out of stock)</p>
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b text-left text-slate-500">
                    <th class="py-2">Type</th>
                    <th class="py-2">Name / SKU</th>
                    <th class="py-2 text-right">Stock</th>
                    <th class="py-2">Alert</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inventoryAlerts['products'] as $p)
                    <tr class="border-b border-slate-100">
                        <td class="py-2">Product</td>
                        <td class="py-2">{{ $p['name'] }} {{ $p['sku'] ? '(' . $p['sku'] . ')' : '' }}</td>
                        <td class="py-2 text-right">{{ $p['stock_quantity'] }}</td>
                        <td class="py-2"><span class="px-2 py-0.5 rounded text-xs {{ $p['alert'] === 'out_of_stock' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800' }}">{{ $p['alert'] === 'out_of_stock' ? 'Out of stock' : 'Low stock' }}</span></td>
                    </tr>
                @endforeach
                @foreach($inventoryAlerts['variants'] as $v)
                    <tr class="border-b border-slate-100">
                        <td class="py-2">Variant</td>
                        <td class="py-2">{{ $v['product_name'] ?? '' }} – {{ $v['name'] }} {{ $v['sku'] ? '(' . $v['sku'] . ')' : '' }}</td>
                        <td class="py-2 text-right">{{ $v['stock_quantity'] }}</td>
                        <td class="py-2"><span class="px-2 py-0.5 rounded text-xs {{ $v['alert'] === 'out_of_stock' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800' }}">{{ $v['alert'] === 'out_of_stock' ? 'Out of stock' : 'Low stock' }}</span></td>
                    </tr>
                @endforeach
                @if($inventoryAlerts['total_count'] === 0)
                    <tr><td colspan="4" class="py-4 text-slate-400 text-center">No inventory alerts</td></tr>
                @endif
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const revenueData = @json($revenue['by_date']);
            const ordersData = @json($ordersTimeline['timeline']);
            const topProducts = @json($topProducts['items']);
            const topClinics = @json($topClinics['items']);

            if (revenueData.length) {
                new Chart(document.getElementById('chartRevenue'), {
                    type: 'line',
                    data: {
                        labels: revenueData.map(d => d.date),
                        datasets: [{ label: 'Revenue', data: revenueData.map(d => d.total), borderColor: '#059669', backgroundColor: 'rgba(5, 150, 105, 0.1)', fill: true, tension: 0.2 }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
                });
            }

            if (ordersData.length) {
                new Chart(document.getElementById('chartOrders'), {
                    type: 'bar',
                    data: {
                        labels: ordersData.map(d => d.period),
                        datasets: [
                            { label: 'Orders', data: ordersData.map(d => d.order_count), backgroundColor: 'rgba(30, 41, 59, 0.8)' },
                            { label: 'Revenue', data: ordersData.map(d => d.total_revenue), backgroundColor: 'rgba(5, 150, 105, 0.6)', yAxisID: 'y1' }
                        ]
                    },
                    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true }, y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } } } }
                });
            }

            if (topProducts.length) {
                new Chart(document.getElementById('chartTopProducts'), {
                    type: 'bar',
                    data: {
                        labels: topProducts.map(p => (p.product_name || '').substring(0, 20)),
                        datasets: [{ label: 'Quantity sold', data: topProducts.map(p => p.total_quantity), backgroundColor: 'rgba(99, 102, 241, 0.7)' }]
                    },
                    options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true } } }
                });
            }

            if (topClinics.length) {
                new Chart(document.getElementById('chartTopClinics'), {
                    type: 'bar',
                    data: {
                        labels: topClinics.map(c => (c.clinic_name || '').substring(0, 20)),
                        datasets: [{ label: 'Revenue', data: topClinics.map(c => c.total_revenue), backgroundColor: 'rgba(245, 158, 11, 0.7)' }]
                    },
                    options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true } } }
                });
            }
        });
    </script>
@endsection
