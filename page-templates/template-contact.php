<?php
/**
 * Template Name: Contact
 *
 * Page head (title, the page content as intro, availability), then the contact
 * details, socials and response time beside the Contact Form 7 form chosen in
 * Customize → Theme Options → Contact details, then the FAQ in <details>
 * (motion.js re-measures ScrollTrigger when one opens). Short texts and FAQ
 * items are the "Contact page" ACF fields (defaults in inc/pages.php). The
 * footer CTA band is hidden here.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'mosinportfolio_show_footer_cta', '__return_false' );

$mosinportfolio_contact = mosinportfolio_contact_info();
$mosinportfolio_form    = mosinportfolio_contact_form_html();

get_header();

while ( have_posts() ) :
	the_post();

	$mosinportfolio_faqs     = mosinportfolio_contact_faqs();
	$mosinportfolio_response = mosinportfolio_page_field( 'contact_response' );
	$mosinportfolio_intro    = trim( get_the_content() );
	?>
<main id="main" class="site-main contact-page">
	<header class="section page-head contact-head has-glow">
		<span class="glow glow--teal glow--float contact-head__glow" aria-hidden="true"></span>
		<div class="container">
			<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( get_the_title() ); ?></p>
			<h1 class="page-head__title" id="page-title" data-split="chars"><?php echo esc_html( mosinportfolio_page_field( 'contact_title' ) ); ?></h1>
			<div class="page-head__foot" data-reveal>
				<?php if ( '' !== $mosinportfolio_intro ) : ?>
					<div class="page-head__intro contact-head__intro"><?php the_content(); ?></div>
				<?php endif; ?>
				<?php mosinportfolio_availability_badge( 'contact-head__status' ); ?>
			</div>
		</div>
	</header>

	<section class="section section--flush-top contact-main" aria-label="<?php esc_attr_e( 'Get in touch', 'mosinportfolio' ); ?>">
		<div class="container contact-main__grid">
			<aside class="contact-details" aria-label="<?php esc_attr_e( 'Contact details', 'mosinportfolio' ); ?>">
				<ul class="contact-details__list list-reset" data-reveal="stagger">
					<?php if ( $mosinportfolio_contact['email'] ) : ?>
						<li class="contact-details__item">
							<span class="contact-details__label"><?php mosinportfolio_icon( 'mail' ); ?><?php esc_html_e( 'Email', 'mosinportfolio' ); ?></span>
							<a class="contact-details__value" href="<?php echo esc_url( 'mailto:' . $mosinportfolio_contact['email'] ); ?>"><?php echo esc_html( $mosinportfolio_contact['email'] ); ?></a>
						</li>
					<?php endif; ?>
					<?php if ( $mosinportfolio_contact['phone'] ) : ?>
						<li class="contact-details__item">
							<span class="contact-details__label"><?php mosinportfolio_icon( 'phone' ); ?><?php esc_html_e( 'Phone', 'mosinportfolio' ); ?></span>
							<a class="contact-details__value" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $mosinportfolio_contact['phone'] ) ); ?>"><?php echo esc_html( $mosinportfolio_contact['phone'] ); ?></a>
						</li>
					<?php endif; ?>
					<?php if ( $mosinportfolio_contact['location'] ) : ?>
						<li class="contact-details__item">
							<span class="contact-details__label"><?php mosinportfolio_icon( 'map-pin' ); ?><?php esc_html_e( 'Location', 'mosinportfolio' ); ?></span>
							<span class="contact-details__value contact-details__value--plain"><?php echo esc_html( $mosinportfolio_contact['location'] ); ?></span>
						</li>
					<?php endif; ?>
					<?php if ( mosinportfolio_has_social() ) : ?>
						<li class="contact-details__item">
							<span class="contact-details__label"><?php esc_html_e( 'Elsewhere', 'mosinportfolio' ); ?></span>
							<nav aria-label="<?php esc_attr_e( 'Social profiles', 'mosinportfolio' ); ?>"><?php mosinportfolio_social_nav( 'social' ); ?></nav>
						</li>
					<?php endif; ?>
				</ul>
				<?php if ( '' !== $mosinportfolio_response ) : ?>
					<p class="contact-details__note" data-reveal><span class="page-head__dot" aria-hidden="true"></span><?php echo esc_html( $mosinportfolio_response ); ?></p>
				<?php endif; ?>
			</aside>

			<div class="contact-form-card" data-reveal>
				<h2 class="contact-form-card__title" id="contact-form-title"><?php echo esc_html( mosinportfolio_page_field( 'contact_form_title' ) ); ?></h2>
				<?php if ( $mosinportfolio_form ) : ?>
					<?php echo $mosinportfolio_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Contact Form 7 output. ?>
				<?php elseif ( current_user_can( 'activate_plugins' ) ) : ?>
					<p class="notice"><?php esc_html_e( 'Activate Contact Form 7 and create a form to show it here (Customize → Theme Options → Contact details picks which one).', 'mosinportfolio' ); ?></p>
				<?php elseif ( $mosinportfolio_contact['email'] ) : ?>
					<p class="lede"><?php esc_html_e( 'Email me about your project:', 'mosinportfolio' ); ?> <a href="<?php echo esc_url( 'mailto:' . $mosinportfolio_contact['email'] ); ?>"><?php echo esc_html( $mosinportfolio_contact['email'] ); ?></a></p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( $mosinportfolio_faqs ) : ?>
		<section class="section contact-faq" aria-labelledby="contact-faq-title">
			<div class="container contact-faq__grid">
				<div class="section-head contact-faq__head">
					<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( __( 'FAQ', 'mosinportfolio' ) ); ?></p>
					<h2 class="section-head__title" id="contact-faq-title" data-split>
						<?php echo mosinportfolio_accent_text( mosinportfolio_page_field( 'contact_faq_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
					</h2>
					<?php if ( $mosinportfolio_contact['email'] ) : ?>
						<p class="section-head__lede" data-reveal>
							<?php esc_html_e( 'Something else on your mind?', 'mosinportfolio' ); ?>
							<a href="<?php echo esc_url( 'mailto:' . $mosinportfolio_contact['email'] ); ?>"><?php esc_html_e( 'Send me an email.', 'mosinportfolio' ); ?></a>
						</p>
					<?php endif; ?>
				</div>
				<div class="faq" data-reveal="stagger">
					<?php foreach ( $mosinportfolio_faqs as $mosinportfolio_i => $mosinportfolio_faq ) : ?>
						<details class="faq__item"<?php echo 0 === $mosinportfolio_i ? ' open' : ''; ?>>
							<summary class="faq__question">
								<span class="faq__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $mosinportfolio_i + 1 ) ); ?></span>
								<span class="faq__text"><?php echo esc_html( $mosinportfolio_faq[0] ); ?></span>
								<span class="faq__icon" aria-hidden="true"></span>
							</summary>
							<div class="faq__answer"><?php echo wp_kses_post( wpautop( esc_html( $mosinportfolio_faq[1] ) ) ); ?></div>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>
	<?php
endwhile;

get_footer();
