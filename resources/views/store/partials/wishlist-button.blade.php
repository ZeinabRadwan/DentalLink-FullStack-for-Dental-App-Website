@php
    $productId = $product->id;
    $inWishlist = auth()->check() && in_array($productId, $wishlistProductIds ?? [], true);
    $size = $size ?? 'md';
    $class = trim('store-wishlist-btn store-wishlist-btn--' . $size . ($inWishlist ? ' is-active' : '') . ' ' . ($extraClass ?? ''));
@endphp
<button
    type="button"
    class="{{ $class }}"
    data-wishlist-btn
    data-product-id="{{ $productId }}"
    aria-pressed="{{ $inWishlist ? 'true' : 'false' }}"
    aria-label="{{ $inWishlist ? 'Remove from wishlist' : 'Add to wishlist' }}"
    title="{{ $inWishlist ? 'Remove from wishlist' : 'Add to wishlist' }}"
>
    @if (!empty($showLabel))
        <span class="store-wishlist-btn__label" data-wishlist-label>{{ $inWishlist ? 'In wishlist' : 'Add to wishlist' }}</span>
    @endif
    <svg class="store-wishlist-btn__icon store-wishlist-btn__icon--outline" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
    </svg>
    <svg class="store-wishlist-btn__icon store-wishlist-btn__icon--filled" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
    </svg>
</button>
