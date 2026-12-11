<?php
require_once __DIR__ . '/includes/date-archive.php';
reza_ervani_prepare_date_archive();

$heading = wp_strip_all_tags(get_the_archive_title());
$label = __('Arsip berdasarkan tanggal', 'mh-healthmag');
if (is_month()) {
    $label = __('Arsip Bulanan', 'mh-healthmag');
} elseif (is_year()) {
    $label = __('Arsip Tahunan', 'mh-healthmag');
} elseif (is_day()) {
    $label = __('Arsip Harian', 'mh-healthmag');
}

get_header('date');
?>
<main id="main-content" class="reza-editorial-wrap reza-date-archive">
    <header class="reza-archive-header">
        <nav class="reza-archive-path" aria-label="<?php esc_attr_e('Jejak navigasi', 'mh-healthmag'); ?>">
            <ul>
                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'mh-healthmag'); ?></a></li>
                <li><?php echo esc_html($label); ?></li>
            </ul>
        </nav>
        <h1><?php echo esc_html($heading !== '' ? $heading : $label); ?></h1>
    </header>

    <?php if (have_posts()) : ?>
        <?php if (!is_paged()) :
            $companions = min(3, $wp_query->post_count - 1);
            ?>
            <div class="reza-archive-spread<?php echo $companions ? ' reza-archive-spread-with-companions' : ''; ?>">
                <?php
                the_post();
                get_template_part('template-parts/category', 'story', array('featured' => true, 'image_size' => 'large'));
                ?>
                <?php if ($companions) : ?>
                    <div class="reza-archive-companions">
                        <?php for ($index = 0; $index < $companions; $index++) :
                            the_post();
                            get_template_part('template-parts/category', 'story', array(
                                'show_image' => $index === 0,
                                'show_excerpt' => false,
                                'image_size' => 'medium',
                            ));
                        endfor; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <div class="reza-archive-grid">
                <?php while (have_posts()) :
                    the_post();
                    get_template_part('template-parts/category', 'story', array('image_size' => 'medium_large'));
                endwhile; ?>
            </div>
        <?php endif; ?>
        <?php the_posts_pagination(array(
            'mid_size' => 1,
            'prev_text' => __('Sebelumnya', 'mh-healthmag'),
            'next_text' => __('Berikutnya', 'mh-healthmag'),
            'screen_reader_text' => __('Navigasi halaman arsip tanggal', 'mh-healthmag'),
        )); ?>
    <?php else : ?>
        <p class="reza-archive-empty"><?php esc_html_e('Belum ada artikel pada periode ini.', 'mh-healthmag'); ?></p>
    <?php endif; ?>
</main>
<?php get_footer('date'); ?>
