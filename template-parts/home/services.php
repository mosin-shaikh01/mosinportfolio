<?php
/**
 * Home: services (the "service" post type, in menu order).
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_services = mosinportfolio_get_services();
if ( ! $mosinportfolio_services ) {
	return;
}
?>
<section class="section home-services has-glow" id="home-services" aria-labelledby="home-services-title">
	<span class="glow glow--brand home-services__glow" aria-hidden="true"></span>
	<div class="container container--wide">
		<div class="section-head section-head--split">
			<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( __( 'Services', 'mosinportfolio' ) ); ?></p>
			<h2 class="section-head__title" id="home-services-title" data-split>
				<?php echo mosinportfolio_accent_text( __( 'How I can *help*', 'mosinportfolio' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
			</h2>
			<div class="section-head__aside" data-reveal>
				<p class="section-head__lede"><?php esc_html_e( 'From a single landing page to a full store: built by hand, tested properly and handed over with care.', 'mosinportfolio' ); ?></p>
			</div>
		</div>

		<ul class="home-services__grid list-reset" data-reveal="stagger">
			<?php
			foreach ( $mosinportfolio_services as $mosinportfolio_i => $mosinportfolio_service ) :
				$mosinportfolio_m   = mosinportfolio_service_meta( $mosinportfolio_service );
				$mosinportfolio_i   = sprintf( '%02d', $mosinportfolio_i + 1 );
				$mosinportfolio_svg = mosinportfolio_get_icon( $mosinportfolio_m['icon'] );
				$mosinportfolio_svg = $mosinportfolio_svg ? $mosinportfolio_svg : mosinportfolio_get_icon( 'code' );
				?>
				<li class="card card--glow service-card">
					<div class="service-card__top">
						<span class="card__icon"><?php echo $mosinportfolio_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<span class="card__index"><?php echo esc_html( $mosinportfolio_i ); ?></span>
					</div>
					<h3 class="card__title"><?php echo esc_html( get_the_title( $mosinportfolio_service ) ); ?></h3>
					<?php if ( $mosinportfolio_m['summary'] ) : ?>
						<p class="card__text"><?php echo esc_html( $mosinportfolio_m['summary'] ); ?></p>
					<?php endif; ?>
					<?php if ( $mosinportfolio_m['deliverables'] ) : ?>
						<ul class="service-card__list list-reset">
							<?php foreach ( $mosinportfolio_m['deliverables'] as $mosinportfolio_line ) : ?>
								<li><?php mosinportfolio_icon( 'check' ); ?><?php echo esc_html( $mosinportfolio_line ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
