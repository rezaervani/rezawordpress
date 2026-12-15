wp.customize.control('reza_ervani_home_order', (control) => {
    const list = control.container.find('.reza-home-order');
    const first = () => list.children().first();
    const last = () => list.children().last();

    function updateButtons() {
        list.find('[data-move]').prop('disabled', false);
        first().find('[data-move="up"]').prop('disabled', true);
        last().find('[data-move="down"]').prop('disabled', true);
    }

    function saveOrder() {
        control.setting.set(list.children().map((index, item) => item.dataset.segment).get().join(','));
        updateButtons();
    }

    list.sortable({
        axis: 'y',
        handle: '.reza-segment-handle',
        update: saveOrder,
    });
    list.on('click', '[data-move]', (event) => {
        const button = event.currentTarget;
        const row = jQuery(button).closest('li');
        if (button.dataset.move === 'up') {
            row.insertBefore(row.prev());
        } else {
            row.insertAfter(row.next());
        }
        saveOrder();
        (button.disabled ? row.find('[data-move]:enabled')[0] : button)?.focus();
    });
    updateButtons();
});
