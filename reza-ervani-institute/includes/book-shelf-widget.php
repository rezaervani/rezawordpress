<?php

class Reza_Ervani_Book_Shelf extends WP_Widget {
    const ID_BASE = 'reza_book_shelf';
    const HOME_AREA = 'home-books';
    const MAX_POSTS = 12;

    public function __construct() {
        parent::__construct(self::ID_BASE, __('Koleksi Buku', 'mh-healthmag'), array(
            'classname' => 'reza-book-shelf-widget',
            'description' => __('Deretan sampul buku potret dari kategori artikel yang dipilih.', 'mh-healthmag'),
            'customize_selective_refresh' => true,
        ));
    }

    private static function settings($instance) {
        return array(
            'title' => sanitize_text_field($instance['title'] ?? ''),
            'categories' => array_values(array_unique(array_filter(array_map('absint', (array) ($instance['categories'] ?? array()))))),
            'postcount' => max(1, min(self::MAX_POSTS, (int) ($instance['postcount'] ?? 6))),
        );
    }

    public function update($new_instance, $old_instance) {
        return self::settings($new_instance);
    }

    public function form($instance) {
        $settings = self::settings($instance);
        $title_id = $this->get_field_id('title');
        $categories_id = $this->get_field_id('categories');
        $count_id = $this->get_field_id('postcount');
        ?>
        <p>
            <label for="<?php echo esc_attr($title_id); ?>"><?php esc_html_e('Judul koleksi', 'mh-healthmag'); ?></label>
            <input class="widefat" type="text" id="<?php echo esc_attr($title_id); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>"
                value="<?php echo esc_attr($settings['title']); ?>" placeholder="<?php esc_attr_e('Buku', 'mh-healthmag'); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($categories_id); ?>"><?php esc_html_e('Kategori buku', 'mh-healthmag'); ?></label>
            <select class="widefat" id="<?php echo esc_attr($categories_id); ?>" name="<?php echo esc_attr($this->get_field_name('categories')); ?>[]" multiple size="6">
                <?php foreach (get_categories(array('hide_empty' => false, 'orderby' => 'name')) as $category) : ?>
                    <option value="<?php echo esc_attr($category->term_id); ?>" <?php selected(in_array((int) $category->term_id, $settings['categories'], true)); ?>>
                        <?php echo esc_html($category->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span class="description"><?php esc_html_e('Pilih satu atau beberapa kategori. Tahan Ctrl atau Command untuk memilih beberapa kategori di desktop. Jika kosong, segmen memakai kategori dengan slug buku. Subkategori turut disertakan.', 'mh-healthmag'); ?></span>
        </p>
        <p>
            <label for="<?php echo esc_attr($count_id); ?>"><?php esc_html_e('Jumlah buku', 'mh-healthmag'); ?></label>
            <input class="widefat" type="number" min="1" max="<?php echo esc_attr(self::MAX_POSTS); ?>" id="<?php echo esc_attr($count_id); ?>"
                name="<?php echo esc_attr($this->get_field_name('postcount')); ?>" value="<?php echo esc_attr($settings['postcount']); ?>">
        </p>
        <?php
    }

    private static function books($categories, $count) {
        if (!$categories) {
            return array();
        }

        $books = array();
        $offset = 0;
        $batch_size = self::MAX_POSTS;
        do {
            $posts = reza_ervani_editorial_posts(array(
                'cat' => implode(',', $categories),
                'numberposts' => $batch_size,
                'offset' => $offset,
                'orderby' => array('date' => 'DESC', 'ID' => 'DESC'),
                'meta_query' => array(array('key' => REZA_ERVANI_BOOK_COVER_META, 'value' => 0, 'compare' => '>', 'type' => 'NUMERIC')),
            ));

            foreach ($posts as $post) {
                $cover = absint(get_post_meta($post->ID, REZA_ERVANI_BOOK_COVER_META, true));
                if (!reza_ervani_book_cover_is_portrait($cover)) {
                    continue;
                }

                $books[] = array('post' => $post, 'cover' => $cover);
                if (count($books) === $count) {
                    break 2;
                }
            }
            $offset += $batch_size;
        } while (count($posts) === $batch_size);

        return $books;
    }

    public function widget($args, $instance) {
        $settings = self::settings($instance);
        $categories = $settings['categories'];
        if (!$categories) {
            $default = get_category_by_slug('buku');
            $categories = $default ? array((int) $default->term_id) : array();
        }
        $books = self::books($categories, $settings['postcount']);
        if (!$books && !is_customize_preview()) {
            return;
        }

        $title = apply_filters('widget_title', $settings['title'] ?: __('Buku', 'mh-healthmag'), $instance, $this->id_base);
        echo $args['before_widget'];
        get_template_part('template-parts/home', 'books', array(
            'title' => $title ?: __('Buku', 'mh-healthmag'),
            'books' => $books,
            'archive' => count($categories) === 1 ? get_category_link($categories[0]) : '',
            'widget_id' => $args['widget_id'] ?? '',
        ));
        echo $args['after_widget'];
    }
}

add_action('widgets_init', static function () {
    register_widget(Reza_Ervani_Book_Shelf::class);
});

function reza_ervani_install_default_book_widget() {
    $migration = 'reza_ervani_default_book_widget_2_1_0';
    if (get_option($migration) || is_customize_preview()) {
        return;
    }

    $area = Reza_Ervani_Book_Shelf::HOME_AREA;
    $sidebars = wp_get_sidebars_widgets();
    if (!empty($sidebars[$area])) {
        update_option($migration, 1, false);
        return;
    }

    $option = 'widget_' . Reza_Ervani_Book_Shelf::ID_BASE;
    $instances = (array) get_option($option);
    $initial = array_filter($instances, static function ($instance) {
        return is_array($instance) && !empty($instance['initial_widget']);
    });
    $number = $initial ? array_key_first($initial) : 2;
    if (!$initial) {
        while (isset($instances[$number])) {
            $number++;
        }
        $instances[$number] = array('title' => __('Buku', 'mh-healthmag'), 'postcount' => 6, 'initial_widget' => true);
        $instances['_multiwidget'] = 1;
        if (!update_option($option, $instances) && get_option($option) !== $instances) {
            return;
        }
    }

    $sidebars[$area] = array(Reza_Ervani_Book_Shelf::ID_BASE . '-' . $number);
    wp_set_sidebars_widgets($sidebars);
    if (get_option('sidebars_widgets') === ($sidebars + array('array_version' => 3))) {
        update_option($migration, 1, false);
    }
}
add_action('widgets_init', 'reza_ervani_install_default_book_widget', 96);

add_action('wp_enqueue_scripts', static function () {
    if (is_active_widget(false, false, Reza_Ervani_Book_Shelf::ID_BASE, true) || is_customize_preview()) {
        wp_enqueue_style('reza-book-shelf', get_theme_file_uri('/book-shelf.css'), array('reza-ervani-editorial'), wp_get_theme()->get('Version'));
    }
});
