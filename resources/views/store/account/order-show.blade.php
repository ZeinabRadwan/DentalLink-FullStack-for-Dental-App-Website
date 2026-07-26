@extends('store.layouts.app')

@section('content')
<x-account-shell
    :title="__('Orders')"
    :subtitle="__('Order details and purchased items.')"
    aria-labelledby="dl-order-heading"
>
    <div class="dl-account__panel-head">
        <a href="{{ route('account.orders') }}" class="dl-account__back">← {{ __('Back to orders') }}</a>
        <h2 id="dl-order-heading">{{ __('Order') }} {{ $order->order_number }}</h2>
        <p>{{ __('Placed') }} {{ $order->created_at->format('F j, Y') }}. {{ __('Status') }}: {{ $order->status }}</p>
    </div>

    <div class="dl-account__table-wrap">
        <table class="dl-account__table">
            <thead>
                <tr>
                    <th>{{ __('Product') }}</th>
                    <th>{{ __('Qty') }}</th>
                    <th>{{ __('Price') }}</th>
                    <th>{{ __('Total') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td data-label="{{ __('Product') }}">{{ $item->product_name }}</td>
                        <td data-label="{{ __('Qty') }}">{{ $item->quantity }}</td>
                        <td data-label="{{ __('Price') }}">{{ number_format($item->unit_price, 2) }}</td>
                        <td data-label="{{ __('Total') }}">{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="dl-account__totals">
        <p>{{ __('Subtotal') }}: {{ number_format($order->subtotal, 2) }}</p>
        @if ($order->discount_amount > 0)
            <p>{{ __('Discount') }}: -{{ number_format($order->discount_amount, 2) }}</p>
        @endif
        <p class="dl-account__totals-strong">{{ __('Total') }}: {{ number_format($order->total, 2) }} {{ $order->currency }}</p>
    </div>
</x-account-shell>
@endsection
