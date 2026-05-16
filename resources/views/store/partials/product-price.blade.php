@php
    /** @var \App\Models\Product $product */
    $currency = $currency ?? 'EGP';
    $size = $size ?? 'md';
@endphp
<div class="store-price store-price--{{ $size }}">
    @if ($product->hasSalePrice())
        <span class="store-price__compare">{{ number_format($product->compare_at_price, 2) }} {{ $currency }}</span>
        <span class="store-price__current store-price__current--sale">{{ number_format($product->price, 2) }} {{ $currency }}</span>
        @php
            $pct = $product->compare_at_price > 0
                ? (int) round((1 - (float) $product->price / (float) $product->compare_at_price) * 100)
                : 0;
        @endphp
        @if ($pct > 0)
            <span class="store-price__save">Save {{ $pct }}%</span>
        @endif
    @else
        <span class="store-price__current">{{ number_format($product->price, 2) }} {{ $currency }}</span>
    @endif
</div>
