<?php
/**
 * Home: contact call to action. Replaces the footer's "Let's work together"
 * band on the home page (front-page.php switches that off).
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_contact = mosinportfolio_contact_info();
$mosinportfolio_cv      = mosinportfolio_cv();
?>
<section class="section home-contact" id="home-contact" aria-labelledby="home-contact-title">
	<div class="container container--wide">
		<div class="home-contact__panel has-glow">
			<span class="glow glow--teal glow--float home-contact__glow home-contact__glow--a" aria-hidden="true"></span>
			<span class="glow glow--amber glow--float home-contact__glow home-contact__glow--b" aria-hidden="true"></span>
			<div class="home-contact__grid bg-grid" aria-hidden="true"></div>

			<div class="home-contact__main">
				<?php mosinportfolio_availability_badge( 'home-contact__status' ); ?>
				<h2 class="home-contact__title" id="home-contact-title" data-split="words">
					<?php echo mosinportfolio_accent_text( __( 'Have an idea? Let’s *build it* together.', 'mosinportfolio' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
				</h2>
				<p class="lede home-contact__text" data-reveal><?php esc_html_e( 'Tell me about your project, timeline and budget. I usually reply within one working day.', 'mosinportfolio' ); ?></p>
				<div class="cluster home-contact__actions" data-reveal>
					<?php
					mosinportfolio_cta_pair( 'lg' );
					if ( $mosinportfolio_cv ) {
						mosinportfolio_button(
							$mosinportfolio_cv['label'],
							$mosinportfolio_cv['url'],
							array(
								'variant' => 'outline',
								'size'    => 'lg',
								'icon'    => 'arrow-down',
								'attrs'   => array( 'download' => '' ),
							)
						);
					}
					?>
				</div>
			</div>

			<ul class="home-contact__list list-reset" data-reveal="stagger">
				<?php if ( $mosinportfolio_contact['email'] ) : ?>
					<li class="home-contact__item">
						<span class="home-contact__icon" aria-hidden="true"><?php mosinportfolio_icon( 'mail' ); ?></span>
						<span class="home-contact__label"><?php esc_html_e( 'Email', 'mosinportfolio' ); ?></span>
						<a class="home-contact__value" href="<?php echo esc_url( 'mailto:' . $mosinportfolio_contact['email'] ); ?>"><?php echo esc_html( $mosinportfolio_contact['email'] ); ?></a>
					</li>
				<?php endif; ?>
				<?php if ( $mosinportfolio_contact['phone'] ) : ?>
					<li class="home-contact__item">
						<span class="home-contact__icon" aria-hidden="true"><?php mosinportfolio_icon( 'phone' ); ?></span>
						<span class="home-contact__label"><?php esc_html_e( 'Phone', 'mosinportfolio' ); ?></span>
						<a class="home-contact__value" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $mosinportfolio_contact['phone'] ) ); ?>"><?php echo esc_html( $mosinportfolio_contact['phone'] ); ?></a>
					</li>
				<?php endif; ?>
				<?php if ( $mosinportfolio_contact['location'] ) : ?>
					<li class="home-contact__item">
						<span class="home-contact__icon" aria-hidden="true"><?php mosinportfolio_icon( 'map-pin' ); ?></span>
						<span class="home-contact__label"><?php esc_html_e( 'Location', 'mosinportfolio' ); ?></span>
						<span class="home-contact__value"><?php echo esc_html( $mosinportfolio_contact['location'] ); ?></span>
					</li>
				<?php endif; ?>
				<?php if ( mosinportfolio_has_social() ) : ?>
					<li class="home-contact__item home-contact__item--social">
						<span class="home-contact__label"><?php esc_html_e( 'Elsewhere', 'mosinportfolio' ); ?></span>
						<nav aria-label="<?php esc_attr_e( 'Social profiles', 'mosinportfolio' ); ?>"><?php mosinportfolio_social_nav( 'social-text' ); ?></nav>
					</li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
</section>
