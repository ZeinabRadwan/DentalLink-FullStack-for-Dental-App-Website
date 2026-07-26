@extends('store.layouts.app')

@section('content')
<div class="dl-branches">
    <header class="dl-branches__hero">
        <div class="dl-branches__hero-copy">
            <p class="dl-branches__eyebrow">{{ __('Find us') }}</p>
            <h1 class="dl-branches__title">{{ __('Branches') }}</h1>
            <p class="dl-branches__sub">{{ __('Visit our locations across Egypt for dental supplies, support and clinic solutions.') }}</p>
        </div>
        <div class="dl-branches__hero-meta" aria-live="polite">
            <span class="dl-branches__count">{{ $branches->count() }}</span>
            <span class="dl-branches__count-label">{{ __('Branches') }}</span>
        </div>
    </header>

    @if ($branches->isEmpty())
        <div class="dl-branches__empty">
            <p class="dl-branches__empty-title">{{ __('No branches listed yet.') }}</p>
            <p class="dl-branches__empty-text">{{ __('Our clinic and showroom locations will appear here soon.') }}</p>
            <a href="{{ route('products.index') }}" class="dl-branches__cta">{{ __('Browse Products') }}</a>
        </div>
    @else
        <div class="dl-branches__grid">
            @foreach ($branches as $branch)
                @php
                    $mapQuery = $branch->address ?: ($branch->city ?: $branch->name);
                    $mapEmbed = $branch->map_url
                        ? (str_contains($branch->map_url, 'output=embed')
                            ? $branch->map_url
                            : 'https://maps.google.com/maps?q='.urlencode($mapQuery).'&z=15&output=embed')
                        : 'https://maps.google.com/maps?q='.urlencode($mapQuery).'&z=15&output=embed';
                    $mapLink = $branch->map_url ?: 'https://www.google.com/maps/search/?api=1&query='.urlencode($mapQuery);
                    $displayName = $branch->city ?: $branch->name;
                    $subtitle = ($branch->city && $branch->name !== $branch->city) ? $branch->name : null;
                @endphp
                <article class="dl-branches__card">
                    <div class="dl-branches__media">
                        @if ($branch->image)
                            <img src="{{ asset($branch->image) }}" alt="{{ $displayName }}" loading="lazy">
                        @else
                            <iframe
                                src="{{ $mapEmbed }}"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="{{ $displayName }}"
                                tabindex="-1"
                            ></iframe>
                        @endif
                        <span class="dl-branches__pin" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        </span>
                    </div>

                    <div class="dl-branches__body">
                        <h2 class="dl-branches__name">{{ $displayName }}</h2>
                        @if ($subtitle)
                            <p class="dl-branches__subname">{{ $subtitle }}</p>
                        @endif
                        @if ($branch->address)
                            <p class="dl-branches__address">{{ $branch->address }}</p>
                        @endif

                        <ul class="dl-branches__meta">
                            @if ($branch->hours)
                                <li>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                    <span>{{ $branch->hours }}</span>
                                </li>
                            @endif
                            @if ($branch->phone)
                                <li>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M22 16.9v2a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h2a2 2 0 0 1 2 1.7c.1.8.3 1.6.6 2.3a2 2 0 0 1-.5 2.1L7.1 9.1a16 16 0 0 0 6 6l1.1-1.1a2 2 0 0 1 2.1-.5c.7.3 1.5.5 2.3.6a2 2 0 0 1 1.7 2z"/></svg>
                                    <a href="tel:{{ preg_replace('/\s+/', '', $branch->phone) }}">{{ $branch->phone }}</a>
                                </li>
                            @endif
                            @if ($branch->email)
                                <li>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 7 9-7"/></svg>
                                    <a href="mailto:{{ $branch->email }}">{{ $branch->email }}</a>
                                </li>
                            @endif
                        </ul>

                        <div class="dl-branches__actions">
                            <a href="{{ $mapLink }}" target="_blank" rel="noopener noreferrer" class="dl-branches__btn dl-branches__btn--primary">{{ __('View on Map') }}</a>
                            @if ($branch->phone)
                                <a href="tel:{{ preg_replace('/\s+/', '', $branch->phone) }}" class="dl-branches__btn">{{ __('Call') }}</a>
                            @endif
                            @if ($branch->whatsapp)
                                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $branch->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="dl-branches__btn">{{ __('WhatsApp') }}</a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.dl-branches {
    --b-red: #A11D1F;
    --b-red-deep: #7E1517;
    --b-ink: #1E1E1E;
    --b-muted: #6B7280;
    --b-line: #E6E8EC;
    width: 100%;
    margin: 0;
    padding-bottom: 1rem;
}

.dl-branches__hero {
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
    .dl-branches__hero { padding: 2rem 2.1rem; }
}
.dl-branches__eyebrow {
    margin: 0 0 0.4rem;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--b-red);
}
.dl-branches__title {
    margin: 0;
    font-family: var(--store-display);
    font-size: clamp(1.85rem, 3vw, 2.35rem);
    font-weight: 700;
    letter-spacing: -0.04em;
    color: var(--b-ink);
}
.dl-branches__sub {
    margin: 0.55rem 0 0;
    font-size: 0.95rem;
    line-height: 1.6;
    color: var(--b-muted);
}
.dl-branches__hero-meta {
    display: grid;
    justify-items: end;
    text-align: end;
    gap: 0.1rem;
}
.dl-branches__count {
    font-family: var(--store-display);
    font-size: 1.85rem;
    font-weight: 700;
    letter-spacing: -0.03em;
    color: var(--b-red);
    line-height: 1;
}
.dl-branches__count-label {
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--b-muted);
}

.dl-branches__grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.25rem;
}
@media (min-width: 800px) {
    .dl-branches__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (min-width: 1200px) {
    .dl-branches__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}

.dl-branches__card {
    display: flex;
    flex-direction: column;
    border-radius: 1.3rem;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--b-line);
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
}
.dl-branches__card:hover {
    transform: translateY(-4px);
    border-color: rgba(161, 29, 31, 0.2);
    box-shadow: 0 20px 44px rgba(30, 30, 30, 0.09);
}
.dl-branches__media {
    position: relative;
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: linear-gradient(160deg, #F7F8FA, #EEF0F3);
}
.dl-branches__media img,
.dl-branches__media iframe {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border: 0;
    transition: transform 0.5s ease;
}
.dl-branches__card:hover .dl-branches__media img { transform: scale(1.05); }
.dl-branches__pin {
    position: absolute;
    top: 0.85rem;
    inset-inline-start: 0.85rem;
    display: grid;
    place-items: center;
    width: 2.35rem;
    height: 2.35rem;
    border-radius: 9999px;
    color: var(--b-red);
    background: rgba(255, 255, 255, 0.96);
    border: 1px solid rgba(230, 232, 236, 0.95);
    box-shadow: 0 10px 22px rgba(30, 30, 30, 0.12);
}

.dl-branches__body {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
    flex: 1;
    padding: 1.15rem 1.2rem 1.3rem;
}
.dl-branches__name {
    margin: 0;
    font-family: var(--store-display);
    font-size: 1.15rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.3;
    color: var(--b-ink);
}
.dl-branches__subname {
    margin: 0;
    font-size: 0.84rem;
    font-weight: 600;
    color: var(--b-red);
}
.dl-branches__address {
    margin: 0.15rem 0 0;
    font-size: 0.9rem;
    line-height: 1.5;
    color: var(--b-muted);
}
.dl-branches__meta {
    list-style: none;
    margin: 0.55rem 0 0;
    padding: 0;
    display: grid;
    gap: 0.4rem;
}
.dl-branches__meta li {
    display: flex;
    align-items: flex-start;
    gap: 0.45rem;
    font-size: 0.86rem;
    color: var(--b-ink);
}
.dl-branches__meta svg {
    flex-shrink: 0;
    margin-top: 0.15rem;
    color: var(--b-red);
}
.dl-branches__meta a {
    color: inherit;
    text-decoration: none;
}
.dl-branches__meta a:hover { color: var(--b-red); }

.dl-branches__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: auto;
    padding-top: 1rem;
}
.dl-branches__btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 2.35rem;
    padding: 0 0.95rem;
    border-radius: 9999px;
    font-size: 0.8rem;
    font-weight: 700;
    text-decoration: none;
    color: var(--b-ink);
    background: #F7F8FA;
    border: 1px solid var(--b-line);
    transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
}
.dl-branches__btn:hover {
    color: var(--b-red);
    border-color: rgba(161, 29, 31, 0.28);
    background: #fff;
}
.dl-branches__btn--primary {
    color: #fff;
    background: linear-gradient(135deg, #C43336, var(--b-red-deep));
    border-color: transparent;
    box-shadow: 0 8px 18px rgba(161, 29, 31, 0.22);
}
.dl-branches__btn--primary:hover {
    color: #fff;
    filter: brightness(1.05);
}

.dl-branches__empty {
    display: grid;
    justify-items: start;
    gap: 0.45rem;
    padding: 2.5rem 1.5rem;
    border-radius: 1.25rem;
    background: #fff;
    border: 1px dashed var(--b-line);
}
.dl-branches__empty-title {
    margin: 0;
    font-family: var(--store-display);
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--b-ink);
}
.dl-branches__empty-text {
    margin: 0 0 0.65rem;
    color: var(--b-muted);
}
.dl-branches__cta {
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
.dl-branches__cta:hover { color: #fff; filter: brightness(1.05); }
</style>
@endpush
