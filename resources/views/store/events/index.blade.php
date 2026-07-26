@extends('store.layouts.app')

@section('content')
<div class="dl-events">
    <header class="dl-events__hero">
        <div class="dl-events__hero-copy">
            <p class="dl-events__eyebrow">{{ __('Gatherings') }}</p>
            <h1 class="dl-events__title">{{ __('Events') }}</h1>
            <p class="dl-events__sub">{{ __('Workshops, launches and educational sessions for dental professionals.') }}</p>
        </div>
        <div class="dl-events__hero-meta" aria-live="polite">
            <span class="dl-events__count">{{ $events->count() }}</span>
            <span class="dl-events__count-label">{{ __('Events') }}</span>
        </div>
    </header>

    @if ($events->isEmpty())
        <div class="dl-events__empty">
            <p class="dl-events__empty-title">{{ __('No upcoming events yet.') }}</p>
            <p class="dl-events__empty-text">{{ __('New workshops and dental gatherings will be listed here soon.') }}</p>
            <a href="{{ route('products.index') }}" class="dl-events__cta">{{ __('Browse Products') }}</a>
        </div>
    @else
        <div class="dl-events__grid">
            @foreach ($events as $event)
                <article class="dl-events__card">
                    <div class="dl-events__media">
                        @if ($event->image)
                            <img src="{{ asset($event->image) }}" alt="{{ $event->title }}" loading="lazy">
                        @else
                            <div class="dl-events__media-fallback" aria-hidden="true">
                                <span>{{ $event->event_date ? $event->event_date->format('M') : 'EV' }}</span>
                            </div>
                        @endif
                        @if ($event->event_date)
                            <div class="dl-events__date-badge">
                                <span class="dl-events__date-day">{{ $event->event_date->format('d') }}</span>
                                <span class="dl-events__date-month">{{ $event->event_date->format('M Y') }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="dl-events__body">
                        @if ($event->event_date)
                            <p class="dl-events__time">{{ $event->event_date->format('D · g:i A') }}</p>
                        @endif
                        <h2 class="dl-events__name">{{ $event->title }}</h2>
                        @if ($event->location)
                            <p class="dl-events__location">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                {{ $event->location }}
                            </p>
                        @endif
                        @if ($event->description)
                            <p class="dl-events__desc">{{ $event->description }}</p>
                        @endif

                        @if ($event->url)
                            <a href="{{ $event->url }}" class="dl-events__link" target="_blank" rel="noopener noreferrer">
                                {{ __('View details') }}
                                <span aria-hidden="true">→</span>
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.dl-events {
    --e-red: #A11D1F;
    --e-red-deep: #7E1517;
    --e-ink: #1E1E1E;
    --e-muted: #6B7280;
    --e-line: #E6E8EC;
    width: 100%;
    margin: 0;
    padding-bottom: 1rem;
}

.dl-events__hero {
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
    border: 1px solid var(--e-line);
}
@media (min-width: 768px) {
    .dl-events__hero { padding: 2rem 2.1rem; }
}
.dl-events__eyebrow {
    margin: 0 0 0.4rem;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--e-red);
}
.dl-events__title {
    margin: 0;
    font-family: var(--store-display);
    font-size: clamp(1.85rem, 3vw, 2.35rem);
    font-weight: 700;
    letter-spacing: -0.04em;
    color: var(--e-ink);
}
.dl-events__sub {
    margin: 0.55rem 0 0;
    font-size: 0.95rem;
    line-height: 1.6;
    color: var(--e-muted);
}
.dl-events__hero-meta {
    display: grid;
    justify-items: end;
    text-align: end;
    gap: 0.1rem;
}
.dl-events__count {
    font-family: var(--store-display);
    font-size: 1.85rem;
    font-weight: 700;
    letter-spacing: -0.03em;
    color: var(--e-red);
    line-height: 1;
}
.dl-events__count-label {
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--e-muted);
}

.dl-events__grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.25rem;
}
@media (min-width: 800px) {
    .dl-events__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (min-width: 1200px) {
    .dl-events__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}

.dl-events__card {
    display: flex;
    flex-direction: column;
    border-radius: 1.3rem;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--e-line);
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
}
.dl-events__card:hover {
    transform: translateY(-4px);
    border-color: rgba(161, 29, 31, 0.2);
    box-shadow: 0 20px 44px rgba(30, 30, 30, 0.09);
}
.dl-events__media {
    position: relative;
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: linear-gradient(160deg, #F7F8FA, #EEF0F3);
}
.dl-events__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.dl-events__card:hover .dl-events__media img { transform: scale(1.05); }
.dl-events__media-fallback {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    background:
        radial-gradient(circle at 30% 30%, rgba(161, 29, 31, 0.18), transparent 50%),
        linear-gradient(145deg, #fff, #ececec);
}
.dl-events__media-fallback span {
    font-family: var(--store-display);
    font-size: 2rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--e-red);
}
.dl-events__date-badge {
    position: absolute;
    top: 0.85rem;
    inset-inline-start: 0.85rem;
    display: grid;
    justify-items: center;
    min-width: 3.5rem;
    padding: 0.45rem 0.55rem;
    border-radius: 0.85rem;
    background: rgba(255, 255, 255, 0.96);
    border: 1px solid rgba(230, 232, 236, 0.95);
    box-shadow: 0 10px 22px rgba(30, 30, 30, 0.12);
}
.dl-events__date-day {
    font-family: var(--store-display);
    font-size: 1.35rem;
    font-weight: 700;
    line-height: 1;
    color: var(--e-red);
}
.dl-events__date-month {
    margin-top: 0.15rem;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--e-muted);
}

.dl-events__body {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
    flex: 1;
    padding: 1.15rem 1.2rem 1.3rem;
}
.dl-events__time {
    margin: 0;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--e-red);
}
.dl-events__name {
    margin: 0;
    font-family: var(--store-display);
    font-size: 1.15rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.3;
    color: var(--e-ink);
}
.dl-events__location {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    margin: 0;
    font-size: 0.86rem;
    font-weight: 600;
    color: var(--e-muted);
}
.dl-events__desc {
    margin: 0.2rem 0 0;
    font-size: 0.9rem;
    line-height: 1.55;
    color: var(--e-muted);
    flex: 1;
}
.dl-events__link {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    margin-top: 0.75rem;
    width: fit-content;
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--e-red);
    text-decoration: none;
    transition: gap 0.2s ease;
}
.dl-events__link:hover { gap: 0.55rem; }

.dl-events__empty {
    display: grid;
    justify-items: start;
    gap: 0.45rem;
    padding: 2.5rem 1.5rem;
    border-radius: 1.25rem;
    background: #fff;
    border: 1px dashed var(--e-line);
}
.dl-events__empty-title {
    margin: 0;
    font-family: var(--store-display);
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--e-ink);
}
.dl-events__empty-text {
    margin: 0 0 0.65rem;
    color: var(--e-muted);
}
.dl-events__cta {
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
    background: linear-gradient(135deg, #C43336, var(--e-red-deep));
    box-shadow: 0 10px 22px rgba(161, 29, 31, 0.24);
}
.dl-events__cta:hover { color: #fff; filter: brightness(1.05); }
</style>
@endpush
