<?php
/**
 * 404 template.
 *
 * @package Ironridge_Forge
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="content-main" class="irf-main">
	<div class="irf-container irf-read" style="text-align:center;padding-block:40px;">
		<span class="irf-eyebrow"><?php esc_html_e( 'Error 404', 'ironridge-forge' ); ?></span>
		<h1><?php esc_html_e( 'This page has wandered off.', 'ironridge-forge' ); ?></h1>
		<p><?php esc_html_e( 'The page you were looking for is not here. Try a search or head back home.', 'ironridge-forge' ); ?></p>
		<?php get_search_form(); ?>
		<p style="margin-top:1.4em;"><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'ironridge-forge' ); ?></a></p>
	</div>
</main>
<?php
get_footer();
