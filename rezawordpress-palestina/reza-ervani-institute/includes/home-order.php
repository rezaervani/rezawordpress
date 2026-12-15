<?php

function reza_ervani_home_layout($fallback = false) {
    $spotlight = Reza_Ervani_Spotlight::HOME_AREA;
    $grid = Reza_Ervani_Category_Grid::HOME_AREA;
    $books = Reza_Ervani_Book_Shelf::HOME_AREA;
    $series = Reza_Ervani_Series_Widget::HOME_AREA;
    $rows = array_keys(reza_ervani_editorial_category_widget_rows());
    $trailing = array('home-1', Reza_Ervani_Posting_Ads::HOME_AREA, 'home-video-gallery', ...$rows, 'home-supporting-layout');

    if ($fallback) {
        return array($spotlight, 'home-1', Reza_Ervani_Posting_Ads::HOME_AREA, $grid, ...$rows,
            'home-supporting-layout', 'home-categories', $books, $series, 'home-latest-posts');
    }

    $network = array('home-network-ad', ...array_keys(Reza_Ervani_Network_Feed_Widget::home_sections()));
    $palestina = Reza_Ervani_Palestina_Topics::HOME_AREA;
    $duniaislam = Reza_Ervani_Duniaislam_Topics::HOME_AREA;
    $lead = array(Reza_Ervani_Smart_Ad::TOP_AREA, $spotlight, 'home-categories');
    $middle = array($books, $series, Reza_Ervani_Smart_Ad::MIDDLE_AREA);
    if (REZA_ERVANI_HOME_SITE === 'utama') {
        return array(...$lead, $grid, ...$network, $palestina, $duniaislam, ...$middle, ...$trailing,
            'series-manuscripts', 'home-latest-posts', 'home-archive-explorer');
    }

    $topics = REZA_ERVANI_HOME_SITE === 'palestina'
        ? array($palestina, $duniaislam)
        : array($duniaislam, $palestina);
    return array(...$lead, ...$topics, $grid, ...$network, ...$middle, ...$trailing, 'home-latest-posts', 'home-news');
}

function reza_ervani_clean_home_order($value) {
    $available = reza_ervani_home_layout();
    $order = is_string($value) ? explode(',', $value) : array();
    return implode(',', array_unique(array_intersect($order, $available)));
}

function reza_ervani_ordered_home_segments($fallback = false, $saved = null) {
    $default = reza_ervani_home_layout($fallback);
    $saved = $saved ?? get_theme_mod('reza_ervani_home_order', '');
    $saved = explode(',', reza_ervani_clean_home_order($saved));
    return array_values(array_unique(array_merge(array_intersect($saved, $default), $default)));
}

add_action('customize_register', static function ($customizer) {
    $id = 'reza_ervani_home_order';
    $customizer->add_section($id, array(
        'title' => __('Urutan Segmen Beranda', 'mh-healthmag'),
        'description' => __('Seret bagian ke atas atau ke bawah. Tombol panah juga bisa dipakai untuk menggeser bagian.', 'mh-healthmag'),
    ));
    $customizer->add_setting($id, array('default' => '', 'sanitize_callback' => 'reza_ervani_clean_home_order'));
    $customizer->add_control(new class ($customizer, $id, array('section' => $id, 'label' => __('Urutan segmen', 'mh-healthmag'))) extends WP_Customize_Control {
        protected function render_content() {
            $segments = reza_ervani_home_segments();
            ?>
            <ol class="reza-home-order" aria-label="<?php echo esc_attr($this->label); ?>">
                <?php foreach (reza_ervani_ordered_home_segments(false, $this->value()) as $id) :
                    $label = $segments[$id][0] ?? __('Tata Letak Kolom Pendukung', 'mh-healthmag');
                    ?>
                    <li data-segment="<?php echo esc_attr($id); ?>">
                        <span class="reza-segment-handle">
                            <span class="dashicons dashicons-menu" aria-hidden="true"></span>
                            <?php echo esc_html($label); ?>
                        </span>
                        <button type="button" class="button" data-move="up" aria-label="<?php echo esc_attr(sprintf(__('Geser %s ke atas', 'mh-healthmag'), $label)); ?>">↑</button>
                        <button type="button" class="button" data-move="down" aria-label="<?php echo esc_attr(sprintf(__('Geser %s ke bawah', 'mh-healthmag'), $label)); ?>">↓</button>
                    </li>
                <?php endforeach; ?>
            </ol>
            <?php
        }
    });
});

add_action('customize_controls_enqueue_scripts', static function () {
    $version = wp_get_theme()->get('Version');
    wp_enqueue_style('reza-home-order', get_theme_file_uri('/admin/home-order.css'), array(), $version);
    wp_enqueue_script('reza-home-order', get_theme_file_uri('/js/home-order.js'), array('customize-controls', 'jquery-ui-sortable'), $version, true);
});

add_action('admin_notices', static function () {
    if (get_current_screen()?->id !== 'widgets' || !current_user_can('edit_theme_options')) {
        return;
    }

    $customizer = add_query_arg(array(
        'autofocus' => array('section' => 'reza_ervani_home_order'),
        'return' => admin_url('widgets.php'),
    ), admin_url('customize.php'));
    ?>
    <div class="notice notice-info">
        <p><a href="<?php echo esc_url($customizer); ?>"><?php esc_html_e('Urutkan Segmen Beranda', 'mh-healthmag'); ?></a>
        <?php if (get_user_setting('widgets_access') === 'on') : ?>
            <span aria-hidden="true"> · </span>
            <a href="<?php echo esc_url(wp_nonce_url(admin_url('widgets.php?widgets-access=off'), 'widgets-access')); ?>"><?php esc_html_e('Gunakan panel widget lipat', 'mh-healthmag'); ?></a>
        <?php endif; ?></p>
    </div>
    <?php
});
