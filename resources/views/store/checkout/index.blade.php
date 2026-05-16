@extends('store.layouts.app')

@section('content')
    @php
        $originalSubtotal = $discountTotals['subtotal'];
        $totalDiscount = $discountTotals['total_discount'] ?? 0;
        $finalTotal = $discountTotals['total'] ?? max(0, $originalSubtotal - $totalDiscount);
        $hasDiscount = $totalDiscount > 0;
    @endphp

    <header class="store-page-header mb-6">
        <h1 class="store-page-header__title">Checkout</h1>
        <p class="store-page-header__subtitle">Review your order and complete payment details</p>
    </header>

    <div class="store-checkout-layout">
        <form action="{{ route('checkout.store') }}" method="POST" class="store-checkout-form">
            @csrf

            <section class="store-checkout-section">
                <h2 class="store-checkout-section__title">Shipping address</h2>
                <input type="text" name="shipping_address[street]" value="{{ old('shipping_address.street') }}" placeholder="Street address" class="store-field">
                <div class="store-checkout-grid store-checkout-grid--2">
                    <input type="text" name="shipping_address[city]" value="{{ old('shipping_address.city') }}" placeholder="City" class="store-field">
                    <input type="text" name="shipping_address[state]" value="{{ old('shipping_address.state') }}" placeholder="State / Region" class="store-field">
                </div>
                <div class="store-checkout-grid store-checkout-grid--2">
                    <input type="text" name="shipping_address[country]" value="{{ old('shipping_address.country') }}" placeholder="Country" class="store-field">
                    <input type="text" name="shipping_address[postal_code]" value="{{ old('shipping_address.postal_code') }}" placeholder="Postal code" class="store-field">
                </div>
            </section>

            <section class="store-checkout-section">
                <h2 class="store-checkout-section__title">Contact &amp; notes</h2>
                <label class="store-field-label" for="customer_phone">Phone</label>
                <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone) }}" class="store-field">
                <label class="store-field-label" for="coupon_code">Coupon code</label>
                <input type="text" id="coupon_code" name="coupon_code" value="{{ old('coupon_code') }}" class="store-field" placeholder="Enter code if you have one">
                <label class="store-field-label" for="notes">Order notes</label>
                <textarea id="notes" name="notes" rows="3" class="store-field store-field--textarea" placeholder="Optional delivery instructions">{{ old('notes') }}</textarea>
            </section>

            <button type="submit" class="store-btn-cart store-btn-cart--primary store-btn-cart--lg store-checkout-form__submit">Place order</button>
        </form>

        <aside class="store-checkout-summary">
            <h2 class="store-checkout-summary__title">Price summary</h2>

            @if($cart->items->isNotEmpty())
                <ul class="store-checkout-items">
                    @foreach($cart->items as $item)
                        @php
                            $p = $item->product;
                            $unit = $item->productVariant?->price ?? $p->price;
                            $line = $unit * $item->quantity;
                        @endphp
                        <li class="store-checkout-items__row">
                            <span class="store-checkout-items__name">{{ $p->name }} × {{ $item->quantity }}</span>
                            <span class="store-checkout-items__price">{{ number_format($line, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            <dl class="store-price-breakdown store-price-breakdown--checkout">
                <div class="store-price-breakdown__row">
                    <dt>Original subtotal</dt>
                    <dd>{{ number_format($originalSubtotal, 2) }} EGP</dd>
                </div>
                @if($hasDiscount)
                    @if(($discountTotals['offer_discount'] ?? 0) > 0)
                        <div class="store-price-breakdown__row store-price-breakdown__row--discount">
                            <dt>Offer savings</dt>
                            <dd>−{{ number_format($discountTotals['offer_discount'], 2) }} EGP</dd>
                        </div>
                    @endif
                    @if(($discountTotals['coupon_discount'] ?? 0) > 0)
                        <div class="store-price-breakdown__row store-price-breakdown__row--discount">
                            <dt>Coupon savings</dt>
                            <dd>−{{ number_format($discountTotals['coupon_discount'], 2) }} EGP</dd>
                        </div>
                    @endif
                    <div class="store-price-breakdown__row store-price-breakdown__row--discount-total">
                        <dt>Total savings</dt>
                        <dd>−{{ number_format($totalDiscount, 2) }} EGP</dd>
                    </div>
                @endif
                <div class="store-price-breakdown__row store-price-breakdown__row--total">
                    <dt>Order total</dt>
                    <dd>{{ number_format($finalTotal, 2) }} EGP</dd>
                </div>
            </dl>

            @if(!empty($discountTotals['message']))
                <p class="store-checkout-summary__coupon-msg">{{ $discountTotals['message'] }}</p>
            @endif

            <p class="store-checkout-summary__secure">Prices in EGP. Taxes and shipping may apply on final invoice.</p>
        </aside>
    </div>
@endsection
