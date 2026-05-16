@extends('store.layouts.app')

@section('content')
    <a href="{{ route('account.orders') }}" class="text-sm text-slate-600 hover:underline mb-4 inline-block">Back to orders</a>
    <h1 class="text-2xl font-bold text-slate-800 mb-4">Order {{ $order->order_number }}</h1>
    <p class="text-slate-500">Placed {{ $order->created_at->format('F j, Y') }}. Status: {{ $order->status }}</p>

    <div class="mt-6 bg-white rounded border border-slate-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left p-3">Product</th>
                    <th class="text-right p-3">Qty</th>
                    <th class="text-right p-3">Price</th>
                    <th class="text-right p-3">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr class="border-t border-slate-100">
                        <td class="p-3">{{ $item->product_name }}</td>
                        <td class="p-3 text-right">{{ $item->quantity }}</td>
                        <td class="p-3 text-right">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="p-3 text-right">{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4 text-right">
        <p>Subtotal: {{ number_format($order->subtotal, 2) }}</p>
        @if($order->discount_amount > 0)
            <p>Discount: -{{ number_format($order->discount_amount, 2) }}</p>
        @endif
        <p class="font-bold">Total: {{ number_format($order->total, 2) }} {{ $order->currency }}</p>
    </div>
@endsection
