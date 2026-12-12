<?php
$category_id = (int) ($args['category'] ?? 0);
if (!$category_id && !reza_ervani_archive_explorer_on_home()) {
    return;
}

$years = array_keys(reza_ervani_archive_explorer_calendar($category_id));
if (!$years) {
    return;
}

$heading = wp_unique_id('reza-archive-heading-');
$endpoint = rest_url('reza-ervani/v1/archive-explorer');
if ($category_id) {
    $endpoint = add_query_arg('category_id', $category_id, $endpoint);
}
$period = $args['period'] ?? array();
$track = wp_unique_id('reza-archive-years-');
?>
<section class="reza-archive-explorer" aria-labelledby="<?php echo esc_attr($heading); ?>"
    data-archive-explorer
    data-endpoint="<?php echo esc_url($endpoint); ?>"
    data-initial-year="<?php echo esc_attr($period['year'] ?? ''); ?>"
    data-initial-month="<?php echo esc_attr($period['month'] ?? ''); ?>"
    data-loading="<?php esc_attr_e('Memuat artikel…', 'mh-healthmag'); ?>"
    data-empty="<?php esc_attr_e('Belum ada artikel pada periode ini.', 'mh-healthmag'); ?>"
    data-error="<?php esc_attr_e('Daftar artikel gagal dimuat. Gunakan tautan arsip atau coba lagi.', 'mh-healthmag'); ?>"
    data-loaded="<?php esc_attr_e('%s judul ditampilkan.', 'mh-healthmag'); ?>">
    <header class="reza-archive-explorer-head">
        <div>
            <h2 id="<?php echo esc_attr($heading); ?>"><?php esc_html_e('Arsip Publikasi', 'mh-healthmag'); ?></h2>
            <p><?php esc_html_e('Geser daftar tahun, lalu pilih periode yang ingin dibaca.', 'mh-healthmag'); ?></p>
        </div>
        <div class="reza-archive-explorer-actions">
            <div class="reza-archive-explorer-arrows" data-archive-arrows hidden>
                <button type="button" data-archive-prev aria-controls="<?php echo esc_attr($track); ?>"
                    aria-label="<?php esc_attr_e('Geser ke tahun yang lebih baru', 'mh-healthmag'); ?>"><span aria-hidden="true">←</span></button>
                <button type="button" data-archive-next aria-controls="<?php echo esc_attr($track); ?>"
                    aria-label="<?php esc_attr_e('Geser ke tahun yang lebih lama', 'mh-healthmag'); ?>"><span aria-hidden="true">→</span></button>
            </div>
            <button type="button" class="reza-archive-explorer-enlarge" data-archive-enlarge hidden
                aria-haspopup="dialog" aria-expanded="false"
                aria-label="<?php esc_attr_e('Perbesar arsip', 'mh-healthmag'); ?>"
                title="<?php esc_attr_e('Perbesar arsip', 'mh-healthmag'); ?>"
                data-minimize-label="<?php esc_attr_e('Perkecil arsip', 'mh-healthmag'); ?>">
                <span aria-hidden="true" class="reza-archive-explorer-size-icon"></span>
            </button>
        </div>
    </header>

    <nav aria-label="<?php esc_attr_e('Tahun publikasi', 'mh-healthmag'); ?>">
        <ul id="<?php echo esc_attr($track); ?>" class="reza-archive-explorer-years" data-archive-years>
            <?php foreach ($years as $year) : ?>
                <li>
                    <a href="<?php echo esc_url($category_id ? reza_ervani_category_period_url($category_id, $year) : get_year_link($year)); ?>" data-archive-year="<?php echo esc_attr($year); ?>">
                        <?php echo esc_html($year); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <div class="reza-archive-explorer-detail" data-archive-detail hidden>
        <nav class="reza-archive-explorer-months" aria-label="<?php esc_attr_e('Bulan publikasi', 'mh-healthmag'); ?>">
            <h3><?php esc_html_e('Bulan', 'mh-healthmag'); ?></h3>
            <div data-archive-months></div>
        </nav>
        <div class="reza-archive-explorer-results">
            <div class="reza-archive-explorer-period">
                <h3 data-archive-period></h3>
                <a data-archive-period-link>
                    <?php esc_html_e('Buka arsip periode ini', 'mh-healthmag'); ?> <span aria-hidden="true">→</span>
                </a>
            </div>
            <p class="reza-archive-explorer-status" data-archive-status role="status"></p>
            <ul class="reza-archive-explorer-articles" data-archive-articles></ul>
            <button type="button" class="reza-archive-explorer-more" data-archive-more hidden>
                <?php esc_html_e('Muat judul lainnya', 'mh-healthmag'); ?> <span aria-hidden="true">↓</span>
            </button>
        </div>
    </div>
</section>
