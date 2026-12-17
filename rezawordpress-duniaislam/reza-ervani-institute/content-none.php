<?php /* The template for displaying a "Nothing Found" message. */ ?>
<header class="page-header">
	<h1 class="page-title">
		<?php esc_html_e('Nothing found', 'mh-magazine-lite'); ?>
	</h1>
</header>
<div class="entry-content reza-widget">
	<?php if (is_search()) { ?>
		<div class="reza-box">
			<p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with different keywords.', 'mh-magazine-lite'); ?></p>
		</div>
	<?php } else { ?>
		<div class="reza-box">
			<p><?php esc_html_e('It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'mh-magazine-lite'); ?></p>
		</div>
	<?php } ?>
	<h4 class="reza-widget-title reza-404-search">
		<span class="reza-widget-title-inner">
			<?php esc_html_e('Search', 'mh-magazine-lite'); ?>
		</span>
	</h4>
	<?php get_search_form(); ?>
</div>
<?php get_template_part('template-parts/latest', 'suggestions'); ?>
