(() => {
    const selector = '[data-book-carousel]';
    const initialized = new WeakSet();
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function updateArrows(carousel) {
        const track = carousel.querySelector('[data-book-track]');
        const arrows = carousel.querySelectorAll('[data-book-direction]');
        const fits = track.scrollWidth <= track.clientWidth + 2;
        for (const arrow of arrows) {
            arrow.hidden = fits;
        }
    }

    function move(track, forward) {
        const max = track.scrollWidth - track.clientWidth;
        const [first, second] = track.children;
        if (max <= 2 || !second) return;

        const sign = getComputedStyle(track).direction === 'rtl' ? -1 : 1;
        const position = Math.abs(track.scrollLeft);
        const wrap = forward ? position >= max - 2 : position <= 2;
        if (wrap) {
            track.scrollTo({ left: forward ? 0 : sign * max, behavior: 'instant' });
            return;
        }

        const firstRect = first.getBoundingClientRect();
        const step = Math.abs(second.getBoundingClientRect().left - firstRect.left);
        if (step <= 0) return;

        const gap = step - firstRect.width;
        const page = Math.max(1, Math.floor((track.clientWidth + gap + 1) / step));
        const index = Math.round(position / step) + (forward ? page : -page);
        const target = Math.min(max, Math.max(0, index * step));
        track.scrollTo({ left: sign * target, behavior: motion.matches ? 'instant' : 'smooth' });
    }

    function setup() {
        for (const carousel of document.querySelectorAll(selector)) {
            updateArrows(carousel);
            if (initialized.has(carousel)) continue;

            initialized.add(carousel);
            const track = carousel.querySelector('[data-book-track]');
            carousel.addEventListener('click', (event) => {
                const button = event.target.closest('[data-book-direction]');
                if (button) move(track, button.dataset.bookDirection === 'next');
            });
            track.addEventListener('keydown', (event) => {
                if (event.target !== track || !['ArrowLeft', 'ArrowRight'].includes(event.key)) return;

                const rtl = getComputedStyle(track).direction === 'rtl';
                event.preventDefault();
                move(track, (event.key === 'ArrowRight') !== rtl);
            });
        }
    }

    setup();
    window.addEventListener('resize', setup);
    window.wp?.customize?.selectiveRefresh?.bind('partial-content-rendered', setup);
})();
