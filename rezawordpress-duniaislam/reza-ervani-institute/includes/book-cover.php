<?php

const REZA_ERVANI_BOOK_COVER_META = '_reza_book_cover_id';

function reza_ervani_book_cover_is_portrait($attachment_id) {
    if (!wp_attachment_is_image($attachment_id)) {
        return false;
    }

    $image = wp_get_attachment_image_src($attachment_id, 'full');
    return $image && (int) $image[1] > 0 && (int) $image[2] > (int) $image[1];
}

function reza_ervani_book_cover_box($post) {
    $cover = absint(get_post_meta($post->ID, REZA_ERVANI_BOOK_COVER_META, true));
    $image = $cover && reza_ervani_book_cover_is_portrait($cover)
        ? wp_get_attachment_image($cover, 'medium', false, array('style' => 'max-width:100%;height:auto;', 'alt' => ''))
        : '';
    wp_nonce_field('reza_save_book_cover', 'reza_book_cover_nonce');
    ?>
    <div data-reza-book-cover>
        <p class="description"><?php esc_html_e('Pilih sampul potret dari Pustaka Media. Rasio 2:3, misalnya 600 × 900 piksel, cocok untuk segmen Buku.', 'mh-healthmag'); ?></p>
        <input name="reza_book_cover_id" type="hidden" value="<?php echo esc_attr($cover); ?>">
        <div aria-live="polite" data-reza-cover-preview><?php echo $image; ?></div>
        <p>
            <button type="button" class="button" data-reza-cover-select><?php esc_html_e('Pilih sampul', 'mh-healthmag'); ?></button>
            <button type="button" class="button-link-delete" data-reza-cover-remove <?php if (!$cover) { echo 'hidden'; } ?>><?php esc_html_e('Hapus sampul', 'mh-healthmag'); ?></button>
        </p>
        <p class="description" role="status" data-reza-cover-status></p>
    </div>
    <?php
}

add_action('add_meta_boxes_post', static function () {
    add_meta_box('reza-book-cover', __('Sampul Buku', 'mh-healthmag'), 'reza_ervani_book_cover_box', 'post', 'side');
});

add_action('save_post_post', static function ($post_id) {
    $nonce = $_POST['reza_book_cover_nonce'] ?? '';
    $cover = $_POST['reza_book_cover_id'] ?? null;
    if (!is_string($nonce) || !is_string($cover) || !ctype_digit($cover)
        || !wp_verify_nonce(wp_unslash($nonce), 'reza_save_book_cover')
        || wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)
        || !current_user_can('edit_post', $post_id)) {
        return;
    }

    $cover_id = absint($cover);
    if (!$cover_id) {
        delete_post_meta($post_id, REZA_ERVANI_BOOK_COVER_META);
    } elseif (reza_ervani_book_cover_is_portrait($cover_id)) {
        update_post_meta($post_id, REZA_ERVANI_BOOK_COVER_META, $cover_id);
    }
});

add_action('admin_enqueue_scripts', static function ($hook) {
    if (!in_array($hook, array('post.php', 'post-new.php'), true) || get_current_screen()->post_type !== 'post') {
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
