@extends('store.layouts.app')

@php
    $hero = $hero ?? \App\Models\HomeHeroSetting::current();
    $heroBg = $hero->backgroundUrl($banners ?? null);
    $heroSide = $hero->sideImageUrl() ?: $heroBg;
    $why = $why ?? \App\Models\HomeWhySetting::current();
    $video = $video ?? \App\Models\HomeVideoSetting::current();
    $videoEmbed = $video->embedUrl();
    $videoThumb = $video->thumbnail ? asset($video->thumbnail) : null;
@endphp

@section('content')
<div class="dl-home">
    {{-- Hero --}}
    @if ($hero->is_active)
    <section class="dl-hero" data-reveal>
        <div class="dl-hero__grid">
            <div class="dl-hero__copy">
                <p class="dl-hero__brand">{{ $hero->eyebrow ?: 'Dental Link' }}</p>
                <h1 class="dl-hero__title">{{ $hero->resolvedTitle() }}</h1>
                @if ($hero->description)
                    <p class="dl-hero__lead">{{ $hero->description }}</p>
                @endif
                <div class="dl-hero__actions">
                    @if ($hero->primary_cta_text)
                        <a href="{{ $hero->resolvedUrl($hero->primary_cta_url, 'products.index') }}" class="dl-btn dl-btn--primary">{{ __($hero->primary_cta_text) }}</a>
                    @endif
                    @if ($hero->secondary_cta_text)
                        <a href="{{ $hero->resolvedUrl($hero->secondary_cta_url, 'partners.index') }}" class="dl-btn dl-btn--ghost">{{ __($hero->secondary_cta_text) }}</a>
                    @endif
                </div>
            </div>
            <div class="dl-hero__visual" aria-hidden="{{ $heroSide ? 'false' : 'true' }}">
                <div class="dl-hero__frame">
                    @if ($heroSide)
                        <img src="{{ $heroSide }}" alt="" class="dl-hero__image" loading="eager">
                    @else
                        <div class="dl-hero__fallback"></div>
                    @endif
                    <span class="dl-hero__glow"></span>
                    <span class="dl-hero__float dl-hero__float--a"></span>
                    <span class="dl-hero__float dl-hero__float--b"></span>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Official Partners — luxury logo wall --}}
    @if (isset($partners) && $partners->isNotEmpty())
    <section class="dl-section dl-partners" id="partners" data-reveal aria-labelledby="home-partners-heading">
        <div class="dl-section__rule" aria-hidden="true"></div>
        <header class="dl-section__head dl-section__head--center">
            <h2 class="dl-section__title" id="home-partners-heading">{{ __('Official Distribution Partners') }}</h2>
        </header>
        <div class="dl-logo-wall">
            @foreach ($partners as $partner)
                @if ($partner->url)
                    <a href="{{ $partner->url }}" class="dl-logo-wall__item" target="_blank" rel="noopener noreferrer" title="{{ $partner->name }}">
                        <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" loading="lazy">
                    </a>
                @else
                    <div class="dl-logo-wall__item" title="{{ $partner->name }}">
                        <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" loading="lazy">
                    </div>
                @endif
            @endforeach
        </div>
        <div class="dl-section__rule" aria-hidden="true"></div>
        <div class="dl-section__action">
            <a href="{{ route('partners.index') }}" class="dl-text-link">{{ __('View all brands') }} <span aria-hidden="true">→</span></a>
        </div>
    </section>
    @endif

    {{-- Featured Products — Apple-style cards --}}
    @if (isset($featured) && $featured->isNotEmpty())
    <section class="dl-section" id="featured" data-reveal aria-labelledby="home-featured-heading">
        <header class="dl-section__head">
            <div>
                <p class="dl-section__eyebrow">{{ __('Curated for clinics') }}</p>
                <h2 class="dl-section__title" id="home-featured-heading">{{ __('Featured Products') }}</h2>
            </div>
            <a href="{{ route('products.index') }}" class="dl-text-link">{{ __('Explore catalog') }} <span aria-hidden="true">→</span></a>
        </header>
        <div class="dl-product-grid">
            @foreach ($featured->take(8) as $p)
                @include('store.partials.showcase-product-card', ['product' => $p])
            @endforeach
        </div>
    </section>
    @endif

    {{-- Offers — premium cards --}}
    @if (isset($offers) && $offers->isNotEmpty())
    <section class="dl-section" id="offers" data-reveal aria-labelledby="home-offers-heading">
        <header class="dl-section__head">
            <div>
                <p class="dl-section__eyebrow">{{ __('Limited opportunities') }}</p>
                <h2 class="dl-section__title" id="home-offers-heading">{{ __('Special Offers') }}</h2>
            </div>
            <a href="{{ route('offers.index') }}" class="dl-text-link">{{ __('View all offers') }} <span aria-hidden="true">→</span></a>
        </header>
        <div class="dl-offer-grid">
            @foreach ($offers as $offer)
                <article class="dl-offer-card">
                    <p class="dl-offer-card__name">{{ $offer->name }}</p>
                    <p class="dl-offer-card__value">
                        @if ($offer->type === 'percentage')
                            <span class="dl-offer-card__num">{{ number_format($offer->value, 0) }}%</span>
                            <span class="dl-offer-card__off">{{ __('OFF') }}</span>
                        @else
                            <span class="dl-offer-card__num">{{ number_format($offer->value, 0) }}</span>
                            <span class="dl-offer-card__off">{{ __('OFF') }}</span>
                        @endif
                    </p>
                    @if ($offer->ends_at)
                        <p class="dl-offer-card__meta">{{ __('Until') }} {{ $offer->ends_at->format('M j, Y') }}</p>
                    @endif
                    <a href="{{ route('offers.index') }}" class="dl-btn dl-btn--soft">{{ __('Shop Now') }}</a>
                </article>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Why Dental Link --}}
    @if ($why->is_active)
    <section class="dl-section dl-why" id="why-dental-link" data-reveal aria-labelledby="home-why-heading">
        <header class="dl-section__head">
            <div>
                @if ($why->eyebrow)<p class="dl-section__eyebrow">{{ $why->eyebrow }}</p>@endif
                <h2 class="dl-section__title" id="home-why-heading">{{ __($why->title ?: 'Why Dental Link') }}</h2>
                @if ($why->description)<p class="dl-section__sub">{{ $why->description }}</p>@endif
            </div>
        </header>

        <div class="dl-why__split">
            <div class="dl-why__media">
                @if ($why->sideImageUrl())
                    <img src="{{ $why->sideImageUrl() }}" alt="" loading="lazy">
                @else
                    <div class="dl-why__media-fallback"></div>
                @endif
            </div>
            <div class="dl-why__cards">
                @forelse (($whyItems ?? collect()) as $item)
                    <article class="dl-why-card">
                        @if ($item->icon)
                            <img src="{{ asset($item->icon) }}" alt="" class="dl-why-card__icon" loading="lazy">
                        @else
                            <span class="dl-why-card__mark" aria-hidden="true"></span>
                        @endif
                        <div>
                            <h3 class="dl-why-card__title">{{ $item->title }}</h3>
                            @if ($item->description)<p class="dl-why-card__desc">{{ $item->description }}</p>@endif
                        </div>
                    </article>
                @empty
                    @foreach (['Official Distributor','Guaranteed Quality','Fast Delivery','Professional Support','Experienced Team','Trusted by Clinics'] as $fallback)
                        <article class="dl-why-card">
                            <span class="dl-why-card__mark" aria-hidden="true"></span>
                            <div><h3 class="dl-why-card__title">{{ $fallback }}</h3></div>
                        </article>
                    @endforeach
                @endforelse
            </div>
        </div>

        <div class="dl-mission">
            <article class="dl-glass-card">
                <h3 class="dl-glass-card__title">{{ __($why->mission_title ?: 'Mission') }}</h3>
                <p class="dl-glass-card__body">{{ $why->mission_body }}</p>
            </article>
            <article class="dl-glass-card">
                <h3 class="dl-glass-card__title">{{ __($why->vision_title ?: 'Vision') }}</h3>
                <p class="dl-glass-card__body">{{ $why->vision_body }}</p>
            </article>
        </div>

        <div class="dl-impact" aria-label="Impact" data-impact-counters>
            @foreach ([
                [$why->impact_stat1_value, $why->impact_stat1_label],
                [$why->impact_stat2_value, $why->impact_stat2_label],
                [$why->impact_stat3_value, $why->impact_stat3_label],
                [$why->impact_stat4_value, $why->impact_stat4_label],
                [$why->impact_stat5_value, $why->impact_stat5_label],
                [$why->impact_stat6_value, $why->impact_stat6_label],
            ] as [$value, $label])
                @if ($value || $label)
                <div class="dl-impact__item">
                    <span class="dl-impact__value" data-count="{{ $value }}">0</span>
                    <span class="dl-impact__label">{{ $label }}</span>
                </div>
                @endif
            @endforeach
        </div>
    </section>
    @endif

    {{-- Video — cinematic --}}
    @if ($video->is_active && ($videoEmbed || $videoThumb))
    <section class="dl-section dl-video" id="video" data-reveal aria-labelledby="home-video-heading">
        <header class="dl-section__head dl-section__head--center">
            @if ($video->eyebrow)<p class="dl-section__eyebrow">{{ $video->eyebrow }}</p>@endif
            <h2 class="dl-section__title" id="home-video-heading">{{ __($video->title ?: 'Company Video') }}</h2>
            @if ($video->description)<p class="dl-section__sub">{{ $video->description }}</p>@endif
        </header>
        <div class="dl-video__stage">
            @if ($videoEmbed)
                <button type="button" class="dl-video__trigger" data-video-open data-video-src="{{ $videoEmbed }}" aria-label="{{ __('Play video') }}">
                    @if ($videoThumb)
                        <img src="{{ $videoThumb }}" alt="" class="dl-video__poster" loading="lazy">
                    @else
                        <span class="dl-video__poster dl-video__poster--empty"></span>
                    @endif
                    <span class="dl-video__play" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                </button>
                <div class="dl-video__modal" data-video-modal hidden>
                    <div class="dl-video__modal-backdrop" data-video-close></div>
                    <div class="dl-video__modal-frame">
                        <button type="button" class="dl-video__close" data-video-close aria-label="{{ __('Close') }}">×</button>
                        <iframe title="{{ $video->title ?: 'Dental Link video' }}" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            @elseif ($videoThumb)
                <img src="{{ $videoThumb }}" alt="{{ $video->title }}" class="dl-video__poster" loading="lazy">
            @endif
        </div>
    </section>
    @endif

    {{-- Events — timeline --}}
    @if (isset($events) && $events->isNotEmpty())
    <section class="dl-section" id="events" data-reveal aria-labelledby="home-events-heading">
        <header class="dl-section__head">
            <div>
                <p class="dl-section__eyebrow">{{ __('Gatherings') }}</p>
                <h2 class="dl-section__title" id="home-events-heading">{{ __('Events') }}</h2>
            </div>
            <a href="{{ route('events.index') }}" class="dl-text-link">{{ __('View all events') }} <span aria-hidden="true">→</span></a>
        </header>
        <ol class="dl-timeline">
            @foreach ($events as $event)
                <li class="dl-timeline__item">
                    <div class="dl-timeline__marker" aria-hidden="true"></div>
                    <div class="dl-timeline__card">
                        @if ($event->event_date)
                            <p class="dl-timeline__year">{{ $event->event_date->format('Y') }}</p>
                            <p class="dl-timeline__date">{{ $event->event_date->format('M j · g:i A') }}</p>
                        @endif
                        <h3 class="dl-timeline__title">
                            @if ($event->url)
                                <a href="{{ $event->url }}" target="_blank" rel="noopener noreferrer">{{ $event->title }}</a>
                            @else
                                {{ $event->title }}
                            @endif
                        </h3>
                        @if ($event->location)<p class="dl-timeline__meta">{{ $event->location }}</p>@endif
                        @if ($event->description)<p class="dl-timeline__desc">{{ $event->description }}</p>@endif
                    </div>
                </li>
            @endforeach
        </ol>
    </section>
    @endif

    {{-- Reviews --}}
    @if (isset($testimonials) && $testimonials->isNotEmpty())
    <section class="dl-section" id="reviews" data-reveal aria-labelledby="home-reviews-heading">
        <header class="dl-section__head dl-section__head--center">
            <p class="dl-section__eyebrow">{{ __('Trusted by clinics') }}</p>
            <h2 class="dl-section__title" id="home-reviews-heading">{{ __('Reviews') }}</h2>
        </header>
        <div class="dl-review-grid">
            @foreach ($testimonials as $review)
                <blockquote class="dl-review-card">
                    <div class="dl-review-card__top">
                        @if ($review->avatar)
                            <img src="{{ asset($review->avatar) }}" alt="" class="dl-review-card__avatar" loading="lazy">
                        @else
                            <span class="dl-review-card__avatar dl-review-card__avatar--fallback">{{ mb_substr($review->author_name, 0, 1) }}</span>
                        @endif
                        <div>
                            <cite class="dl-review-card__name">{{ $review->author_name }}</cite>
                            @if ($review->author_title)<span class="dl-review-card__role">{{ $review->author_title }}</span>@endif
                        </div>
                        @if ($review->company_logo)
                            <img src="{{ asset($review->company_logo) }}" alt="" class="dl-review-card__logo" loading="lazy">
                        @endif
                    </div>
                    <div class="dl-review-card__stars" aria-label="{{ $review->rating }} out of 5">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= $review->rating ? 'is-on' : '' }}">★</span>
                        @endfor
                    </div>
                    <p class="dl-review-card__body">“{{ $review->body }}”</p>
                </blockquote>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Branches --}}
    @if (isset($branches) && $branches->isNotEmpty())
    <section class="dl-section" id="branches" data-reveal aria-labelledby="home-branches-heading">
        <header class="dl-section__head">
            <div>
                <p class="dl-section__eyebrow">{{ __('Find us') }}</p>
                <h2 class="dl-section__title" id="home-branches-heading">{{ __('Branches') }}</h2>
            </div>
            <a href="{{ route('branches.index') }}" class="dl-text-link">{{ __('View all branches') }} <span aria-hidden="true">→</span></a>
        </header>
        <div class="dl-branch-grid">
            @foreach ($branches as $branch)
                @php
                    $mapQuery = $branch->address ?: ($branch->city ?: $branch->name);
                    $mapEmbed = $branch->map_url
                        ? (str_contains($branch->map_url, 'output=embed')
                            ? $branch->map_url
                            : 'https://maps.google.com/maps?q='.urlencode($mapQuery).'&z=15&output=embed')
                        : 'https://maps.google.com/maps?q='.urlencode($mapQuery).'&z=15&output=embed';
                    $mapLink = $branch->map_url ?: 'https://www.google.com/maps/search/?api=1&query='.urlencode($mapQuery);
                @endphp
                <article class="dl-branch-card">
                    <div class="dl-branch-card__map" aria-hidden="true">
                        @if ($branch->image)
                            <div class="dl-branch-card__photo" style="background-image: url('{{ asset($branch->image) }}')"></div>
                        @else
                            <iframe
                                src="{{ $mapEmbed }}"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title=""
                                tabindex="-1"
                            ></iframe>
                        @endif
                    </div>
                    <div class="dl-branch-card__veil"></div>
                    <div class="dl-branch-card__content">
                        <div class="dl-branch-card__top">
                            <span class="dl-branch-card__pin" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            </span>
                            <h3 class="dl-branch-card__name">{{ $branch->city ?: $branch->name }}</h3>
                            @if ($branch->city && $branch->name !== $branch->city)
                                <p class="dl-branch-card__sub">{{ $branch->name }}</p>
                            @endif
                            @if ($branch->address)
                                <p class="dl-branch-card__address">{{ $branch->address }}</p>
                            @endif
                        </div>
                        <div class="dl-branch-card__actions">
                            <a href="{{ $mapLink }}" target="_blank" rel="noopener noreferrer" class="dl-branch-btn dl-branch-btn--primary">{{ __('View on Map') }}</a>
                            @if ($branch->phone)
                                <a href="tel:{{ preg_replace('/\s+/', '', $branch->phone) }}" class="dl-branch-btn">{{ __('Call') }}</a>
                            @endif
                            @if ($branch->whatsapp)
                                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $branch->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="dl-branch-btn">{{ __('WhatsApp') }}</a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection

@push('styles')
<style>
.dl-home {
    --dl-red: #C8102E;
    --dl-red-dark: #9E0C24;
    --dl-ink: #1E1E1E;
    --dl-muted: #6B7280;
    --dl-medical: #F7F8FA;
    --dl-silver: #ECECEC;
    --dl-white: #FFFFFF;
    --dl-radius: 1.375rem;
    --dl-shadow: 0 16px 40px rgba(30, 30, 30, 0.06);
    --dl-shadow-hover: 0 24px 56px rgba(30, 30, 30, 0.1);
    display: flex;
    flex-direction: column;
    gap: clamp(3.5rem, 7vw, 6rem);
    margin: 0;
    padding-bottom: 2rem;
    font-family: var(--store-font);
}
.dl-home [data-reveal] {
    opacity: 0;
    transform: translateY(22px);
    transition: opacity 0.7s var(--store-ease), transform 0.7s var(--store-ease);
}
.dl-home [data-reveal].is-in {
    opacity: 1;
    transform: none;
}

.dl-section__head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 1.75rem;
}
.dl-section__head--center {
    flex-direction: column;
    align-items: center;
    text-align: center;
}
.dl-section__eyebrow {
    margin: 0 0 0.4rem;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--dl-red);
}
.dl-section__title {
    margin: 0;
    font-family: var(--store-display);
    font-size: clamp(1.5rem, 3vw, 2rem);
    font-weight: 600;
    letter-spacing: -0.03em;
    color: var(--dl-ink);
}
.dl-section__sub {
    margin: 0.5rem 0 0;
    color: var(--dl-muted);
    font-size: 0.95rem;
    line-height: 1.6;
}
.dl-section__rule {
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--dl-silver), transparent);
    margin: 0.5rem 0 1.5rem;
}
.dl-section__action { text-align: center; margin-top: 1.25rem; }
.dl-text-link {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--dl-red);
    text-decoration: none;
}
.dl-text-link:hover { color: var(--dl-red-dark); }

.dl-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    min-height: 2.75rem;
    padding: 0.7rem 1.35rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: transform 0.25s var(--store-ease), box-shadow 0.25s var(--store-ease), background 0.25s ease, color 0.25s ease;
}
.dl-btn--primary {
    background: var(--dl-red);
    color: #fff;
    box-shadow: 0 10px 28px rgba(200, 16, 46, 0.28);
}
.dl-btn--primary:hover {
    background: var(--dl-red-dark);
    transform: translateY(-2px);
}
.dl-btn--ghost {
    background: rgba(255,255,255,0.55);
    color: var(--dl-ink);
    border: 1px solid rgba(30,30,30,0.08);
    backdrop-filter: blur(12px);
}
.dl-btn--ghost:hover { background: #fff; transform: translateY(-2px); }
.dl-btn--soft {
    background: rgba(200, 16, 46, 0.08);
    color: var(--dl-red);
}
.dl-btn--soft:hover { background: rgba(200, 16, 46, 0.14); }
.dl-btn--ghost-dark {
    background: rgba(255,255,255,0.18);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.35);
}

/* Hero */
.dl-hero { display: flex; flex-direction: column; gap: 2rem; }
.dl-hero__grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
    align-items: center;
}
@media (min-width: 900px) {
    .dl-hero__grid { grid-template-columns: 1.05fr 0.95fr; gap: 2.5rem; }
}
.dl-hero__brand {
    margin: 0 0 0.75rem;
    font-family: var(--store-display);
    font-size: 0.9375rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    color: var(--dl-red);
}
.dl-hero__title {
    margin: 0;
    font-family: var(--store-display);
    font-size: clamp(2.1rem, 5vw, 3.35rem);
    font-weight: 700;
    line-height: 1.08;
    letter-spacing: -0.04em;
    color: var(--dl-ink);
}
.dl-hero__lead {
    margin: 1rem 0 0;
    font-size: 1.05rem;
    line-height: 1.55;
    color: var(--dl-muted);
}
.dl-hero__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-top: 1.75rem;
}
.dl-hero__frame {
    position: relative;
    aspect-ratio: 4 / 5;
    border-radius: calc(var(--dl-radius) + 0.25rem);
    overflow: hidden;
    background: linear-gradient(145deg, #1E1E1E 0%, #3a1218 55%, var(--dl-red) 130%);
    box-shadow: var(--dl-shadow-hover);
}
.dl-hero__image,
.dl-hero__fallback {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.dl-hero__fallback {
    background:
        radial-gradient(circle at 70% 30%, rgba(200,16,46,0.45), transparent 40%),
        linear-gradient(160deg, #222 0%, #4a1520 100%);
}
.dl-hero__glow {
    position: absolute;
    inset: auto -10% -20% 20%;
    height: 55%;
    background: radial-gradient(ellipse, rgba(200,16,46,0.45), transparent 70%);
    pointer-events: none;
}
.dl-hero__float {
    position: absolute;
    width: 4.5rem;
    height: 4.5rem;
    border-radius: 1.25rem;
    background: rgba(255,255,255,0.16);
    border: 1px solid rgba(255,255,255,0.28);
    backdrop-filter: blur(10px);
    animation: dl-float 5.5s ease-in-out infinite;
}
.dl-hero__float--a { top: 14%; left: 8%; }
.dl-hero__float--b { right: 10%; bottom: 18%; width: 3.25rem; height: 3.25rem; animation-delay: -2s; }
@keyframes dl-float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.dl-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    padding: 1.5rem;
    border-radius: var(--dl-radius);
    background: rgba(255,255,255,0.72);
    border: 1px solid rgba(236,236,236,0.9);
    box-shadow: var(--dl-shadow);
    backdrop-filter: blur(16px);
}
@media (min-width: 768px) {
    .dl-stats { grid-template-columns: repeat(4, 1fr); padding: 1.75rem 1.5rem; }
}
.dl-stats__item { text-align: center; }
.dl-stats__value {
    display: block;
    font-family: var(--store-display);
    font-size: clamp(1.75rem, 3vw, 2.25rem);
    font-weight: 700;
    letter-spacing: -0.04em;
    color: var(--dl-ink);
}
.dl-stats__label {
    display: block;
    margin-top: 0.25rem;
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--dl-muted);
}

/* Partners logo wall */
.dl-logo-wall {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.75rem 1.25rem;
    align-items: center;
}
@media (min-width: 640px) { .dl-logo-wall { grid-template-columns: repeat(3, 1fr); } }
@media (min-width: 900px) { .dl-logo-wall { grid-template-columns: repeat(5, 1fr); } }
.dl-logo-wall__item {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 5rem;
    padding: 1rem;
    text-decoration: none;
}
.dl-logo-wall__item img {
    max-width: 8.5rem;
    max-height: 3.25rem;
    width: auto;
    height: auto;
    object-fit: contain;
    filter: grayscale(1);
    opacity: 0.55;
    transition: filter 0.35s ease, opacity 0.35s ease, transform 0.35s ease;
}
.dl-logo-wall__item:hover img {
    filter: none;
    opacity: 1;
    transform: scale(1.04);
}

/* Featured products */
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
    border-radius: var(--dl-radius);
    background: rgba(255,255,255,0.88);
    box-shadow: var(--dl-shadow);
    overflow: hidden;
    transition: transform 0.35s var(--store-ease), box-shadow 0.35s var(--store-ease), background 0.35s ease;
}
.dl-product-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--dl-shadow-hover);
    background: #fff;
}
.dl-product-card__media {
    display: block;
    aspect-ratio: 1;
    overflow: hidden;
    background: var(--dl-medical);
}
.dl-product-card__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.55s var(--store-ease);
}
.dl-product-card:hover .dl-product-card__media img { transform: scale(1.06); }
.dl-product-card__placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    font-family: var(--store-display);
    font-size: 2rem;
    font-weight: 700;
    color: var(--dl-red);
    background: linear-gradient(145deg, #fff, var(--dl-medical));
}
.dl-product-card__body { padding: 1.15rem 1.2rem 1.35rem; display: flex; flex-direction: column; gap: 0.35rem; flex: 1; }
.dl-product-card__brand {
    margin: 0;
    font-size: 0.6875rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--dl-muted);
}
.dl-product-card__title { margin: 0; font-size: 0.95rem; font-weight: 600; line-height: 1.35; }
.dl-product-card__title a { color: var(--dl-ink); text-decoration: none; }
.dl-product-card__desc {
    margin: 0;
    font-size: 0.8125rem;
    line-height: 1.5;
    color: var(--dl-muted);
    flex: 1;
}
.dl-product-card__link {
    margin-top: 0.65rem;
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--dl-red);
    text-decoration: none;
}

/* Offers */
.dl-offer-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}
@media (min-width: 640px) { .dl-offer-grid { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1024px) { .dl-offer-grid { grid-template-columns: repeat(3, 1fr); } }
.dl-offer-card {
    padding: 1.75rem 1.5rem;
    border-radius: var(--dl-radius);
    background: linear-gradient(160deg, #fff 0%, var(--dl-medical) 100%);
    box-shadow: var(--dl-shadow);
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.dl-offer-card__name {
    margin: 0;
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--dl-muted);
}
.dl-offer-card__value {
    display: flex;
    align-items: baseline;
    gap: 0.45rem;
    margin: 0.25rem 0 0.5rem;
}
.dl-offer-card__num {
    font-family: var(--store-display);
    font-size: 3rem;
    font-weight: 700;
    letter-spacing: -0.05em;
    color: var(--dl-ink);
    line-height: 1;
}
.dl-offer-card__off {
    font-size: 0.875rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    color: var(--dl-red);
}
.dl-offer-card__meta { margin: 0 0 0.75rem; font-size: 0.8125rem; color: var(--dl-muted); }

/* Why */
.dl-why__split {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
    align-items: stretch;
}
@media (min-width: 900px) {
    .dl-why__split { grid-template-columns: 0.9fr 1.1fr; gap: 2rem; }
}
.dl-why__media {
    border-radius: var(--dl-radius);
    overflow: hidden;
    min-height: 18rem;
    background: var(--dl-medical);
    box-shadow: var(--dl-shadow);
}
.dl-why__media img,
.dl-why__media-fallback {
    width: 100%;
    height: 100%;
    object-fit: cover;
    min-height: 18rem;
}
.dl-why__media-fallback {
    background:
        radial-gradient(circle at 30% 30%, rgba(200,16,46,0.2), transparent 45%),
        linear-gradient(145deg, #fff, #ececec);
}
.dl-why__cards {
    display: grid;
    grid-template-columns: 1fr;
    gap: 0.75rem;
}
@media (min-width: 640px) { .dl-why__cards { grid-template-columns: repeat(2, 1fr); } }
.dl-why-card {
    display: flex;
    gap: 0.85rem;
    padding: 1rem 1.1rem;
    border-radius: 1.1rem;
    background: rgba(255,255,255,0.8);
    box-shadow: 0 8px 24px rgba(30,30,30,0.04);
}
.dl-why-card__icon { width: 1.75rem; height: 1.75rem; object-fit: contain; flex-shrink: 0; }
.dl-why-card__mark {
    width: 0.55rem;
    height: 0.55rem;
    margin-top: 0.45rem;
    border-radius: 9999px;
    background: var(--dl-red);
    flex-shrink: 0;
}
.dl-why-card__title { margin: 0; font-size: 0.9375rem; font-weight: 600; color: var(--dl-ink); }
.dl-why-card__desc { margin: 0.25rem 0 0; font-size: 0.8125rem; color: var(--dl-muted); line-height: 1.45; }

.dl-mission {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
    margin-top: 2rem;
}
@media (min-width: 768px) { .dl-mission { grid-template-columns: 1fr 1fr; } }
.dl-glass-card {
    padding: 1.5rem 1.4rem;
    border-radius: var(--dl-radius);
    background: rgba(255,255,255,0.55);
    border: 1px solid rgba(255,255,255,0.7);
    box-shadow: var(--dl-shadow);
    backdrop-filter: blur(18px);
}
.dl-glass-card__title {
    margin: 0 0 0.5rem;
    font-family: var(--store-display);
    font-size: 1.05rem;
    font-weight: 600;
    color: var(--dl-red);
}
.dl-glass-card__body { margin: 0; color: var(--dl-muted); line-height: 1.6; font-size: 0.9375rem; }

.dl-impact {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem 0.75rem;
    margin-top: 2rem;
    padding: 1.5rem 1rem;
    border-radius: var(--dl-radius);
    background:
        radial-gradient(ellipse 70% 120% at 0% 0%, rgba(200, 16, 46, 0.06), transparent 55%),
        #fff;
    border: 1px solid var(--dl-silver);
    box-shadow: var(--dl-shadow);
}
@media (min-width: 768px) {
    .dl-impact { grid-template-columns: repeat(3, 1fr); padding: 1.75rem 1.25rem; }
}
@media (min-width: 1100px) {
    .dl-impact { grid-template-columns: repeat(6, 1fr); gap: 1rem; }
}
.dl-impact__item { text-align: center; padding: 0.5rem; }
.dl-impact__value {
    display: block;
    font-family: var(--store-display);
    font-size: clamp(1.55rem, 2.6vw, 2.1rem);
    font-weight: 700;
    letter-spacing: -0.04em;
    color: var(--dl-red);
    font-variant-numeric: tabular-nums;
}
.dl-impact__label {
    display: block;
    margin-top: 0.3rem;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.02em;
    line-height: 1.35;
    color: var(--dl-muted);
}

/* Video */
.dl-video__stage { position: relative; }
.dl-video__trigger {
    position: relative;
    display: block;
    width: 100%;
    padding: 0;
    border: none;
    border-radius: calc(var(--dl-radius) + 0.15rem);
    overflow: hidden;
    cursor: pointer;
    background: #111;
    aspect-ratio: 16 / 9;
    box-shadow: var(--dl-shadow-hover);
}
.dl-video__poster {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(0.72);
    transition: transform 0.6s var(--store-ease), filter 0.35s ease;
}
.dl-video__poster--empty {
    background: linear-gradient(145deg, #1a1a1a, #3a1218);
}
.dl-video__trigger:hover .dl-video__poster { transform: scale(1.03); filter: brightness(0.8); }
.dl-video__play {
    position: absolute;
    inset: 50% auto auto 50%;
    transform: translate(-50%, -50%);
    width: 4.25rem;
    height: 4.25rem;
    border-radius: 9999px;
    display: grid;
    place-items: center;
    color: #fff;
    background: rgba(255,255,255,0.18);
    border: 1px solid rgba(255,255,255,0.45);
    backdrop-filter: blur(10px);
    transition: transform 0.25s ease, background 0.25s ease;
}
.dl-video__trigger:hover .dl-video__play {
    transform: translate(-50%, -50%) scale(1.06);
    background: var(--dl-red);
    border-color: transparent;
}
.dl-video__modal {
    position: fixed;
    inset: 0;
    z-index: 80;
    display: grid;
    place-items: center;
    padding: 1.25rem;
}
.dl-video__modal[hidden] { display: none !important; }
.dl-video__modal-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(20,20,20,0.72);
    backdrop-filter: blur(6px);
}
.dl-video__modal-frame {
    position: relative;
    z-index: 1;
    width: 100%;
    aspect-ratio: 16 / 9;
    border-radius: 1rem;
    overflow: hidden;
    background: #000;
}
.dl-video__modal-frame iframe { width: 100%; height: 100%; border: 0; }
.dl-video__close {
    position: absolute;
    top: 0.5rem;
    right: 0.65rem;
    z-index: 2;
    width: 2rem;
    height: 2rem;
    border: none;
    border-radius: 9999px;
    background: rgba(0,0,0,0.55);
    color: #fff;
    font-size: 1.25rem;
    cursor: pointer;
}

/* Events timeline */
.dl-timeline {
    list-style: none;
    margin: 0;
    padding: 0 0 0 1.25rem;
    border-left: 1px solid var(--dl-silver);
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}
.dl-timeline__item { position: relative; padding-left: 1.5rem; }
.dl-timeline__marker {
    position: absolute;
    left: -1.5rem;
    top: 0.35rem;
    width: 0.65rem;
    height: 0.65rem;
    border-radius: 9999px;
    background: var(--dl-red);
    box-shadow: 0 0 0 4px rgba(200,16,46,0.12);
    transform: translateX(-50%);
}
.dl-timeline__year {
    margin: 0;
    font-family: var(--store-display);
    font-size: 1.5rem;
    font-weight: 700;
    letter-spacing: -0.03em;
    color: var(--dl-ink);
}
.dl-timeline__date { margin: 0.15rem 0 0; font-size: 0.75rem; color: var(--dl-red); font-weight: 600; }
.dl-timeline__title { margin: 0.35rem 0 0; font-size: 1.05rem; font-weight: 600; }
.dl-timeline__title a { color: inherit; text-decoration: none; }
.dl-timeline__title a:hover { color: var(--dl-red); }
.dl-timeline__meta,
.dl-timeline__desc { margin: 0.3rem 0 0; font-size: 0.875rem; color: var(--dl-muted); line-height: 1.5; }

/* Reviews */
.dl-review-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}
@media (min-width: 768px) { .dl-review-grid { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1100px) { .dl-review-grid { grid-template-columns: repeat(3, 1fr); } }
.dl-review-card {
    margin: 0;
    padding: 1.35rem 1.3rem;
    border-radius: var(--dl-radius);
    background: rgba(255,255,255,0.85);
    box-shadow: var(--dl-shadow);
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}
.dl-review-card__top {
    display: grid;
    grid-template-columns: auto 1fr auto;
    gap: 0.75rem;
    align-items: center;
}
.dl-review-card__avatar {
    width: 2.75rem;
    height: 2.75rem;
    border-radius: 9999px;
    object-fit: cover;
}
.dl-review-card__avatar--fallback {
    display: grid;
    place-items: center;
    background: rgba(200,16,46,0.1);
    color: var(--dl-red);
    font-weight: 700;
}
.dl-review-card__name {
    display: block;
    font-style: normal;
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--dl-ink);
}
.dl-review-card__role { display: block; font-size: 0.75rem; color: var(--dl-muted); }
.dl-review-card__logo { max-width: 3.5rem; max-height: 1.5rem; object-fit: contain; opacity: 0.7; }
.dl-review-card__stars { color: #d1d5db; letter-spacing: 0.08em; }
.dl-review-card__stars .is-on { color: var(--dl-red); }
.dl-review-card__body { margin: 0; font-size: 0.9375rem; line-height: 1.55; color: #374151; }

/* Branches */
.dl-branch-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.15rem;
}
@media (min-width: 768px) { .dl-branch-grid { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1100px) { .dl-branch-grid { grid-template-columns: repeat(3, 1fr); } }
.dl-branch-card {
    position: relative;
    min-height: 18rem;
    border-radius: 1.35rem;
    overflow: hidden;
    border: 1px solid #ECECEC;
    background: #1a1a1a;
    box-shadow: 0 16px 40px rgba(30, 30, 30, 0.08);
    transition: transform 0.3s var(--store-ease), box-shadow 0.3s var(--store-ease);
}
.dl-branch-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 24px 48px rgba(30, 30, 30, 0.12);
}
.dl-branch-card__map {
    position: absolute;
    inset: 0;
    overflow: hidden;
    pointer-events: none;
}
.dl-branch-card__map iframe,
.dl-branch-card__photo {
    position: absolute;
    inset: -8%;
    width: 116%;
    height: 116%;
    border: 0;
    filter: grayscale(0.15) saturate(0.9);
}
.dl-branch-card__photo {
    background-size: cover;
    background-position: center;
}
.dl-branch-card__veil {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(180deg, rgba(18, 8, 9, 0.2) 0%, rgba(18, 8, 9, 0.45) 42%, rgba(18, 8, 9, 0.88) 100%),
        linear-gradient(115deg, rgba(161, 29, 31, 0.22), transparent 55%);
}
.dl-branch-card__content {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 1.15rem;
    min-height: 18rem;
    padding: 1.35rem 1.25rem 1.25rem;
    color: #fff;
}
.dl-branch-card__pin {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2rem;
    height: 2rem;
    margin-bottom: 0.65rem;
    border-radius: 9999px;
    color: #fff;
    background: rgba(161, 29, 31, 0.92);
    box-shadow: 0 8px 18px rgba(161, 29, 31, 0.35);
}
.dl-branch-card__name {
    margin: 0;
    font-family: var(--store-display);
    font-size: 1.45rem;
    font-weight: 700;
    letter-spacing: -0.03em;
}
.dl-branch-card__sub,
.dl-branch-card__address {
    margin: 0.35rem 0 0;
    font-size: 0.875rem;
    line-height: 1.5;
    color: rgba(255,255,255,0.8);
}
.dl-branch-card__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}
.dl-branch-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 2.35rem;
    padding: 0.45rem 0.9rem;
    border-radius: 0.8rem;
    font-size: 0.8125rem;
    font-weight: 600;
    text-decoration: none;
    color: #fff;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.22);
    backdrop-filter: blur(10px);
    transition: background 0.2s ease, transform 0.2s ease;
}
.dl-branch-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-1px);
    color: #fff;
}
.dl-branch-btn--primary {
    color: #A11D1F;
    background: #fff;
    border-color: transparent;
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.18);
}
.dl-branch-btn--primary:hover {
    color: #7E1517;
    background: #fff;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-reveal]').forEach(function (el) {
        if (!('IntersectionObserver' in window)) {
            el.classList.add('is-in');
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-in');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
        io.observe(el);
    });

    function parseCountValue(raw) {
        var text = String(raw || '').trim();
        var match = text.replace(/,/g, '').match(/^([^0-9]*)([0-9]+(?:\.[0-9]+)?)(.*)$/);
        if (!match) {
            return { prefix: '', number: NaN, suffix: text, decimals: 0 };
        }
        var numberPart = match[2];
        return {
            prefix: match[1] || '',
            number: parseFloat(numberPart),
            suffix: match[3] || '',
            decimals: numberPart.indexOf('.') >= 0 ? numberPart.split('.')[1].length : 0
        };
    }

    function animateCount(el) {
        if (el.dataset.counted === '1') return;
        var parsed = parseCountValue(el.getAttribute('data-count'));
        if (!isFinite(parsed.number)) {
            el.textContent = el.getAttribute('data-count') || '';
            el.dataset.counted = '1';
            return;
        }

        el.dataset.counted = '1';
        var duration = 1400;
        var start = null;
        var from = 0;
        var to = parsed.number;

        function frame(ts) {
            if (start === null) start = ts;
            var progress = Math.min((ts - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            var current = from + (to - from) * eased;
            var display = parsed.decimals > 0
                ? current.toFixed(parsed.decimals)
                : Math.round(current).toLocaleString('en-US');
            el.textContent = parsed.prefix + display + parsed.suffix;
            if (progress < 1) {
                requestAnimationFrame(frame);
            } else {
                var finalNum = parsed.decimals > 0
                    ? to.toFixed(parsed.decimals)
                    : Math.round(to).toLocaleString('en-US');
                el.textContent = parsed.prefix + finalNum + parsed.suffix;
            }
        }
        requestAnimationFrame(frame);
    }

    var countersRoot = document.querySelector('[data-impact-counters]');
    if (countersRoot) {
        var counterEls = countersRoot.querySelectorAll('[data-count]');
        if (!('IntersectionObserver' in window)) {
            counterEls.forEach(animateCount);
        } else {
            var counterIo = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animateCount(entry.target);
                        counterIo.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.35 });
            counterEls.forEach(function (el) { counterIo.observe(el); });
        }
    }

    var openBtn = document.querySelector('[data-video-open]');
    var modal = document.querySelector('[data-video-modal]');
    if (openBtn && modal) {
        var frame = modal.querySelector('iframe');
        var src = openBtn.getAttribute('data-video-src');
        function openVideo() {
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
            if (frame && src) frame.src = src + (src.indexOf('?') > -1 ? '&' : '?') + 'autoplay=1';
        }
        function closeVideo() {
            modal.hidden = true;
            document.body.style.overflow = '';
            if (frame) frame.src = '';
        }
        openBtn.addEventListener('click', openVideo);
        modal.querySelectorAll('[data-video-close]').forEach(function (el) {
            el.addEventListener('click', closeVideo);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.hidden) closeVideo();
        });
    }
});
</script>
@endpush
