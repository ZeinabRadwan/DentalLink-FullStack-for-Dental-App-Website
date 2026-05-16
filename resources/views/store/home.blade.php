@extends('store.layouts.app')

@php
    $hero = $hero ?? \App\Models\HomeHeroSetting::current();
    $heroBg = $hero->backgroundUrl($banners ?? null);
    $categoryTotal = $categories->sum('products_count');
@endphp

@section('content')
<div class="store-home">
    @if (isset($banners) && $banners->isNotEmpty())
        <section class="store-home-banner" aria-label="Promotional banners">
            <div class="store-home-banner__frame">
                <div class="swiper store-banner-swiper">
                    <div class="swiper-wrapper">
                        @foreach ($banners as $banner)
                            <div class="swiper-slide" data-banner-title="{{ $banner->title }}">
                                @if ($banner->link)
                                    <a href="{{ $banner->link }}" class="store-home-banner__slide-link" target="_blank" rel="noopener">
                                        <img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}" class="store-home-banner__image" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                    </a>
                                @else
                                    <img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}" class="store-home-banner__image" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                @endif
                                <div class="store-home-banner__shade" aria-hidden="true"></div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="store-home-banner__chrome" aria-label="Banner controls">
                    <button type="button" class="store-home-banner__nav store-home-banner__nav--prev" aria-label="Previous slide">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
                    </button>

                    <div class="store-home-banner__meta">
                        <span class="store-home-banner__active-label" id="store-banner-active-label">{{ $banners->first()->title }}</span>
                        <div class="store-home-banner__dots swiper-pagination"></div>
                    </div>

                    <button type="button" class="store-home-banner__nav store-home-banner__nav--next" aria-label="Next slide">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </section>
    @endif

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
                    <span class="store-home-hero__stat-value">{{ $categories->count() }}</span>
                    <span class="store-home-hero__stat-label">{{ $hero->stat1_label ?: 'Categories' }}</span>
                </div>
                <div class="store-home-hero__stat">
                    <span class="store-home-hero__stat-value">{{ $featured->count() > 0 ? $featured->count() . '+' : '—' }}</span>
                    <span class="store-home-hero__stat-label">{{ $hero->stat2_label ?: 'Featured picks' }}</span>
                </div>
                <div class="store-home-hero__stat">
                    <span class="store-home-hero__stat-value">{{ $categoryTotal > 0 ? number_format($categoryTotal) : '—' }}</span>
                    <span class="store-home-hero__stat-label">{{ $hero->stat3_label ?: 'Products listed' }}</span>
                </div>
            </div>
            @endif
        </div>
    </section>
    @endif

    @if (isset($partners) && $partners->isNotEmpty())
        <section class="store-home-rail store-home-rail--partners" aria-labelledby="home-partners-heading">
            @include('store.partials.home-section-header', [
                'headingId' => 'home-partners-heading',
                'eyebrow' => 'Trusted worldwide',
                'title' => 'Global partnership',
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

    @if ($categories->isNotEmpty())
        <section class="store-home-rail store-home-rail--categories" aria-labelledby="home-categories-heading">
            @include('store.partials.home-section-header', [
                'headingId' => 'home-categories-heading',
                'eyebrow' => 'Shop by specialty',
                'title' => 'Browse by category',
                'subtitle' => 'Explore our catalog by clinical area',
                'viewAllUrl' => route('products.index'),
                'viewAllLabel' => 'View all products',
            ])
            <div class="store-home-rail__track store-home-rail__track--carousel">
                @include('store.partials.home-rail-nav')
                <div class="swiper store-home-swiper store-home-swiper--categories" data-home-carousel>
                    <div class="swiper-wrapper">
                        @foreach ($categories as $cat)
                            <div class="swiper-slide">
                                @include('store.partials.home-category-card', ['cat' => $cat])
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if (isset($floatingContacts) && $floatingContacts->isNotEmpty())
        <div class="store-home-dashboard store-home-dashboard--contact-only">
            @include('store.partials.quick-contact-widget')
        </div>
    @endif

    @if ($featured->isNotEmpty())
        <section class="store-home-rail store-home-rail--products" aria-labelledby="home-featured-heading">
            @include('store.partials.home-section-header', [
                'headingId' => 'home-featured-heading',
                'title' => 'Featured products',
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

    @if ($newArrivals->isNotEmpty())
        <section class="store-home-rail store-home-rail--products" aria-labelledby="home-new-heading">
            @include('store.partials.home-section-header', [
                'headingId' => 'home-new-heading',
                'title' => 'New arrivals',
                'subtitle' => 'Recently added to the catalog',
                'viewAllUrl' => route('products.index', ['sort' => 'created_at', 'dir' => 'desc']),
                'viewAllLabel' => 'View all',
            ])
            <div class="store-home-rail__track store-home-rail__track--carousel">
                @include('store.partials.home-rail-nav')
                <div class="swiper store-home-swiper store-home-swiper--new-arrivals" data-home-carousel>
                    <div class="swiper-wrapper">
                        @foreach ($newArrivals as $p)
                            <div class="swiper-slide">
                                @include('store.partials.product-card', ['product' => $p, 'compact' => true])
                            </div>
                        @endforeach
                    </div>
                </div>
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
        gap: 1.75rem;
        margin: 0;
    }

    /* —— Unified home rails (partners, categories, products) —— */
    .store-home {
        --home-swiper-speed: 500;
        --home-swiper-gap: 16px;
    }
    .store-home-rail {
        margin-left: -1rem;
        margin-right: -1rem;
        padding: 0;
        background: transparent;
        border: none;
        border-radius: 0;
        box-shadow: none;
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
        border: none;
        border-bottom: none;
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
    .store-home-rail__title::before {
        display: none;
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
        padding: 0;
        border: none;
        border-radius: 0;
        background: transparent;
        transition: color 0.2s ease, opacity 0.2s ease;
    }
    .store-home-rail__link:hover {
        color: #7a000e;
        opacity: 0.85;
        background: transparent;
    }
    .store-home-rail__track {
        overflow: hidden;
        padding: 0 1rem;
        border: none;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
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
        margin: 0;
        border: none;
        border-radius: 0;
        background: transparent;
        color: #990011;
        cursor: pointer;
        opacity: 0;
        transform: translateY(-50%);
        transition: opacity 0.2s ease, color 0.2s ease;
    }
    .store-home-rail__track--carousel:hover .store-home-rail__nav,
    .store-home-rail__nav:focus-visible {
        opacity: 1;
    }
    .store-home-rail__nav--prev { left: 0; }
    .store-home-rail__nav--next { right: 0; }
    .store-home-rail__nav.swiper-button-disabled {
        opacity: 0 !important;
        pointer-events: none;
    }
    .store-home-swiper {
        overflow: hidden;
    }
    .store-home-swiper .swiper-slide {
        height: auto;
        box-sizing: border-box;
    }
    .store-home-partner {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 4rem;
        padding: 0.5rem 0.25rem;
        text-decoration: none;
        background: transparent;
        border: none;
        border-radius: 0;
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
    .store-home-partner:hover .store-home-partner__logo,
    .store-home-partner:focus-visible .store-home-partner__logo {
        opacity: 1;
        filter: none;
        transform: scale(1.03);
    }
    .store-home-category-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
        text-decoration: none;
        background: transparent;
        border: none;
        border-radius: 0;
        box-shadow: none;
    }
    .store-home-category-card__media {
        position: relative;
        width: 100%;
        aspect-ratio: 1;
        overflow: hidden;
        background: #f3f4f6;
        border: none;
        border-radius: 0;
    }
    .store-home-category-card__image {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .store-home-category-card:hover .store-home-category-card__image {
        transform: scale(1.04);
    }
    .store-home-category-card__placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #b80015 0%, #990011 100%);
        border-radius: 0;
    }
    .store-home-category-card__initial {
        font-size: 1.5rem;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.92);
    }
    .store-home-category-card__shade {
        display: none;
    }
    .store-home-category-card__body {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        padding: 0.5rem 0 0;
    }
    .store-home-category-card__name {
        margin: 0;
        font-size: 0.75rem;
        font-weight: 600;
        color: #1A1A1A;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .store-home-category-card:hover .store-home-category-card__name {
        color: #990011;
    }
    .store-home-category-card__meta { margin: 0; }
    .store-home-category-card .store-count-pill {
        font-size: 0.625rem;
        padding: 0.125rem 0.375rem;
        border-radius: 0;
        background: transparent;
        color: #6b7280;
    }
    .store-home-rail .store-product-card--compact {
        border: none;
        border-radius: 0;
        box-shadow: none;
        background: transparent;
    }
    .store-home-rail .store-product-card--compact.store-product-card--premium {
        border: none;
        background: transparent;
        box-shadow: none;
    }
    .store-home-rail .store-product-card--compact.store-product-card--premium::before {
        display: none;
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
    .store-home-rail .store-product-card--compact .store-product-card__image {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .store-home-rail .store-product-card--compact .store-btn-cart {
        font-size: 0.75rem;
        padding: 0.45rem 0.5rem;
    }
    .store-home-rail .store-product-card--compact .store-btn-cart svg {
        width: 14px;
        height: 14px;
    }

    /* —— Banner —— */
    .store-home-banner {
        margin: 0 -0.25rem;
    }
    .store-home-banner__frame {
        position: relative;
        border-radius: 1rem;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.75);
        box-shadow:
            0 12px 40px rgba(153, 0, 17, 0.06),
            0 2px 8px rgba(0, 0, 0, 0.03),
            0 0 0 1px rgba(255, 255, 255, 0.9);
    }
    .store-banner-swiper {
        width: 100%;
    }
    .store-home-banner .swiper-slide {
        position: relative;
    }
    .store-home-banner__slide-link {
        display: block;
        width: 100%;
    }
    .store-home-banner__image {
        width: 100%;
        height: 32rem;
        object-fit: cover;
        display: block;
    }
    .store-home-banner__shade {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 45%, rgba(26, 26, 26, 0.55) 100%);
        pointer-events: none;
    }
    .store-home-banner__chrome {
        position: absolute;
        left: 50%;
        bottom: 1rem;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.5rem 0.625rem;
        min-width: min(92%, 28rem);
        border-radius: 9999px;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
    }
    .store-home-banner__nav {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.25rem;
        height: 2.25rem;
        border: 1px solid rgba(153, 0, 17, 0.2);
        border-radius: 9999px;
        background: rgba(153, 0, 17, 0.06);
        color: #990011;
        cursor: pointer;
        transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }
    .store-home-banner__nav:hover,
    .store-home-banner__nav:focus-visible {
        background: linear-gradient(180deg, #b80015 0%, #990011 100%);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 4px 12px rgba(153, 0, 17, 0.35);
        transform: scale(1.04);
    }
    .store-home-banner__meta {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.375rem;
        padding: 0 0.25rem;
    }
    .store-home-banner__active-label {
        display: block;
        width: 100%;
        font-size: 0.8125rem;
        font-weight: 600;
        color: #1A1A1A;
        text-align: center;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.2;
    }
    .store-home-banner__dots {
        position: static !important;
        display: flex !important;
        align-items: center;
        justify-content: center;
        gap: 0.375rem;
        width: auto !important;
    }
    .store-home-banner__dots .swiper-pagination-bullet {
        width: 0.5rem;
        height: 0.5rem;
        margin: 0 !important;
        opacity: 1;
        background: rgba(153, 0, 17, 0.2);
        transition: width 0.25s ease, background 0.25s ease, transform 0.25s ease;
    }
    .store-home-banner__dots .swiper-pagination-bullet-active {
        width: 1.25rem;
        border-radius: 9999px;
        background: linear-gradient(90deg, #b80015, #990011);
        transform: scale(1.05);
    }

    /* —— Hero —— */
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
            0 8px 24px rgba(0, 0, 0, 0.08),
            0 0 0 1px rgba(153, 0, 17, 0.08);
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
    @media (min-width: 1024px) {
        .store-home-hero { min-height: 20rem; }
        .store-home-hero__inner { padding: 3rem 2.5rem; }
    }
    .store-home-hero__content {
        max-width: 36rem;
    }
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
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, color 0.2s ease;
    }
    .store-home-hero__cta--primary {
        color: #990011;
        background: #fff;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
    }
    .store-home-hero__cta--primary:hover {
        color: #7a000e;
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
        align-self: stretch;
    }
    @media (min-width: 768px) {
        .store-home-hero__stats { align-self: end; }
    }
    .store-home-hero__stat {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 0.875rem 0.75rem;
        border-radius: 0.75rem;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        text-align: center;
    }
    .store-home-hero__stat-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: #fff;
        line-height: 1.2;
    }
    .store-home-hero__stat-label {
        margin-top: 0.25rem;
        font-size: 0.6875rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.7);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* —— Dashboard grid —— */
    .store-home-dashboard {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.25rem;
        align-items: start;
    }
    .store-home-dashboard--contact-only {
        width: 100%;
    }
    @media (min-width: 1024px) {
        .store-home-dashboard--contact-only {
            max-width: 320px;
        }
    }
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

    var bannerEl = document.querySelector('.store-banner-swiper');
    if (!bannerEl || typeof Swiper === 'undefined') {
        return;
    }

    var homeRoot = document.querySelector('.store-home');
    var speedRaw = homeRoot && getComputedStyle(homeRoot).getPropertyValue('--home-swiper-speed');
    var speed = parseInt(speedRaw, 10) || 500;
    var slideCount = bannerEl.querySelectorAll('.swiper-wrapper > .swiper-slide').length;
    var canLoop = slideCount > 1;
    var bannerSection = bannerEl.closest('.store-home-banner');
    var label = document.getElementById('store-banner-active-label');

    new Swiper(bannerEl, {
        loop: canLoop,
        speed: speed,
        autoplay: canLoop
            ? { delay: 6000, disableOnInteraction: false }
            : false,
        pagination: bannerSection
            ? {
                el: bannerSection.querySelector('.store-home-banner__dots'),
                clickable: true,
            }
            : undefined,
        navigation: bannerSection
            ? {
                nextEl: bannerSection.querySelector('.store-home-banner__nav--next'),
                prevEl: bannerSection.querySelector('.store-home-banner__nav--prev'),
            }
            : undefined,
        on: {
            init: function () {
                updateBannerLabel(label);
            },
            slideChange: function () {
                updateBannerLabel(label);
            },
        },
    });

    function updateBannerLabel(labelEl) {
        if (!labelEl) return;
        var slide = bannerEl.querySelector('.swiper-slide-active');
        if (!slide) return;
        var title = slide.getAttribute('data-banner-title');
        if (title) labelEl.textContent = title;
    }
});
</script>
@endpush
