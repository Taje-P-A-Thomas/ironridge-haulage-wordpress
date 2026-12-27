<?php
/**
 * Header template.
 *
 * @package Ironridge_Forge
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'ironridge-forge' ); ?></a>

<div id="page">
	<header class="irf-header" role="banner">
		<div class="irf-container irf-header-inner">
			<div class="irf-brand">
				<a class="irf-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="irf-mark" aria-hidden="true">
						<svg width="42" height="42" viewBox="0 0 48 48" role="img" focusable="false">
							<rect width="48" height="48" rx="9" fill="#4A6D91"></rect>
							<path d="M8 33 L19 18 L26 27 L33 15 L40 33 Z" fill="#ffffff"></path>
							<rect x="8" y="35" width="32" height="3.2" rx="1.2" fill="#C9D6E3"></rect>
						</svg>
					</span>
					<span class="site-title"><?php bloginfo( 'name' ); ?></span>
				</a>
			</div>

			<button class="irf-menu-toggle" aria-controls="irf-primary-nav" aria-expanded="false">
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'ironridge-forge' ); ?></span>
				<span aria-hidden="true"></span>
			</button>

			<nav id="irf-primary-nav" class="irf-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary', 'ironridge-forge' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'irf-menu',
						'fallback_cb'    => 'ironridge_forge_primary_menu_fallback',
						'depth'          => 2,
					)
				);
				?>
			</nav>

			<div class="irf-header-actions">
				<button class="irf-search-toggle" aria-controls="irf-search-panel" aria-expanded="false" aria-label="<?php esc_attr_e( 'Search', 'ironridge-forge' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"></circle><line x1="16.5" y1="16.5" x2="21" y2="21" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line></svg>
				</button>
				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<a class="irf-header-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Cart', 'ironridge-forge' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<div id="irf-search-panel" class="irf-search-panel" hidden>
			<div class="irf-container"><?php get_search_form(); ?></div>
		</div>
	</header>

	<div id="content">
