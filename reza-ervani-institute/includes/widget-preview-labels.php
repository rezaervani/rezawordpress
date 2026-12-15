<?php

function reza_ervani_label_preview_widget($params) {
    global $wp_registered_widgets;
    $args = $params[0];
    $widget_id = $args['widget_id'] ?? '';
    $registered = $wp_registered_widgets[$widget_id] ?? array();
    if (!isset($registered['name']) || !str_contains($args['before_widget'] ?? '', 'data-customize-widget-id=')) {
        return $params;
    }

    $detail = '';
    $callback = $registered['callback'] ?? null;
    $widget = is_array($callback) ? ($callback[0] ?? null) : null;
    if ($widget instanceof WP_Widget) {
        $number = $params[1]['number'] ?? $widget->number;
        $instance = $widget->get_settings()[$number] ?? array();
        $detail = sanitize_text_field($instance['title'] ?? '');
        if ($detail === '' && !empty($instance['category'])) {
            $category = get_category(absint($instance['category']));
            if ($category && !is_wp_error($category)) {
                $detail = $category->name;
            }
        }
    }
    if ($detail === '') {
        $sidebars = wp_get_sidebars_widgets();
        $order = array_search($widget_id, array_values($sidebars[$args['id']] ?? array()), true);
        $detail = $args['name'];
        if ($order !== false) {
            $detail .= ' · ' . number_format_i18n($order + 1);
        }
    }

    $label = $registered['name'] . ' · ' . $detail;
    $params[0]['before_widget'] = preg_replace_callback('/^<\w+/', static function ($match) use ($label) {
        return $match[0] . ' data-reza-widget-preview="' . esc_attr(wp_strip_all_tags($label)) . '"';
    }, $args['before_widget'], 1);
    return $params;
}

function reza_ervani_enqueue_widget_label_styles() {
    wp_enqueue_style('reza-widget-preview-labels', get_theme_file_uri('/admin/widget-preview-labels.css'), array(), wp_get_theme()->get('Version'));
}

add_action('customize_preview_init', static function () {
    add_filter('dynamic_sidebar_params', 'reza_ervani_label_preview_widget', 20);
    add_action('wp_enqueue_scripts', 'reza_ervani_enqueue_widget_label_styles');
});
add_action('customize_controls_enqueue_scripts', 'reza_ervani_enqueue_widget_label_styles');
add_action('admin_enqueue_scripts', static function ($hook) {
    if ($hook === 'widgets.php') {
        reza_ervani_enqueue_widget_label_styles();
    }
});
