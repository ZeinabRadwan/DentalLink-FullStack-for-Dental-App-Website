@extends('store.layouts.app')

@section('content')
    @php
        use Illuminate\Support\Facades\Storage;

        $galleryItems = $product->media->map(function ($m) use ($product) {
            $src = $m->disk === 'public'
                ? asset('storage/'.$m->path)
                : Storage::disk($m->disk)->url($m->path);

            return [
                'src' => $src,
                'alt' => $m->alt !== null && $m->alt !== '' ? $m->alt : $product->name,
            ];
        })->values();

        $isPremium = $product->isPremium();
        $isOwned = auth()->check() && $product->wasPurchasedBy(auth()->id());
    @endphp
    <nav class="store-breadcrumb text-sm text-slate-500 mb-4">
        <a href="{{ route('products.index') }}" class="hover:underline">Products</a>
        @if($product->category)
            <span class="mx-1">/</span>
            <a href="{{ route('products.index', ['category_slug' => $product->category->slug]) }}" class="hover:underline">{{ $product->category->name }}</a>
        @endif
        <span class="mx-1">/</span>
        <span class="text-slate-800">{{ $product->name }}</span>
    </nav>

    <div class="store-product-detail {{ $isPremium ? 'store-product-detail--premium' : '' }} {{ $isOwned ? 'store-product-detail--owned' : '' }}">
        <div class="store-product-detail__gallery">
            @if($galleryItems->isNotEmpty())
                <div
                    class="store-product-gallery"
                    data-product-gallery
                    data-gallery-slides='@json($galleryItems)'
                >
                    <div class="store-product-gallery__stage" data-gallery-stage>
                        @include('store.partials.product-badge', ['product' => $product])
                        <img
                            src="{{ $galleryItems->first()['src'] }}"
                            alt="{{ $galleryItems->first()['alt'] }}"
                            data-gallery-main
                            width="800"
                            height="800"
                            decoding="async"
                            fetchpriority="high"
                            draggable="false"
                        >
                        @if($galleryItems->count() > 1)
                            <button type="button" data-gallery-prev class="store-product-gallery__nav store-product-gallery__nav--prev" aria-label="Previous image">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd"/></svg>
                            </button>
                            <button type="button" data-gallery-next class="store-product-gallery__nav store-product-gallery__nav--next" aria-label="Next image">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg>
                            </button>
                            <div class="store-product-gallery__counter" data-gallery-counter aria-live="polite">1 / {{ $galleryItems->count() }}</div>
                        @endif
                    </div>
                    @if($galleryItems->count() > 1)
                        <div class="store-product-gallery__thumbs" role="tablist" aria-label="Product gallery thumbnails">
                            @foreach($galleryItems as $idx => $item)
                                <button
                                    type="button"
                                    role="tab"
                                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                    data-gallery-index="{{ $idx }}"
                                    data-gallery-thumb
                                    data-gallery-src="{{ $item['src'] }}"
                                    data-gallery-alt="{{ $item['alt'] }}"
                                    class="store-product-gallery__thumb {{ $idx === 0 ? 'is-active' : '' }}"
                                    aria-label="Show image {{ $idx + 1 }} of {{ $galleryItems->count() }}"
                                >
                                    <img src="{{ $item['src'] }}" alt="" loading="lazy" width="64" height="64" decoding="async">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="store-product-gallery__empty">
                    <span>No photos yet</span>
                </div>
            @endif
        </div>

        <div class="store-product-detail__info">
            <h1 class="store-product-detail__title">{{ $product->name }}</h1>
            @include('store.partials.product-price', ['product' => $product, 'size' => 'lg'])

            @if($product->short_description)
                <p class="store-product-detail__short">{{ $product->short_description }}</p>
            @endif

            <div class="store-product-actions">
                @auth
                    <form action="{{ route('cart.add') }}" method="POST" class="store-product-actions__cart">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <label class="store-product-actions__qty-label">Quantity</label>
                        @include('store.partials.quantity-stepper', ['name' => 'quantity', 'value' => 1, 'size' => 'lg'])
                        <button type="submit" class="store-btn-cart store-btn-cart--primary store-btn-cart--lg">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6h15l-1.5 9h-12z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/><path d="M6 6 5 3H2"/></svg>
                            <span>Add to cart</span>
                        </button>
                    </form>
                @else
                    <p class="store-product-actions__login-hint"><a href="{{ route('login') }}" class="store-inline-link">Log in</a> to add items to your cart.</p>
                @endauth

                <div class="store-product-actions__secondary">
                    @include('store.partials.wishlist-button', ['product' => $product, 'size' => 'lg', 'showLabel' => true, 'extraClass' => 'store-wishlist-btn--secondary'])
                </div>
            </div>

            @if($product->description)
                <div class="store-product-detail__description">
                    <h2>Description</h2>
                    <div class="store-product-detail__description-body">{!! nl2br(e($product->description)) !!}</div>
                </div>
            @endif
        </div>
    </div>

    @if($reviews->isNotEmpty())
        <section class="store-section mt-12 pt-8 border-t border-slate-200">
            <h2 class="store-section__title">Reviews</h2>
            <ul class="store-review-list">
                @foreach($reviews as $r)
                    <li class="store-review-list__item">
                        <span class="font-medium">{{ $r->user->name ?? 'Guest' }}</span>
                        <span class="text-amber-500">★ {{ $r->rating }}</span>
                        <span class="text-slate-500 text-sm">{{ $r->created_at->diffForHumans() }}</span>
                        @if($r->body)<p class="w-full text-slate-600">{{ $r->body }}</p>@endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if($related->isNotEmpty())
        <section class="store-section mt-12 pt-8 border-t border-slate-200">
            <h2 class="store-section__title">Related products</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($related as $p)
                    @include('store.partials.product-card', ['product' => $p])
                @endforeach
            </div>
        </section>
    @endif
@endsection

@push('scripts')
<script>
(function () {
    var root = document.querySelector('[data-product-gallery]');
    if (!root) return;

    var raw = root.getAttribute('data-gallery-slides');
    var slides = [];
    try { slides = raw ? JSON.parse(raw) : []; } catch (e) { return; }
    if (!slides.length) return;

    var main = root.querySelector('[data-gallery-main]');
    var stage = root.querySelector('[data-gallery-stage]');
    var counter = root.querySelector('[data-gallery-counter]');
    var btnPrev = root.querySelector('[data-gallery-prev]');
    var btnNext = root.querySelector('[data-gallery-next]');
    var thumbs = root.querySelectorAll('[data-gallery-thumb]');
    if (!main) return;

    var idx = 0;
    function clampIndex(i) {
        var n = slides.length;
        return n === 0 ? 0 : ((i % n) + n) % n;
    }
    function render() {
        var s = slides[idx];
        if (!s || !s.src) return;
        main.src = s.src;
        main.alt = s.alt || '';
        thumbs.forEach(function (btn, i) {
            var on = i === idx;
            btn.setAttribute('aria-selected', on ? 'true' : 'false');
            btn.classList.toggle('is-active', on);
        });
        if (counter) counter.textContent = (idx + 1) + ' / ' + slides.length;
    }
    function goTo(i) { idx = clampIndex(i); render(); }
    function prev() { goTo(idx - 1); }
    function next() { goTo(idx + 1); }
    if (slides.length <= 1) return;
    if (btnPrev) btnPrev.addEventListener('click', function (e) { e.preventDefault(); prev(); });
    if (btnNext) btnNext.addEventListener('click', function (e) { e.preventDefault(); next(); });
    thumbs.forEach(function (btn, i) { btn.addEventListener('click', function () { goTo(i); }); });
    if (stage) {
        stage.setAttribute('tabindex', '0');
        stage.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') { e.preventDefault(); prev(); }
            else if (e.key === 'ArrowRight') { e.preventDefault(); next(); }
        });
        var touchStartX = null, touchStartY = null;
        stage.addEventListener('touchstart', function (e) {
            if (!e.changedTouches || !e.changedTouches.length) return;
            touchStartX = e.changedTouches[0].screenX;
            touchStartY = e.changedTouches[0].screenY;
        }, { passive: true });
        stage.addEventListener('touchend', function (e) {
            if (touchStartX === null || !e.changedTouches || !e.changedTouches.length) return;
            var dx = e.changedTouches[0].screenX - touchStartX;
            var dy = e.changedTouches[0].screenY - touchStartY;
            touchStartX = null; touchStartY = null;
            if (Math.abs(dx) < 48 || Math.abs(dx) < Math.abs(dy)) return;
            if (dx < 0) next(); else prev();
        }, { passive: true });
    }
})();
</script>
@endpush
