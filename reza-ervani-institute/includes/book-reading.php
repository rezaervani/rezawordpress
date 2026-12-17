<?php

const REZA_ERVANI_BOOK_ORDER_META = '_reza_book_chapter_order';

function reza_ervani_book_landing_cover() {
    return is_category() && !is_paged() && !reza_ervani_category_period()
        ? reza_ervani_book_cover_id(get_queried_object_id())
        : 0;
}

function reza_ervani_book_chapter_number($title) {
    static $digits;
    $digits ??= array_combine(
        preg_split('//u', '٠١٢٣٤٥٦٧٨٩۰۱۲۳۴۵۶۷۸۹', -1, PREG_SPLIT_NO_EMPTY),
        str_split('01234567890123456789')
    );
    $title = strtr($title, $digits);
    return preg_match('/\b(?:bab|bagian|chapter|part)\s+(?:ke[\s-]*)?([0-9]+)\b/iu', $title, $match)
        ? (int) $match[1]
        : PHP_INT_MAX;
}

function reza_ervani_book_sections($book) {
    $book_id = $book->term_id;
    $descendants = array();
    foreach (get_categories(array('child_of' => $book_id, 'hide_empty' => false)) as $term) {
        $descendants[$term->parent][] = $term;
    }

    $terms = array($book_id => $book);
    $sections = array($book_id => $book_id);
    $pending = array($book_id);
    while ($pending) {
        $parent = array_pop($pending);
        foreach ($descendants[$parent] ?? array() as $child) {
            // A nested category with its own cover has its own table of contents.
            if (reza_ervani_book_cover_id($child->term_id)) {
                continue;
            }
            $terms[$child->term_id] = $child;
            $sections[$child->term_id] = $parent === $book_id ? $child->term_id : $sections[$parent];
            $pending[] = $child->term_id;
        }
    }

    $posts = get_posts(array(
        'category__in' => array_keys($sections),
        'post_type' => 'post',
        'post_status' => 'publish',
        'numberposts' => -1,
        'update_post_meta_cache' => false,
    ));
    $saved = (array) get_term_meta($book_id, REZA_ERVANI_BOOK_ORDER_META, true);
    $rank = array_flip(array_filter(array_map('absint', $saved)));
    $groups = array();

    foreach ($posts as $post) {
        $matches = array_intersect_key($sections, array_fill_keys(wp_list_pluck(get_the_category($post->ID), 'term_id'), true));
        $child_sections = array_diff($matches, array($book_id));
        $section = $child_sections ? min($child_sections) : $book_id;
        $groups[$section][] = array(
            'post' => $post,
            'rank' => $rank[$post->ID] ?? PHP_INT_MAX,
            'number' => reza_ervani_book_chapter_number($post->post_title),
        );
    }

    $result = array();
    foreach ($groups as $id => $chapters) {
        usort($chapters, static function ($left, $right) {
            return $left['rank'] <=> $right['rank']
                ?: $left['number'] <=> $right['number']
                ?: strcmp($left['post']->post_date, $right['post']->post_date)
                ?: $left['post']->ID <=> $right['post']->ID;
        });
        $result[] = array(
            'term' => $terms[$id],
            'rank' => $chapters[0]['rank'],
            'posts' => array_column($chapters, 'post'),
        );
    }
    usort($result, static function ($left, $right) use ($book_id) {
        return $left['rank'] <=> $right['rank']
            ?: ($right['term']->term_id === $book_id) <=> ($left['term']->term_id === $book_id)
            ?: strnatcasecmp($left['term']->name, $right['term']->name)
            ?: $left['term']->term_id <=> $right['term']->term_id;
    });

    return $result;
}

function reza_ervani_book_chapter_url($post, $book_id) {
    return add_query_arg('buku', $book_id, get_permalink($post));
}

function reza_ervani_current_book_chapter() {
    static $context = array();

    if (!is_singular('post')) {
        return null;
    }
    $post_id = get_queried_object_id();
    if (array_key_exists($post_id, $context)) {
        return $context[$post_id];
    }
    $context[$post_id] = null;

    $requested = $_GET['buku'] ?? '';
    $requested_id = is_string($requested) && ctype_digit($requested) ? absint($requested) : 0;
    $candidates = array();
    foreach (wp_list_pluck(get_the_category($post_id), 'term_id') as $category_id) {
        $branch = array_merge(array($category_id), get_ancestors($category_id, 'category', 'taxonomy'));
        foreach ($branch as $depth => $id) {
            if (reza_ervani_book_cover_id($id)) {
                $candidates[$id] = max($candidates[$id] ?? 0, count($branch) - $depth);
            }
        }
    }

    // Honor an explicit book only if it actually contains the chapter.
    uksort($candidates, static function ($left, $right) use ($candidates, $requested_id) {
        return ($right === $requested_id) <=> ($left === $requested_id)
            ?: $candidates[$right] <=> $candidates[$left]
            ?: $left <=> $right;
    });
    foreach (array_keys($candidates) as $id) {
        $term = get_term($id, 'category');
        if (!$term || is_wp_error($term)) {
            continue;
        }
        $groups = reza_ervani_book_sections($term);
        $chapters = $groups ? array_merge(...array_column($groups, 'posts')) : array();
        $position = array_search($post_id, wp_list_pluck($chapters, 'ID'), true);
        if ($position !== false) {
            $context[$post_id] = array(
                'term' => $term,
                'position' => $position + 1,
                'total' => count($chapters),
                'previous' => $chapters[$position - 1] ?? null,
                'next' => $chapters[$position + 1] ?? null,
            );
            break;
        }
    }
    return $context[$post_id];
}

add_action('wp_enqueue_scripts', static function () {
    if (reza_ervani_book_landing_cover() || reza_ervani_current_book_chapter()) {
        wp_enqueue_style('reza-book-reading', get_theme_file_uri('/book-reading.css'), array('reza-ervani-editorial'), wp_get_theme()->get('Version'));
    }
});
