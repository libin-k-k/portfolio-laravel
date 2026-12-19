import Lenis from 'lenis';

export function createScroll() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return null;
    }

    const lenis = new Lenis({
        autoRaf: false,
        duration: 1.1,
        smoothWheel: true,
        touchMultiplier: 1.2,
        anchors: false,
    });

    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (event) => {
            const href = anchor.getAttribute('href');

            if (! href || href === '#') {
                return;
            }

            const target = document.querySelector(href);

            if (! target) {
                return;
            }

            event.preventDefault();
            lenis.scrollTo(target, {
                offset: tutorialHashOffset(target),
                duration: 1.15,
            });
        });
    });

    return lenis;
}

function tutorialHashOffset(target) {
    if (! target.closest('.tutorial-show')) {
        return -24;
    }

    const header = document.querySelector('.site-header');
    const headerBottom = header ? header.getBoundingClientRect().bottom : 0;
    const gap = 16;

    if (window.matchMedia('(max-width: 1023px)').matches) {
        const toggle = document.querySelector('.tutorial-toc-toggle');
        const toc = document.querySelector('.tutorial-toc');
        const tocHeight = toggle?.offsetParent
            ? toggle.getBoundingClientRect().height + 24
            : (toc?.getBoundingClientRect().height ?? 0);

        return -(headerBottom + tocHeight + gap);
    }

    return -(headerBottom + gap);
}
