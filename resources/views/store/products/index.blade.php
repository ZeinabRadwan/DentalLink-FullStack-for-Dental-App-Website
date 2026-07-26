@extends('store.layouts.app')

@section('content')
@php
    $hasFilters = request()->filled('search')
        || request()->filled('category_id')
        || request()->filled('brand_id')
        || (request()->filled('sort') && request('sort') !== 'sort_order');
@endphp

<div class="dl-catalog">
    <header class="dl-catalog__hero">
        <div class="dl-catalog__hero-copy">
            <p class="dl-catalog__eyebrow">{{ __('Catalog') }}</p>
            <h1 class="dl-catalog__title">{{ __('Products') }}</h1>
            <p class="dl-catalog__sub">{{ __('Curated solutions from our official distribution partners.') }}</p>
        </div>
        <div class="dl-catalog__hero-meta" aria-live="polite">
            <span class="dl-catalog__count">{{ $products->total() }}</span>
            <span class="dl-catalog__count-label">{{ __('Products') }}</span>
        </div>
    </header>

    <form method="GET" class="dl-catalog__filters" role="search">
        <div class="dl-catalog__field dl-catalog__field--search">
            <label class="dl-catalog__label" for="catalog-search">{{ __('Search') }}</label>
            <div class="dl-catalog__input-wrap">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input id="catalog-search" type="search" name="search" value="{{ request('search') }}" placeholder="{{ __('Search products, SKU or brand') }}" class="dl-catalog__input">
            </div>
        </div>
        <div class="dl-catalog__field">
            <label class="dl-catalog__label" for="catalog-category">{{ __('Category') }}</label>
            <select id="catalog-category" name="category_id" class="dl-catalog__input">
                <option value="">{{ __('All') }}</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="dl-catalog__field">
            <label class="dl-catalog__label" for="catalog-brand">{{ __('Brand') }}</label>
            <select id="catalog-brand" name="brand_id" class="dl-catalog__input">
                <option value="">{{ __('All') }}</option>
                @foreach ($brands as $b)
                    <option value="{{ $b->id }}" @selected(request('brand_id') == $b->id)>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="dl-catalog__field">
            <label class="dl-catalog__label" for="catalog-sort">{{ __('Sort') }}</label>
            <select id="catalog-sort" name="sort" class="dl-catalog__input">
                <option value="sort_order" @selected(request('sort', 'sort_order') === 'sort_order')>{{ __('Featured') }}</option>
                <option value="name" @selected(request('sort') === 'name')>{{ __('Name') }}</option>
                <option value="created_at" @selected(request('sort') === 'created_at')>{{ __('Newest') }}</option>
            </select>
        </div>
        <input type="hidden" name="dir" value="{{ request('dir', 'asc') }}">
        <div class="dl-catalog__filter-actions">
            <button type="submit" class="dl-catalog__apply">{{ __('Apply') }}</button>
            @if ($hasFilters)
                <a href="{{ route('products.index') }}" class="dl-catalog__reset">{{ __('Clear filters') }}</a>
            @endif
        </div>
    </form>

    <div class="dl-product-grid">
        @forelse ($products as $p)
            @include('store.partials.showcase-product-card', ['product' => $p])
        @empty
            <div class="dl-catalog__empty">
                <p class="dl-catalog__empty-title">{{ __('No products found.') }}</p>
                <p class="dl-catalog__empty-text">{{ __('Try another search or clear your filters.') }}</p>
                <a href="{{ route('products.index') }}" class="dl-catalog__apply">{{ __('View all products') }}</a>
            </div>
        @endforelse
    </div>

    @if ($products->hasPages())
        <div class="dl-catalog__pager">
            {{ $products->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.dl-catalog {
    --c-red: #A11D1F;
    --c-red-deep: #7E1517;
    --c-ink: #1E1E1E;
    --c-muted: #6B7280;
    --c-line: #E6E8EC;
    width: 100%;
    margin: 0;
    padding-bottom: 1rem;
}

.dl-catalog__hero {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1.25rem 2rem;
    margin-bottom: 1.5rem;
    padding: 1.75rem 1.5rem;
    border-radius: 1.35rem;
    background:
        radial-gradient(ellipse 70% 120% at 100% 0%, rgba(161, 29, 31, 0.12), transparent 55%),
        linear-gradient(135deg, #FFFFFF 0%, #F7F8FA 100%);
    border: 1px solid var(--c-line);
}
@media (min-width: 768px) {
    .dl-catalog__hero { padding: 2rem 2.1rem; }
}
.dl-catalog__eyebrow {
    margin: 0 0 0.4rem;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--c-red);
}
.dl-catalog__title {
    margin: 0;
    font-family: var(--store-display);
    font-size: clamp(1.85rem, 3vw, 2.35rem);
    font-weight: 700;
    letter-spacing: -0.04em;
    color: var(--c-ink);
}
.dl-catalog__sub {
    margin: 0.55rem 0 0;
    font-size: 0.95rem;
    line-height: 1.6;
    color: var(--c-muted);
}
.dl-catalog__hero-meta {
    display: grid;
    justify-items: end;
    text-align: end;
    gap: 0.1rem;
}
.dl-catalog__count {
    font-family: var(--store-display);
    font-size: 1.85rem;
    font-weight: 700;
    letter-spacing: -0.03em;
    color: var(--c-red);
    line-height: 1;
}
.dl-catalog__count-label {
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--c-muted);
}

.dl-catalog__filters {
    display: grid;
    grid-template-columns: 1fr;
    gap: 0.9rem;
    align-items: end;
    margin-bottom: 1.75rem;
    padding: 1.15rem;
    border-radius: 1.25rem;
    background: #fff;
    border: 1px solid var(--c-line);
    box-shadow: 0 12px 30px rgba(30, 30, 30, 0.04);
}
@media (min-width: 700px) {
    .dl-catalog__filters {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        padding: 1.25rem 1.35rem;
    }
}
@media (min-width: 1100px) {
    .dl-catalog__filters {
        grid-template-columns: 1.4fr repeat(3, minmax(0, 1fr)) auto;
    }
}
.dl-catalog__field { min-width: 0; }
.dl-catalog__label {
    display: block;
    margin-bottom: 0.35rem;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--c-muted);
}
.dl-catalog__input-wrap {
    display: flex;
    align-items: center;
    gap: 0.45rem;
    padding-inline-start: 0.85rem;
    border-radius: 0.9rem;
    border: 1px solid var(--c-line);
    background: #FAFBFC;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}
.dl-catalog__input-wrap:focus-within {
    background: #fff;
    border-color: rgba(161, 29, 31, 0.4);
    box-shadow: 0 0 0 4px rgba(161, 29, 31, 0.1);
}
.dl-catalog__input-wrap svg { color: var(--c-muted); flex-shrink: 0; }
.dl-catalog__input-wrap .dl-catalog__input {
    border: none;
    background: transparent;
    padding-inline-start: 0;
    box-shadow: none;
}
.dl-catalog__input-wrap .dl-catalog__input:focus {
    box-shadow: none;
}
.dl-catalog__input {
    width: 100%;
    min-height: 2.75rem;
    padding: 0.55rem 0.9rem;
    border-radius: 0.9rem;
    border: 1px solid var(--c-line);
    background: #FAFBFC;
    font: inherit;
    font-size: 0.9rem;
    color: var(--c-ink);
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}
.dl-catalog__input:focus {
    background: #fff;
    border-color: rgba(161, 29, 31, 0.4);
    box-shadow: 0 0 0 4px rgba(161, 29, 31, 0.1);
}
.dl-catalog__filter-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.65rem;
}
.dl-catalog__apply {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 2.75rem;
    padding: 0 1.3rem;
    border: none;
    border-radius: 9999px;
    font: inherit;
    font-size: 0.85rem;
    font-weight: 700;
    color: #fff;
    text-decoration: none;
    cursor: pointer;
    background: linear-gradient(135deg, #C43336, var(--c-red-deep));
    box-shadow: 0 10px 22px rgba(161, 29, 31, 0.24);
    transition: transform 0.2s ease, filter 0.2s ease;
}
.dl-catalog__apply:hover {
    filter: brightness(1.05);
    transform: translateY(-1px);
    color: #fff;
}
.dl-catalog__reset {
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--c-muted);
    text-decoration: none;
}
.dl-catalog__reset:hover { color: var(--c-red); }

.dl-product-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.25rem;
}
@media (min-width: 640px) {
    .dl-product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (min-width: 1024px) {
    .dl-product-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.35rem; }
}
@media (min-width: 1280px) {
    .dl-product-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
}

.dl-product-card {
    position: relative;
    display: flex;
    flex-direction: column;
    border-radius: 1.25rem;
    background: #fff;
    border: 1px solid var(--c-line);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
}
.dl-product-card:hover {
    transform: translateY(-5px);
    border-color: rgba(161, 29, 31, 0.18);
    box-shadow: 0 22px 48px rgba(30, 30, 30, 0.1);
}
.dl-product-card__media {
    position: relative;
    display: block;
    aspect-ratio: 1;
    overflow: hidden;
    background: linear-gradient(160deg, #F7F8FA, #EEF0F3);
    text-decoration: none;
}
.dl-product-card__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.55s ease;
}
.dl-product-card:hover .dl-product-card__media img { transform: scale(1.06); }
.dl-product-card__badge {
    position: absolute;
    top: 0.75rem;
    inset-inline-start: 0.75rem;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    padding: 0.28rem 0.6rem;
    border-radius: 9999px;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #fff;
    background: var(--c-red);
    box-shadow: 0 8px 18px rgba(161, 29, 31, 0.25);
}
.dl-product-card__placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    font-family: var(--store-display);
    font-size: 2.25rem;
    font-weight: 700;
    color: var(--c-red);
}
.dl-product-card__body {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
    flex: 1;
    padding: 1.1rem 1.15rem 1.25rem;
}
.dl-product-card__brand {
    margin: 0;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--c-muted);
}
.dl-product-card__title {
    margin: 0;
    font-size: 1rem;
    font-weight: 700;
    line-height: 1.35;
    letter-spacing: -0.02em;
}
.dl-product-card__title a {
    color: var(--c-ink);
    text-decoration: none;
}
.dl-product-card__title a:hover { color: var(--c-red); }
.dl-product-card__desc {
    margin: 0.15rem 0 0;
    font-size: 0.84rem;
    line-height: 1.5;
    color: var(--c-muted);
    flex: 1;
}
.dl-product-card__price {
    margin: 0.45rem 0 0;
    font-size: 0.98rem;
    font-weight: 700;
    color: var(--c-ink);
}
.dl-product-card__price-sale {
    color: var(--c-red);
}
.dl-product-card__price-compare {
    margin-inline-end: 0.4rem;
    font-size: 0.82rem;
    font-weight: 500;
    color: var(--c-muted);
    text-decoration: line-through;
}
.dl-product-card__footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    margin-top: 0.85rem;
    padding-top: 0.85rem;
    border-top: 1px solid var(--c-line);
}
.dl-product-card__link {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.84rem;
    font-weight: 700;
    color: var(--c-red);
    text-decoration: none;
    transition: gap 0.2s ease;
}
.dl-product-card__link:hover { gap: 0.55rem; }

.dl-catalog__empty {
    grid-column: 1 / -1;
    display: grid;
    justify-items: start;
    gap: 0.45rem;
    padding: 2.5rem 1.5rem;
    border-radius: 1.25rem;
    background: #fff;
    border: 1px dashed var(--c-line);
}
.dl-catalog__empty-title {
    margin: 0;
    font-family: var(--store-display);
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--c-ink);
}
.dl-catalog__empty-text {
    margin: 0 0 0.65rem;
    color: var(--c-muted);
}
.dl-catalog__pager {
    margin-top: 2rem;
}
.dl-catalog__pager nav {
    display: flex;
    justify-content: center;
}
</style>
@endpush
