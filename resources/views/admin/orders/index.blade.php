@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Orders</h1>

    <form method="GET" class="mb-4 flex flex-wrap gap-2 items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">Status</label>
            <select name="status" class="rounded border border-slate-300 px-3 py-2">
                <option value="">All</option>
                @foreach(\App\Models\Order::STATUS_FLOW as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Order #</label>
            <input type="text" name="order_number" value="{{ request('order_number') }}" placeholder="Order number" class="rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Customer</label>
            <input type="text" name="customer" value="{{ request('customer') }}" placeholder="Email or name" class="rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">From</label>
            <input type="date" name="from" value="{{ request('from') }}" class="rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">To</label>
            <input type="date" name="to" value="{{ request('to') }}" class="rounded border border-slate-300 px-3 py-2">
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Filter</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Order #</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Customer</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Status</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Total</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Date</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($orders as $order)
                    <tr>
                        <td class="px-4 py-2 font-mono text-sm">{{ $order->order_number }}</td>
                        <td class="px-4 py-2">{{ $order->customer_email ?? $order->user?->email ?? '—' }}</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-0.5 rounded text-xs font-medium
                                @if($order->status === 'cancelled') bg-red-100 text-red-800
                                @elseif($order->status === 'completed' || $order->status === 'delivered') bg-green-100 text-green-800
                                @else bg-slate-100 text-slate-800
                                @endif
                            ">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td class="px-4 py-2">{{ number_format($order->total, 2) }} {{ $order->currency }}</td>
                        <td class="px-4 py-2 text-slate-500">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-2 border-t border-slate-200">{{ $orders->links() }}</div>
    </div>
@endsection
