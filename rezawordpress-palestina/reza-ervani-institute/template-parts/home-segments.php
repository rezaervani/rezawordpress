<?php
$fallback = !empty($args['fallback']);
$is_main = REZA_ERVANI_HOME_SITE === 'utama';
$spotlight = Reza_Ervani_Spotlight::HOME_AREA;
$networks = Reza_Ervani_Network_Feed_Widget::home_sections();
$rows = reza_ervani_editorial_category_widget_rows();
$series_ids = $fallback ? array() : Reza_Ervani_Series_Widget::displayed_categories();
$manuscripts = array();
$english = array();
if ($is_main && !$fallback) {
    if (reza_ervani_home_segment_visible('series-manuscripts')) {
        $manuscripts = reza_ervani_editorial_series('manuskrip', __('Makhthuthah', 'mh-healthmag'));
    }
    if (reza_ervani_home_segment_visible('english-sidebar')) {
        $english = array_filter(array(
            reza_ervani_editorial_series('aqeedah'),
            reza_ervani_editorial_series('tadabbur-al-quran-in-english'),
            reza_ervani_editorial_series('hadith-explanation'),
            reza_ervani_editorial_series('islamic-question-answer'),
        ));
    }
}

foreach (reza_ervani_ordered_home_segments($fallback) as $segment) {
    if ($segment !== 'home-supporting-layout' && !reza_ervani_home_segment_visible($segment)) {
        continue;
    }

    if (isset($networks[$segment])) {
        if (!is_active_sidebar($segment)) {
            continue;
        }
        $network = $networks[$segment];
        ?>
        <section class="reza-network-section" aria-labelledby="<?php echo esc_attr($network['heading_id']); ?>">
            <h2 id="<?php echo esc_attr($network['heading_id']); ?>" class="reza-network-section-title"><?php echo esc_html($network['title']); ?></h2>
            <div class="reza-editorial-network" style="--reza-network-tracks: <?php echo esc_attr(Reza_Ervani_Network_Feed_Widget::MAX_POSTS + 1); ?>"><?php dynamic_sidebar($segment); ?></div>
        </section>
        <?php
        continue;
    }

    if (isset($rows[$segment])) {
        get_template_part('template-parts/home', 'category-widgets', array('areas' => array($segment)));
        continue;
    }

    switch ($segment) {
        case Reza_Ervani_Smart_Ad::TOP_AREA:
        case 'home-network-ad':
            get_template_part('template-parts/article', 'advertisement', array('area' => $segment, 'editorial' => true));
            break;
        case Reza_Ervani_Smart_Ad::MIDDLE_AREA:
            if (!$is_main || $series_ids || is_active_sidebar($segment)) {
                get_template_part('template-parts/editorial', 'ad');
            }
            break;
        case Reza_Ervani_Spotlight::HOME_AREA:
            if (!$is_main && !Reza_Ervani_Spotlight::has_home_widget()) {
                the_widget(Reza_Ervani_Spotlight::class);
            }
            dynamic_sidebar($segment);
            break;
        case 'home-categories':
            $excluded = array();
            $featured = null;
            if (!$fallback) {
                $excluded = array_merge($series_ids, array_column($english, 'category_id'), array($manuscripts['category_id'] ?? 0));
                if ($is_main && $series_ids) {
                    $fatwa = get_category_by_slug('fatwa-lajnah-daimah-saudi-arabia');
                    if ($fatwa && in_array((int) $fatwa->term_id, $series_ids, true)) {
                        $old_fatwa = get_category_by_slug('fatwa');
                        $excluded[] = $old_fatwa ? (int) $old_fatwa->term_id : 0;
                    }
                }
                $areas = array_filter(array('home-1', Reza_Ervani_Posting_Ads::HOME_AREA), 'reza_ervani_home_segment_visible');
                $excluded = array_merge($excluded, reza_ervani_home_widget_category_ids(Reza_Ervani_Posting_Ads::ID_BASE, $areas));
                if (reza_ervani_home_segment_visible(Reza_Ervani_Category_Grid::HOME_AREA)) {
                    $excluded = array_merge($excluded, reza_ervani_home_widget_category_ids(Reza_Ervani_Category_Grid::ID_BASE, array(Reza_Ervani_Category_Grid::HOME_AREA)));
                }
                if (reza_ervani_home_segment_visible($spotlight) && (!$is_main || Reza_Ervani_Spotlight::has_home_widget())) {
                    $featured = Reza_Ervani_Spotlight::featured_post();
                }
            }
            get_template_part('template-parts/editorial', 'categories', array(
                'featured_id' => $featured ? $featured->ID : 0,
                'excluded_category_ids' => array_filter($excluded),
            ));
            break;
        case Reza_Ervani_Palestina_Topics::HOME_AREA:
        case Reza_Ervani_Duniaislam_Topics::HOME_AREA:
            if (!dynamic_sidebar($segment)) {
                if (REZA_ERVANI_HOME_SITE === 'palestina' && $segment === Reza_Ervani_Palestina_Topics::HOME_AREA
                    && !get_option(REZA_ERVANI_PALESTINA_TOPICS_INITIALIZED)) {
                    the_widget(Reza_Ervani_Palestina_Topics::class);
                }
                if (REZA_ERVANI_HOME_SITE === 'duniaislam' && $segment === Reza_Ervani_Duniaislam_Topics::HOME_AREA
                    && !get_option(REZA_ERVANI_DUNIAISLAM_TOPICS_INITIALIZED)) {
                    the_widget(Reza_Ervani_Duniaislam_Topics::class);
                }
            }
            break;
        case 'home-video-gallery':
            if (is_active_sidebar($segment)) {
                echo '<div class="reza-editorial-video-gallery">';
                dynamic_sidebar($segment);
                echo '</div>';
            }
            break;
        case 'home-supporting-layout':
            if ($is_main && !$fallback) {
                add_filter('widget_display_callback', 'reza_ervani_filter_editorial_widget', 10, 3);
            }
            get_template_part('template-parts/home', 'widgets', array('editorial' => !$fallback, 'english_sections' => $english));
            if ($is_main && !$fallback) {
                remove_filter('widget_display_callback', 'reza_ervani_filter_editorial_widget');
            }
            break;
        case 'series-manuscripts':
            if ($manuscripts) {
                get_template_part('template-parts/editorial', 'series', $manuscripts + array('square_images' => true));
            }
            break;
        case 'home-news':
            if (is_home()) {
                get_template_part('template-parts/home', 'news');
                rewind_posts();
                wp_reset_postdata();
            }
            break;
        case 'home-archive-explorer':
            get_template_part('template-parts/archive', 'explorer');
            break;
        default:
            dynamic_sidebar($segment);
    }
}
