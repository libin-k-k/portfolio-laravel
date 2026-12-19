import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

export function initMotion(lenis) {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduce) {
        return;
    }

    gsap.registerPlugin(ScrollTrigger);

    if (lenis) {
        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add((time) => {
            lenis.raf(time * 1000);
        });
        gsap.ticker.lagSmoothing(0);
    }

    initFadeScenes();
    initStaggerScenes();
    initTimelineScenes();
    initParallaxScenes();
}

function isInFirstViewport(element) {
    return element.getBoundingClientRect().top < window.innerHeight * 0.92;
}

function initFadeScenes() {
    document.querySelectorAll('[data-animate="fade"]').forEach((region) => {
        if (isInFirstViewport(region)) {
            return;
        }

        gsap.from(region, {
            y: 28,
            autoAlpha: 0,
            duration: 0.75,
            ease: 'power2.out',
            immediateRender: false,
            scrollTrigger: {
                trigger: region,
                start: 'top 88%',
                toggleActions: 'play none none none',
            },
        });
    });
}

function initStaggerScenes() {
    document.querySelectorAll('[data-animate="stagger"]').forEach((region) => {
        const items = region.querySelectorAll('[data-animate-item]');

        if (items.length === 0) {
            return;
        }

        if (isInFirstViewport(region)) {
            return;
        }

        gsap.from(items, {
            y: 24,
            autoAlpha: 0,
            stagger: 0.1,
            duration: 0.65,
            ease: 'power2.out',
            immediateRender: false,
            scrollTrigger: {
                trigger: region,
                start: 'top 88%',
                toggleActions: 'play none none none',
            },
        });
    });
}

function initTimelineScenes() {
    document.querySelectorAll('[data-animate="timeline"]').forEach((region) => {
        const eyebrow = region.querySelector('.banner-eyebrow, .section-eyebrow');
        const title = region.querySelector('h1, h2');
        const lead = region.querySelector('.banner-lead, .section-copy');
        const actions = region.querySelector('.banner-actions, .engage-action');
        const inView = isInFirstViewport(region);

        const timeline = gsap.timeline({
            defaults: {
                ease: 'power2.out',
                duration: 0.7,
            },
            scrollTrigger: inView
                ? undefined
                : {
                    trigger: region,
                    start: 'top 88%',
                    toggleActions: 'play none none none',
                },
        });

        // Keep first-viewport copy readable before motion. Animate position only there.
        const hide = inView ? {} : { autoAlpha: 0 };

        if (eyebrow) {
            timeline.from(eyebrow, { y: 16, ...hide }, 0);
        }

        if (title) {
            timeline.from(title, { y: 24, ...(inView ? {} : { autoAlpha: 0 }) }, 0.08);
        }

        if (lead) {
            timeline.from(lead, { y: 18, ...hide }, 0.16);
        }

        if (actions) {
            timeline.from(actions, { y: 16, ...hide }, 0.24);
        }
    });
}

function initParallaxScenes() {
    if (window.matchMedia('(max-width: 767px)').matches) {
        return;
    }

    document.querySelectorAll('[data-animate="parallax"]').forEach((layer) => {
        gsap.to(layer, {
            yPercent: 18,
            ease: 'none',
            scrollTrigger: {
                trigger: layer.closest('section') || layer,
                start: 'top top',
                end: 'bottom top',
                scrub: true,
            },
        });
    });
}
