<?php

function reza_ervani_archive_explorer_on_home() {
    return is_front_page() && reza_ervani_uses_editorial_home()
        && reza_ervani_home_segment_visible('home-archive-explorer');
}

function reza_ervani_archive_explorer_calendar($category_id = 0) {
    global $wpdb;

    $key = 'reza_archive_calendar:' . $category_id . ':' . wp_cache_get_last_changed('posts');
    if ($category_id) {
        $key .= ':' . wp_cache_get_last_changed('terms');
    }
    $calendar = wp_cache_get($key, 'post-queries');
    if (is_array($calendar)) {
        return $calendar;
    }

    $where = '';
    if ($category_id) {
        $children = get_term_children($category_id, 'category');
        if (is_wp_error($children)) {
            return array();
        }
        $terms = get_terms(array(
            'taxonomy' => 'category',
            'include' => array_merge(array($category_id), $children),
            'hide_empty' => false,
            'fields' => 'tt_ids',
        ));
        if (!$terms || is_wp_error($terms)) {
            return array();
        }
        $taxonomy_ids = implode(',', array_map('absint', $terms));
        $where = " AND EXISTS (SELECT 1 FROM {$wpdb->term_relationships} AS tr
            WHERE tr.object_id = p.ID AND tr.term_taxonomy_id IN ($taxonomy_ids))";
    }

    $dates = $wpdb->get_results(
        "SELECT DISTINCT YEAR(p.post_date) AS year, MONTH(p.post_date) AS month
        FROM {$wpdb->posts} AS p
        WHERE p.post_type = 'post' AND p.post_status = 'publish' AND p.post_password = '' $where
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
    if (reza_ervani_book_landing_cover() || (!is_category() && !reza_ervani_archive_explorer_on_home())) {
        return;
    }

    $version = wp_get_theme()->get('Version');
    wp_enqueue_style('reza-archive-explorer', get_theme_file_uri('/archive-explorer.css'), array('reza-ervani-editorial'), $version);
    wp_enqueue_script('reza-archive-explorer', get_theme_file_uri('/js/archive-explorer.js'), array(), $version, true);
}
add_action('wp_enqueue_scripts', 'reza_ervani_archive_explorer_assets');

function reza_ervani_register_archive_explorer_route() {
    register_rest_route('reza-ervani/v1', '/archive-explorer', array(
        'methods' => WP_REST_Server::READABLE,
        'permission_callback' => '__return_true',
        'callback' => 'reza_ervani_archive_explorer_response',
        'args' => array(
            'category_id' => array('type' => 'integer', 'minimum' => 1),
            'year' => array('type' => 'integer', 'minimum' => 1, 'maximum' => 9999, 'required' => true),
            'month' => array('type' => 'integer', 'minimum' => 1, 'maximum' => 12),
            'page' => array('type' => 'integer', 'minimum' => 1, 'maximum' => 1000, 'default' => 1),
        ),
    ));
}
add_action('rest_api_init', 'reza_ervani_register_archive_explorer_route');

function reza_ervani_archive_explorer_response(WP_REST_Request $request) {
    global $wp_locale;

    $category_id = (int) $request['category_id'];
    if ($category_id) {
        $category = get_term($category_id, 'category');
        if (!$category || is_wp_error($category)) {
            return new WP_Error('reza_archive_category_missing', __('Kategori tidak ditemukan.', 'mh-healthmag'), array('status' => 404));
        }
    } elseif (!reza_ervani_home_segment_visible('home-archive-explorer')) {
        return new WP_Error('rest_no_route', __('Arsip beranda tidak aktif.', 'mh-healthmag'), array('status' => 404));
    }

    $year = (int) $request['year'];
    $months = reza_ervani_archive_explorer_calendar($category_id)[$year] ?? array();
    $month = (int) ($request['month'] ?? ($months[0] ?? 0));
    $page = (int) $request['page'];
    $size = 12;
    $query = array(
        'numberposts' => $size + 1,
        'offset' => ($page - 1) * $size,
        'date_query' => array(array('year' => $year, 'monthnum' => $month)),
        'orderby' => array('date' => 'DESC', 'ID' => 'DESC'),
    );
    if ($category_id) {
        $query['cat'] = $category_id;
    }
    $items = in_array($month, $months, true) ? reza_ervani_editorial_posts($query) : array();
    $url = $category_id
        ? reza_ervani_category_period_url($category_id, $year, $month)
        : ($month ? get_month_link($year, $month) : get_year_link($year));

    return rest_ensure_response(array(
        'months' => array_map(static function ($number) use ($wp_locale) {
            return array('number' => $number, 'name' => $wp_locale->get_month($number));
        }, $months),
        'month' => $month,
        'label' => $month ? $wp_locale->get_month($month) . ' ' . $year : (string) $year,
        'url' => esc_url_raw($url),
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
