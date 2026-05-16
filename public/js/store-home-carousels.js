/**
 * Home page rail carousels (Partners, Categories, Featured, New Arrivals).
 * Requires Swiper 11+ loaded before this script.
 */
(function () {
    'use strict';

    var SPEED = 500;
    var GAP = 16;
    var AUTOPLAY_DELAY = 5000;

    function slideCount(el) {
        return el.querySelectorAll('.swiper-wrapper > .swiper-slide').length;
    }

    function canLoop(el) {
        return slideCount(el) > 1;
    }

    function initHomeCarousel(el) {
        if (!el || el.swiper || typeof Swiper === 'undefined') {
            return null;
        }

        var track = el.closest('.store-home-rail__track');
        var loop = canLoop(el);

        return new Swiper(el, {
            slidesPerView: 1.2,
            spaceBetween: GAP,
            speed: SPEED,
            grabCursor: true,
            loop: loop,
            loopAdditionalSlides: 2,
            watchOverflow: true,
            autoplay: loop
                ? {
                      delay: AUTOPLAY_DELAY,
                      disableOnInteraction: false,
                      pauseOnMouseEnter: true,
                  }
                : false,
            breakpoints: {
                480: { slidesPerView: 2, spaceBetween: GAP },
                768: { slidesPerView: 3, spaceBetween: GAP },
                1024: { slidesPerView: 4, spaceBetween: GAP },
                1280: { slidesPerView: 5, spaceBetween: GAP },
                1536: { slidesPerView: 6, spaceBetween: GAP },
            },
            navigation: track
                ? {
                      nextEl: track.querySelector('.store-home-rail__nav--next'),
                      prevEl: track.querySelector('.store-home-rail__nav--prev'),
                  }
                : undefined,
        });
    }

    function initAll() {
        document.querySelectorAll('[data-home-carousel]').forEach(initHomeCarousel);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    window.StoreHomeCarousels = {
        init: initHomeCarousel,
        initAll: initAll,
    };
})();
