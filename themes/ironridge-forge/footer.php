<?php
/**
 * Footer template.
 *
 * @package Ironridge_Forge
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</div><!-- #content -->

	<footer class="irf-footer" role="contentinfo">
		<div class="irf-container irf-footer-top">
			<div class="irf-footer-about">
				<div class="irf-brand">
					<span class="irf-mark" aria-hidden="true">
						<svg width="38" height="38" viewBox="0 0 48 48" role="img" focusable="false">
							<rect width="48" height="48" rx="9" fill="#4A6D91"></rect>
							<path d="M8 33 L19 18 L26 27 L33 15 L40 33 Z" fill="#ffffff"></path>
							<rect x="8" y="35" width="32" height="3.2" rx="1.2" fill="#C9D6E3"></rect>
						</svg>
					</span>
					<span class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></span>
				</div>
				<?php $ironridge_forge_tagline = get_bloginfo( 'description', 'display' ); ?>
				<p class="irf-footer-tagline"><?php echo $ironridge_forge_tagline ? esc_html( $ironridge_forge_tagline ) : esc_html__( 'Trucking and vehicle rentals across Jamaica, island-wide.', 'ironridge-forge' ); ?></p>
				<?php
				if ( is_active_sidebar( 'footer-1' ) ) {
					dynamic_sidebar( 'footer-1' );
				}
				?>
			</div>

			<div class="irf-footer-col">
				<h3 class="widget-title"><?php esc_html_e( 'Menu', 'ironridge-forge' ); ?></h3>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'irf-footer-menu',
							'depth'          => 1,
						)
					);
				} elseif ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'irf-footer-menu',
							'depth'          => 1,
						)
					);
				} elseif ( is_active_sidebar( 'footer-2' ) ) {
					dynamic_sidebar( 'footer-2' );
				}
				?>
			</div>

			<div class="irf-footer-col">
				<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
					<?php dynamic_sidebar( 'footer-3' ); ?>
				<?php else : ?>
					<h3 class="widget-title"><?php esc_html_e( 'Accepted payments', 'ironridge-forge' ); ?></h3>
					<ul class="irf-pay">
						<li>Visa</li>
						<li>Mastercard</li>
						<li>PayPal</li>
					</ul>
				<?php endif; ?>
			</div>
		</div>

		<div class="irf-footer-bottom irf-container">
			<span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> &middot; <?php esc_html_e( 'Designed and Developed by Tajé Pierre André Thomas', 'ironridge-forge' ); ?></span>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
