<?php
get_header();

$query = get_search_query(false);
get_template_part('template-parts/editorial', 'listing', array(
    'title' => $query !== ''
        ? sprintf(__('Hasil pencarian untuk “%s”', 'mh-healthmag'), $query)
        : __('Pencarian', 'mh-healthmag'),
    'search_form' => true,
    'empty_message' => __('Belum ada hasil untuk kata kunci ini. Coba kata kunci lain.', 'mh-healthmag'),
));

get_footer();
