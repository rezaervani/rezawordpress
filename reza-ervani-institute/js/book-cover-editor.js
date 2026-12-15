(() => {
    const box = document.querySelector('[data-reza-book-cover]');
    if (!box || !window.wp?.media) return;

    const input = box.querySelector('input[type="hidden"]');
    const preview = box.querySelector('[data-reza-cover-preview]');
    const remove = box.querySelector('[data-reza-cover-remove]');
    const status = box.querySelector('[data-reza-cover-status]');
    const strings = window.rezaBookCoverEditor;
    let frame;

    box.querySelector('[data-reza-cover-select]').addEventListener('click', () => {
        if (!frame) {
            frame = wp.media({
                title: strings.title,
                button: { text: strings.button },
                library: { type: 'image' },
                multiple: false,
            });
            frame.on('select', () => {
                const attachment = frame.state().get('selection').first().toJSON();
                const full = attachment.sizes?.full || attachment;
                if (!(full.width > 0 && full.height > full.width)) {
                    status.textContent = strings.invalid;
                    return;
                }

                const image = document.createElement('img');
                image.src = attachment.sizes?.medium?.url || attachment.url;
                image.alt = '';
                image.style.maxWidth = '100%';
                image.style.height = 'auto';
                input.value = attachment.id;
                preview.replaceChildren(image);
                remove.hidden = false;
                status.textContent = '';
            });
        }
        frame.open();
    });

    remove.addEventListener('click', () => {
        input.value = '0';
        preview.replaceChildren();
        remove.hidden = true;
        status.textContent = '';
    });
})();
