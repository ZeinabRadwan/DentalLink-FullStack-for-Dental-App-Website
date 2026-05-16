@php
    use Illuminate\Support\Facades\Storage;

    $first = $product->media->first();
    $imageUrl = null;
    if ($first !== null) {
        $imageUrl = $first->disk === 'public'
            ? asset('storage/'.$first->path)
            : Storage::disk($first->disk)->url($first->path);
    }

    $productUrl = route('products.show', $product->slug);
    $isPremium = $product->isPremium();
    $isOwned = auth()->check() && $product->wasPurchasedBy(auth()->id());
    $compact = $compact ?? false;
    $cardClass = 'store-product-card';
    if (! $compact) {
        $cardClass = 'store-card store-card--bordered '.$cardClass;
    } else {
        $cardClass .= ' store-product-card--compact';
    }
    if ($isPremium) {
        $cardClass .= ' store-product-card--premium';
    }
    if ($isOwned) {
        $cardClass .= ' store-product-card--owned';
    }
@endphp
<article class="{{ $cardClass }}">
    <div class="store-product-card__media">
        @include('store.partials.product-badge', ['product' => $product])
        @if ($imageUrl !== null)
            <a href="{{ $productUrl }}" class="store-product-card__image-link">
                <img
                    src="{{ $imageUrl }}"
                    alt="{{ $product->name }}"
                    class="store-product-card__image"
                    loading="lazy"
                    width="480"
                    height="480"
                    decoding="async"
                >
            </a>
        @else
            <a href="{{ $productUrl }}" class="store-product-card__image-link store-product-card__image-link--empty">No image</a>
        @endif
        <div class="store-product-card__wishlist">
            @include('store.partials.wishlist-button', ['product' => $product, 'size' => 'sm'])
        </div>
    </div>

    <div class="store-product-card__body">
        <a href="{{ $productUrl }}" class="store-product-card__title-link">
            <h3 class="store-product-card__title">{{ $product->name }}</h3>
        </a>
        @include('store.partials.product-price', ['product' => $product, 'size' => 'sm'])
        <p class="store-product-card__rating">
            <span>★ {{ $product->reviews_avg_rating ? number_format($product->reviews_avg_rating, 1) : '0.0' }}</span>
            <span class="store-count-pill">{{ (int) ($product->reviews_count ?? 0) }} reviews</span>
        </p>

        <div class="store-product-card__actions">
            @auth
                <form action="{{ route('cart.add') }}" method="POST" class="store-product-card__cart-form">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="store-btn-cart store-btn-cart--primary store-btn-cart--block">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6h15l-1.5 9h-12z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/><path d="M6 6 5 3H2"/></svg>
                        <span>Add to cart</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="store-btn-cart store-btn-cart--primary store-btn-cart--block">Log in to buy</a>
            @endauth
        </div>
    </div>
</article>
