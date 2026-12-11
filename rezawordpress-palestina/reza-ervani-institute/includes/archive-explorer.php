<?php

function reza_ervani_archive_explorer_on_home() {
    return is_front_page() && reza_ervani_uses_editorial_home()
        && reza_ervani_home_segment_visible('home-archive-explorer');
}

function reza_ervani_archive_explorer_calendar() {
    global $wpdb;

    $key = 'reza_archive_calendar:' . wp_cache_get_last_changed('posts');
    $calendar = wp_cache_get($key, 'post-queries');
    if (is_array($calendar)) {
        return $calendar;
    }

    $dates = $wpdb->get_results(
        "SELECT DISTINCT YEAR(post_date) AS year, MONTH(post_date) AS month
        FROM {$wpdb->posts}
        WHERE post_type = 'post' AND post_status = 'publish' AND post_password = ''
        ORDER BY year DESC, month DESC"
    );

    $calendar = array();
    foreach ((array) $dates as $date) {
        if (checkdate((int) $date->month, 1, (int) $date->year)) {
            $calendar[(int) $date->year][] = (int) $date->month;
        }
    }

    wp_cache_set($key, $calendar, 'post-queries');
    return $calendar;
}

function reza_ervani_archive_explorer_assets() {
    if (!reza_ervani_archive_explorer_on_home()) {
        return;
    }

    $version = wp_get_theme()->get('Version');
    wp_enqueue_style('reza-archive-explorer', get_theme_file_uri('/archive-explorer.css'), array('reza-ervani-editorial'), $version);
    wp_enqueue_script('reza-archive-explorer', get_theme_file_uri('/js/archive-explorer.js'), array(), $version, true);
}
add_action('wp_enqueue_scripts', 'reza_ervani_archive_explorer_assets');

function reza_ervani_register_archive_explorer_route() {
    if (!reza_ervani_home_segment_visible('home-archive-explorer')) {
        return;
    }

    register_rest_route('reza-ervani/v1', '/archive-explorer', array(
        'methods' => WP_REST_Server::READABLE,
        'permission_callback' => '__return_true',
        'callback' => 'reza_ervani_archive_explorer_response',
        'args' => array(
            'year' => array('type' => 'integer', 'minimum' => 1, 'maximum' => 9999, 'required' => true),
            'month' => array('type' => 'integer', 'minimum' => 1, 'maximum' => 12),
            'page' => array('type' => 'integer', 'minimum' => 1, 'maximum' => 1000, 'default' => 1),
        ),
    ));
}
add_action('rest_api_init', 'reza_ervani_register_archive_explorer_route');

function reza_ervani_archive_explorer_response(WP_REST_Request $request) {
    global $wp_locale;

    $year = (int) $request['year'];
    $months = reza_ervani_archive_explorer_calendar()[$year] ?? array();
    $month = (int) ($request['month'] ?? ($months[0] ?? 0));
    $page = (int) $request['page'];
    $size = 12;
    $items = in_array($month, $months, true) ? reza_ervani_editorial_posts(array(
        'numberposts' => $size + 1,
        'offset' => ($page - 1) * $size,
        'date_query' => array(array('year' => $year, 'monthnum' => $month)),
        'orderby' => array('date' => 'DESC', 'ID' => 'DESC'),
    )) : array();

    return rest_ensure_response(array(
        'months' => array_map(static function ($number) use ($wp_locale) {
            return array('number' => $number, 'name' => $wp_locale->get_month($number));
        }, $months),
        'month' => $month,
        'label' => $month ? $wp_locale->get_month($month) . ' ' . $year : (string) $year,
        'url' => esc_url_raw($month ? get_month_link($year, $month) : get_year_link($year)),
        'articles' => array_map(static function ($post) {
            return array(
                'id' => $post->ID,
                'title' => wp_specialchars_decode(wp_strip_all_tags(reza_ervani_editorial_title($post)), ENT_QUOTES),
                'url' => esc_url_raw(get_permalink($post)),
                'date' => get_post_datetime($post)->format('Y-m-d'),
                'date_label' => get_the_date('j M', $post),
            );
        }, array_slice($items, 0, $size)),
        'more' => count($items) > $size && $page < 1000,
    ));
}
