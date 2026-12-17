<?php

const REZA_ERVANI_BOOK_COVER_META = '_reza_book_cover_id';

function reza_ervani_book_cover_is_portrait($attachment_id) {
    if (!wp_attachment_is_image($attachment_id)) {
        return false;
    }

    $image = wp_get_attachment_image_src($attachment_id, 'full');
    return $image && (int) $image[1] > 0 && (int) $image[2] > (int) $image[1];
}

function reza_ervani_book_cover_id($category_id) {
    $cover = absint(get_term_meta($category_id, REZA_ERVANI_BOOK_COVER_META, true));
    return $cover && reza_ervani_book_cover_is_portrait($cover) ? $cover : 0;
}

function reza_ervani_book_category_cover_field($term) {
    $cover = absint(get_term_meta($term->term_id, REZA_ERVANI_BOOK_COVER_META, true));
    $image = reza_ervani_book_cover_id($term->term_id)
        ? wp_get_attachment_image($cover, 'medium', false, array('style' => 'max-width:100%;height:auto;', 'alt' => ''))
        : '';
    ?>
    <tr class="form-field">
        <th scope="row"><?php esc_html_e('Sampul Buku', 'mh-healthmag'); ?></th>
        <td>
            <?php wp_nonce_field('reza_save_book_cover', 'reza_book_cover_nonce'); ?>
            <div data-reza-book-cover>
                <p class="description"><?php esc_html_e('Pilih sampul potret untuk kategori ini. Rasio 2:3, misalnya 600 × 900 piksel, cocok untuk halaman buku dan segmen Buku.', 'mh-healthmag'); ?></p>
                <input name="reza_book_cover_id" type="hidden" value="<?php echo esc_attr($cover); ?>">
                <div aria-live="polite" data-reza-cover-preview><?php echo $image; ?></div>
                <p>
                    <button type="button" class="button" data-reza-cover-select><?php esc_html_e('Pilih sampul', 'mh-healthmag'); ?></button>
                    <button type="button" class="button-link-delete" data-reza-cover-remove <?php if (!$cover) { echo 'hidden'; } ?>><?php esc_html_e('Hapus sampul', 'mh-healthmag'); ?></button>
                </p>
                <p class="description" role="status" data-reza-cover-status></p>
            </div>
        </td>
    </tr>
    <?php
}
add_action('category_edit_form_fields', 'reza_ervani_book_category_cover_field');

add_action('edited_category', static function ($term_id) {
    $nonce = $_POST['reza_book_cover_nonce'] ?? '';
    $cover = $_POST['reza_book_cover_id'] ?? null;
    if (!is_string($nonce) || !is_string($cover) || !ctype_digit($cover)
        || !wp_verify_nonce(wp_unslash($nonce), 'reza_save_book_cover')
        || !current_user_can('edit_term', $term_id)) {
        return;
    }

    $cover_id = absint($cover);
    if (!$cover_id) {
        update_term_meta($term_id, REZA_ERVANI_BOOK_COVER_META, 0);
    } elseif (reza_ervani_book_cover_is_portrait($cover_id)) {
        update_term_meta($term_id, REZA_ERVANI_BOOK_COVER_META, $cover_id);
    }
});

add_action('admin_enqueue_scripts', static function ($hook) {
    if ($hook !== 'term.php' || get_current_screen()?->taxonomy !== 'category') {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_script('reza-book-cover-editor', get_theme_file_uri('/js/book-cover-editor.js'), array('media-editor'), wp_get_theme()->get('Version'), true);
    wp_localize_script('reza-book-cover-editor', 'rezaBookCoverEditor', array(
        'title' => __('Pilih sampul buku', 'mh-healthmag'),
        'button' => __('Gunakan sampul ini', 'mh-healthmag'),
        'invalid' => __('Pilih gambar potret dengan tinggi melebihi lebarnya.', 'mh-healthmag'),
    ));
});
