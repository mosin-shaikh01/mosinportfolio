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
					<div data-reveal><?php mosinportfolio_button( __( 'Full story', 'mosinportfolio' ), $mosinportfolio_about, array( 'variant' => 'ghost', 'icon' => 'arrow-right' ) ); ?></div>
				<?php endif; ?>
			</div>
		</div>

		<div class="timeline" data-scrub-root>
			<span class="timeline__rail" aria-hidden="true"><span class="timeline__fill" data-scrub-line="y"></span></span>
			<ol class="timeline__list list-reset">
				<?php
				foreach ( $mosinportfolio_jobs as $mosinportfolio_job ) :
					$mosinportfolio_m    = mosinportfolio_experience_meta( $mosinportfolio_job );
					$mosinportfolio_info = array_filter( array( $mosinportfolio_m['type_label'], $mosinportfolio_m['location'] ) );
					?>
					<li class="timeline__item<?php echo $mosinportfolio_m['current'] ? ' is-current' : ''; ?>" data-reveal data-scrub-step>
						<span class="timeline__dot" aria-hidden="true"></span>
						<p class="timeline__dates">
							<?php echo esc_html( $mosinportfolio_m['dates'] ); ?>
							<?php if ( $mosinportfolio_m['current'] ) : ?>
								<span class="tag tag--accent timeline__now"><?php esc_html_e( 'Now', 'mosinportfolio' ); ?></span>
							<?php endif; ?>
						</p>
						<h3 class="timeline__title"><?php echo esc_html( get_the_title( $mosinportfolio_job ) ); ?></h3>
						<?php if ( $mosinportfolio_m['company'] ) : ?>
							<p class="timeline__company">
								<?php if ( $mosinportfolio_m['company_url'] ) : ?>
									<a href="<?php echo esc_url( $mosinportfolio_m['company_url'] ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $mosinportfolio_m['company'] ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'mosinportfolio' ); ?></span></a>
								<?php else : ?>
									<?php echo esc_html( $mosinportfolio_m['company'] ); ?>
								<?php endif; ?>
								<?php if ( $mosinportfolio_info ) : ?>
									<span class="timeline__info"><?php echo esc_html( implode( ' · ', $mosinportfolio_info ) ); ?></span>
								<?php endif; ?>
							</p>
						<?php endif; ?>
						<?php if ( $mosinportfolio_m['highlights'] ) : ?>
							<ul class="timeline__highlights">
								<?php foreach ( $mosinportfolio_m['highlights'] as $mosinportfolio_line ) : ?>
									<li><?php echo esc_html( $mosinportfolio_line ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( $mosinportfolio_m['skills'] ) : ?>
							<ul class="tag-list timeline__skills" aria-label="<?php esc_attr_e( 'Tools used', 'mosinportfolio' ); ?>">
								<?php foreach ( array_slice( $mosinportfolio_m['skills'], 0, 5 ) as $mosinportfolio_skill ) : ?>
									<li><span class="tag"><?php echo esc_html( $mosinportfolio_skill ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>
