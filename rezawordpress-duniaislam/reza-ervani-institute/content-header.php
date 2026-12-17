<?php
/**
 * Header layout with optional Top Bar Menu above the site title/logo.
 */
?>

<div class="reza-header-mobile-nav reza-clearfix"></div>

<header class="reza-header" itemscope="itemscope" itemtype="https://schema.org/WPHeader">

	<?php if ( has_nav_menu( 'top_nav' ) ) : ?>
		<div class="reza-main-nav-wrap reza-top-nav-wrap"><!-- pakai wrapper sama dengan main nav -->
			<nav class="reza-navigation reza-main-nav reza-top-nav reza-container reza-container-inner reza-clearfix"
				 itemscope="itemscope"
				 itemtype="https://schema.org/SiteNavigationElement"
				 aria-label="<?php esc_attr_e( 'Top Bar Menu', 'mh-magazine-lite' ); ?>">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'top_nav',
					'fallback_cb'    => false,
				) );
				?>
			</nav>
		</div>
	<?php endif; ?>

	<div class="reza-container reza-container-inner reza-row reza-clearfix">
		<?php mh_magazine_lite_custom_header(); ?>
	</div>

	<div class="reza-main-nav-wrap">
		<nav class="reza-navigation reza-main-nav reza-container reza-container-inner reza-clearfix"
			 itemscope="itemscope"
			 itemtype="https://schema.org/SiteNavigationElement"
			 aria-label="<?php esc_attr_e( 'Main Navigation', 'mh-magazine-lite' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'main_nav',
				'fallback_cb'    => false,
			) );
			?>
		</nav>
	</div>
</header>
