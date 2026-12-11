<?php get_header(); ?>
<div class="mh-wrapper mh-clearfix">
	<div id="main-content" class="mh-content" role="main" itemprop="mainContentOfPage">
		<?php mh_before_page_content(); ?>
		<header class="page-header">
			<h1 class="page-title">
				<?php esc_html_e('Page not found (404)', 'mh-magazine-lite'); ?>
			</h1>
		</header>
		<div class="entry-content mh-widget">
			<div class="mh-box">
				<p><?php esc_html_e('It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'mh-magazine-lite'); ?></p>
			</div>
			<h4 class="mh-widget-title mh-404-search">
				<span class="mh-widget-title-inner">
					<?php esc_html_e('Search', 'mh-magazine-lite'); ?>
				</span>
			</h4>
			<?php get_search_form(); ?>
		</div>
		<?php get_template_part('template-parts/latest', 'suggestions'); ?>
	</div>
	<?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
