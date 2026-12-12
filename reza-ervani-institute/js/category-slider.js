document.querySelectorAll('[data-category-slider]').forEach((slider) => {
    const track = slider.querySelector('[data-category-slides]');
    const slides = Array.from(track.children);
    const controls = slider.querySelector('[data-category-controls]');
    if (!controls) return;

    const counter = controls.querySelector('[data-category-counter]');
    const rotation = controls.querySelector('[data-category-autoplay]');
    const playIcon = rotation.querySelector('[data-category-play-icon]');
    const pauseIcon = rotation.querySelector('[data-category-pause-icon]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const interval = 7000;
    let current = 0;
    let touch;
    let timer;
    let playing = !reducedMotion.matches;
    let inView = !('IntersectionObserver' in window);
    let hovering = track.matches(':hover') && window.matchMedia('(hover: hover)').matches;

    function show(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, position) => {
            slide.hidden = position !== current;
        });
        counter.textContent = (current + 1) + ' / ' + slides.length;
    }

    function canRotate() {
        const focus = document.activeElement;
        const blockedByFocus = focus !== rotation && slider.contains(focus);
        return playing && inView && !document.hidden && !hovering && !touch && !blockedByFocus;
    }

    function schedule() {
        window.clearTimeout(timer);
        const rotating = canRotate();
        counter.setAttribute('aria-live', rotating ? 'off' : 'polite');
        if (rotating) {
            timer = window.setTimeout(() => {
                if (canRotate()) show(current + 1);
                schedule();
            }, interval);
        }
    }

    function setPlaying(enabled) {
        playing = enabled;
        rotation.setAttribute('aria-label', playing ? rotation.dataset.pauseLabel : rotation.dataset.playLabel);
        playIcon.hidden = playing;
        pauseIcon.hidden = !playing;
        schedule();
    }

    function step(direction) {
        show(current + direction);
        schedule();
    }

    function move(direction) {
        step(direction * (getComputedStyle(slider).direction === 'rtl' ? -1 : 1));
    }

    rotation.addEventListener('click', () => setPlaying(!playing));
    reducedMotion.addEventListener('change', (event) => {
        if (event.matches) setPlaying(false);
    });
    controls.querySelector('[data-category-prev]').addEventListener('click', () => step(-1));
    controls.querySelector('[data-category-next]').addEventListener('click', () => step(1));
    controls.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            move(event.key === 'ArrowRight' ? 1 : -1);
        }
    });

    slider.addEventListener('focusin', schedule);
    slider.addEventListener('focusout', () => queueMicrotask(schedule));
    document.addEventListener('visibilitychange', schedule);

    track.addEventListener('pointerenter', (event) => {
        if (event.pointerType !== 'mouse') return;
        hovering = true;
        schedule();
    });
    track.addEventListener('pointerleave', () => {
        hovering = false;
        schedule();
    });

    track.addEventListener('touchstart', (event) => {
        touch = event.touches.length === 1 ? event.touches[0] : null;
        schedule();
    }, { passive: true });

    track.addEventListener('touchend', (event) => {
        if (!touch) return;
        const finger = event.changedTouches[0];
        const x = finger.clientX - touch.clientX;
        const y = finger.clientY - touch.clientY;
        touch = null;
        if (Math.abs(x) > 45 && Math.abs(x) > Math.abs(y)) {
            move(x < 0 ? 1 : -1);
        } else {
            schedule();
        }
    }, { passive: true });

    track.addEventListener('touchcancel', () => {
        touch = null;
        schedule();
    }, { passive: true });

    show(0);
    slider.classList.add('is-enhanced');
    controls.hidden = false;
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            inView = entry.isIntersecting;
            schedule();
        }).observe(track);
    }
    setPlaying(playing);
});
