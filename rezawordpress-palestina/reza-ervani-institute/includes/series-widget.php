<?php

class Reza_Ervani_Series_Widget extends WP_Widget {
    const ID_BASE = 'reza_series';
    const HOME_AREA = 'home-article-series';
    const MAX_POSTS = 10;

    public function __construct() {
        parent::__construct(self::ID_BASE, __('Seri Artikel', 'mh-healthmag'), array(
            'classname' => 'reza-series-widget',
            'description' => __('Tampilkan artikel dari satu kategori sebagai deretan kartu bergambar.', 'mh-healthmag'),
            'customize_selective_refresh' => true,
        ));
    }

    private static function settings($instance) {
        return array(
            'title' => sanitize_text_field($instance['title'] ?? ''),
            'category' => absint($instance['category'] ?? 0),
            'postcount' => max(1, min(self::MAX_POSTS, (int) ($instance['postcount'] ?? 5))),
            'enabled' => !empty($instance['enabled'] ?? true),
        );
    }

    public function update($new_instance, $old_instance) {
        return self::settings($new_instance + array('enabled' => false));
    }

    public function form($instance) {
        $settings = self::settings($instance);
        $category_id = $this->get_field_id('category');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Judul seri (opsional)', 'mh-healthmag'); ?></label>
            <input class="widefat" type="text" id="<?php echo esc_attr($this->get_field_id('title')); ?>"
                name="<?php echo esc_attr($this->get_field_name('title')); ?>" value="<?php echo esc_attr($settings['title']); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($category_id); ?>"><?php esc_html_e('Kategori', 'mh-healthmag'); ?></label>
            <?php wp_dropdown_categories(array(
                'id' => $category_id,
                'name' => $this->get_field_name('category'),
                'class' => 'widefat',
                'show_option_none' => __('Pilih kategori', 'mh-healthmag'),
                'option_none_value' => '0',
                'hide_empty' => false,
                'hierarchical' => true,
                'selected' => $settings['category'],
            )); ?>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('postcount')); ?>"><?php esc_html_e('Jumlah artikel', 'mh-healthmag'); ?></label>
            <input class="widefat" type="number" min="1" max="<?php echo esc_attr(self::MAX_POSTS); ?>" step="1"
                id="<?php echo esc_attr($this->get_field_id('postcount')); ?>" name="<?php echo esc_attr($this->get_field_name('postcount')); ?>"
                value="<?php echo esc_attr($settings['postcount']); ?>">
        </p>
        <p>
            <label>
                <input type="checkbox" name="<?php echo esc_attr($this->get_field_name('enabled')); ?>" value="1" <?php checked($settings['enabled']); ?>>
                <?php esc_html_e('Tampilkan seri', 'mh-healthmag'); ?>
            </label>
        </p>
        <?php
    }

    private static function section($instance) {
        $settings = self::settings($instance);
        if (!$settings['enabled'] || !$settings['category']) {
            return array();
        }

        $category = get_category($settings['category']);
        if (!$category || is_wp_error($category)) {
            return array();
        }

        return reza_ervani_editorial_series($category, $settings['title'] ?: null, $settings['postcount']);
    }

    public function widget($args, $instance) {
        $section = self::section($instance);
        if (!$section && !is_customize_preview()) {
            return;
        }

        echo $args['before_widget'];
        if ($section) {
            $section['title'] = apply_filters('widget_title', $section['title'], $instance, $this->id_base);
            $section['widget_id'] = $args['widget_id'] ?? '';
            get_template_part('template-parts/editorial', 'series', $section);
        } else {
            $message = !empty($instance['enabled'] ?? true)
                ? __('Pilih kategori berisi artikel untuk menampilkan seri.', 'mh-healthmag')
                : __('Seri disembunyikan. Centang “Tampilkan seri” untuk mengaktifkannya.', 'mh-healthmag');
            echo '<p class="reza-series-widget-empty">' . esc_html($message) . '</p>';
        }
        echo $args['after_widget'];
    }

    public static function displayed_categories() {
        if (!reza_ervani_home_sidebar_active(self::HOME_AREA)) {
            return array();
        }

        $sidebars = wp_get_sidebars_widgets();
        $instances = (array) get_option('widget_' . self::ID_BASE, array());
        $categories = array();
        foreach ($sidebars[self::HOME_AREA] ?? array() as $id) {
            if (preg_match('/^' . self::ID_BASE . '-(\d+)$/D', $id, $matches)) {
                $section = self::section($instances[$matches[1]] ?? array());
                if ($section) {
                    $categories[] = $section['category_id'];
                }
            }
        }
        return array_values(array_unique($categories));
    }
}

add_action('widgets_init', static function () {
    register_widget(Reza_Ervani_Series_Widget::class);
});

function reza_ervani_install_default_series_widgets() {
    $migration = 'reza_ervani_default_series_widgets_2_0_9';
    if (get_option($migration) || is_customize_preview()) {
        return;
    }

    $defaults = apply_filters('reza_ervani_default_series_widgets', array());
    if (!$defaults) {
        return;
    }

    $area = Reza_Ervani_Series_Widget::HOME_AREA;
    $sidebars = (array) get_option('sidebars_widgets', array());
    if (!empty($sidebars[$area])) {
        update_option($migration, 1, false);
        return;
    }

    $option = 'widget_' . Reza_Ervani_Series_Widget::ID_BASE;
    $instances = (array) get_option($option, array());
    $origins = array_map(static function ($instance) {
        return $instance['legacy_segment'] ?? '';
    }, array_filter($instances, 'is_array'));
    $ids = array();
    $number = 2;
    foreach ($defaults as $segment => list($slug, $title)) {
        $category = get_category_by_slug($slug);
        if (!$category) {
            continue;
        }

        $id = array_search($segment, $origins, true);
        if ($id === false) {
            while (isset($instances[$number])) {
                $number++;
            }
            $id = $number;
            $instances[$id] = array(
                'title' => $title ?? $category->name,
                'category' => (int) $category->term_id,
                'postcount' => 5,
                'enabled' => (bool) get_theme_mod(reza_ervani_home_segment_setting($segment), true),
                'legacy_segment' => $segment,
            );
        }
        $ids[] = Reza_Ervani_Series_Widget::ID_BASE . '-' . $id;
    }

    if (!$ids) {
        return;
    }
    $instances['_multiwidget'] = 1;
    if (!update_option($option, $instances) && get_option($option) !== $instances) {
        return;
    }

    $sidebars[$area] = $ids;
    $sidebars['array_version'] = $sidebars['array_version'] ?? 3;
    wp_set_sidebars_widgets($sidebars);
    if (get_option('sidebars_widgets') === $sidebars) {
        update_option($migration, 1, false);
    }
}
add_action('widgets_init', 'reza_ervani_install_default_series_widgets', 96);
