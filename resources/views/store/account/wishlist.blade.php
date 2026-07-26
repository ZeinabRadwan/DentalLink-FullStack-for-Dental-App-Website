@extends('store.layouts.app')

@section('content')
<x-account-shell
    :title="__('Wishlist')"
    :subtitle="__('Products you saved for later purchasing.')"
    aria-labelledby="dl-wishlist-heading"
>
    <div class="dl-account__panel-head">
        <h2 id="dl-wishlist-heading">{{ __('Wishlist') }}</h2>
        <p>{{ __('Items saved to your wishlist.') }}</p>
    </div>

    <div class="dl-account__product-grid">
        @forelse ($products as $p)
            @include('store.partials.product-card', ['product' => $p])
        @empty
            <p class="dl-account__empty">{{ __('Your wishlist is empty.') }}</p>
        @endforelse
    </div>

    @if ($products->hasPages())
        <div class="dl-account__pager">{{ $products->links() }}</div>
    @endif
</x-account-shell>
@endsection
