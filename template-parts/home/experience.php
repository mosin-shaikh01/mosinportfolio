<?php
/**
 * Home: work experience timeline. The heading sticks on the left (desktop)
 * while the entries scroll past; the rail fills in with the scroll
 * (motion.js, [data-scrub-line="y"]).
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_jobs = mosinportfolio_get_experience( 'work' );
if ( ! $mosinportfolio_jobs ) {
	return;
}
$mosinportfolio_years = mosinportfolio_years_of_experience();
$mosinportfolio_about = mosinportfolio_page_url( 'about' );
?>
<section class="section home-experience" id="home-experience" aria-labelledby="home-experience-title">
	<div class="container container--wide home-experience__grid">
		<div class="home-experience__head">
			<div class="section-head">
				<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( __( 'Experience', 'mosinportfolio' ) ); ?></p>
				<h2 class="section-head__title" id="home-experience-title" data-split>
					<?php echo mosinportfolio_accent_text( __( 'Where I’ve *been building*', 'mosinportfolio' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
				</h2>
				<?php if ( $mosinportfolio_years ) : ?>
					<p class="section-head__lede" data-reveal>
						<?php
						printf(
							/* translators: %s: number of years. */
							esc_html( _n( '%s year of shipping websites for studios, brands and small businesses.', '%s years of shipping websites for studios, brands and small businesses.', $mosinportfolio_years, 'mosinportfolio' ) ),
							esc_html( number_format_i18n( $mosinportfolio_years ) . '+' )
						);
						?>
					</p>
				<?php endif; ?>
				<?php if ( $mosinportfolio_about ) : ?>
					<div data-reveal>
					<?php
					mosinportfolio_button(
						__( 'Full story', 'mosinportfolio' ),
						$mosinportfolio_about,
						array(
							'variant' => 'ghost',
							'icon'    => 'arrow-right',
						)
					);
					?>
										</div>
				<?php endif; ?>
			</div>
		</div>

		<?php get_template_part( 'template-parts/timeline', null, array( 'entries' => $mosinportfolio_jobs ) ); ?>
	</div>
</section>
