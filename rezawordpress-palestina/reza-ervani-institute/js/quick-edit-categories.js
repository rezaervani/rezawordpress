(() => {
    const table = document.getElementById('the-list');
    if (!table) return;

    const strings = window.rezaQuickEditCategories;
    const fold = (text) => text.normalize('NFD').replace(/\p{M}/gu, '').toLocaleLowerCase();

    function setup(row) {
        if (!row.matches('tr.quick-edit-row.inline-editor')) return;

        const checklist = row.querySelector('ul.category-checklist');
        if (!checklist || checklist.dataset.rezaCategorySearch) return;

        const entriesByRow = new Map();
        const checkboxes = checklist.querySelectorAll('input[type="checkbox"][name="post_category[]"]');
        for (const checkbox of checkboxes) {
            const item = checkbox.closest('li');
            const label = checkbox.labels?.[0];
            if (!item || !label) continue;

            const name = label.textContent.trim();
            const parent = entriesByRow.get(item.parentElement.closest('li'));
            entriesByRow.set(item, {
                checkbox,
                item,
                name,
                label: parent ? name + ' — ' + parent.name : name,
                searchable: fold(name),
            });
        }
        if (!entriesByRow.size) return;

        checklist.dataset.rezaCategorySearch = 'true';
        const entries = Array.from(entriesByRow.values());
        const picker = document.createElement('div');
        picker.className = 'reza-quick-edit-categories';

        const selected = document.createElement('div');
        selected.className = 'reza-quick-edit-category-selection';
        const selectedLabel = document.createElement('p');
        selectedLabel.textContent = strings.selected;
        const selectedList = document.createElement('ul');
        selectedList.setAttribute('aria-label', strings.selected);
        selected.append(selectedLabel, selectedList);

        const search = document.createElement('input');
        search.type = 'search';
        search.autocomplete = 'off';
        search.placeholder = strings.search;
        search.setAttribute('aria-label', strings.search);
        checklist.id ||= row.id + '-category-results';
        search.setAttribute('aria-controls', checklist.id);

        const empty = document.createElement('p');
        empty.className = 'reza-quick-edit-category-empty';
        empty.textContent = strings.empty;
        empty.setAttribute('role', 'status');
        empty.hidden = true;

        picker.append(selected, search);
        checklist.before(picker);
        checklist.after(empty);

        function refreshSelected() {
            const choices = entries.filter(({ checkbox }) => checkbox.checked);
            selected.hidden = choices.length === 0;
            selectedList.replaceChildren();
            for (const { checkbox, label } of choices) {
                const item = document.createElement('li');
                if (checkbox.disabled) {
                    item.textContent = label;
                } else {
                    const remove = document.createElement('button');
                    remove.type = 'button';
                    remove.setAttribute('aria-label', strings.remove.replace('%s', () => label));
                    const icon = document.createElement('span');
                    icon.setAttribute('aria-hidden', 'true');
                    icon.textContent = '×';
                    remove.append(document.createTextNode(label), icon);
                    remove.addEventListener('click', () => {
                        checkbox.click();
                        search.focus();
                    });
                    item.append(remove);
                }
                selectedList.append(item);
            }
        }

        let matches = entries;
        function filter() {
            const words = fold(search.value.trim()).split(/\s+/).filter(Boolean);
            matches = entries.filter(({ searchable }) => words.every((word) => searchable.includes(word)));
            const visibleRows = new Set();
            for (const { item } of matches) {
                // Keep the path to a matching child category visible.
                for (let parent = item; parent && checklist.contains(parent); parent = parent.parentElement.closest('li')) {
                    visibleRows.add(parent);
                }
            }
            for (const { item } of entries) {
                item.hidden = !visibleRows.has(item);
            }
            checklist.classList.toggle('reza-category-filtered', words.length > 0);
            checklist.hidden = matches.length === 0;
            empty.hidden = matches.length > 0;
            checklist.scrollTop = 0;
        }

        search.addEventListener('input', filter);
        search.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter' && event.key !== 'ArrowDown') return;
            if (event.isComposing) {
                event.stopPropagation();
                return;
            }

            // Enter normally saves Quick Edit. Here it selects a matching category.
            event.preventDefault();
            event.stopPropagation();
            const firstMatch = matches.find(({ checkbox }) => !checkbox.disabled);
            if (!firstMatch) return;

            if (event.key === 'ArrowDown') {
                firstMatch.checkbox.focus();
            } else if (search.value.trim()) {
                if (!firstMatch.checkbox.checked) firstMatch.checkbox.click();
                search.select();
            }
        });
        picker.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' && event.target.closest('button')) {
                event.stopPropagation();
            }
        });
        checklist.addEventListener('change', refreshSelected);
        refreshSelected();
    }

    const observer = new MutationObserver((mutations) => {
        for (const { addedNodes } of mutations) {
            for (const node of addedNodes) {
                if (node.nodeType === Node.ELEMENT_NODE) setup(node);
            }
        }
    });
    observer.observe(table, { childList: true });
    table.querySelectorAll('tr.quick-edit-row.inline-editor').forEach(setup);
})();
