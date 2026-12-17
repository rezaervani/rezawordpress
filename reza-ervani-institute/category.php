<?php
get_header();
$book_cover = reza_ervani_book_landing_cover();
if ($book_cover) {
    get_template_part('template-parts/category', 'book', array('cover' => $book_cover));
    get_footer();
    return;
}
$category = get_queried_object();
$ancestors = array_reverse(get_ancestors($category->term_id, 'category', 'taxonomy'));
$children = reza_ervani_category_children($category->term_id);
$period = reza_ervani_category_period();
$is_landing = !is_paged() && !$period;
$slides = $is_landing ? array_slice($wp_query->posts, 0, 5) : array();
$previewed = array_fill_keys(wp_list_pluck($slides, 'ID'), true);
$rubrics = $is_landing ? reza_ervani_category_rubrics($category, $children, $previewed) : array();
?>
<main id="main-content" class="reza-editorial-wrap reza-category-archive">
    <?php mh_before_page_content(); ?>
    <header class="reza-archive-header">
        <nav class="reza-archive-path" aria-label="<?php esc_attr_e('Jejak navigasi', 'mh-healthmag'); ?>">
            <ul>
                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'mh-healthmag'); ?></a></li>
                <?php foreach ($ancestors as $ancestor_id) :
                    $ancestor = get_term($ancestor_id, 'category');
                    if (!$ancestor || is_wp_error($ancestor)) {
                        continue;
                    }
                    $url = get_category_link($ancestor->term_id);
                    if (!is_wp_error($url)) : ?>
                        <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($ancestor->name); ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </nav>
        <h1><?php echo esc_html(single_cat_title('', false)); ?></h1>
        <?php the_archive_description('<div class="reza-archive-description">', '</div>'); ?>
        <?php if ($children) : ?>
            <nav class="reza-archive-subcategories" aria-label="<?php esc_attr_e('Subkategori', 'mh-healthmag'); ?>">
                <ul>
                    <?php foreach ($children as $child) :
                        $url = get_category_link($child->term_id);
                        if (!is_wp_error($url)) : ?>
                            <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($child->name); ?></a></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </header>

    <?php if ($slides) : ?>
        <?php get_template_part('template-parts/category', 'slider', array('posts' => $slides)); ?>
    <?php endif; ?>

    <?php if ($rubrics) : ?>
        <div class="reza-category-rubrics">
            <?php get_template_part('template-parts/category', 'topics', array(
                'sections' => $rubrics,
                'preserve_layout' => true,
            )); ?>
            <?php wp_reset_postdata(); ?>
        </div>
    <?php endif; ?>

    <div class="reza-archive-feed">
        <?php if ($period) : ?>
            <header class="reza-category-feed-head">
                <h2><?php echo esc_html($period['month'] ? $GLOBALS['wp_locale']->get_month($period['month']) . ' ' . $period['year'] : (string) $period['year']); ?></h2>
                <a href="<?php echo esc_url(get_category_link($category)); ?>">
                    <?php esc_html_e('Semua terbitan', 'mh-healthmag'); ?> <span aria-hidden="true">→</span>
                </a>
            </header>
        <?php endif; ?>

        <?php if (have_posts()) : ?>
            <?php if (array_diff(wp_list_pluck($wp_query->posts, 'ID'), array_keys($previewed))) : ?>
                <?php if ($is_landing) : ?>
                    <h2 class="reza-archive-more-title"><?php esc_html_e('Artikel lainnya', 'mh-healthmag'); ?></h2>
                <?php endif; ?>
                <div class="reza-archive-grid">
                    <?php while (have_posts()) :
                        the_post();
                        if (isset($previewed[get_the_ID()])) {
                            continue;
                        }
                        get_template_part('template-parts/category', 'story', array('heading_level' => $is_landing || $period ? 3 : 2));
                    endwhile; ?>
                </div>
            <?php endif; ?>
        <?php else : ?>
            <p class="reza-archive-empty"><?php esc_html_e('Belum ada artikel untuk pilihan ini.', 'mh-healthmag'); ?></p>
        <?php endif; ?>

        <?php get_template_part('template-parts/archive', 'explorer', array('category' => $category->term_id, 'period' => $period)); ?>
        <div data-archive-pagination>
            <?php the_posts_pagination(array(
                'mid_size' => 1,
                'prev_text' => __('Sebelumnya', 'mh-healthmag'),
                'next_text' => __('Berikutnya', 'mh-healthmag'),
                'screen_reader_text' => __('Navigasi arsip kategori', 'mh-healthmag'),
            )); ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>
