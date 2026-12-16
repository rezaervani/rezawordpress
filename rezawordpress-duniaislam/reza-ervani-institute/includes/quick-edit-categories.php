<?php

add_action('admin_enqueue_scripts', static function ($hook) {
    if ($hook !== 'edit.php' || get_current_screen()?->post_type !== 'post') {
        return;
    }

    $version = wp_get_theme()->get('Version');
    wp_enqueue_style('reza-quick-edit-categories', get_theme_file_uri('/admin/quick-edit-categories.css'), array(), $version);
    wp_enqueue_script('reza-quick-edit-categories', get_theme_file_uri('/js/quick-edit-categories.js'), array('inline-edit-post'), $version, true);
    wp_localize_script('reza-quick-edit-categories', 'rezaQuickEditCategories', array(
        'search' => __('Cari kategori', 'mh-healthmag'),
        'selected' => __('Kategori dipilih', 'mh-healthmag'),
        'empty' => __('Kategori tidak ditemukan.', 'mh-healthmag'),
        'remove' => __('Hapus %s dari pilihan', 'mh-healthmag'),
    ));
});
