<?php
/**
 * Home: case studies. Featured projects as large cards that stick under the
 * header and stack on top of each other while scrolling (CSS position:sticky);
 * motion.js ([data-stack]) shrinks and dims each card as the next one covers it.
 * Falls back to the latest projects when fewer than three are marked "Featured".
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
<section class="section home-cases" id="home-projects" aria-labelledby="home-projects-title">
	<div class="container">
		<div class="home-cases__head">
			<div class="home-cases__heading">
				<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_home_eyebrow( __( 'Featured work', 'mosinportfolio' ) ); ?></p>
				<h2 class="home-cases__title" id="home-projects-title" data-split="chars"><?php esc_html_e( 'Case studies', 'mosinportfolio' ); ?></h2>
			</div>
			<?php if ( $mosinportfolio_archive ) : ?>
				<div data-reveal>
					<?php
					mosinportfolio_cta_pair(
						'md',
						'',
						array(
							'label' => __( 'All projects', 'mosinportfolio' ),
							'url'   => $mosinportfolio_archive,
						)
					);
					?>
				</div>
			<?php endif; ?>
		</div>

		<ol class="case-stack list-reset" data-stack>
			<?php
			foreach ( $mosinportfolio_projects as $mosinportfolio_n => $mosinportfolio_project ) :
				$mosinportfolio_m     = mosinportfolio_project_meta( $mosinportfolio_project );
				$mosinportfolio_text  = '' !== $mosinportfolio_m['tagline'] ? $mosinportfolio_m['tagline'] : wp_trim_words( get_the_excerpt( $mosinportfolio_project ), 28 );
				$mosinportfolio_cats  = array_filter( array_merge( array_slice( wp_list_pluck( $mosinportfolio_m['types'], 'name' ), 0, 1 ), array_slice( $mosinportfolio_m['stack'], 0, 1 ) ) );
				$mosinportfolio_link  = get_permalink( $mosinportfolio_project );
				$mosinportfolio_style = '--i:' . (int) $mosinportfolio_n . ( $mosinportfolio_m['accent'] ? ';--accent:' . $mosinportfolio_m['accent'] : '' );
				?>
				<li class="case-stack__item" style="<?php echo esc_attr( $mosinportfolio_style ); ?>">
					<article class="case-card">
						<div class="case-card__media" data-cursor="<?php esc_attr_e( 'View', 'mosinportfolio' ); ?>">
							<?php
							if ( has_post_thumbnail( $mosinportfolio_project ) ) {
								echo get_the_post_thumbnail(
									$mosinportfolio_project,
									'mosinportfolio-wide',
									array(
										'sizes'   => '(min-width: 60em) 640px, 92vw',
										'alt'     => '',
										'loading' => 0 === $mosinportfolio_n ? 'eager' : 'lazy',
									)
								);
							} else {
								echo '<span class="case-card__placeholder"></span>';
							}
							?>
							<span class="case-card__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $mosinportfolio_n + 1 ) ); ?></span>
						</div>

						<div class="case-card__body">
							<?php if ( $mosinportfolio_m['year'] ) : ?>
								<span class="case-card__year"><?php echo esc_html( $mosinportfolio_m['year'] ); ?></span>
							<?php endif; ?>
							<h3 class="case-card__title"><a href="<?php echo esc_url( $mosinportfolio_link ); ?>"><?php echo esc_html( get_the_title( $mosinportfolio_project ) ); ?></a></h3>
							<?php if ( $mosinportfolio_cats ) : ?>
								<p class="case-card__cats"><?php echo esc_html( implode( ' · ', $mosinportfolio_cats ) ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $mosinportfolio_text ) : ?>
								<p class="case-card__text"><?php echo esc_html( $mosinportfolio_text ); ?></p>
							<?php endif; ?>
							<span class="case-card__cta" aria-hidden="true">
								<span class="case-card__orb"><?php mosinportfolio_icon( 'arrow-up-right' ); ?></span>
								<?php esc_html_e( 'View case study', 'mosinportfolio' ); ?>
							</span>
						</div>
					</article>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
