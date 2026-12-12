<?php
$has_posts = !is_404() && have_posts();
?>
<main id="main-content" class="reza-editorial-wrap reza-editorial-listing">
    <?php mh_before_page_content(); ?>
    <header class="reza-archive-header reza-listing-header">
        <nav class="reza-archive-path" aria-label="<?php esc_attr_e('Jejak navigasi', 'mh-healthmag'); ?>">
            <ul>
                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'mh-healthmag'); ?></a></li>
                <?php if (!empty($args['label'])) : ?>
                    <li><?php echo esc_html($args['label']); ?></li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php if (!empty($args['author_id'])) : ?>
            <?php echo get_avatar($args['author_id'], 88, '', '', array('class' => 'reza-listing-avatar')); ?>
        <?php endif; ?>
        <h1><?php echo esc_html($args['title']); ?></h1>
        <?php if (!empty($args['description'])) : ?>
            <div class="reza-archive-description"><?php echo wp_kses_post($args['description']); ?></div>
        <?php endif; ?>
        <?php if (!empty($args['search_form'])) : ?>
            <?php get_template_part('template-parts/editorial', 'search-form'); ?>
        <?php endif; ?>
    </header>
    <?php if ($has_posts) : ?>
        <?php if (is_search()) : ?>
            <p class="reza-listing-count">
                <?php
                $count = $GLOBALS['wp_query']->found_posts;
                printf(esc_html__('%s hasil pencarian', 'mh-healthmag'), esc_html(number_format_i18n($count)));
                ?>
            </p>
        <?php endif; ?>
        <div class="reza-archive-grid">
            <?php while (have_posts()) : the_post(); ?>
                <?php get_template_part('template-parts/category', 'story'); ?>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(array(
            'mid_size' => 1,
            'prev_text' => __('Sebelumnya', 'mh-healthmag'),
            'next_text' => __('Berikutnya', 'mh-healthmag'),
            'screen_reader_text' => __('Navigasi halaman', 'mh-healthmag'),
        )); ?>
    <?php else : ?>
        <?php if (!empty($args['empty_message'])) : ?>
            <p class="reza-archive-empty"><?php echo esc_html($args['empty_message']); ?></p>
        <?php endif; ?>
        <?php get_template_part('template-parts/latest', 'suggestions'); ?>
    <?php endif; ?>
</main>
