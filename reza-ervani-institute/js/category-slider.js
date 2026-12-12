document.querySelectorAll('[data-category-slider]').forEach((slider) => {
    const track = slider.querySelector('[data-category-slides]');
    const slides = Array.from(track.children);
    const controls = slider.querySelector('[data-category-controls]');
    if (!controls) return;

    let current = 0;
    let touch;
    const counter = controls.querySelector('[data-category-counter]');

    function show(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, position) => {
            slide.hidden = position !== current;
        });
        counter.textContent = (current + 1) + ' / ' + slides.length;
    }

    function move(direction) {
        show(current + direction * (getComputedStyle(slider).direction === 'rtl' ? -1 : 1));
    }

    controls.querySelector('[data-category-prev]').addEventListener('click', () => show(current - 1));
    controls.querySelector('[data-category-next]').addEventListener('click', () => show(current + 1));
    controls.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            move(event.key === 'ArrowRight' ? 1 : -1);
        }
    });

    track.addEventListener('touchstart', (event) => {
        touch = event.touches.length === 1 ? event.touches[0] : null;
    }, { passive: true });

    track.addEventListener('touchend', (event) => {
        if (!touch) return;
        const finger = event.changedTouches[0];
        const x = finger.clientX - touch.clientX;
        const y = finger.clientY - touch.clientY;
        touch = null;
        if (Math.abs(x) > 45 && Math.abs(x) > Math.abs(y)) {
            move(x < 0 ? 1 : -1);
        }
    }, { passive: true });

    track.addEventListener('touchcancel', () => {
        touch = null;
    }, { passive: true });

    show(0);
    slider.classList.add('is-enhanced');
    controls.hidden = false;
});
