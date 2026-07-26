@extends('store.layouts.app')

@section('content')
<div class="dl-brands">
    <header class="dl-brands__hero">
        <div class="dl-brands__hero-copy">
            <p class="dl-brands__eyebrow">{{ __('Official Partners') }}</p>
            <h1 class="dl-brands__title">{{ __('Brands') }}</h1>
            <p class="dl-brands__sub">{{ __('Trusted international dental brands we distribute across Egypt.') }}</p>
        </div>
        <div class="dl-brands__hero-meta" aria-live="polite">
            <span class="dl-brands__count">{{ $partners->count() }}</span>
            <span class="dl-brands__count-label">{{ __('Brands') }}</span>
        </div>
    </header>

    @if ($partners->isEmpty())
        <div class="dl-brands__empty">
            <p class="dl-brands__empty-title">{{ __('No brands to display yet.') }}</p>
            <p class="dl-brands__empty-text">{{ __('Our official distribution partners will appear here soon.') }}</p>
            <a href="{{ route('products.index') }}" class="dl-brands__cta">{{ __('Browse Products') }}</a>
        </div>
    @else
        <ul class="dl-brands__grid">
            @foreach ($partners as $partner)
                <li class="dl-brands__item">
                    @if ($partner->url)
                        <a href="{{ $partner->url }}" class="dl-brands__card" target="_blank" rel="noopener noreferrer">
                            <span class="dl-brands__logo-wrap">
                                <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" class="dl-brands__logo" loading="lazy">
                            </span>
                            <span class="dl-brands__name">{{ $partner->name }}</span>
                            <span class="dl-brands__link">{{ __('Visit brand') }} <span aria-hidden="true">→</span></span>
                        </a>
                    @else
                        <div class="dl-brands__card dl-brands__card--static">
                            <span class="dl-brands__logo-wrap">
                                <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" class="dl-brands__logo" loading="lazy">
                            </span>
                            <span class="dl-brands__name">{{ $partner->name }}</span>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection

@push('styles')
<style>
.dl-brands {
    --b-red: #A11D1F;
    --b-red-deep: #7E1517;
    --b-ink: #1E1E1E;
    --b-muted: #6B7280;
    --b-line: #E6E8EC;
    width: 100%;
    margin: 0;
    padding-bottom: 1rem;
}

.dl-brands__hero {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1.25rem 2rem;
    margin-bottom: 1.75rem;
    padding: 1.75rem 1.5rem;
    border-radius: 1.35rem;
    background:
        radial-gradient(ellipse 70% 120% at 100% 0%, rgba(161, 29, 31, 0.12), transparent 55%),
        linear-gradient(135deg, #FFFFFF 0%, #F7F8FA 100%);
    border: 1px solid var(--b-line);
}
@media (min-width: 768px) {
    .dl-brands__hero { padding: 2rem 2.1rem; }
}
.dl-brands__eyebrow {
    margin: 0 0 0.4rem;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--b-red);
}
.dl-brands__title {
    margin: 0;
    font-family: var(--store-display);
    font-size: clamp(1.85rem, 3vw, 2.35rem);
    font-weight: 700;
    letter-spacing: -0.04em;
    color: var(--b-ink);
}
.dl-brands__sub {
    margin: 0.55rem 0 0;
    font-size: 0.95rem;
    line-height: 1.6;
    color: var(--b-muted);
}
.dl-brands__hero-meta {
    display: grid;
    justify-items: end;
    text-align: end;
    gap: 0.1rem;
}
.dl-brands__count {
    font-family: var(--store-display);
    font-size: 1.85rem;
    font-weight: 700;
    letter-spacing: -0.03em;
    color: var(--b-red);
    line-height: 1;
}
.dl-brands__count-label {
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--b-muted);
}

.dl-brands__grid {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
}
@media (min-width: 700px) {
    .dl-brands__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.15rem; }
}
@media (min-width: 1100px) {
    .dl-brands__grid { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1.25rem; }
}
@media (min-width: 1400px) {
    .dl-brands__grid { grid-template-columns: repeat(5, minmax(0, 1fr)); }
}

.dl-brands__item { min-width: 0; }
.dl-brands__card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.85rem;
    min-height: 11.5rem;
    padding: 1.5rem 1.15rem 1.25rem;
    text-decoration: none;
    border-radius: 1.25rem;
    background: #fff;
    border: 1px solid var(--b-line);
    transition:
        transform 0.3s ease,
        box-shadow 0.3s ease,
        border-color 0.3s ease;
}
.dl-brands__card:hover {
    transform: translateY(-4px);
    border-color: rgba(161, 29, 31, 0.2);
    box-shadow: 0 18px 40px rgba(30, 30, 30, 0.08);
}
.dl-brands__card--static { cursor: default; }
.dl-brands__card--static:hover {
    transform: none;
    box-shadow: none;
    border-color: var(--b-line);
}

.dl-brands__logo-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 4.5rem;
    padding: 0.65rem 0.85rem;
    border-radius: 0.9rem;
    background: linear-gradient(160deg, #FAFBFC, #F1F3F5);
}
.dl-brands__logo {
    max-width: 9rem;
    max-height: 3.25rem;
    width: auto;
    height: auto;
    object-fit: contain;
    filter: grayscale(0.15);
    opacity: 0.92;
    transition: filter 0.3s ease, opacity 0.3s ease, transform 0.3s ease;
}
.dl-brands__card:hover .dl-brands__logo {
    filter: none;
    opacity: 1;
    transform: scale(1.04);
}
.dl-brands__name {
    font-size: 0.95rem;
    font-weight: 700;
    letter-spacing: -0.01em;
    color: var(--b-ink);
    text-align: center;
    line-height: 1.3;
}
.dl-brands__link {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.02em;
    color: var(--b-red);
    opacity: 0;
    transform: translateY(4px);
    transition: opacity 0.25s ease, transform 0.25s ease, gap 0.25s ease;
}
.dl-brands__card:hover .dl-brands__link {
    opacity: 1;
    transform: translateY(0);
    gap: 0.45rem;
}

.dl-brands__empty {
    display: grid;
    justify-items: start;
    gap: 0.45rem;
    padding: 2.5rem 1.5rem;
    border-radius: 1.25rem;
    background: #fff;
    border: 1px dashed var(--b-line);
}
.dl-brands__empty-title {
    margin: 0;
    font-family: var(--store-display);
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--b-ink);
}
.dl-brands__empty-text {
    margin: 0 0 0.65rem;
    color: var(--b-muted);
}
.dl-brands__cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 2.65rem;
    padding: 0 1.25rem;
    border-radius: 9999px;
    font-size: 0.85rem;
    font-weight: 700;
    color: #fff;
    text-decoration: none;
    background: linear-gradient(135deg, #C43336, var(--b-red-deep));
    box-shadow: 0 10px 22px rgba(161, 29, 31, 0.24);
}
.dl-brands__cta:hover { color: #fff; filter: brightness(1.05); }
</style>
@endpush
