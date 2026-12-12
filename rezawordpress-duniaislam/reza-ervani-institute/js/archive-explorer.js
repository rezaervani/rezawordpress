document.querySelectorAll('[data-archive-explorer]').forEach((explorer) => {
    const track = explorer.querySelector('[data-archive-years]');
    const years = Array.from(track.querySelectorAll('[data-archive-year]'));
    const selectedYear = years.find((link) => link.dataset.archiveYear === explorer.dataset.initialYear);
    const arrows = explorer.querySelector('[data-archive-arrows]');
    const prev = explorer.querySelector('[data-archive-prev]');
    const next = explorer.querySelector('[data-archive-next]');
    const detail = explorer.querySelector('[data-archive-detail]');
    const months = explorer.querySelector('[data-archive-months]');
    const period = explorer.querySelector('[data-archive-period]');
    const periodLink = explorer.querySelector('[data-archive-period-link]');
    const status = explorer.querySelector('[data-archive-status]');
    const articles = explorer.querySelector('[data-archive-articles]');
    const more = explorer.querySelector('[data-archive-more]');
    const sibling = explorer.nextElementSibling;
    const pagination = sibling?.matches('[data-archive-pagination]') ? sibling : null;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    let year = null;
    let month = 0;
    let page = 1;
    let pending;
    let drag;
    let suppressClick = false;
    const rendered = new Set();

    function updateArrows() {
        const limit = track.scrollWidth - track.clientWidth;
        arrows.hidden = limit <= 2;
        prev.disabled = track.scrollLeft <= 2;
        next.disabled = track.scrollLeft >= limit - 2;
    }

    function addArchiveDialog() {
        const button = explorer.querySelector('[data-archive-enlarge]');
        const dialog = document.createElement('dialog');
        if (!button || typeof dialog.showModal !== 'function') {
            return;
        }

        const root = document.documentElement;
        const enlargeLabel = button.getAttribute('aria-label');
        let placeholder;
        let pageX;
        let pageY;

        dialog.className = 'reza-archive-explorer-dialog';
        dialog.setAttribute('aria-labelledby', explorer.getAttribute('aria-labelledby'));
        document.body.append(dialog);

        function setButton(isOpen) {
            const label = isOpen ? button.dataset.minimizeLabel : enlargeLabel;
            button.setAttribute('aria-label', label);
            button.setAttribute('aria-expanded', String(isOpen));
            button.setAttribute('aria-haspopup', isOpen ? 'false' : 'dialog');
            button.title = label;
        }

        function restorePanel() {
            if (!placeholder || dialog.open) {
                return;
            }

            const yearOffset = track.scrollLeft;
            placeholder.replaceWith(explorer);
            placeholder = null;
            root.classList.remove('reza-archive-dialog-open');
            setButton(false);
            track.scrollLeft = yearOffset;
            updateArrows();
            button.focus({ preventScroll: true });
            window.scrollTo({ left: pageX, top: pageY, behavior: 'instant' });
        }

        button.addEventListener('click', () => {
            if (dialog.open) {
                dialog.close();
                restorePanel();
                return;
            }

            pageX = window.scrollX;
            pageY = window.scrollY;
            const yearOffset = track.scrollLeft;
            placeholder = document.createElement('div');
            placeholder.setAttribute('aria-hidden', 'true');
            placeholder.style.blockSize = explorer.getBoundingClientRect().height + 'px';
            placeholder.style.marginBlockStart = getComputedStyle(explorer).marginBlockStart;
            explorer.before(placeholder);

            dialog.append(explorer);
            setButton(true);
            root.classList.add('reza-archive-dialog-open');
            dialog.showModal();
            if (!year) {
                chooseInitialPeriod();
            }
            dialog.scrollTop = 0;
            track.scrollLeft = yearOffset;
            updateArrows();
            button.focus({ preventScroll: true });
        });

        dialog.addEventListener('close', restorePanel);
        button.hidden = false;
    }

    function scrollYears(direction) {
        track.scrollBy({
            left: direction * track.clientWidth * 0.8,
            behavior: reducedMotion.matches ? 'auto' : 'smooth',
        });
    }

    function showStatus(message, visuallyHidden = false) {
        status.textContent = message;
        status.classList.toggle('screen-reader-text', visuallyHidden);
    }

    function renderMonths(data) {
        if (!months.firstElementChild) {
            months.replaceChildren(...data.months.map((item) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.dataset.archiveMonth = String(item.number);
                button.textContent = item.name;
                return button;
            }));
        }

        months.querySelectorAll('[data-archive-month]').forEach((button) => {
            button.setAttribute('aria-pressed', String(Number(button.dataset.archiveMonth) === data.month));
        });
    }

    function appendArticles(stories) {
        const list = document.createDocumentFragment();
        for (const story of stories) {
            if (rendered.has(story.id)) {
                continue;
            }
            const item = document.createElement('li');
            const time = document.createElement('time');
            const link = document.createElement('a');
            time.dateTime = story.date;
            time.textContent = story.date_label;
            link.href = story.url;
            link.textContent = story.title;
            item.append(time, link);
            list.append(item);
            rendered.add(story.id);
        }
        const firstAdded = list.firstElementChild;
        articles.append(list);
        return firstAdded;
    }

    async function loadArticles(selectedMonth, requestedPage = 1) {
        pending?.abort();
        const request = new AbortController();
        pending = request;
        const url = new URL(explorer.dataset.endpoint);
        url.searchParams.set('year', year.dataset.archiveYear);
        if (selectedMonth) {
            url.searchParams.set('month', selectedMonth);
        }
        url.searchParams.set('page', requestedPage);

        const append = requestedPage > 1;
        const restoreFocus = append && document.activeElement === more;
        if (!append) {
            articles.replaceChildren();
            rendered.clear();
            more.hidden = true;
        }
        more.disabled = true;
        articles.setAttribute('aria-busy', 'true');
        showStatus(explorer.dataset.loading);

        try {
            const response = await fetch(url, { signal: request.signal });
            if (!response.ok) {
                throw new Error('Archive request failed');
            }
            const data = await response.json();
            if (pending !== request) {
                return;
            }

            month = data.month;
            page = requestedPage;
            period.textContent = data.label;
            periodLink.href = data.url;
            renderMonths(data);
            const firstAdded = appendArticles(data.articles);
            if (restoreFocus && !data.more && (document.activeElement === more || document.activeElement === document.body)) {
                (firstAdded?.querySelector('a') ?? periodLink).focus();
            }
            more.hidden = !data.more;
            if (pagination) {
                pagination.hidden = true;
            }
            if (rendered.size) {
                showStatus(explorer.dataset.loaded.replace('%s', String(rendered.size)), true);
            } else {
                showStatus(explorer.dataset.empty);
            }
        } catch (error) {
            if (error.name !== 'AbortError' && pending === request) {
                showStatus(explorer.dataset.error);
                if (pagination) {
                    pagination.hidden = false;
                }
            }
        } finally {
            if (pending === request) {
                pending = null;
                more.disabled = false;
                articles.removeAttribute('aria-busy');
            }
        }
    }

    function chooseYear(link, initialMonth = 0) {
        year?.removeAttribute('aria-current');
        year = link;
        month = 0;
        page = 1;
        year.setAttribute('aria-current', 'true');
        const offset = year.getBoundingClientRect().left - track.getBoundingClientRect().left;
        if (offset < 0 || offset + year.offsetWidth > track.clientWidth) {
            track.scrollLeft += offset;
        }
        detail.hidden = false;
        months.replaceChildren();
        period.textContent = year.dataset.archiveYear;
        periodLink.href = year.href;
        loadArticles(initialMonth);
    }

    function chooseInitialPeriod() {
        chooseYear(selectedYear ?? years[0], selectedYear ? Number(explorer.dataset.initialMonth) : 0);
    }

    prev.addEventListener('click', () => scrollYears(-1));
    next.addEventListener('click', () => scrollYears(1));
    track.addEventListener('scroll', updateArrows, { passive: true });
    window.addEventListener('resize', updateArrows);

    track.addEventListener('pointerdown', (event) => {
        suppressClick = false;
        if (event.pointerType === 'mouse' && event.button === 0 && track.scrollWidth > track.clientWidth + 2) {
            drag = { id: event.pointerId, x: event.clientX, start: track.scrollLeft, moved: false };
        }
    });
    track.addEventListener('pointermove', (event) => {
        if (!drag || drag.id !== event.pointerId) {
            return;
        }
        const distance = event.clientX - drag.x;
        if (!drag.moved && Math.abs(distance) < 7) {
            return;
        }
        if (!drag.moved) {
            drag.moved = true;
            track.setPointerCapture(event.pointerId);
            track.classList.add('is-dragging');
        }
        track.scrollLeft = drag.start - distance;
    });

    function finishDrag(event) {
        if (!drag || drag.id !== event.pointerId) {
            return;
        }
        suppressClick = drag.moved;
        drag = null;
        track.classList.remove('is-dragging');
    }
    track.addEventListener('pointerup', finishDrag);
    track.addEventListener('pointercancel', finishDrag);
    track.addEventListener('lostpointercapture', finishDrag);
    track.addEventListener('pointerleave', (event) => {
        if (drag && !drag.moved) {
            finishDrag(event);
        }
    });
    track.addEventListener('dragstart', (event) => event.preventDefault());

    track.addEventListener('click', (event) => {
        if (suppressClick && event.detail > 0) {
            suppressClick = false;
            event.preventDefault();
            return;
        }
        const link = event.target.closest('[data-archive-year]');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
            return;
        }
        event.preventDefault();
        chooseYear(link);
    });

    track.addEventListener('keydown', (event) => {
        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') {
            return;
        }
        const index = years.indexOf(event.target);
        const target = years[index + (event.key === 'ArrowLeft' ? -1 : 1)];
        if (index >= 0 && target) {
            event.preventDefault();
            target.focus();
        }
    });

    months.addEventListener('click', (event) => {
        const button = event.target.closest('[data-archive-month]');
        if (button) {
            period.textContent = button.textContent + ' ' + year.dataset.archiveYear;
            periodLink.href = year.href;
            loadArticles(Number(button.dataset.archiveMonth));
        }
    });
    more.addEventListener('click', () => loadArticles(month, page + 1));

    updateArrows();
    addArchiveDialog();
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            if (entries.some((entry) => entry.isIntersecting)) {
                observer.disconnect();
                if (!year) {
                    chooseInitialPeriod();
                }
            }
        }, { rootMargin: '160px' });
        observer.observe(explorer);
    } else {
        chooseInitialPeriod();
    }
});
