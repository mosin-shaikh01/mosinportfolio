<?php
/**
 * Single project: the case study.
 *
 * Layout follows the case-study page pattern: back link, category line, huge
 * title, tagline, a row of details (client, role, year, services, links), the
 * cover image, headline numbers, the story (a sticky label beside the
 * challenge, approach and result), the gallery, a linked testimonial, and
 * "More projects" with a "Next project" button.
 *
 * Fields: see acf-json/group_mosinportfolio_project.json. Every block is left
 * out when its field is empty.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$mosinportfolio_id      = get_the_ID();
	$mosinportfolio_m       = mosinportfolio_project_meta();
	$mosinportfolio_cats    = mosinportfolio_project_cats( $mosinportfolio_m );
	$mosinportfolio_stats   = mosinportfolio_project_stats();
	$mosinportfolio_gallery = mosinportfolio_project_gallery();
	$mosinportfolio_quotes  = mosinportfolio_get_testimonials( $mosinportfolio_id, 1 );
	$mosinportfolio_archive = get_post_type_archive_link( 'project' );
	$mosinportfolio_lead    = '' !== $mosinportfolio_m['tagline'] ? $mosinportfolio_m['tagline'] : ( has_excerpt() ? get_the_excerpt() : '' );
	$mosinportfolio_style   = $mosinportfolio_m['accent'] ? '--accent:' . $mosinportfolio_m['accent'] : '';

	$mosinportfolio_story = array_filter(
		array(
			__( 'The challenge', 'mosinportfolio' ) => mosinportfolio_rich_field( 'project_challenge' ),
			__( 'The approach', 'mosinportfolio' )  => mosinportfolio_rich_field( 'project_solution' ),
			__( 'The result', 'mosinportfolio' )    => mosinportfolio_rich_field( 'project_result' ),
		)
	);
	$mosinportfolio_body  = trim( (string) get_the_content() );

	$mosinportfolio_details = array_filter(
		array(
			__( 'Client', 'mosinportfolio' )   => $mosinportfolio_m['client'],
			__( 'Role', 'mosinportfolio' )     => $mosinportfolio_m['role'],
			__( 'Year', 'mosinportfolio' )     => $mosinportfolio_m['year'],
			__( 'Services', 'mosinportfolio' ) => implode( ' · ', wp_list_pluck( $mosinportfolio_m['types'], 'name' ) ),
		)
	);

	// "More projects": the next two in the archive order.
	$mosinportfolio_more = array();
	$mosinportfolio_next = mosinportfolio_next_project( $mosinportfolio_id );
	while ( $mosinportfolio_next && $mosinportfolio_next->ID !== $mosinportfolio_id && count( $mosinportfolio_more ) < 2 ) {
		$mosinportfolio_more[] = $mosinportfolio_next;
		$mosinportfolio_next   = mosinportfolio_next_project( $mosinportfolio_next );
	}
	?>
	<main id="main" class="site-main case-study"<?php echo $mosinportfolio_style ? ' style="' . esc_attr( $mosinportfolio_style ) . '"' : ''; ?>>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="section case-hero">
				<div class="container">
					<?php if ( $mosinportfolio_archive ) : ?>
						<a class="case-hero__back" href="<?php echo esc_url( $mosinportfolio_archive ); ?>" data-reveal="fade">
							<?php mosinportfolio_icon( 'arrow-left' ); ?>
							<?php esc_html_e( 'All work', 'mosinportfolio' ); ?>
						</a>
					<?php endif; ?>
					<?php if ( $mosinportfolio_cats ) : ?>
						<p class="case-hero__cats" data-reveal="fade"><?php echo esc_html( implode( ' · ', $mosinportfolio_cats ) ); ?></p>
					<?php endif; ?>
					<h1 class="case-hero__title" data-split="chars"><?php the_title(); ?></h1>
					<?php if ( '' !== $mosinportfolio_lead ) : ?>
						<p class="case-hero__lead" data-reveal data-reveal-delay="0.3"><?php echo esc_html( $mosinportfolio_lead ); ?></p>
					<?php endif; ?>

					<?php if ( $mosinportfolio_details || $mosinportfolio_m['url'] || $mosinportfolio_m['repo'] ) : ?>
						<div class="case-hero__details" data-reveal="stagger" data-reveal-delay="0.4">
							<?php if ( $mosinportfolio_details ) : ?>
								<dl class="case-details">
									<?php foreach ( $mosinportfolio_details as $mosinportfolio_label => $mosinportfolio_value ) : ?>
										<div class="case-details__item">
											<dt><?php echo esc_html( $mosinportfolio_label ); ?></dt>
											<dd><?php echo esc_html( $mosinportfolio_value ); ?></dd>
										</div>
									<?php endforeach; ?>
								</dl>
							<?php endif; ?>
							<?php if ( $mosinportfolio_m['url'] || $mosinportfolio_m['repo'] ) : ?>
								<div class="cluster case-hero__links">
									<?php
									if ( $mosinportfolio_m['url'] ) {
										mosinportfolio_button(
											__( 'Visit site', 'mosinportfolio' ),
											$mosinportfolio_m['url'],
											array(
												'icon'  => 'arrow-up-right',
												'attrs' => array(
													'target' => '_blank',
													'rel'    => 'noopener',
												),
											)
										);
									}
									if ( $mosinportfolio_m['repo'] ) {
										mosinportfolio_button(
											__( 'View code', 'mosinportfolio' ),
											$mosinportfolio_m['repo'],
											array(
												'variant' => 'outline',
												'icon'    => 'github',
												'attrs'   => array(
													'target' => '_blank',
													'rel'    => 'noopener',
												),
											)
										);
									}
									?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="container case-cover-wrap">
					<figure class="case-cover" data-clip="up">
						<?php
						the_post_thumbnail(
							'mosinportfolio-hero',
							array(
								'class'         => 'case-cover__img',
								'sizes'         => '(min-width: 80rem) 1232px, 94vw',
								'loading'       => 'eager',
								'fetchpriority' => 'high',
								'alt'           => '',
							)
						);
						?>
					</figure>
				</div>
			<?php endif; ?>

			<?php if ( $mosinportfolio_stats ) : ?>
				<section class="section case-stats" aria-label="<?php esc_attr_e( 'Results in numbers', 'mosinportfolio' ); ?>">
					<div class="container">
						<ul class="case-stats__list list-reset" data-reveal="stagger">
							<?php foreach ( $mosinportfolio_stats as $mosinportfolio_stat ) : ?>
								<li class="stat case-stats__item">
									<span class="stat__value"<?php echo is_numeric( $mosinportfolio_stat['value'] ) ? ' data-count="' . esc_attr( $mosinportfolio_stat['value'] ) . '"' : ''; ?>><?php echo esc_html( $mosinportfolio_stat['value'] ); ?></span>
									<span class="stat__label"><?php echo esc_html( $mosinportfolio_stat['label'] ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( $mosinportfolio_story || '' !== $mosinportfolio_body ) : ?>
				<section class="section case-story" aria-labelledby="case-story-title">
					<div class="container case-story__grid">
						<div class="case-story__aside">
							<div class="case-story__sticky">
								<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( __( 'Case study', 'mosinportfolio' ) ); ?></p>
								<h2 class="case-story__label" id="case-story-title" data-reveal><?php esc_html_e( 'The story behind the project', 'mosinportfolio' ); ?></h2>
								<?php if ( $mosinportfolio_m['stack'] ) : ?>
									<div class="case-story__stack" data-reveal>
										<p class="case-story__stack-title"><?php esc_html_e( 'Built with', 'mosinportfolio' ); ?></p>
										<ul class="tag-list">
											<?php foreach ( $mosinportfolio_m['stack'] as $mosinportfolio_skill ) : ?>
												<li><span class="tag"><?php echo esc_html( $mosinportfolio_skill ); ?></span></li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endif; ?>
							</div>
						</div>

						<div class="case-story__body">
							<?php if ( '' !== $mosinportfolio_body ) : ?>
								<div class="prose case-story__intro" data-reveal><?php the_content(); ?></div>
							<?php endif; ?>
							<?php foreach ( $mosinportfolio_story as $mosinportfolio_heading => $mosinportfolio_html ) : ?>
								<div class="case-story__block">
									<h3 class="case-story__heading" data-split><?php echo esc_html( $mosinportfolio_heading ); ?></h3>
									<div class="prose case-story__text" data-reveal><?php echo wp_kses_post( $mosinportfolio_html ); ?></div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( $mosinportfolio_gallery ) : ?>
				<section class="section section--flush-top case-gallery" aria-label="<?php esc_attr_e( 'Gallery', 'mosinportfolio' ); ?>">
					<div class="container">
						<ul class="case-gallery__grid list-reset<?php echo count( $mosinportfolio_gallery ) % 2 ? ' is-odd' : ''; ?>">
							<?php foreach ( $mosinportfolio_gallery as $mosinportfolio_n => $mosinportfolio_img ) : ?>
								<li class="case-gallery__item">
									<figure class="case-gallery__frame" data-clip="<?php echo 0 === $mosinportfolio_n % 2 ? 'up' : 'down'; ?>">
										<?php
										echo wp_get_attachment_image(
											$mosinportfolio_img,
											'mosinportfolio-wide',
											false,
											array(
												'sizes'   => '(min-width: 60em) 50vw, 94vw',
												'loading' => 'lazy',
											)
										);
										$mosinportfolio_caption = wp_get_attachment_caption( $mosinportfolio_img );
										if ( $mosinportfolio_caption ) {
											echo '<figcaption class="case-gallery__caption">' . esc_html( $mosinportfolio_caption ) . '</figcaption>';
										}
										?>
									</figure>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</section>
			<?php endif; ?>

			<?php
			if ( $mosinportfolio_quotes ) :
				$mosinportfolio_q = mosinportfolio_testimonial_meta( $mosinportfolio_quotes[0] );
				?>
				<section class="section section--flush-top case-quote" aria-label="<?php esc_attr_e( 'Client feedback', 'mosinportfolio' ); ?>">
					<div class="container">
						<figure class="card quote-card case-quote__card" data-reveal>
							<span class="home-testimonials__mark" aria-hidden="true">&ldquo;</span>
							<blockquote class="quote-card__text"><?php echo wp_kses_post( wpautop( $mosinportfolio_quotes[0]->post_content ) ); ?></blockquote>
							<figcaption class="quote-card__author">
								<span class="quote-card__avatar quote-card__avatar--initial" aria-hidden="true"><?php echo esc_html( function_exists( 'mb_substr' ) ? mb_substr( $mosinportfolio_q['name'], 0, 1 ) : substr( $mosinportfolio_q['name'], 0, 1 ) ); ?></span>
								<span>
									<span class="quote-card__name"><?php echo esc_html( $mosinportfolio_q['name'] ); ?></span>
									<?php if ( $mosinportfolio_q['byline'] ) : ?>
										<span class="quote-card__role"><?php echo esc_html( $mosinportfolio_q['byline'] ); ?></span>
									<?php endif; ?>
								</span>
							</figcaption>
						</figure>
					</div>
				</section>
			<?php endif; ?>
		</article>

		<?php if ( $mosinportfolio_more ) : ?>
			<section class="section case-more" aria-labelledby="case-more-title">
				<div class="container">
					<div class="home-cases__head">
						<h2 class="home-cases__title" id="case-more-title" data-split="chars"><?php esc_html_e( 'More projects', 'mosinportfolio' ); ?></h2>
						<div data-reveal>
							<?php
							mosinportfolio_cta_pair(
								'md',
								'',
								array(
									'label' => __( 'Next project', 'mosinportfolio' ),
									'url'   => get_permalink( $mosinportfolio_more[0] ),
								)
							);
							?>
						</div>
					</div>
					<ul class="project-grid list-reset" data-reveal="stagger">
						<?php
						global $post;
						foreach ( $mosinportfolio_more as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- restored below.
							setup_postdata( $post );
							?>
							<li class="project-grid__item"><?php get_template_part( 'template-parts/cards/project-card' ); ?></li>
						<?php endforeach; ?>
						<?php wp_reset_postdata(); ?>
					</ul>
				</div>
			</section>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer();
