<?php

function reza_ervani_book_order_buttons($label) {
    /* translators: %s: chapter or part title. */
    $up = __('Geser %s ke atas', 'mh-healthmag');
    /* translators: %s: chapter or part title. */
    $down = __('Geser %s ke bawah', 'mh-healthmag');
    ?>
    <div class="reza-book-order-moves" hidden>
        <?php foreach (array('up' => '↑', 'down' => '↓') as $direction => $arrow) : ?>
            <button class="button" type="button" data-book-move="<?php echo esc_attr($direction); ?>"
                aria-label="<?php echo esc_attr(sprintf($direction === 'up' ? $up : $down, $label)); ?>"><?php echo esc_html($arrow); ?></button>
        <?php endforeach; ?>
    </div>
    <?php
}

add_action('category_edit_form_fields', static function ($book) {
    if (!reza_ervani_book_cover_id($book->term_id)) {
        return;
    }
    $sections = reza_ervani_book_sections($book);
    $ids = $sections ? array_merge(...array_map(static function ($section) {
        return wp_list_pluck($section['posts'], 'ID');
    }, $sections)) : array();
    $manual = (bool) get_term_meta($book->term_id, REZA_ERVANI_BOOK_ORDER_META, true);
    ?>
    <tr class="form-field">
        <th scope="row"><label for="reza-book-order-mode"><?php esc_html_e('Urutan bab', 'mh-healthmag'); ?></label></th>
        <td data-book-order>
            <select name="reza_book_order_mode" id="reza-book-order-mode">
                <option value="automatic"<?php selected(!$manual); ?>><?php esc_html_e('Otomatis', 'mh-healthmag'); ?></option>
                <option value="manual"<?php selected($manual); ?>><?php esc_html_e('Manual', 'mh-healthmag'); ?></option>
            </select>
            <p class="description"><?php esc_html_e('Urutan otomatis membaca nomor pada judul seperti “Bagian 2” dan “Bab 10”. Judul tanpa nomor diurutkan dari yang paling awal terbit.', 'mh-healthmag'); ?></p>
            <p class="description" data-book-order-help hidden><?php esc_html_e('Geser bagian atau bab, atau gunakan tombol panah, lalu klik Update untuk menyimpan urutan manual. Bab baru akan ditambahkan di akhir bagiannya.', 'mh-healthmag'); ?></p>
            <input name="reza_book_chapter_order" type="hidden" value="<?php echo esc_attr(implode(',', $ids)); ?>">
            <?php if ($sections) : ?>
                <ol class="reza-book-order-sections" data-book-sort>
                    <?php foreach ($sections as $section) :
                        $label = $section['term']->term_id === $book->term_id ? __('Isi utama', 'mh-healthmag') : $section['term']->name;
                        ?>
                        <li>
                            <div class="reza-book-order-row">
                                <strong class="reza-book-order-handle"><?php echo esc_html($label); ?></strong>
                                <?php reza_ervani_book_order_buttons($label); ?>
                            </div>
                            <ol class="reza-book-order-chapters" data-book-sort>
                                <?php foreach ($section['posts'] as $post) :
                                    $title = get_the_title($post) ?: __('(Tanpa judul)', 'mh-healthmag');
                                    ?>
                                    <li data-book-post="<?php echo esc_attr($post->ID); ?>">
                                        <div class="reza-book-order-row">
                                            <span class="reza-book-order-handle"><?php echo esc_html($title); ?></span>
                                            <?php reza_ervani_book_order_buttons($title); ?>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </td>
    </tr>
    <?php
}, 20);

add_action('edited_category', static function ($term_id) {
    $nonce = $_POST['reza_book_cover_nonce'] ?? '';
    $mode = $_POST['reza_book_order_mode'] ?? '';
    $submitted = $_POST['reza_book_chapter_order'] ?? '';
    if (!is_string($nonce) || !is_string($submitted)
        || !wp_verify_nonce(wp_unslash($nonce), 'reza_save_book_cover')
        || !current_user_can('edit_term', $term_id)
        || !reza_ervani_book_cover_id($term_id)) {
        return;
    }

    if ($mode === 'automatic') {
        delete_term_meta($term_id, REZA_ERVANI_BOOK_ORDER_META);
    } elseif ($mode === 'manual') {
        $ids = array_values(array_unique(array_filter(array_map('absint', explode(',', wp_unslash($submitted))))));
        if ($ids) {
            update_term_meta($term_id, REZA_ERVANI_BOOK_ORDER_META, $ids);
        }
    }
}, 20);

add_action('admin_enqueue_scripts', static function ($hook) {
    if ($hook !== 'term.php' || get_current_screen()?->taxonomy !== 'category') {
        return;
    }
    $version = wp_get_theme()->get('Version');
    wp_enqueue_style('reza-book-order', get_theme_file_uri('/admin/book-order.css'), array(), $version);
    wp_enqueue_script('reza-book-order', get_theme_file_uri('/js/book-order.js'), array('jquery-ui-sortable'), $version, true);
});
