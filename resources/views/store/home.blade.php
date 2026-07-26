@extends('store.layouts.app')

@php
    $hero = $hero ?? \App\Models\HomeHeroSetting::current();
    $heroBg = $hero->backgroundUrl($banners ?? null);
    $why = $why ?? \App\Models\HomeWhySetting::current();
    $video = $video ?? \App\Models\HomeVideoSetting::current();
    $videoEmbed = $video->embedUrl();
@endphp

@section('content')
<div class="store-home">
    {{-- Hero --}}
    @if ($hero->is_active)
    <section class="store-home-hero" @if ($heroBg) style="--store-hero-bg: url('{{ $heroBg }}')" @endif>
        <div class="store-home-hero__overlay" aria-hidden="true"></div>
        <div class="store-home-hero__inner">
            <div class="store-home-hero__content">
                @if ($hero->eyebrow)
                    <p class="store-home-hero__eyebrow">{{ $hero->eyebrow }}</p>
                @endif
                <h1 class="store-home-hero__title">{{ $hero->resolvedTitle() }}</h1>
                @if ($hero->description)
                    <p class="store-home-hero__desc">{{ $hero->description }}</p>
                @endif
                <div class="store-home-hero__actions">
                    @if ($hero->primary_cta_text)
                        <a href="{{ $hero->resolvedUrl($hero->primary_cta_url, 'products.index') }}" class="store-home-hero__cta store-home-hero__cta--primary">{{ $hero->primary_cta_text }}</a>
                    @endif
                    @if ($hero->secondary_cta_text)
                        <a href="{{ $hero->resolvedUrl($hero->secondary_cta_url, 'offers.index') }}" class="store-home-hero__cta store-home-hero__cta--ghost">{{ $hero->secondary_cta_text }}</a>
                    @endif
                </div>
            </div>

            @if ($hero->show_stats)
            <div class="store-home-hero__stats" aria-label="Store highlights">
                <div class="store-home-hero__stat">
                    <span class="store-home-hero__stat-value">{{ ($partners ?? collect())->count() ?: '—' }}</span>
                    <span class="store-home-hero__stat-label">{{ $hero->stat1_label ?: 'Partners' }}</span>
                </div>
                <div class="store-home-hero__stat">
                    <span class="store-home-hero__stat-value">{{ ($featured ?? collect())->count() > 0 ? ($featured->count() . '+') : '—' }}</span>
                    <span class="store-home-hero__stat-label">{{ $hero->stat2_label ?: 'Featured picks' }}</span>
                </div>
                <div class="store-home-hero__stat">
                    <span class="store-home-hero__stat-value">{{ ($branches ?? collect())->count() ?: '—' }}</span>
                    <span class="store-home-hero__stat-label">{{ $hero->stat3_label ?: 'Branches' }}</span>
                </div>
            </div>
            @endif
        </div>
    </section>
    @endif

    {{-- Official Partners --}}
    @if (isset($partners) && $partners->isNotEmpty())
        <section class="store-home-rail store-home-rail--partners" aria-labelledby="home-partners-heading">
            @include('store.partials.home-section-header', [
                'headingId' => 'home-partners-heading',
                'eyebrow' => 'Trusted worldwide',
                'title' => 'Official Partners',
                'viewAllUrl' => route('partners.index'),
                'viewAllLabel' => 'View all',
            ])
            <div class="store-home-rail__track store-home-rail__track--carousel">
                @include('store.partials.home-rail-nav')
                <div class="swiper store-home-swiper store-home-swiper--partners" data-home-carousel>
                    <div class="swiper-wrapper">
                        @foreach ($partners as $partner)
                            <div class="swiper-slide">
                                @if ($partner->url)
                                    <a href="{{ $partner->url }}" class="store-home-partner" target="_blank" rel="noopener noreferrer" title="{{ $partner->name }}">
                                        <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" class="store-home-partner__logo" loading="lazy">
                                    </a>
                                @else
                                    <div class="store-home-partner">
                                        <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" class="store-home-partner__logo" loading="lazy">
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Featured Products --}}
    @if (isset($featured) && $featured->isNotEmpty())
        <section class="store-home-rail store-home-rail--products" aria-labelledby="home-featured-heading">
            @include('store.partials.home-section-header', [
                'headingId' => 'home-featured-heading',
                'title' => 'Featured Products',
                'subtitle' => 'Hand-picked essentials for your practice',
                'viewAllUrl' => route('products.index', ['is_premium' => 1]),
                'viewAllLabel' => 'View all',
            ])
            <div class="store-home-rail__track store-home-rail__track--carousel">
                @include('store.partials.home-rail-nav')
                <div class="swiper store-home-swiper store-home-swiper--featured" data-home-carousel>
                    <div class="swiper-wrapper">
                        @foreach ($featured as $p)
                            <div class="swiper-slide">
                                @include('store.partials.product-card', ['product' => $p, 'compact' => true])
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Offers --}}
    @if (isset($offers) && $offers->isNotEmpty())
        <section class="store-home-rail store-home-rail--offers" aria-labelledby="home-offers-heading">
            @include('store.partials.home-section-header', [
                'headingId' => 'home-offers-heading',
                'title' => 'Offers',
                'subtitle' => 'Current deals for your clinic',
                'viewAllUrl' => route('offers.index'),
                'viewAllLabel' => 'View all',
            ])
            <div class="store-home-grid store-home-grid--offers">
                @foreach ($offers as $offer)
                    <article class="store-home-offer">
                        <h3 class="store-home-offer__title">{{ $offer->name }}</h3>
                        <p class="store-home-offer__value">
                            @if ($offer->type === 'percentage')
                                {{ number_format($offer->value, 0) }}% off
                            @else
                                {{ number_format($offer->value, 2) }} off
                            @endif
                        </p>
                        @if ($offer->ends_at)
                            <p class="store-home-offer__meta">Valid until {{ $offer->ends_at->format('M j, Y') }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Why Dental Link --}}
    @if ($why->is_active && isset($whyItems) && $whyItems->isNotEmpty())
        <section class="store-home-why" aria-labelledby="home-why-heading">
            @include('store.partials.home-section-header', [
                'headingId' => 'home-why-heading',
                'eyebrow' => $why->eyebrow,
                'title' => $why->title ?: 'Why Dental Link',
                'subtitle' => $why->description,
            ])
            <div class="store-home-grid store-home-grid--why">
                @foreach ($whyItems as $item)
                    <article class="store-home-why-card">
                        @if ($item->icon)
                            <img src="{{ asset($item->icon) }}" alt="" class="store-home-why-card__icon" loading="lazy">
                        @else
                            <span class="store-home-why-card__mark" aria-hidden="true">{{ mb_substr($item->title, 0, 1) }}</span>
                        @endif
                        <h3 class="store-home-why-card__title">{{ $item->title }}</h3>
                        @if ($item->description)
                            <p class="store-home-why-card__desc">{{ $item->description }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Video --}}
    @if ($video->is_active && $videoEmbed)
        <section class="store-home-video" aria-labelledby="home-video-heading">
            @include('store.partials.home-section-header', [
                'headingId' => 'home-video-heading',
                'eyebrow' => $video->eyebrow,
                'title' => $video->title ?: 'Video',
                'subtitle' => $video->description,
            ])
            <div class="store-home-video__frame">
                <iframe
                    src="{{ $videoEmbed }}"
                    title="{{ $video->title ?: 'Dental Link video' }}"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    loading="lazy"
                ></iframe>
            </div>
        </section>
    @endif

    {{-- Events --}}
    @if (isset($events) && $events->isNotEmpty())
        <section class="store-home-rail store-home-rail--events" aria-labelledby="home-events-heading">
            @include('store.partials.home-section-header', [
                'headingId' => 'home-events-heading',
                'title' => 'Events',
                'subtitle' => 'Upcoming workshops and gatherings',
            ])
            <div class="store-home-grid store-home-grid--events">
                @foreach ($events as $event)
                    <article class="store-home-event">
                        @if ($event->image)
                            <div class="store-home-event__media">
                                <img src="{{ asset($event->image) }}" alt="{{ $event->title }}" loading="lazy">
                            </div>
                        @endif
                        <div class="store-home-event__body">
                            @if ($event->event_date)
                                <p class="store-home-event__date">{{ $event->event_date->format('M j, Y · g:i A') }}</p>
                            @endif
                            <h3 class="store-home-event__title">
                                @if ($event->url)
                                    <a href="{{ $event->url }}" target="_blank" rel="noopener noreferrer">{{ $event->title }}</a>
                                @else
                                    {{ $event->title }}
                                @endif
                            </h3>
                            @if ($event->location)
                                <p class="store-home-event__location">{{ $event->location }}</p>
                            @endif
                            @if ($event->description)
                                <p class="store-home-event__desc">{{ $event->description }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Reviews --}}
    @if (isset($testimonials) && $testimonials->isNotEmpty())
        <section class="store-home-rail store-home-rail--reviews" aria-labelledby="home-reviews-heading">
            @include('store.partials.home-section-header', [
                'headingId' => 'home-reviews-heading',
                'title' => 'Reviews',
                'subtitle' => 'What clinics say about Dental Link',
            ])
            <div class="store-home-rail__track store-home-rail__track--carousel">
                @include('store.partials.home-rail-nav')
                <div class="swiper store-home-swiper store-home-swiper--reviews" data-home-carousel>
                    <div class="swiper-wrapper">
                        @foreach ($testimonials as $review)
                            <div class="swiper-slide">
                                <blockquote class="store-home-review">
                                    <div class="store-home-review__stars" aria-label="{{ $review->rating }} out of 5 stars">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span class="{{ $i <= $review->rating ? 'is-on' : '' }}">★</span>
                                        @endfor
                                    </div>
                                    <p class="store-home-review__body">“{{ $review->body }}”</p>
                                    <footer class="store-home-review__author">
                                        @if ($review->avatar)
                                            <img src="{{ asset($review->avatar) }}" alt="" class="store-home-review__avatar" loading="lazy">
                                        @endif
                                        <div>
                                            <cite class="store-home-review__name">{{ $review->author_name }}</cite>
                                            @if ($review->author_title)
                                                <span class="store-home-review__role">{{ $review->author_title }}</span>
                                            @endif
                                        </div>
                                    </footer>
                                </blockquote>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Branches --}}
    @if (isset($branches) && $branches->isNotEmpty())
        <section class="store-home-rail store-home-rail--branches" aria-labelledby="home-branches-heading">
            @include('store.partials.home-section-header', [
                'headingId' => 'home-branches-heading',
                'title' => 'Branches',
                'subtitle' => 'Visit us across our locations',
            ])
            <div class="store-home-grid store-home-grid--branches">
                @foreach ($branches as $branch)
                    <article class="store-home-branch">
                        @if ($branch->image)
                            <div class="store-home-branch__media">
                                <img src="{{ asset($branch->image) }}" alt="{{ $branch->name }}" loading="lazy">
                            </div>
                        @endif
                        <div class="store-home-branch__body">
                            <h3 class="store-home-branch__name">{{ $branch->name }}</h3>
                            @if ($branch->city || $branch->address)
                                <p class="store-home-branch__address">
                                    @if ($branch->address){{ $branch->address }}@endif
                                    @if ($branch->address && $branch->city), @endif
                                    @if ($branch->city){{ $branch->city }}@endif
                                </p>
                            @endif
                            @if ($branch->phone)
                                <p class="store-home-branch__meta"><a href="tel:{{ preg_replace('/\s+/', '', $branch->phone) }}">{{ $branch->phone }}</a></p>
                            @endif
                            @if ($branch->email)
                                <p class="store-home-branch__meta"><a href="mailto:{{ $branch->email }}">{{ $branch->email }}</a></p>
                            @endif
                            @if ($branch->hours)
                                <p class="store-home-branch__hours">{{ $branch->hours }}</p>
                            @endif
                            @if ($branch->map_url)
                                <a href="{{ $branch->map_url }}" class="store-home-branch__map" target="_blank" rel="noopener noreferrer">View on map</a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<style>
    .store-home {
        display: flex;
        flex-direction: column;
        gap: 2.25rem;
        margin: 0;
        --home-swiper-speed: 500;
        --home-swiper-gap: 16px;
    }
    .store-home-rail {
        margin-left: -1rem;
        margin-right: -1rem;
        padding: 0;
        background: transparent;
        border: none;
    }
    @media (min-width: 640px) {
        .store-home-rail {
            margin-left: -1.5rem;
            margin-right: -1.5rem;
        }
    }
    .store-home-rail__header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.75rem 1rem;
        margin-bottom: 1rem;
        padding: 0 1rem;
    }
    @media (min-width: 640px) {
        .store-home-rail__header { padding: 0 1.5rem; }
    }
    .store-home-rail__eyebrow {
        margin: 0 0 0.25rem;
        font-size: 0.6875rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #990011;
    }
    .store-home-rail__title {
        margin: 0;
        font-size: 1.125rem;
        font-weight: 700;
        color: #1A1A1A;
        letter-spacing: -0.02em;
        line-height: 1.25;
    }
    .store-home-rail__subtitle {
        margin: 0.25rem 0 0;
        font-size: 0.8125rem;
        color: #6b7280;
    }
    .store-home-rail__link {
        flex-shrink: 0;
        font-size: 0.8125rem;
        font-weight: 600;
        color: #990011;
        text-decoration: none;
    }
    .store-home-rail__link:hover { color: #7a000e; }
    .store-home-rail__track {
        overflow: hidden;
        padding: 0 1rem;
    }
    @media (min-width: 640px) {
        .store-home-rail__track { padding: 0 1.5rem; }
    }
    .store-home-rail__track--carousel {
        position: relative;
        padding-left: 2.25rem;
        padding-right: 2.25rem;
    }
    @media (min-width: 640px) {
        .store-home-rail__track--carousel {
            padding-left: 2.75rem;
            padding-right: 2.75rem;
        }
    }
    .store-home-rail__nav {
        position: absolute;
        top: 50%;
        z-index: 3;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 2rem;
        height: 2rem;
        padding: 0;
        border: none;
        background: transparent;
        color: #990011;
        cursor: pointer;
        opacity: 0;
        transform: translateY(-50%);
        transition: opacity 0.2s ease;
    }
    .store-home-rail__track--carousel:hover .store-home-rail__nav,
    .store-home-rail__nav:focus-visible { opacity: 1; }
    .store-home-rail__nav--prev { left: 0; }
    .store-home-rail__nav--next { right: 0; }
    .store-home-rail__nav.swiper-button-disabled {
        opacity: 0 !important;
        pointer-events: none;
    }
    .store-home-swiper { overflow: hidden; }
    .store-home-swiper .swiper-slide { height: auto; box-sizing: border-box; }
    .store-home-partner {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 4rem;
        padding: 0.5rem 0.25rem;
        text-decoration: none;
    }
    .store-home-partner__logo {
        display: block;
        max-width: 8rem;
        max-height: 7rem;
        width: auto;
        height: auto;
        object-fit: contain;
        opacity: 0.78;
        filter: grayscale(15%);
        transition: opacity 0.25s ease, filter 0.25s ease, transform 0.25s ease;
    }
    .store-home-partner:hover .store-home-partner__logo {
        opacity: 1;
        filter: none;
        transform: scale(1.03);
    }
    .store-home-rail .store-product-card--compact {
        border: none;
        border-radius: 0;
        box-shadow: none;
        background: transparent;
    }
    .store-home-rail .store-product-card--compact .store-product-card__body {
        padding: 0.5rem 0 0;
        gap: 0.375rem;
    }
    .store-home-rail .store-product-card--compact .store-product-card__title {
        font-size: 0.8125rem;
        -webkit-line-clamp: 2;
    }
    .store-home-rail .store-product-card--compact .store-product-card__image-link {
        width: 100%;
        border-radius: 0;
    }

    /* Hero */
    .store-home-hero {
        position: relative;
        border-radius: 1rem;
        overflow: hidden;
        min-height: 18rem;
        background:
            linear-gradient(135deg, rgba(26, 26, 26, 0.92) 0%, rgba(122, 0, 14, 0.88) 55%, rgba(153, 0, 17, 0.85) 100%),
            #1A1A1A;
        background-size: cover;
        background-position: center;
        box-shadow:
            0 20px 56px rgba(153, 0, 17, 0.14),
            0 8px 24px rgba(0, 0, 0, 0.08);
    }
    .store-home-hero[style*="--store-hero-bg"] {
        background-image:
            linear-gradient(105deg, rgba(26, 26, 26, 0.88) 0%, rgba(26, 26, 26, 0.55) 42%, rgba(153, 0, 17, 0.72) 100%),
            var(--store-hero-bg);
        background-size: cover;
        background-position: center;
    }
    .store-home-hero__overlay {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse 80% 60% at 100% 0%, rgba(255, 255, 255, 0.08), transparent 55%);
        pointer-events: none;
    }
    .store-home-hero__inner {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.5rem;
        padding: 2rem 1.5rem;
    }
    @media (min-width: 768px) {
        .store-home-hero__inner {
            grid-template-columns: 1.4fr 1fr;
            align-items: end;
            gap: 2rem;
            padding: 2.5rem 2.25rem;
        }
    }
    .store-home-hero__content { max-width: 36rem; }
    .store-home-hero__eyebrow {
        display: inline-block;
        margin: 0 0 0.75rem;
        padding: 0.25rem 0.75rem;
        font-size: 0.6875rem;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #fff;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 9999px;
    }
    .store-home-hero__title {
        margin: 0 0 0.75rem;
        font-size: clamp(1.75rem, 4vw, 2.5rem);
        font-weight: 700;
        line-height: 1.15;
        color: #fff;
        letter-spacing: -0.02em;
    }
    .store-home-hero__desc {
        margin: 0 0 1.25rem;
        font-size: 0.9375rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.82);
        max-width: 32rem;
    }
    .store-home-hero__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    .store-home-hero__cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.625rem 1.25rem;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: 0.625rem;
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }
    .store-home-hero__cta--primary {
        color: #990011;
        background: #fff;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
    }
    .store-home-hero__cta--primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }
    .store-home-hero__cta--ghost {
        color: #fff;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.35);
    }
    .store-home-hero__cta--ghost:hover {
        background: rgba(255, 255, 255, 0.18);
        transform: translateY(-2px);
    }
    .store-home-hero__stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.625rem;
    }
    .store-home-hero__stat {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 0.875rem 0.75rem;
        border-radius: 0.75rem;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        text-align: center;
    }
    .store-home-hero__stat-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: #fff;
    }
    .store-home-hero__stat-label {
        margin-top: 0.25rem;
        font-size: 0.6875rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.7);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Shared grids */
    .store-home-grid {
        display: grid;
        gap: 1rem;
        padding: 0 1rem;
    }
    @media (min-width: 640px) {
        .store-home-grid { padding: 0 1.5rem; }
    }
    .store-home-grid--offers {
        grid-template-columns: 1fr;
    }
    @media (min-width: 640px) {
        .store-home-grid--offers { grid-template-columns: repeat(2, 1fr); }
    }
    @media (min-width: 1024px) {
        .store-home-grid--offers { grid-template-columns: repeat(3, 1fr); }
    }
    .store-home-offer {
        padding: 1.25rem 1.35rem;
        background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(255,248,248,0.9));
        border: 1px solid rgba(153, 0, 17, 0.1);
        border-radius: 0.75rem;
    }
    .store-home-offer__title {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: #1A1A1A;
    }
    .store-home-offer__value {
        margin: 0.5rem 0 0;
        font-size: 1.375rem;
        font-weight: 700;
        color: #990011;
    }
    .store-home-offer__meta {
        margin: 0.5rem 0 0;
        font-size: 0.8125rem;
        color: #6b7280;
    }

    .store-home-why,
    .store-home-video {
        margin-left: -1rem;
        margin-right: -1rem;
    }
    @media (min-width: 640px) {
        .store-home-why,
        .store-home-video {
            margin-left: -1.5rem;
            margin-right: -1.5rem;
        }
    }
    .store-home-grid--why {
        grid-template-columns: 1fr;
    }
    @media (min-width: 640px) {
        .store-home-grid--why { grid-template-columns: repeat(2, 1fr); }
    }
    @media (min-width: 1024px) {
        .store-home-grid--why { grid-template-columns: repeat(3, 1fr); }
    }
    .store-home-why-card {
        padding: 1.25rem;
        text-align: left;
    }
    .store-home-why-card__icon {
        width: 2.5rem;
        height: 2.5rem;
        object-fit: contain;
        margin-bottom: 0.75rem;
    }
    .store-home-why-card__mark {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.5rem;
        height: 2.5rem;
        margin-bottom: 0.75rem;
        border-radius: 0.5rem;
        background: rgba(153, 0, 17, 0.1);
        color: #990011;
        font-weight: 700;
    }
    .store-home-why-card__title {
        margin: 0 0 0.35rem;
        font-size: 1rem;
        font-weight: 700;
        color: #1A1A1A;
    }
    .store-home-why-card__desc {
        margin: 0;
        font-size: 0.875rem;
        line-height: 1.55;
        color: #6b7280;
    }

    .store-home-video__frame {
        position: relative;
        margin: 0 1rem;
        aspect-ratio: 16 / 9;
        overflow: hidden;
        border-radius: 0.75rem;
        background: #1A1A1A;
    }
    @media (min-width: 640px) {
        .store-home-video__frame { margin: 0 1.5rem; }
    }
    .store-home-video__frame iframe {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }

    .store-home-grid--events {
        grid-template-columns: 1fr;
    }
    @media (min-width: 768px) {
        .store-home-grid--events { grid-template-columns: repeat(2, 1fr); }
    }
    .store-home-event {
        overflow: hidden;
        border-radius: 0.75rem;
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid rgba(0, 0, 0, 0.06);
    }
    .store-home-event__media {
        aspect-ratio: 16 / 9;
        overflow: hidden;
        background: #f3f4f6;
    }
    .store-home-event__media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .store-home-event__body { padding: 1rem 1.15rem 1.25rem; }
    .store-home-event__date {
        margin: 0 0 0.35rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #990011;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .store-home-event__title {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: #1A1A1A;
    }
    .store-home-event__title a {
        color: inherit;
        text-decoration: none;
    }
    .store-home-event__title a:hover { color: #990011; }
    .store-home-event__location,
    .store-home-event__desc {
        margin: 0.35rem 0 0;
        font-size: 0.8125rem;
        color: #6b7280;
        line-height: 1.5;
    }

    .store-home-review {
        margin: 0;
        padding: 1.25rem 0.25rem 0.5rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .store-home-review__stars {
        color: #d1d5db;
        letter-spacing: 0.08em;
        font-size: 0.9375rem;
    }
    .store-home-review__stars .is-on { color: #990011; }
    .store-home-review__body {
        margin: 0;
        font-size: 0.9375rem;
        line-height: 1.55;
        color: #374151;
        flex: 1;
    }
    .store-home-review__author {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }
    .store-home-review__avatar {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 9999px;
        object-fit: cover;
    }
    .store-home-review__name {
        display: block;
        font-style: normal;
        font-size: 0.875rem;
        font-weight: 700;
        color: #1A1A1A;
    }
    .store-home-review__role {
        display: block;
        font-size: 0.75rem;
        color: #6b7280;
    }

    .store-home-grid--branches {
        grid-template-columns: 1fr;
    }
    @media (min-width: 768px) {
        .store-home-grid--branches { grid-template-columns: repeat(2, 1fr); }
    }
    @media (min-width: 1024px) {
        .store-home-grid--branches { grid-template-columns: repeat(3, 1fr); }
    }
    .store-home-branch {
        overflow: hidden;
        border-radius: 0.75rem;
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid rgba(0, 0, 0, 0.06);
    }
    .store-home-branch__media {
        aspect-ratio: 16 / 10;
        overflow: hidden;
        background: #f3f4f6;
    }
    .store-home-branch__media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .store-home-branch__body { padding: 1rem 1.15rem 1.25rem; }
    .store-home-branch__name {
        margin: 0 0 0.35rem;
        font-size: 1rem;
        font-weight: 700;
        color: #1A1A1A;
    }
    .store-home-branch__address,
    .store-home-branch__meta,
    .store-home-branch__hours {
        margin: 0.25rem 0 0;
        font-size: 0.8125rem;
        color: #6b7280;
        line-height: 1.45;
    }
    .store-home-branch__meta a {
        color: #990011;
        text-decoration: none;
    }
    .store-home-branch__map {
        display: inline-block;
        margin-top: 0.75rem;
        font-size: 0.8125rem;
        font-weight: 600;
        color: #990011;
        text-decoration: none;
    }
    .store-home-branch__map:hover { color: #7a000e; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="{{ asset('js/store-home-carousels.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.StoreHomeCarousels) {
        window.StoreHomeCarousels.initAll();
    }
});
</script>
@endpush
