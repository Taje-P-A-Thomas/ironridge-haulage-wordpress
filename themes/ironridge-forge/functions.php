<?php
/**
 * Ironridge Forge functions and definitions.
 *
 * A bespoke theme base for Ironridge Scents. Standards-compliant so every
 * plugin (the Ironridge hub, WooCommerce, GenerateBlocks, etc.)
 * keeps working: it fires wp_head()/wp_footer(), renders the_content(),
 * registers menus and widget areas, and adds WooCommerce support.
 *
 * @package Ironridge_Forge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IRONRIDGE_FORGE_VERSION', '1.0.2' );

if ( ! function_exists( 'ironridge_forge_setup' ) ) :
	function ironridge_forge_setup() {
		load_theme_textdomain( 'ironridge-forge', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 120,
				'width'       => 360,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
				'navigation-widgets',
			)
		);
		add_theme_support( 'customize-selective-refresh-widgets' );

		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'wp-block-styles' );

		// WooCommerce (harmless if the plugin is not active).
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'ironridge-forge' ),
				'footer'  => __( 'Footer Menu', 'ironridge-forge' ),
			)
		);

		add_editor_style( 'style.css' );
	}
endif;
add_action( 'after_setup_theme', 'ironridge_forge_setup' );

function ironridge_forge_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'ironridge_forge_content_width', 1180 );
}
add_action( 'after_setup_theme', 'ironridge_forge_content_width', 0 );

/**
 * Widget areas.
 */
function ironridge_forge_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'ironridge-forge' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Blog sidebar.', 'ironridge-forge' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array(
				/* translators: %d: footer column number. */
				'name'          => sprintf( __( 'Footer %d', 'ironridge-forge' ), $i ),
				'id'            => 'footer-' . $i,
				'description'   => __( 'Footer widget column.', 'ironridge-forge' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'ironridge_forge_widgets_init' );

/**
 * Enqueue styles and scripts.
 */
function ironridge_forge_assets() {
	// Google Fonts: Poppins (bold display) + Inter (body) — matches the brand plugin.
	// phpcs:disable WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts URLs carry no version; adding ?ver would only defeat caching.
	wp_enqueue_style(
		'ironridge-forge-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap',
		array(),
		null
	);
	// phpcs:enable WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'ironridge-forge-style', get_stylesheet_uri(), array(), IRONRIDGE_FORGE_VERSION );

	wp_enqueue_script(
		'ironridge-forge-nav',
		get_template_directory_uri() . '/assets/navigation.js',
		array(),
		IRONRIDGE_FORGE_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ironridge_forge_assets' );

/**
 * Inline SVG favicon (steel ridge mark on charcoal) — no media upload needed.
 */
function ironridge_forge_favicon() {
	if ( function_exists( 'get_site_icon_url' ) && get_site_icon_url() ) {
		return;
	} // respect a Site Icon if one is set.
	$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">'
	. '<rect width="48" height="48" rx="8" fill="#111418"/>'
	. '<path d="M8 33 L19 18 L26 27 L33 15 L40 33 Z" fill="#4A6D91"/>'
	. '<rect x="8" y="35" width="32" height="3.2" rx="1.2" fill="#6E8CAD"/>'
	. '</svg>';
	echo '<link rel="icon" href="data:image/svg+xml,' . rawurlencode( $svg ) . '">' . "\n";
}
add_action( 'wp_head', 'ironridge_forge_favicon', 2 );

/**
 * WooCommerce: swap the default content wrappers for the theme's container.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

function ironridge_forge_wc_wrapper_start() {
	echo '<div class="irf-main"><div class="irf-container"><main id="main" class="site-main irf-woocommerce">';
}
add_action( 'woocommerce_before_main_content', 'ironridge_forge_wc_wrapper_start', 10 );

function ironridge_forge_wc_wrapper_end() {
	echo '</main></div></div>';
}
add_action( 'woocommerce_after_main_content', 'ironridge_forge_wc_wrapper_end', 10 );

/**
 * Fallback menu when no primary menu is assigned.
 */
function ironridge_forge_primary_menu_fallback() {
	echo '<ul><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'ironridge-forge' ) . '</a></li></ul>';
}

/**
 * Body classes keyed to template.
 */
function ironridge_forge_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'irf-front';
	}
	if ( is_page() ) {
		$classes[] = 'irf-page';
	}
	if ( is_singular( 'post' ) ) {
		$classes[] = 'irf-single';
	}
	if ( is_archive() || is_home() || is_search() ) {
		$classes[] = 'irf-archive';
	}
	return $classes;
}
add_filter( 'body_class', 'ironridge_forge_body_classes' );
