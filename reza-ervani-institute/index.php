<?php
get_header();

if (reza_ervani_uses_editorial_home()) {
    get_template_part('template-parts/home', 'editorial');
} else {
    $title = is_home() && !is_front_page() ? single_post_title('', false) : '';
    get_template_part('template-parts/editorial', 'listing', array(
        'title' => $title ?: __('Artikel terbaru', 'mh-healthmag'),
        'empty_message' => __('Belum ada terbitan yang bisa ditampilkan.', 'mh-healthmag'),
    ));
}

get_footer();
