<?php
get_header();

$listing = array(
    'label' => __('Arsip', 'mh-healthmag'),
    'title' => wp_strip_all_tags(get_the_archive_title()),
    'description' => get_the_archive_description(),
    'empty_message' => __('Belum ada terbitan dalam arsip ini.', 'mh-healthmag'),
);
if (is_author()) {
    $listing['label'] = __('Arsip penulis', 'mh-healthmag');
    $listing['author_id'] = get_queried_object_id();
    $listing['title'] = get_the_author_meta('display_name', $listing['author_id']);
} elseif (is_tag() || is_tax()) {
    $listing['label'] = is_tag() ? __('Tag', 'mh-healthmag') : __('Topik', 'mh-healthmag');
    $listing['title'] = single_term_title('', false);
} elseif (is_post_type_archive()) {
    $listing['title'] = post_type_archive_title('', false);
}

get_template_part('template-parts/editorial', 'listing', $listing);
get_footer();
