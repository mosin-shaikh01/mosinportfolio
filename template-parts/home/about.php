<?php
/**
 * Home: about snippet. A large statement that reveals line by line, the short
 * bio, and links to the About page and the CV.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_title = mosinportfolio_home_text( 'about_title' );
$mosinportfolio_text  = mosinportfolio_home_text( 'about_text' );
if ( '' === $mosinportfolio_title && '' === $mosinportfolio_text ) {
	return;
}
$mosinportfolio_about = mosinportfolio_page_url( 'about' );
$mosinportfolio_cv    = mosinportfolio_cv();
?>
<section class="section home-about" id="home-about" aria-labelledby="home-about-title">
	<div class="container container--wide home-about__grid">
		<p class="eyebrow eyebrow--num home-about__eyebrow" data-reveal><?php mosinportfolio_numbered_eyebrow( __( 'About me', 'mosinportfolio' ) ); ?></p>

		<h2 class="home-about__title" id="home-about-title" data-split="lines">
			<?php echo mosinportfolio_accent_text( $mosinportfolio_title, 'home-about__accent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
		</h2>

		<div class="home-about__body">
			<?php if ( '' !== $mosinportfolio_text ) : ?>
				<div class="home-about__text" data-reveal>
					<?php echo wp_kses_post( wpautop( esc_html( $mosinportfolio_text ) ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $mosinportfolio_about || $mosinportfolio_cv ) : ?>
				<div class="cluster home-about__actions" data-reveal>
					<?php
					if ( $mosinportfolio_about ) {
						mosinportfolio_button( __( 'More about me', 'mosinportfolio' ), $mosinportfolio_about, array( 'icon' => 'arrow-up-right' ) );
					}
					if ( $mosinportfolio_cv ) {
						mosinportfolio_button(
							$mosinportfolio_cv['label'],
							$mosinportfolio_cv['url'],
							array(
								'variant' => 'ghost',
								'icon'    => 'arrow-down',
								'attrs'   => array( 'download' => '' ),
							)
						);
					}
					?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
