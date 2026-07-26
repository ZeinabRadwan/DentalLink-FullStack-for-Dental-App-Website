@extends('store.layouts.app')

@section('content')
<div class="dl-offers">
    <header class="dl-offers__hero">
        <div class="dl-offers__hero-copy">
            <p class="dl-offers__eyebrow">{{ __('Limited opportunities') }}</p>
            <h1 class="dl-offers__title">{{ __('Offers') }}</h1>
            <p class="dl-offers__sub">{{ __('Exclusive deals on premium dental supplies and equipment.') }}</p>
        </div>
        <div class="dl-offers__hero-meta" aria-live="polite">
            <span class="dl-offers__count">{{ $offers->count() }}</span>
            <span class="dl-offers__count-label">{{ __('Active offers') }}</span>
        </div>
    </header>

    @if ($offers->isEmpty())
        <div class="dl-offers__empty">
            <p class="dl-offers__empty-title">{{ __('No active offers at the moment.') }}</p>
            <p class="dl-offers__empty-text">{{ __('Check back soon for new promotions and clinic deals.') }}</p>
            <a href="{{ route('products.index') }}" class="dl-offers__cta">{{ __('Browse Products') }}</a>
        </div>
    @else
        <div class="dl-offers__grid">
            @foreach ($offers as $offer)
                @php
                    $isPercentage = $offer->type === 'percentage';
                    $valueLabel = $isPercentage
                        ? number_format($offer->value, 0).'%'
                        : number_format($offer->value, 0);
                    $saveLabel = $isPercentage
                        ? number_format($offer->value, 0).'%'
                        : number_format($offer->value, 2).' EGP';
                @endphp
                <article class="dl-offers__card">
                    <div class="dl-offers__media">
                        <div class="dl-offers__media-glow" aria-hidden="true"></div>
                        <span class="dl-offers__badge">{{ __('Special offer') }}</span>
                        <div class="dl-offers__value">
                            <span class="dl-offers__num">{{ $valueLabel }}</span>
                            <span class="dl-offers__off">{{ __('OFF') }}</span>
                        </div>
                        @if ($offer->ends_at)
                            <p class="dl-offers__until">{{ __('Until') }} {{ $offer->ends_at->format('M j, Y') }}</p>
                        @endif
                    </div>

                    <div class="dl-offers__body">
                        <h2 class="dl-offers__name">{{ $offer->name }}</h2>
                        <p class="dl-offers__desc">
                            {{ __('Save :value on selected dental products.', ['value' => $saveLabel]) }}
                        </p>
                        <a href="{{ route('products.index') }}" class="dl-offers__shop">
                            {{ __('Shop Now') }}
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.dl-offers {
    --o-red: #A11D1F;
    --o-red-deep: #7E1517;
    --o-ink: #1E1E1E;
    --o-muted: #6B7280;
    --o-line: #E6E8EC;
    width: 100%;
    margin: 0;
    padding-bottom: 1rem;
}

.dl-offers__hero {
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
    border: 1px solid var(--o-line);
}
@media (min-width: 768px) {
    .dl-offers__hero { padding: 2rem 2.1rem; }
}
.dl-offers__eyebrow {
    margin: 0 0 0.4rem;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--o-red);
}
.dl-offers__title {
    margin: 0;
    font-family: var(--store-display);
    font-size: clamp(1.85rem, 3vw, 2.35rem);
    font-weight: 700;
    letter-spacing: -0.04em;
    color: var(--o-ink);
}
.dl-offers__sub {
    margin: 0.55rem 0 0;
    font-size: 0.95rem;
    line-height: 1.6;
    color: var(--o-muted);
}
.dl-offers__hero-meta {
    display: grid;
    justify-items: end;
    text-align: end;
    gap: 0.1rem;
}
.dl-offers__count {
    font-family: var(--store-display);
    font-size: 1.85rem;
    font-weight: 700;
    letter-spacing: -0.03em;
    color: var(--o-red);
    line-height: 1;
}
.dl-offers__count-label {
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--o-muted);
}

.dl-offers__grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.25rem;
}
@media (min-width: 800px) {
    .dl-offers__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (min-width: 1200px) {
    .dl-offers__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}

.dl-offers__card {
    display: flex;
    flex-direction: column;
    border-radius: 1.3rem;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--o-line);
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
}
.dl-offers__card:hover {
    transform: translateY(-4px);
    border-color: rgba(161, 29, 31, 0.2);
    box-shadow: 0 20px 44px rgba(30, 30, 30, 0.09);
}

.dl-offers__media {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: flex-end;
    gap: 0.55rem;
    min-height: 10.5rem;
    padding: 1.15rem 1.2rem 1.25rem;
    background:
        radial-gradient(ellipse 80% 100% at 100% 0%, rgba(161, 29, 31, 0.22), transparent 55%),
        linear-gradient(145deg, #1E1E1E 0%, #3a1516 55%, #7E1517 100%);
    overflow: hidden;
}
.dl-offers__media-glow {
    position: absolute;
    inset: auto -20% -40% auto;
    width: 12rem;
    height: 12rem;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
    pointer-events: none;
}
.dl-offers__badge {
    position: relative;
    display: inline-flex;
    align-items: center;
    padding: 0.28rem 0.65rem;
    border-radius: 9999px;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #fff;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.22);
}
.dl-offers__value {
    position: relative;
    display: flex;
    align-items: baseline;
    gap: 0.45rem;
}
.dl-offers__num {
    font-family: var(--store-display);
    font-size: clamp(2.35rem, 4vw, 2.9rem);
    font-weight: 700;
    letter-spacing: -0.04em;
    line-height: 1;
    color: #fff;
}
.dl-offers__off {
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.72);
}
.dl-offers__until {
    position: relative;
    margin: 0;
    font-size: 0.78rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.72);
}

.dl-offers__body {
    display: flex;
    flex-direction: column;
    gap: 0.45rem;
    flex: 1;
    padding: 1.15rem 1.2rem 1.3rem;
}
.dl-offers__name {
    margin: 0;
    font-family: var(--store-display);
    font-size: 1.15rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.3;
    color: var(--o-ink);
}
.dl-offers__desc {
    margin: 0;
    font-size: 0.9rem;
    line-height: 1.55;
    color: var(--o-muted);
    flex: 1;
}
.dl-offers__shop {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    margin-top: 0.55rem;
    width: fit-content;
    min-height: 2.55rem;
    padding: 0 1.15rem;
    border-radius: 9999px;
    font-size: 0.84rem;
    font-weight: 700;
    color: #fff;
    text-decoration: none;
    background: linear-gradient(135deg, #C43336, var(--o-red-deep));
    box-shadow: 0 10px 22px rgba(161, 29, 31, 0.22);
    transition: gap 0.2s ease, transform 0.2s ease, filter 0.2s ease;
}
.dl-offers__shop:hover {
    color: #fff;
    gap: 0.6rem;
    filter: brightness(1.05);
    transform: translateY(-1px);
}

.dl-offers__empty {
    display: grid;
    justify-items: start;
    gap: 0.45rem;
    padding: 2.5rem 1.5rem;
    border-radius: 1.25rem;
    background: #fff;
    border: 1px dashed var(--o-line);
}
.dl-offers__empty-title {
    margin: 0;
    font-family: var(--store-display);
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--o-ink);
}
.dl-offers__empty-text {
    margin: 0 0 0.65rem;
    color: var(--o-muted);
}
.dl-offers__cta {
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
    background: linear-gradient(135deg, #C43336, var(--o-red-deep));
    box-shadow: 0 10px 22px rgba(161, 29, 31, 0.24);
}
.dl-offers__cta:hover { color: #fff; filter: brightness(1.05); }
</style>
@endpush
