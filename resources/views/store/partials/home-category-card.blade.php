@php
    /** @var \App\Models\Category $cat */
    $catImage = $cat->displayImageUrl();
@endphp
<a href="{{ route('products.index', ['category_slug' => $cat->slug]) }}" class="store-home-category-card">
    <div class="store-home-category-card__media">
        @if ($catImage)
            <img
                src="{{ $catImage }}"
                alt="{{ $cat->name }}"
                class="store-home-category-card__image"
                loading="lazy"
                decoding="async"
            >
        @else
            <div class="store-home-category-card__placeholder" aria-hidden="true">
                <span class="store-home-category-card__initial">{{ mb_strtoupper(mb_substr($cat->name, 0, 1)) }}</span>
            </div>
        @endif
        <span class="store-home-category-card__shade" aria-hidden="true"></span>
    </div>
    <div class="store-home-category-card__body">
        <h3 class="store-home-category-card__name">{{ $cat->name }}</h3>
        <p class="store-home-category-card__meta">
            <span class="store-count-pill">{{ (int) $cat->products_count }} products</span>
        </p>
    </div>
</a>
