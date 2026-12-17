jQuery(($) => {
    const editor = $('[data-book-order]');
    if (!editor.length) return;

    const fields = editor.find('[data-book-sort]');
    const order = editor.find('[name="reza_book_chapter_order"]');
    const mode = editor.find('[name="reza_book_order_mode"]');

    function updateButtons() {
        for (const list of fields) {
            for (const row of list.children) {
                $(row).find('> .reza-book-order-row [data-book-move="up"]').prop('disabled', !row.previousElementSibling);
                $(row).find('> .reza-book-order-row [data-book-move="down"]').prop('disabled', !row.nextElementSibling);
            }
        }
    }

    function setManualOrder() {
        mode.val('manual');
        order.val(editor.find('[data-book-post]').map((_, row) => row.dataset.bookPost).get().join(','));
        updateButtons();
    }

    fields.sortable({
        axis: 'y',
        items: '> li',
        handle: '> .reza-book-order-row .reza-book-order-handle',
        update: setManualOrder,
    });
    editor.on('click', '[data-book-move]', (event) => {
        const button = event.currentTarget;
        const row = button.closest('li');
        const sibling = button.dataset.bookMove === 'up' ? row.previousElementSibling : row.nextElementSibling;
        if (!sibling) return;
        sibling.insertAdjacentElement(button.dataset.bookMove === 'up' ? 'beforebegin' : 'afterend', row);
        setManualOrder();
        (button.disabled ? button.parentElement.querySelector('button:not(:disabled)') : button)?.focus();
    });

    updateButtons();
    editor.find('.reza-book-order-moves, [data-book-order-help]').prop('hidden', false);
});
