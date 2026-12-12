<?php $query_id = wp_unique_id('reza-search-query-'); ?>
<form class="reza-listing-search" method="get" action="<?php echo esc_url(home_url('/')); ?>" role="search" aria-label="<?php esc_attr_e('Pencarian artikel', 'mh-healthmag'); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($query_id); ?>"><?php esc_html_e('Kata kunci', 'mh-healthmag'); ?></label>
    <input id="<?php echo esc_attr($query_id); ?>" name="s" type="search" required
        value="<?php echo esc_attr(get_search_query(false)); ?>" placeholder="<?php esc_attr_e('Cari artikel…', 'mh-healthmag'); ?>">
    <button type="submit"><?php esc_html_e('Cari', 'mh-healthmag'); ?></button>
</form>
