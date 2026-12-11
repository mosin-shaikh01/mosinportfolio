<?php
/**
 * Home: featured projects. A row that is pinned and scrolled sideways on
 * desktop (motion.js, [data-horizontal]) and a swipeable scroll-snap row
 * everywhere else. Falls back to the latest projects when fewer than three are
 * marked "Featured".
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_projects = mosinportfolio_get_projects(
	array(
		'featured' => true,
		'number'   => 6,
	)
);
if ( count( $mosinportfolio_projects ) < 3 ) {
	$mosinportfolio_projects = mosinportfolio_get_projects( array( 'number' => 6 ) );
}
if ( ! $mosinportfolio_projects ) {
	return;
}
$mosinportfolio_archive = get_post_type_archive_link( 'project' );
?>
<section class="home-projects" id="home-projects" aria-labelledby="home-projects-title" data-horizontal>
	<div class="home-projects__pin">
		<div class="container container--wide">
			<div class="section-head section-head--split home-projects__head">
				<p class="eyebrow" data-reveal><?php esc_html_e( 'Selected work', 'mosinportfolio' ); ?></p>
				<h2 class="section-head__title" id="home-projects-title" data-split>
					<?php echo mosinportfolio_accent_text( __( 'Projects I’m *proud* of', 'mosinportfolio' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
				</h2>
				<div class="section-head__aside" data-reveal>
					<p class="section-head__lede"><?php esc_html_e( 'Custom themes, stores and interactive sites, each built by hand from the first line of code.', 'mosinportfolio' ); ?></p>
				</div>
			</div>
		</div>

		<div class="home-projects__viewport" data-lenis-prevent-horizontal>
			<ul class="home-projects__track list-reset" data-horizontal-track>
				<?php
				global $post;
				foreach ( $mosinportfolio_projects as $mosinportfolio_n => $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- restored below.
					setup_postdata( $post );
					?>
					<li class="home-projects__item">
						<?php
						get_template_part(
							'template-parts/cards/project-card',
							null,
							array(
								'num'   => $mosinportfolio_n + 1,
								'sizes' => '(min-width: 60em) 50vw, 85vw',
							)
						);
						?>
					</li>
				<?php endforeach; ?>
				<?php wp_reset_postdata(); ?>

				<?php if ( $mosinportfolio_archive ) : ?>
					<li class="home-projects__item home-projects__item--more">
						<a class="home-projects__more" href="<?php echo esc_url( $mosinportfolio_archive ); ?>" data-cursor="<?php esc_attr_e( 'Open', 'mosinportfolio' ); ?>">
							<span class="home-projects__more-label"><?php esc_html_e( 'See all', 'mosinportfolio' ); ?> <span class="text-gradient"><?php esc_html_e( 'projects', 'mosinportfolio' ); ?></span></span>
							<span class="home-projects__orb" aria-hidden="true"><?php mosinportfolio_icon( 'arrow-up-right' ); ?></span>
						</a>
					</li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
</section>
