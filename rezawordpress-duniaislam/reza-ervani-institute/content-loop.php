<?php /* Loop Template used for index/archive/search */ ?>
<article <?php post_class('reza-loop-item reza-clearfix'); ?>>
	<figure class="reza-loop-thumb">
		<a href="<?php the_permalink(); ?>"><?php
			if (has_post_thumbnail()) {
				the_post_thumbnail('mh-magazine-lite-medium');
			} else {
				echo '<img class="reza-image-placeholder" src="' . get_template_directory_uri() . '/images/placeholder-medium.png' . '" alt="' . esc_html__('No Image', 'mh-magazine-lite') . '" />';
			} ?>
		</a>
	</figure>
	<div class="reza-loop-content reza-clearfix">
		<header class="reza-loop-header">
			<h3 class="entry-title reza-loop-title">
				<a href="<?php the_permalink(); ?>" rel="bookmark">
					<?php the_title(); ?>
				</a>
			</h3>
			<div class="reza-meta reza-loop-meta">
				<?php mh_magazine_lite_loop_meta(); ?>
			</div>
		</header>
		<div class="reza-loop-excerpt">
			<?php the_excerpt(); ?>
		</div>
	</div>
</article>