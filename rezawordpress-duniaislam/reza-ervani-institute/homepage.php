<?php /* Template Name: Homepage */ ?>
<?php get_header(); ?>
<?php if (reza_ervani_uses_editorial_home()) : ?>
    <?php get_template_part('template-parts/home', 'editorial'); ?>
<?php else : ?>
    <main id="main-content" class="reza-editorial-wrap reza-editorial-main">
        <header class="reza-archive-header">
            <?php the_title('<h1>', '</h1>'); ?>
        </header>
        <?php get_template_part('template-parts/home', 'segments', array('fallback' => true)); ?>
    </main>
<?php endif; ?>
<?php get_footer(); ?>
