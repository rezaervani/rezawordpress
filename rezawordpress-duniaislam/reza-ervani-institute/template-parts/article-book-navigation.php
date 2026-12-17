<?php
$chapter = $args['chapter'];
$book = $chapter['term'];
$url = get_category_link($book);
if (is_wp_error($url)) {
    return;
}
?>
<?php if ($args['position'] === 'header') : ?>
    <nav class="reza-book-chapter-context" aria-label="<?php esc_attr_e('Buku ini', 'mh-healthmag'); ?>">
        <div>
            <a class="reza-book-chapter-name" href="<?php echo esc_url($url); ?>"><?php echo esc_html($book->name); ?></a>
            <span class="reza-book-chapter-position"><?php
                /* translators: 1: position of the current chapter, 2: total chapters. */
                printf(esc_html__('Bab %1$s dari %2$s', 'mh-healthmag'), esc_html(number_format_i18n($chapter['position'])), esc_html(number_format_i18n($chapter['total'])));
            ?></span>
        </div>
        <a class="reza-book-index-link" href="<?php echo esc_url($url . '#daftar-isi'); ?>"><?php esc_html_e('Daftar isi', 'mh-healthmag'); ?></a>
    </nav>
<?php else : ?>
    <nav class="reza-book-chapter-navigation" aria-label="<?php esc_attr_e('Navigasi bab', 'mh-healthmag'); ?>">
        <?php foreach (array('previous' => __('Bab sebelumnya', 'mh-healthmag'), 'next' => __('Bab berikutnya', 'mh-healthmag')) as $direction => $label) :
            $neighbor = $chapter[$direction];
            if (!$neighbor) {
                continue;
            } ?>
            <a class="reza-book-chapter-neighbor reza-book-chapter-<?php echo esc_attr($direction); ?>" href="<?php echo esc_url(reza_ervani_book_chapter_url($neighbor, $book->term_id)); ?>" rel="<?php echo $direction === 'previous' ? 'prev' : 'next'; ?>">
                <span><?php echo esc_html($label); ?></span>
                <strong><?php echo esc_html(get_the_title($neighbor) ?: __('(Tanpa judul)', 'mh-healthmag')); ?></strong>
            </a>
        <?php endforeach; ?>
        <a class="reza-book-chapter-all reza-book-index-link" href="<?php echo esc_url($url . '#daftar-isi'); ?>"><?php esc_html_e('Kembali ke daftar isi', 'mh-healthmag'); ?></a>
    </nav>
<?php endif; ?>
