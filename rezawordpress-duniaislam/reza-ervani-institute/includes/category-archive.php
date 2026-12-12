<?php

function reza_ervani_category_period($query = null) {
    $year = absint($query ? $query->get('arsip_tahun') : get_query_var('arsip_tahun'));
    $month = absint($query ? $query->get('arsip_bulan') : get_query_var('arsip_bulan'));
    return $year && checkdate($month ?: 1, 1, $year)
        ? array('year' => $year, 'month' => $month)
        : array();
}

add_filter('query_vars', static function ($vars) {
    return array_merge($vars, array('arsip_tahun', 'arsip_bulan'));
});

add_action('pre_get_posts', static function ($query) {
    if (is_admin() || !$query->is_main_query() || !$query->is_category()) {
        return;
    }
    $period = reza_ervani_category_period($query);
    if (!$period) {
        return;
    }

    $date = array('year' => $period['year']);
    if ($period['month']) {
        $date['monthnum'] = $period['month'];
    }
    $previous = $query->get('date_query');
    $query->set('date_query', $previous ? array('relation' => 'AND', $previous, $date) : array($date));
});

function reza_ervani_category_period_url($category_id, $year, $month = 0) {
    $args = array('arsip_tahun' => $year);
    if ($month) {
        $args['arsip_bulan'] = $month;
    }
    $url = get_category_link($category_id);
    return is_wp_error($url) ? '' : add_query_arg($args, $url);
}

function reza_ervani_category_children($category_id) {
    $descendants = get_categories(array(
        'child_of' => $category_id,
        'pad_counts' => true,
        'hide_empty' => false,
        'orderby' => 'name',
    ));
    $children = array_filter($descendants, static function ($term) use ($category_id) {
        return (int) $term->parent === (int) $category_id && $term->count > 0;
    });

    usort($children, static function ($left, $right) {
        return $right->count <=> $left->count ?: strnatcasecmp($left->name, $right->name);
    });
    return $children;
}

function reza_ervani_category_rubrics($category, $children, &$previewed) {
    $sections = array();
    $layouts = array('feature', 'grid', 'list');
    $settings = $category->slug === 'english-article' ? array(
        'encyclopedia-of-jews' => array('layout' => 'feature'),
        'family-education' => array('layout' => 'grid', 'thumbnails' => 8),
        'hadith-explanation' => array('layout' => 'list', 'thumbnails' => 8),
    ) : array();

    // Preserve the three curated English rubrics, then fill the remaining slots by article count.
    if ($settings) {
        $by_slug = array_column($children, null, 'slug');
        $curated = array_map(static function ($slug) use ($by_slug) {
            return $by_slug[$slug];
        }, array_keys(array_intersect_key($settings, $by_slug)));
        $children = array_merge($curated, array_values(array_diff_key($by_slug, $settings)));
    }

    foreach (array_slice($children, 0, 6) as $index => $term) {
        $url = get_category_link($term);
        if (is_wp_error($url)) {
            continue;
        }

        $options = $settings[$term->slug] ?? array();
        $count = $options['thumbnails'] ?? 4;
        $query = array(
            'cat' => $term->term_id,
            'numberposts' => $count,
            'has_password' => empty($options['thumbnails']) ? null : false,
        );
        if (!empty($options['thumbnails'])) {
            $query['meta_query'] = array(array(
                'key' => '_thumbnail_id',
                'value' => 0,
                'compare' => '>',
                'type' => 'NUMERIC',
            ));
        }

        $stories = reza_ervani_editorial_posts($query + array('post__not_in' => array_keys($previewed)));
        if (count($stories) < $count) {
            $featured = reza_ervani_editorial_posts($query);
            $stories = array_slice(array_column(array_merge($stories, $featured), null, 'ID'), 0, $count);
        }
        if (!$stories) {
            continue;
        }

        foreach ($stories as $story) {
            $previewed[$story->ID] = true;
        }
        $sections[] = array(
            'term' => $term,
            'url' => $url,
            'stories' => $stories,
            'children' => array(),
            'layout' => $options['layout'] ?? $layouts[$index % count($layouts)],
        );
    }

    return $sections;
}
