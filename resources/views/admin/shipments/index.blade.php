@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Shipping & Logistics</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-slate-500">Total shipments</p>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-slate-500">Pending</p>
            <p class="text-2xl font-bold text-amber-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-slate-500">In transit</p>
            <p class="text-2xl font-bold text-blue-600">{{ $stats['in_transit'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-slate-500">Delivered</p>
            <p class="text-2xl font-bold text-green-600">{{ $stats['delivered'] }}</p>
        </div>
    </div>

    <div class="flex flex-wrap gap-4 mb-4">
        <a href="{{ route('admin.shipments.create') }}" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Create shipment</a>
        <a href="{{ route('admin.couriers.index') }}" class="px-4 py-2 bg-slate-200 text-slate-800 rounded hover:bg-slate-300">Manage couriers</a>
    </div>

    <form method="GET" class="mb-6 flex flex-wrap gap-2 items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">Status</label>
            <select name="status" class="rounded border border-slate-300 px-3 py-2">
                <option value="">All</option>
                @foreach(\App\Models\Shipment::STATUSES as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Order number</label>
            <input type="text" name="order_number" value="{{ request('order_number') }}" placeholder="Order #" class="rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Tracking</label>
            <input type="text" name="tracking" value="{{ request('tracking') }}" placeholder="Tracking number" class="rounded border border-slate-300 px-3 py-2">
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Filter</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">ID / Order</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Carrier</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Tracking</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Status</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Shipped / Delivered</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($shipments as $s)
                    <tr>
                        <td class="px-4 py-2">
                            <span class="text-slate-500">#{{ $s->id }}</span>
                            <br>
                            <a href="{{ route('admin.orders.show', $s->order) }}" class="text-slate-800 hover:underline">{{ $s->order->order_number ?? '—' }}</a>
                        </td>
                        <td class="px-4 py-2">{{ $s->carrierName() }}</td>
                        <td class="px-4 py-2">
                            @if($s->trackingUrl())
                                <a href="{{ $s->trackingUrl() }}" target="_blank" rel="noopener" class="text-blue-600 hover:underline">{{ $s->tracking_number }}</a>
                            @else
                                {{ $s->tracking_number ?? '—' }}
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-0.5 rounded text-xs font-medium
                                @if($s->status === 'delivered') bg-green-100 text-green-800
                                @elseif($s->status === 'pending') bg-amber-100 text-amber-800
                                @elseif(in_array($s->status, ['in_transit', 'picked', 'out_for_delivery'])) bg-blue-100 text-blue-800
                                @else bg-slate-100 text-slate-800
                                @endif
                            ">{{ ucfirst(str_replace('_', ' ', $s->status)) }}</span>
                        </td>
                        <td class="px-4 py-2 text-sm text-slate-600">
                            @if($s->shipped_at) {{ $s->shipped_at->format('Y-m-d') }} @else — @endif
                            / @if($s->delivered_at) {{ $s->delivered_at->format('Y-m-d') }} @else — @endif
                        </td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.shipments.show', $s) }}" class="text-slate-600 hover:underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">No shipments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($shipments->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $shipments->links() }}</div>
        @endif
    </div>
@endsection
