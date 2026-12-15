<?php
$heading = $args['widget_id'] ? $args['widget_id'] . '-title' : wp_unique_id('reza-books-heading-');
?>
<section class="reza-book-shelf" aria-labelledby="<?php echo esc_attr($heading); ?>">
    <header class="reza-editorial-series-header">
        <h2 id="<?php echo esc_attr($heading); ?>"><?php echo esc_html($args['title']); ?></h2>
        <?php if ($args['archive'] && $args['books']) : ?>
            <a class="reza-editorial-archive-link" href="<?php echo esc_url($args['archive']); ?>"><?php esc_html_e('Lihat semua', 'mh-healthmag'); ?> <span aria-hidden="true">→</span></a>
        <?php endif; ?>
    </header>
    <?php if ($args['books']) : ?>
        <ul class="reza-book-shelf-grid">
            <?php foreach ($args['books'] as $book) : ?>
                <li>
                    <a class="reza-book-card" href="<?php echo esc_url(get_permalink($book['post'])); ?>">
                        <span class="reza-book-card-cover">
                            <?php echo wp_get_attachment_image($book['cover'], 'medium', false, array(
                                'alt' => '',
                                'loading' => 'lazy',
                                'sizes' => '(min-width: 1120px) 180px, (min-width: 700px) 23vw, 44vw',
                            )); ?>
                        </span>
                        <h3><?php echo esc_html(reza_ervani_editorial_title($book['post'])); ?></h3>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else : ?>
        <p class="reza-book-shelf-empty"><?php esc_html_e('Tambahkan Sampul Buku potret pada artikel terbit di salah satu kategori koleksi.', 'mh-healthmag'); ?></p>
    <?php endif; ?>
</section>
