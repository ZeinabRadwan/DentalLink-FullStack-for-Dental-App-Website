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
    $brandName = $product->brand->name ?? ($product->category->name ?? null);
    $short = $product->short_description ?? $product->description ?? null;
    if (is_string($short) && strlen($short) > 110) {
        $short = rtrim(substr($short, 0, 107)).'…';
    }
@endphp
<article class="dl-product-card">
    <a href="{{ $productUrl }}" class="dl-product-card__media">
        @if ($imageUrl)
            <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
        @else
            <span class="dl-product-card__placeholder">{{ mb_substr($product->name, 0, 1) }}</span>
        @endif
    </a>
    <div class="dl-product-card__body">
        @if ($brandName)
            <p class="dl-product-card__brand">{{ $brandName }}</p>
        @endif
        <h3 class="dl-product-card__title">
            <a href="{{ $productUrl }}">{{ $product->name }}</a>
        </h3>
        @if ($short)
            <p class="dl-product-card__desc">{{ $short }}</p>
        @endif
        <a href="{{ $productUrl }}" class="dl-product-card__link">{{ __('View Details') }} <span aria-hidden="true">→</span></a>
    </div>
</article>
