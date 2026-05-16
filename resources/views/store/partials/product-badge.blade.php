@php
    /** @var \App\Models\Product $product */
    $isPremium = $product->isPremium();
    $secondaryLabel = $product->secondaryBadgeLabel();
    $isOwned = auth()->check() && $product->wasPurchasedBy(auth()->id());
@endphp
@if ($isPremium || $secondaryLabel || $isOwned)
    <div class="store-product-badges">
        @if ($isPremium)
            <span class="store-product-badge store-product-badge--premium">Best Selling</span>
        @endif
        @if ($secondaryLabel)
            <span class="store-product-badge store-product-badge--accent">{{ $secondaryLabel }}</span>
        @endif
        @if ($isOwned)
            <span class="store-product-badge store-product-badge--owned">Owned</span>
        @endif
    </div>
@endif
