<?php
/**
 * 404: a huge outlined number, a way home, search, and the work and blog links.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<section class="error-404 has-glow" aria-labelledby="error-title">
		<span class="glow glow--teal glow--float error-404__glow error-404__glow--a" aria-hidden="true"></span>
		<span class="glow glow--amber glow--float error-404__glow error-404__glow--b" aria-hidden="true"></span>
		<div class="container error-404__inner">
			<p class="error-404__code text-outline" aria-hidden="true" data-reveal="scale">404</p>
			<p class="eyebrow" data-reveal><?php esc_html_e( 'Page not found', 'mosinportfolio' ); ?></p>
			<h1 class="error-404__title" id="error-title" data-split="words">
				<?php echo mosinportfolio_accent_text( __( 'Lost in the *scroll*', 'mosinportfolio' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
			</h1>
			<p class="lede" data-reveal data-reveal-delay="0.2"><?php esc_html_e( 'The link may be broken or the page may have moved. Try a search, or head back to somewhere familiar.', 'mosinportfolio' ); ?></p>
			<div class="error-404__search" data-reveal data-reveal-delay="0.25"><?php get_search_form(); ?></div>
			<div class="cluster error-404__actions" data-reveal data-reveal-delay="0.3">
				<?php
				mosinportfolio_cta_pair(
					'md',
					'',
					array(
						'label' => __( 'Back to home', 'mosinportfolio' ),
						'url'   => home_url( '/' ),
					)
				);
				$mosinportfolio_work = get_post_type_archive_link( 'project' );
				if ( $mosinportfolio_work ) {
					mosinportfolio_button( __( 'See my work', 'mosinportfolio' ), $mosinportfolio_work, array( 'variant' => 'outline' ) );
				}
				mosinportfolio_button(
					__( 'Read the journal', 'mosinportfolio' ),
					mosinportfolio_posts_url(),
					array(
						'variant' => 'ghost',
						'icon'    => 'arrow-right',
					)
				);
				?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
