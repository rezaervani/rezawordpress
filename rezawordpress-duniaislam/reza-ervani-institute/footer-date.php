<?php $footer_areas = array_filter(array('footer-1', 'footer-2', 'footer-3', 'footer-4'), 'is_active_sidebar'); ?>
<footer class="reza-date-footer">
    <div class="reza-editorial-wrap reza-date-footer-masthead">
        <a class="reza-date-footer-brand" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
        <a class="reza-date-footer-top" href="#reza-page-top">
            <?php esc_html_e('Kembali ke atas', 'mh-healthmag'); ?> <span aria-hidden="true">↑</span>
        </a>
    </div>
    <?php if ($footer_areas) : ?>
        <div class="reza-editorial-wrap reza-date-footer-widgets">
            <?php
            add_filter('dynamic_sidebar_params', 'reza_ervani_date_footer_widget_markup');
            foreach ($footer_areas as $area) {
                dynamic_sidebar($area);
            }
            remove_filter('dynamic_sidebar_params', 'reza_ervani_date_footer_widget_markup');
            ?>
        </div>
    <?php endif; ?>
    <div class="reza-date-footer-copyright">
        <div class="reza-editorial-wrap reza-date-footer-credits">
            <p>
                <?php
                /* translators: 1: year, 2: link to the theme author. */
                printf(
                    esc_html__('Hak cipta © %1$s | Tema oleh %2$s', 'mh-healthmag'),
                    esc_html(wp_date('Y')),
                    '<a href="' . esc_url('https://github.com/rezaervani/rezawordpress') . '">Reza Ervani Institute Themes</a>'
                );
                ?>
                <span>
                    &middot;
                    <?php
                    /* translators: %s: active WordPress theme version. */
                    printf(esc_html__('Versi tema %s', 'mh-healthmag'), esc_html(wp_get_theme()->get('Version')));
                    ?>
                </span>
            </p>
            <?php the_privacy_policy_link(); ?>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
