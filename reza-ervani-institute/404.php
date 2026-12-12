<?php
get_header();

get_template_part('template-parts/editorial', 'listing', array(
    'label' => '404',
    'title' => __('Halaman tidak ditemukan', 'mh-healthmag'),
    'description' => __('Coba cari artikel atau jelajahi terbitan terbaru di bawah ini.', 'mh-healthmag'),
    'search_form' => true,
));

get_footer();
