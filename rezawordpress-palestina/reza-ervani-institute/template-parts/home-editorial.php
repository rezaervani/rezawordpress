<main id="main-content" class="reza-editorial-wrap reza-editorial-main">
    <?php if (REZA_ERVANI_HOME_SITE !== 'utama') : ?>
        <?php mh_before_page_content(); ?>
    <?php endif; ?>
    <?php if (REZA_ERVANI_HOME_SITE !== 'utama' && is_paged()) : ?>
        <?php if (is_home()) : ?>
            <?php get_template_part('template-parts/home', 'news'); ?>
        <?php endif; ?>
    <?php else : ?>
        <?php get_template_part('template-parts/home', 'segments'); ?>
    <?php endif; ?>
</main>
