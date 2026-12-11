<?php
/**
 * Site footer: an inset panel with the closing call to action, three link
 * columns and a bottom bar.
 *
 * Hide the call to action on a template with:
 * add_filter( 'mosinportfolio_show_footer_cta', '__return_false' ).
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_contact = mosinportfolio_contact_info();
$mosinportfolio_name    = get_bloginfo( 'name', 'display' );
?>

<footer class="site-footer" id="site-footer">
	<div class="site-footer__panel">
		<span class="glow glow--amber site-footer__glow" aria-hidden="true"></span>

		<?php if ( apply_filters( 'mosinportfolio_show_footer_cta', true ) ) : ?>
			<section class="footer-cta" aria-labelledby="footer-cta-title">
				<p class="eyebrow footer-cta__eyebrow" data-reveal><?php esc_html_e( 'Have a project in mind?', 'mosinportfolio' ); ?></p>
				<h2 class="footer-cta__title" id="footer-cta-title" data-split="chars">
					<?php esc_html_e( 'Let’s work', 'mosinportfolio' ); ?> <span class="footer-cta__accent"><?php esc_html_e( 'together.', 'mosinportfolio' ); ?></span>
				</h2>
				<div class="footer-cta__actions" data-reveal>
					<?php mosinportfolio_cta_pair( 'lg' ); ?>
					<?php if ( $mosinportfolio_contact['email'] ) : ?>
						<a class="footer-cta__email" href="<?php echo esc_url( 'mailto:' . $mosinportfolio_contact['email'] ); ?>"><?php echo esc_html( $mosinportfolio_contact['email'] ); ?></a>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<div class="footer-main">
			<div class="footer-col">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php else : ?>
					<nav class="widget" aria-labelledby="footer-explore">
						<h2 class="widget__title footer__heading" id="footer-explore"><?php esc_html_e( 'Explore', 'mosinportfolio' ); ?></h2>
						<?php mosinportfolio_nav_menu( has_nav_menu( 'footer' ) ? 'footer' : 'primary', 'plain', array( 'depth' => 1 ) ); ?>
					</nav>
				<?php endif; ?>
			</div>

			<div class="footer-col footer-col--center">
				<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				<?php else : ?>
					<section class="widget" aria-labelledby="footer-contact">
						<h2 class="widget__title footer__heading" id="footer-contact"><?php esc_html_e( 'Contact', 'mosinportfolio' ); ?></h2>
						<ul class="footer-contact list-reset">
							<?php if ( mosinportfolio_availability() ) : ?>
								<li><?php mosinportfolio_availability_badge(); ?></li>
							<?php endif; ?>
							<?php if ( $mosinportfolio_contact['email'] ) : ?>
								<li><a href="<?php echo esc_url( 'mailto:' . $mosinportfolio_contact['email'] ); ?>"><?php echo esc_html( $mosinportfolio_contact['email'] ); ?></a></li>
							<?php endif; ?>
							<?php if ( $mosinportfolio_contact['phone'] ) : ?>
								<li><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $mosinportfolio_contact['phone'] ) ); ?>"><?php echo esc_html( $mosinportfolio_contact['phone'] ); ?></a></li>
							<?php endif; ?>
							<?php if ( $mosinportfolio_contact['location'] ) : ?>
								<li class="footer-contact__location"><?php echo esc_html( $mosinportfolio_contact['location'] ); ?></li>
							<?php endif; ?>
						</ul>
					</section>
				<?php endif; ?>
			</div>

			<div class="footer-col footer-col--end">
				<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
					<?php dynamic_sidebar( 'footer-3' ); ?>
				<?php elseif ( mosinportfolio_has_social() ) : ?>
					<nav class="widget" aria-labelledby="footer-social">
						<h2 class="widget__title footer__heading" id="footer-social"><?php esc_html_e( 'Social', 'mosinportfolio' ); ?></h2>
						<?php mosinportfolio_social_nav( 'plain' ); ?>
					</nav>
				<?php endif; ?>
			</div>
		</div>

		<div class="footer-bottom">
			<p class="footer-bottom__copy">
				&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $mosinportfolio_name ); ?>. <?php esc_html_e( 'All rights reserved.', 'mosinportfolio' ); ?>
			</p>
			<?php if ( has_nav_menu( 'footer' ) && is_active_sidebar( 'footer-1' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Footer', 'mosinportfolio' ); ?>">
					<?php mosinportfolio_nav_menu( 'footer', 'plain', array( 'menu_class' => 'menu menu--inline' ) ); ?>
				</nav>
			<?php endif; ?>
			<a class="back-to-top" href="#page" data-back-to-top>
				<?php esc_html_e( 'Back to top', 'mosinportfolio' ); ?>
				<span class="back-to-top__icon" aria-hidden="true"><?php mosinportfolio_icon( 'arrow-up' ); ?></span>
			</a>
		</div>
	</div>
</footer>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
