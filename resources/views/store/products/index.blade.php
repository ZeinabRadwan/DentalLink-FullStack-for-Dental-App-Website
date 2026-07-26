@extends('store.layouts.app')

@section('content')
<div class="dl-catalog">
    <header class="dl-catalog__head">
        <p class="dl-catalog__eyebrow">{{ __('Catalog') }}</p>
        <h1 class="dl-catalog__title">{{ __('Products') }}</h1>
        <p class="dl-catalog__sub">{{ __('Curated solutions from our official distribution partners.') }}</p>
    </header>

    <form method="GET" class="dl-catalog__filters">
        <div>
            <label class="dl-catalog__label">{{ __('Search') }}</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Search') }}" class="dl-catalog__input">
        </div>
        <div>
            <label class="dl-catalog__label">{{ __('Category') }}</label>
            <select name="category_id" class="dl-catalog__input">
                <option value="">{{ __('All') }}</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="dl-catalog__label">{{ __('Brand') }}</label>
            <select name="brand_id" class="dl-catalog__input">
                <option value="">{{ __('All') }}</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}" {{ request('brand_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="dl-catalog__label">{{ __('Sort') }}</label>
            <select name="sort" class="dl-catalog__input">
                <option value="sort_order" {{ request('sort') === 'sort_order' ? 'selected' : '' }}>{{ __('Featured') }}</option>
                <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>{{ __('Name') }}</option>
                <option value="created_at" {{ request('sort') === 'created_at' ? 'selected' : '' }}>{{ __('Newest') }}</option>
            </select>
        </div>
        <input type="hidden" name="dir" value="{{ request('dir', 'asc') }}">
        <button type="submit" class="dl-btn dl-btn--primary">{{ __('Apply') }}</button>
    </form>

    <div class="dl-product-grid">
        @forelse($products as $p)
            @include('store.partials.showcase-product-card', ['product' => $p])
        @empty
            <p class="dl-catalog__empty">{{ __('No products found.') }}</p>
        @endforelse
    </div>

    <div class="dl-catalog__pager">
        {{ $products->withQueryString()->links() }}
    </div>
</div>
@endsection

@push('styles')
<style>
.dl-catalog { max-width: 72rem; margin: 0 auto; }
.dl-catalog__head { margin-bottom: 1.75rem; }
.dl-catalog__eyebrow {
    margin: 0 0 0.35rem;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #C8102E;
}
.dl-catalog__title {
    margin: 0;
    font-family: var(--store-display);
    font-size: clamp(1.75rem, 3vw, 2.25rem);
    font-weight: 700;
    letter-spacing: -0.03em;
    color: #1E1E1E;
}
.dl-catalog__sub { margin: 0.5rem 0 0; color: #6B7280; max-width: 36rem; }
.dl-catalog__filters {
    display: flex;
    flex-wrap: wrap;
    gap: 0.85rem 1rem;
    align-items: flex-end;
    margin-bottom: 1.75rem;
    padding: 1.15rem 1.2rem;
    border-radius: 1.25rem;
    background: rgba(255,255,255,0.8);
    border: 1px solid #ECECEC;
    box-shadow: 0 12px 32px rgba(30,30,30,0.04);
}
.dl-catalog__label {
    display: block;
    margin-bottom: 0.3rem;
    font-size: 0.6875rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #6B7280;
}
.dl-catalog__input {
    min-width: 10rem;
    border-radius: 0.85rem;
    border: 1px solid #ECECEC;
    background: #fff;
    padding: 0.6rem 0.85rem;
    font-size: 0.875rem;
    color: #1E1E1E;
}
.dl-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 2.5rem;
    padding: 0.6rem 1.2rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    text-decoration: none;
}
.dl-btn--primary {
    background: #C8102E;
    color: #fff;
    box-shadow: 0 10px 24px rgba(200,16,46,0.25);
}
.dl-product-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.25rem;
}
@media (min-width: 640px) { .dl-product-grid { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1024px) { .dl-product-grid { grid-template-columns: repeat(4, 1fr); } }
.dl-product-card {
    display: flex;
    flex-direction: column;
    border-radius: 1.375rem;
    background: rgba(255,255,255,0.88);
    box-shadow: 0 16px 40px rgba(30,30,30,0.06);
    overflow: hidden;
    transition: transform 0.35s ease, box-shadow 0.35s ease;
}
.dl-product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 24px 56px rgba(30,30,30,0.1);
}
.dl-product-card__media {
    display: block;
    aspect-ratio: 1;
    overflow: hidden;
    background: #F7F8FA;
}
.dl-product-card__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.55s ease;
}
.dl-product-card:hover .dl-product-card__media img { transform: scale(1.06); }
.dl-product-card__placeholder {
    display: flex; align-items: center; justify-content: center;
    width: 100%; height: 100%;
    font-family: var(--store-display); font-size: 2rem; font-weight: 700; color: #C8102E;
}
.dl-product-card__body { padding: 1.15rem 1.2rem 1.35rem; display: flex; flex-direction: column; gap: 0.35rem; flex: 1; }
.dl-product-card__brand { margin: 0; font-size: 0.6875rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #6B7280; }
.dl-product-card__title { margin: 0; font-size: 0.95rem; font-weight: 600; }
.dl-product-card__title a { color: #1E1E1E; text-decoration: none; }
.dl-product-card__desc { margin: 0; font-size: 0.8125rem; line-height: 1.5; color: #6B7280; flex: 1; }
.dl-product-card__link { margin-top: 0.65rem; font-size: 0.8125rem; font-weight: 600; color: #C8102E; text-decoration: none; }
.dl-catalog__empty { grid-column: 1 / -1; color: #6B7280; }
.dl-catalog__pager { margin-top: 2rem; }
</style>
@endpush
