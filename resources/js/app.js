import Swiper from 'swiper';
import { A11y, Autoplay, EffectFade, Navigation, Pagination } from 'swiper/modules';

import 'swiper/css';
import 'swiper/css/effect-fade';

import './card-motion';
import './organization-chart';

const carouselAutoplay = { delay: 5000, disableOnInteraction: false };

function bindCarouselAutoplay(carousel, swiper, reducedMotion) {
    let hovering = false;

    const syncAutoplay = () => {
        swiper.params.speed = reducedMotion.matches ? 0 : 500;

        if (reducedMotion.matches || document.hidden || hovering ||
            carousel.querySelector(':focus-visible')) {
            if (swiper.autoplay.running) {
                swiper.autoplay.stop();
            }
        } else if (!swiper.autoplay.running) {
            swiper.autoplay.start();
        }
    };

    carousel.addEventListener('pointerenter', (event) => {
        hovering = event.pointerType === 'mouse';
        syncAutoplay();
    });
    carousel.addEventListener('pointerleave', () => {
        hovering = false;
        syncAutoplay();
    });
    carousel.addEventListener('focusin', syncAutoplay);
    carousel.addEventListener('focusout', () => queueMicrotask(syncAutoplay));
    document.addEventListener('visibilitychange', syncAutoplay);
    reducedMotion.addEventListener('change', syncAutoplay);
    syncAutoplay();
}

function syncActiveSlide(swiper) {
    swiper.slides.forEach((slide, index) => {
        const active = index === swiper.activeIndex;

        slide.inert = !active;
        slide.setAttribute('aria-hidden', String(!active));
    });
}

document.querySelectorAll('[data-homepage-carousel]').forEach((carousel) => {
    const viewport = carousel.querySelector('[data-carousel-viewport]');
    const pagination = carousel.querySelector('[data-carousel-pagination]');
    const previous = carousel.querySelector('[data-carousel-prev]');
    const next = carousel.querySelector('[data-carousel-next]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const swiper = new Swiper(viewport, {
        modules: [A11y, Autoplay, EffectFade, Navigation, Pagination],
        effect: 'fade',
        fadeEffect: { crossFade: true },
        speed: reducedMotion.matches ? 0 : 300,
        rewind: true,
        lazyPreloadPrevNext: 1,
        navigation: { prevEl: previous, nextEl: next },
        pagination: {
            el: pagination,
            clickable: true,
            bulletElement: 'button',
            bulletClass: 'site-carousel-dot',
            bulletActiveClass: 'is-active',
        },
        a11y: {
            prevSlideMessage: previous.getAttribute('aria-label'),
            nextSlideMessage: next.getAttribute('aria-label'),
            paginationBulletMessage: pagination.dataset.slideLabel.replace(':number', '{{index}}'),
            wrapperLiveRegion: false,
        },
        autoplay: {
            ...carouselAutoplay,
            enabled: !reducedMotion.matches,
        },
        on: {
            init: syncActiveSlide,
            slideChange: syncActiveSlide,
        },
    });

    bindCarouselAutoplay(carousel, swiper, reducedMotion);
});

document.querySelectorAll('[data-news-carousel]').forEach((carousel) => {
    const previous = carousel.querySelector('[data-news-prev]');
    const next = carousel.querySelector('[data-news-next]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const singlePreview = carousel.hasAttribute('data-single-preview');

    new Swiper(carousel.querySelector('.swiper'), {
        modules: [A11y, Navigation],
        spaceBetween: 12,
        slidesPerView: singlePreview ? 1 : 1.35,
        breakpointsBase: 'container',
        breakpoints: singlePreview ? {} : {
            420: { slidesPerView: 2.25 },
            620: { slidesPerView: 3 },
            780: { slidesPerView: 4 },
        },
        speed: reducedMotion.matches ? 0 : 300,
        noSwipingSelector: 'dialog',
        navigation: { prevEl: previous, nextEl: next, addIcons: false },
        a11y: {
            slideRole: 'listitem',
            prevSlideMessage: previous.getAttribute('aria-label'),
            nextSlideMessage: next.getAttribute('aria-label'),
        },
    });
});

document.querySelectorAll('[data-awareness-carousel]').forEach((carousel) => {
    const previous = carousel.querySelector('[data-awareness-prev]');
    const next = carousel.querySelector('[data-awareness-next]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    const swiper = new Swiper(carousel.querySelector('.swiper'), {
        modules: [A11y, Autoplay, Navigation],
        slidesPerView: 1,
        spaceBetween: 24,
        breakpoints: {
            640: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        },
        speed: reducedMotion.matches ? 0 : 300,
        navigation: { prevEl: previous, nextEl: next, addIcons: false },
        a11y: {
            slideRole: 'listitem',
            prevSlideMessage: previous.getAttribute('aria-label'),
            nextSlideMessage: next.getAttribute('aria-label'),
            wrapperLiveRegion: false,
        },
        autoplay: {
            ...carouselAutoplay,
            enabled: !reducedMotion.matches,
        },
    });

    bindCarouselAutoplay(carousel, swiper, reducedMotion);
});
