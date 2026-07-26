@extends('store.layouts.app')

@section('content')
<x-account-shell
    :title="__('Orders')"
    :subtitle="__('Track your dental supply orders and past purchases.')"
    aria-labelledby="dl-orders-heading"
>
    <div class="dl-account__panel-head">
        <h2 id="dl-orders-heading">{{ __('Order history') }}</h2>
        <p>{{ __('Your recent orders with Dental Link.') }}</p>
    </div>

    <ul class="dl-account__list">
        @forelse ($orders as $order)
            <li class="dl-account__list-item">
                <div class="dl-account__list-main">
                    <a href="{{ route('account.orders.show', $order) }}" class="dl-account__list-title">
                        {{ $order->order_number }}
                    </a>
                    <p class="dl-account__list-meta">{{ $order->created_at->format('M j, Y') }}</p>
                </div>
                <div class="dl-account__list-side">
                    <span class="dl-account__badge">{{ $order->status }}</span>
                    <p class="dl-account__list-total">{{ number_format($order->total, 2) }} {{ $order->currency }}</p>
                </div>
            </li>
        @empty
            <li class="dl-account__empty">{{ __('No orders yet.') }}</li>
        @endforelse
    </ul>

    @if ($orders->hasPages())
        <div class="dl-account__pager">{{ $orders->links() }}</div>
    @endif
</x-account-shell>
@endsection
