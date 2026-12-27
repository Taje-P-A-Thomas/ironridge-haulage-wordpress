<?php
/**
 * Page template.
 *
 * @package Ironridge_Forge
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="content-main" class="irf-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'irf-page-article' ); ?>>
			<div class="entry-content">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<div class="irf-container page-links">' . esc_html__( 'Pages:', 'ironridge-forge' ),
				'after'  => '</div>',
			)
		);
		?>
			</div>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			echo '<div class="irf-container">';
			comments_template();
			echo '</div>';
		}
	endwhile;
	?>
</main>
<?php
get_footer();
