<?php
/**
 * Home: testimonials (the "testimonial" post type, in menu order). The first
 * quote is shown large; the next two sit side by side below it.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_quotes = mosinportfolio_get_testimonials( 0, 3 );
if ( ! $mosinportfolio_quotes ) {
	return;
}
?>
<section class="section home-testimonials" id="home-testimonials" aria-labelledby="home-testimonials-title">
	<div class="container container--wide">
		<div class="section-head section-head--center">
			<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( __( 'Kind words', 'mosinportfolio' ) ); ?></p>
			<h2 class="section-head__title" id="home-testimonials-title" data-split>
				<?php echo mosinportfolio_accent_text( __( 'What clients *say*', 'mosinportfolio' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
			</h2>
		</div>

		<div class="home-testimonials__grid" data-reveal="stagger">
			<?php
			foreach ( $mosinportfolio_quotes as $mosinportfolio_i => $mosinportfolio_quote ) :
				$mosinportfolio_m       = mosinportfolio_testimonial_meta( $mosinportfolio_quote );
				$mosinportfolio_project = $mosinportfolio_m['project'] ? get_post( $mosinportfolio_m['project'] ) : null;
				$mosinportfolio_name    = $mosinportfolio_m['name'];
				?>
				<figure class="card quote-card home-testimonials__card<?php echo 0 === $mosinportfolio_i ? ' home-testimonials__card--lead' : ''; ?>">
					<span class="home-testimonials__mark" aria-hidden="true">&ldquo;</span>
					<blockquote class="quote-card__text"><?php echo wp_kses_post( wpautop( $mosinportfolio_quote->post_content ) ); ?></blockquote>
					<figcaption class="quote-card__author">
						<?php if ( has_post_thumbnail( $mosinportfolio_quote ) ) : ?>
							<?php
							echo get_the_post_thumbnail(
								$mosinportfolio_quote,
								'thumbnail',
								array(
									'class'   => 'quote-card__avatar',
									'alt'     => '',
									'loading' => 'lazy',
								)
							);
							?>
						<?php else : ?>
							<span class="quote-card__avatar quote-card__avatar--initial" aria-hidden="true"><?php echo esc_html( function_exists( 'mb_substr' ) ? mb_substr( $mosinportfolio_name, 0, 1 ) : substr( $mosinportfolio_name, 0, 1 ) ); ?></span>
						<?php endif; ?>
						<span>
							<span class="quote-card__name">
								<?php if ( $mosinportfolio_m['url'] ) : ?>
									<a href="<?php echo esc_url( $mosinportfolio_m['url'] ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $mosinportfolio_name ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $mosinportfolio_name ); ?>
								<?php endif; ?>
							</span>
							<?php if ( $mosinportfolio_m['byline'] ) : ?>
								<span class="quote-card__role"><?php echo esc_html( $mosinportfolio_m['byline'] ); ?></span>
							<?php endif; ?>
						</span>
						<?php if ( $mosinportfolio_project && 'publish' === $mosinportfolio_project->post_status ) : ?>
							<a class="tag home-testimonials__project" href="<?php echo esc_url( get_permalink( $mosinportfolio_project ) ); ?>">
								<?php echo esc_html( get_the_title( $mosinportfolio_project ) ); ?>
							</a>
						<?php endif; ?>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
