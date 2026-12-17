<?php
$book = get_queried_object();
$sections = reza_ervani_book_sections($book);
$count = array_sum(array_map('count', array_column($sections, 'posts')));
$first = $sections[0]['posts'][0] ?? null;
$description = category_description($book->term_id);
$number = 1;
?>
<main id="main-content" class="reza-editorial-wrap reza-book-page">
    <?php mh_before_page_content(); ?>
    <header class="reza-book-intro">
        <div class="reza-book-intro-cover">
            <?php echo wp_get_attachment_image($args['cover'], 'medium_large', false, array(
                'alt' => '',
                'sizes' => '(min-width: 700px) 240px, 168px',
                'loading' => 'eager',
            )); ?>
        </div>
        <div class="reza-book-intro-text">
            <h1><?php echo esc_html($book->name); ?></h1>
            <?php if ($description) : ?>
                <div class="reza-book-description"><?php echo wp_kses_post($description); ?></div>
            <?php endif; ?>
            <?php if ($first) : ?>
                <div class="reza-book-actions">
                    <a class="reza-book-start" href="<?php echo esc_url(reza_ervani_book_chapter_url($first, $book->term_id)); ?>">
                        <?php esc_html_e('Mulai membaca', 'mh-healthmag'); ?> <span aria-hidden="true">→</span>
                    </a>
                    <a class="reza-book-index-link" href="#daftar-isi"><?php esc_html_e('Daftar isi', 'mh-healthmag'); ?></a>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <section class="reza-book-contents" id="daftar-isi" aria-labelledby="reza-book-contents-title">
        <header class="reza-book-contents-heading">
            <h2 id="reza-book-contents-title"><?php esc_html_e('Daftar isi', 'mh-healthmag'); ?></h2>
            <?php if ($count) : ?>
                <span><?php
                    /* translators: %s: number of chapters. */
                    printf(esc_html(_n('%s bab', '%s bab', $count, 'mh-healthmag')), esc_html(number_format_i18n($count)));
                ?></span>
            <?php endif; ?>
        </header>

        <?php foreach ($sections as $index => $section) :
            $grouped = $section['term']->term_id !== $book->term_id || count($sections) > 1;
            if ($grouped) : ?>
                <details class="reza-book-part"<?php echo $index === 0 ? ' open' : ''; ?>>
                    <summary><?php echo esc_html($section['term']->term_id === $book->term_id
                        ? __('Isi utama', 'mh-healthmag') : $section['term']->name); ?></summary>
            <?php endif; ?>
            <ol class="reza-book-chapters" start="<?php echo esc_attr($number); ?>">
                <?php foreach ($section['posts'] as $chapter) : ?>
                    <li><a href="<?php echo esc_url(reza_ervani_book_chapter_url($chapter, $book->term_id)); ?>">
                        <?php echo esc_html(get_the_title($chapter) ?: __('(Tanpa judul)', 'mh-healthmag')); ?>
                    </a></li>
                    <?php $number++; ?>
                <?php endforeach; ?>
            </ol>
            <?php if ($grouped) : ?>
                </details>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if (!$first) : ?>
            <p class="reza-book-empty"><?php esc_html_e('Belum ada bab yang diterbitkan.', 'mh-healthmag'); ?></p>
        <?php endif; ?>
    </section>
</main>
