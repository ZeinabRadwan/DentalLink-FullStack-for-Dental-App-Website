@extends('store.layouts.app')

@section('content')
    @php use Illuminate\Support\Facades\Storage; @endphp
    <header class="store-page-header mb-6">
        <h1 class="store-page-header__title">Your cart</h1>
        <p class="store-page-header__subtitle">{{ $totals['item_count'] }} item(s) ready for checkout</p>
    </header>

    @if($cart->items->isEmpty())
        <div class="store-empty-state">
            <p>Your cart is empty.</p>
            <a href="{{ route('products.index') }}" class="store-btn-cart store-btn-cart--primary">Continue shopping</a>
        </div>
    @else
        <div class="store-cart-layout">
            <div class="store-cart-layout__items">
                <ul class="store-cart-list">
                    @foreach($cart->items as $item)
                        @php
                            $p = $item->product;
                            $price = $item->productVariant?->price ?? $p->price;
                            $lineTotal = $price * $item->quantity;
                            $thumb = $p->media->first();
                            $thumbUrl = $thumb
                                ? ($thumb->disk === 'public' ? asset('storage/'.$thumb->path) : Storage::disk($thumb->disk)->url($thumb->path))
                                : null;
                            $isPremium = $p->isPremium();
                            $isOwned = auth()->check() && $p->wasPurchasedBy(auth()->id());
                        @endphp
                        <li class="store-cart-item {{ $isPremium ? 'store-cart-item--premium' : '' }} {{ $isOwned ? 'store-cart-item--owned' : '' }}">
                            <a href="{{ route('products.show', $p->slug) }}" class="store-cart-item__thumb">
                                @if($thumbUrl)
                                    <img src="{{ $thumbUrl }}" alt="">
                                @endif
                            </a>
                            <div class="store-cart-item__body">
                                <a href="{{ route('products.show', $p->slug) }}" class="store-cart-item__name">{{ $p->name }}</a>
                                <div class="store-cart-item__unit">
                                    @if($p->hasSalePrice())
                                        <span class="store-price__compare">{{ number_format($p->compare_at_price, 2) }}</span>
                                    @endif
                                    <span>{{ number_format($price, 2) }} EGP each</span>
                                </div>
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="store-cart-item__qty-form">
                                    @csrf
                                    @method('PUT')
                                    @include('store.partials.quantity-stepper', [
                                        'name' => 'quantity',
                                        'value' => $item->quantity,
                                        'size' => 'sm',
                                        'id' => 'cart-qty-'.$item->id,
                                    ])
                                    <button type="submit" class="store-cart-item__update">Update</button>
                                </form>
                            </div>
                            <div class="store-cart-item__aside">
                                <p class="store-cart-item__line-total">{{ number_format($lineTotal, 2) }} EGP</p>
                                <form action="{{ route('cart.remove', $item) }}" method="POST" onsubmit="return confirm('Remove this item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="store-cart-item__remove">Remove</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <aside class="store-cart-summary">
                <h2 class="store-cart-summary__title">Order summary</h2>
                <dl class="store-price-breakdown">
                    <div class="store-price-breakdown__row">
                        <dt>Subtotal</dt>
                        <dd>{{ number_format($totals['subtotal'], 2) }} EGP</dd>
                    </div>
                    <div class="store-price-breakdown__row store-price-breakdown__row--total">
                        <dt>Estimated total</dt>
                        <dd>{{ number_format($totals['subtotal'], 2) }} EGP</dd>
                    </div>
                </dl>
                <p class="store-cart-summary__note">Discounts applied at checkout</p>
                <a href="{{ route('checkout.index') }}" class="store-btn-cart store-btn-cart--primary store-btn-cart--block store-btn-cart--lg">Proceed to checkout</a>
                <a href="{{ route('products.index') }}" class="store-cart-summary__continue">Continue shopping</a>
            </aside>
        </div>
    @endif
@endsection
