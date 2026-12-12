<?php
$heading = wp_unique_id('reza-category-slider-heading-');
$items = wp_unique_id('reza-category-slider-items-');
$count = count($args['posts']);
?>
<section class="reza-category-slider" data-category-slider aria-labelledby="<?php echo esc_attr($heading); ?>">
    <header class="reza-category-slider-head">
        <h2 id="<?php echo esc_attr($heading); ?>"><?php esc_html_e('Terbaru', 'mh-healthmag'); ?></h2>
        <?php if ($count > 1) : ?>
            <div class="reza-category-slider-controls" data-category-controls hidden>
                <button type="button" data-category-autoplay aria-controls="<?php echo esc_attr($items); ?>"
                    data-play-label="<?php esc_attr_e('Putar slide otomatis', 'mh-healthmag'); ?>"
                    data-pause-label="<?php esc_attr_e('Jeda slide otomatis', 'mh-healthmag'); ?>"
                    aria-label="<?php esc_attr_e('Jeda slide otomatis', 'mh-healthmag'); ?>">
                    <span data-category-pause-icon aria-hidden="true">Ⅱ</span>
                    <span data-category-play-icon aria-hidden="true" hidden>▸</span>
                </button>
                <button type="button" data-category-prev aria-controls="<?php echo esc_attr($items); ?>"
                    aria-label="<?php esc_attr_e('Artikel sebelumnya', 'mh-healthmag'); ?>"><span aria-hidden="true">←</span></button>
                <span data-category-counter aria-live="polite" aria-atomic="true"><?php echo esc_html('1 / ' . $count); ?></span>
                <button type="button" data-category-next aria-controls="<?php echo esc_attr($items); ?>"
                    aria-label="<?php esc_attr_e('Artikel berikutnya', 'mh-healthmag'); ?>"><span aria-hidden="true">→</span></button>
            </div>
        <?php endif; ?>
    </header>
    <ul id="<?php echo esc_attr($items); ?>" class="reza-category-slider-items" data-category-slides>
        <?php foreach ($args['posts'] as $index => $story) :
            $GLOBALS['post'] = $story;
            setup_postdata($story);
            ?>
            <li>
                <?php get_template_part('template-parts/category', 'story', array(
                    'featured' => true,
                    'heading_level' => 3,
                    'image_size' => 'large',
                    'image_loading' => $index === 0 ? 'eager' : 'lazy',
                )); ?>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php wp_reset_postdata(); ?>
