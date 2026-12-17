<?php get_header(); ?>
<main id="main-content" class="reza-editorial-wrap reza-article-layout reza-attachment" itemprop="mainContentOfPage">
    <div class="reza-article-reading">
        <?php while (have_posts()) : the_post(); ?>
            <?php
            mh_before_post_content();
            $parent = wp_get_post_parent_id(get_the_ID());
            $parent_status = $parent ? get_post_status($parent) : false;
            $can_link_parent = $parent_status === 'publish' || ($parent_status === 'private' && current_user_can('read_post', $parent));
            $protected = post_password_required() || ($parent && post_password_required($parent));
            $file_url = $protected ? '' : wp_get_attachment_url();
            $image = $file_url && wp_attachment_is_image() ? wp_get_attachment_image(get_the_ID(), 'large') : '';
            $caption = $file_url ? wp_get_attachment_caption() : '';
            ?>
            <article <?php post_class('reza-article'); ?>>
                <header class="entry-header reza-article-header">
                    <?php if ($can_link_parent) : ?>
                        <a class="reza-attachment-back" href="<?php echo esc_url(get_permalink($parent)); ?>"><?php esc_html_e('Kembali ke tulisan', 'mh-healthmag'); ?></a>
                    <?php endif; ?>
                    <h1 class="entry-title"><?php echo esc_html(reza_ervani_editorial_title(get_post())); ?></h1>
                </header>
                <div class="entry-content reza-clearfix reza-article-content">
                    <?php if ($protected) : ?>
                        <?php echo get_the_password_form(post_password_required() ? get_post() : $parent); ?>
                    <?php else : ?>
                        <?php if ($image || $caption) : ?>
                            <figure class="reza-article-hero">
                                <?php echo $image; ?>
                                <?php if ($caption) : ?>
                                    <figcaption><?php echo wp_kses_post($caption); ?></figcaption>
                                <?php endif; ?>
                            </figure>
                        <?php endif; ?>
                        <?php the_content(); ?>
                        <?php if ($file_url) : ?>
                            <p class="reza-attachment-file"><a href="<?php echo esc_url($file_url); ?>"><?php esc_html_e('Buka berkas asli', 'mh-healthmag'); ?></a></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </article>
            <?php if (!$protected) : ?>
                <?php mh_after_post_content(); ?>
                <?php if (comments_open() || get_comments_number()) : ?>
                    <section class="reza-article-comments" aria-label="<?php esc_attr_e('Komentar', 'mh-healthmag'); ?>">
                        <?php comments_template(); ?>
                    </section>
                <?php endif; ?>
            <?php endif; ?>
        <?php endwhile; ?>
    </div>
</main>
<?php get_footer(); ?>
