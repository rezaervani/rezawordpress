<?php

function reza_ervani_prepare_date_archive() {
    // The date template has its own document shell, assets and article excerpts.
    remove_action('wp_enqueue_scripts', 'mh_magazine_lite_scripts');
    remove_action('wp_enqueue_scripts', 'mh_healthmag_fonts', 11);
    remove_action('wp_enqueue_scripts', 'mh_healthmag_styles');
    remove_action('wp_head', 'mh_magazine_lite_media_queries');
    remove_action('wp_head', '_custom_background_cb');
    remove_filter('body_class', 'mh_magazine_lite_body_class');
    remove_filter('get_the_archive_title', 'mh_magazine_lite_archive_title_prefix');
    remove_filter('excerpt_length', 'mh_magazine_lite_excerpt_length', 999);
    remove_filter('excerpt_more', 'mh_magazine_lite_excerpt_more');
    remove_filter('the_excerpt', 'mh_magazine_lite_excerpt_markup');
    add_filter('get_the_archive_title_prefix', '__return_empty_string');
    add_action('wp_enqueue_scripts', 'reza_ervani_date_archive_assets');
}

function reza_ervani_date_archive_assets() {
    $directory = get_stylesheet_directory_uri();
    $version = wp_get_theme()->get('Version');

    wp_enqueue_style('reza-ervani-date-archive', $directory . '/date-archive.css', array(), $version);
    wp_enqueue_style('reza-ervani-editorial', $directory . '/editorial.css', array('reza-ervani-date-archive'), $version);
    wp_enqueue_style('reza-ervani-category', $directory . '/category.css', array('reza-ervani-editorial'), $version);
    wp_enqueue_script('reza-ervani-editorial', $directory . '/js/editorial.js', array(), $version, true);
}

function reza_ervani_date_footer_widget_markup($params) {
    $params[0]['before_widget'] = '<div id="' . esc_attr($params[0]['widget_id']) . '" class="widget reza-date-footer-widget">';
    $params[0]['after_widget'] = '</div>';
    $params[0]['before_title'] = '<h2 class="reza-date-footer-widget-title">';
    $params[0]['after_title'] = '</h2>';

    return $params;
}
