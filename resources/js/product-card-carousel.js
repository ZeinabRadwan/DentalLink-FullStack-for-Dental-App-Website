/**
 * Product grid cards: horizontal snap scroll + prev/next, dots, autoplay.
 */

function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function initProductCardCarousel(root) {
    if (root.dataset.carouselReady === '1') {
        return;
    }
    root.dataset.carouselReady = '1';

    const viewport = root.querySelector('[data-carousel-viewport]');
    const slides = root.querySelectorAll('[data-carousel-slide]');
    const prevBtn = root.querySelector('[data-carousel-prev]');
    const nextBtn = root.querySelector('[data-carousel-next]');
    const dots = [...root.querySelectorAll('[data-carousel-dot]')];

    const slideCount = slides.length;
    if (!viewport || slideCount < 2) {
        return;
    }

    let autoplayTimer = null;
    const intervalMs = Number(root.dataset.carouselInterval || '5000');
    const reduced = prefersReducedMotion();

    function slideWidth() {
        return viewport.clientWidth || 1;
    }

    function indexFromScroll() {
        const w = slideWidth();
        return Math.min(slideCount - 1, Math.max(0, Math.round(viewport.scrollLeft / w)));
    }

    let scrollRaf = null;
    function updateDotsVisual(idx) {
        dots.forEach((dot, i) => {
            const active = i === idx;
            dot.setAttribute('aria-current', active ? 'true' : 'false');
            dot.classList.toggle('bg-slate-900', active);
            dot.classList.toggle('w-5', active);
            dot.classList.toggle('bg-white/70', !active);
            dot.classList.toggle('w-1.5', !active);
        });
    }

    function syncFromScroll() {
        if (scrollRaf) {
            cancelAnimationFrame(scrollRaf);
        }
        scrollRaf = requestAnimationFrame(() => {
            scrollRaf = null;
            updateDotsVisual(indexFromScroll());
        });
    }

    function goTo(i) {
        const clamped = Math.max(0, Math.min(slideCount - 1, i));
        const behavior = reduced ? 'auto' : 'smooth';
        viewport.scrollTo({
            left: clamped * slideWidth(),
            behavior,
        });
    }

    function go(delta) {
        const from = indexFromScroll();
        goTo((from + delta + slideCount) % slideCount);
    }

    function stopAutoplay() {
        if (autoplayTimer) {
            clearInterval(autoplayTimer);
            autoplayTimer = null;
        }
    }

    function startAutoplay() {
        stopAutoplay();
        if (reduced || intervalMs <= 0) {
            return;
        }
        autoplayTimer = window.setInterval(() => go(1), intervalMs);
    }

    viewport.addEventListener('scroll', syncFromScroll, { passive: true });

    prevBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        go(-1);
        stopAutoplay();
        startAutoplay();
    });

    nextBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        go(1);
        stopAutoplay();
        startAutoplay();
    });

    dots.forEach((dot, i) => {
        dot.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            goTo(i);
            stopAutoplay();
            startAutoplay();
        });
    });

    root.addEventListener('mouseenter', stopAutoplay);
    root.addEventListener('mouseleave', startAutoplay);

    let resizeRaf = null;
    window.addEventListener('resize', () => {
        if (resizeRaf) {
            cancelAnimationFrame(resizeRaf);
        }
        resizeRaf = requestAnimationFrame(() => {
            resizeRaf = null;
            const idx = indexFromScroll();
            viewport.scrollTo({ left: idx * slideWidth(), behavior: 'auto' });
            updateDotsVisual(idx);
        });
    });

    syncFromScroll();
    startAutoplay();
}

function initAllProductCardCarousels() {
    document.querySelectorAll('[data-product-carousel]').forEach(initProductCardCarousel);
}

document.addEventListener('DOMContentLoaded', initAllProductCardCarousels);
