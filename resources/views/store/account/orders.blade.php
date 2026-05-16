@extends('store.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-4">Order history</h1>
    <ul class="space-y-4">
        @forelse($orders as $order)
            <li class="bg-white rounded border border-slate-200 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <a href="{{ route('account.orders.show', $order) }}" class="font-medium text-slate-800 hover:underline">{{ $order->order_number }}</a>
                        <p class="text-sm text-slate-500">{{ $order->created_at->format('M j, Y') }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded text-sm">{{ $order->status }}</span>
                </div>
                <p class="text-slate-600 mt-1">Total: {{ number_format($order->total, 2) }} {{ $order->currency }}</p>
            </li>
        @empty
            <li class="text-slate-500">No orders yet.</li>
        @endforelse
    </ul>
    <div class="mt-4">{{ $orders->links() }}</div>
@endsection
