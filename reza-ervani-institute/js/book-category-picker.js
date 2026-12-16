(() => {
    const pickerSelector = '[data-reza-book-categories]';
    const fold = (text) => text.normalize('NFD').replace(/\p{M}/gu, '').toLocaleLowerCase();

    function showMatches(picker, query) {
        const words = fold(query.trim()).split(/\s+/).filter(Boolean);
        let matches = 0;
        for (const row of picker.querySelectorAll('[data-category-option]')) {
            const text = fold(row.textContent + ' ' + row.dataset.categoryOption);
            row.hidden = !words.every((word) => text.includes(word));
            if (!row.hidden) matches++;
        }
        picker.querySelector('[data-category-no-results]').hidden = matches > 0;
    }

    function showSelected(picker) {
        const list = picker.querySelector('[data-category-selected]');
        const selected = picker.querySelectorAll('input[data-category-choice]:checked');
        const items = [];
        for (const checkbox of selected) {
            const name = checkbox.nextElementSibling.textContent.trim();
            const item = document.createElement('li');
            const button = document.createElement('button');
            const icon = document.createElement('span');
            button.type = 'button';
            button.dataset.categoryRemove = checkbox.value;
            button.setAttribute('aria-label', checkbox.dataset.removeLabel);
            icon.setAttribute('aria-hidden', 'true');
            icon.textContent = '×';
            button.append(document.createTextNode(name), icon);
            item.append(button);
            items.push(item);
        }
        list.replaceChildren(...items);
        list.hidden = items.length === 0;
        picker.querySelector('[data-category-none-selected]').hidden = items.length > 0;
    }

    document.addEventListener('input', (event) => {
        const search = event.target;
        if (search.matches('[data-category-search]')) {
            event.stopPropagation();
            showMatches(search.closest(pickerSelector), search.value);
        }
    }, true);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && event.target.matches('[data-category-search]')) {
            event.preventDefault();
            event.stopPropagation();
        }
    }, true);

    document.addEventListener('change', (event) => {
        if (event.target.matches('[data-category-search]')) {
            event.stopPropagation();
        }
    }, true);

    document.addEventListener('change', (event) => {
        if (event.target.matches('input[data-category-choice]')) {
            showSelected(event.target.closest(pickerSelector));
        }
    });

    document.addEventListener('click', (event) => {
        const remove = event.target.closest('[data-category-remove]');
        if (!remove) return;

        const picker = remove.closest(pickerSelector);
        const checkbox = Array.from(picker.querySelectorAll('input[data-category-choice]')).find(
            (input) => input.value === remove.dataset.categoryRemove
        );
        if (!checkbox) return;

        checkbox.checked = false;
        checkbox.dispatchEvent(new Event('change', { bubbles: true }));
        picker.querySelector('[data-category-search]').focus();
    });

    jQuery(document).on('widget-synced', (event, widget) => {
        widget?.[0]?.querySelectorAll(pickerSelector).forEach(showSelected);
    });
})();
