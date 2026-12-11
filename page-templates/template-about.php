<?php
/**
 * Template Name: About
 *
 * Page head (title, intro, years + projects, calls to action), the story (the
 * page content beside the portrait), skills by group with optional level bars,
 * the work timeline, education and the CV download. Short texts are the
 * "About page" ACF fields (defaults in inc/pages.php); skills, jobs and
 * education come from their own screens. Each section is left out when it has
 * nothing to show. The footer CTA band stays on.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$mosinportfolio_portrait = mosinportfolio_portrait_id();
	$mosinportfolio_years    = mosinportfolio_years_of_experience();
	$mosinportfolio_projects = (int) wp_count_posts( 'project' )->publish;
	$mosinportfolio_groups   = mosinportfolio_get_skills_by_group();
	$mosinportfolio_jobs     = mosinportfolio_get_experience( 'work' );
	$mosinportfolio_school   = mosinportfolio_get_experience( 'education' );
	$mosinportfolio_cv       = mosinportfolio_cv();
	$mosinportfolio_story    = trim( get_the_content() );
	$mosinportfolio_work_url = get_post_type_archive_link( 'project' );

	$mosinportfolio_stats = array();
	if ( $mosinportfolio_years ) {
		$mosinportfolio_stats[] = array( $mosinportfolio_years, _n( 'Year building', 'Years building', $mosinportfolio_years, 'mosinportfolio' ) );
	}
	if ( $mosinportfolio_projects ) {
		$mosinportfolio_stats[] = array( $mosinportfolio_projects, _n( 'Project shipped', 'Projects shipped', $mosinportfolio_projects, 'mosinportfolio' ) );
	}

	/**
	 * Echo the CV button (outline, download).
	 *
	 * @param array|null $cv   Result of mosinportfolio_cv().
	 * @param string     $size Button size.
	 */
	$mosinportfolio_cv_button = static function ( $cv, $size = 'md' ) {
		if ( ! $cv ) {
			return;
		}
		mosinportfolio_button(
			$cv['label'],
			$cv['url'],
			array(
				'variant' => 'outline',
				'size'    => $size,
				'icon'    => 'arrow-down',
				'attrs'   => array( 'download' => '' ),
			)
		);
	};
	?>
<main id="main" class="site-main about-page">
	<header class="section page-head about-head">
		<div class="container">
			<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( get_the_title() ); ?></p>
			<h1 class="page-head__title" id="page-title" data-split="chars"><?php echo esc_html( mosinportfolio_page_field( 'about_title' ) ); ?></h1>
			<div class="page-head__foot about-head__foot" data-reveal>
				<p class="page-head__intro"><?php echo esc_html( mosinportfolio_page_field( 'about_intro' ) ); ?></p>
				<?php if ( $mosinportfolio_stats ) : ?>
					<dl class="about-head__stats">
						<?php foreach ( $mosinportfolio_stats as $mosinportfolio_stat ) : ?>
							<div class="about-head__stat">
								<dt class="about-head__stat-label"><?php echo esc_html( $mosinportfolio_stat[1] ); ?></dt>
								<dd class="about-head__stat-value"><span data-count="<?php echo esc_attr( $mosinportfolio_stat[0] ); ?>"><?php echo esc_html( $mosinportfolio_stat[0] ); ?></span>+</dd>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
				<div class="cluster about-head__actions">
					<?php
					mosinportfolio_cta_pair( 'md' );
					if ( $mosinportfolio_work_url ) {
						mosinportfolio_button(
							__( 'See my work', 'mosinportfolio' ),
							$mosinportfolio_work_url,
							array(
								'variant' => 'ghost',
								'icon'    => 'arrow-right',
							)
						);
					}
					?>
				</div>
			</div>
		</div>
	</header>

	<?php if ( '' !== $mosinportfolio_story || $mosinportfolio_portrait ) : ?>
		<section class="section section--flush-top about-story" aria-labelledby="about-story-title">
			<div class="container about-story__grid">
				<figure class="about-story__portrait" data-clip="up">
					<?php
					if ( $mosinportfolio_portrait ) {
						echo wp_get_attachment_image(
							$mosinportfolio_portrait,
							'large',
							false,
							array(
								'class'   => 'about-story__img',
								'sizes'   => '(min-width: 60em) 40vw, 100vw',
								'loading' => 'lazy',
							)
						);
					} else {
						printf(
							'<span class="about-story__mark"><img src="%s" alt="" width="96" height="96"></span>',
							esc_url( mosinportfolio_logo_url( 'mark-dark' ) )
						);
					}
					?>
					<?php mosinportfolio_availability_badge( 'about-story__status' ); ?>
				</figure>

				<div class="about-story__body">
					<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( __( 'My story', 'mosinportfolio' ) ); ?></p>
					<h2 class="about-story__title" id="about-story-title" data-split="words">
						<?php echo mosinportfolio_accent_text( mosinportfolio_page_field( 'about_story_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
					</h2>
					<?php if ( '' !== $mosinportfolio_story ) : ?>
						<div class="prose about-story__text" data-reveal><?php the_content(); ?></div>
					<?php endif; ?>
					<?php if ( $mosinportfolio_cv ) : ?>
						<div class="cluster about-story__actions" data-reveal>
							<?php $mosinportfolio_cv_button( $mosinportfolio_cv, 'lg' ); ?>
							<?php if ( $mosinportfolio_cv['size'] ) : ?>
								<span class="about-story__cv-size"><?php echo esc_html( $mosinportfolio_cv['size'] ); ?></span>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $mosinportfolio_groups ) : ?>
		<section class="section about-skills" aria-labelledby="about-skills-title">
			<div class="container">
				<div class="section-head about-skills__head">
					<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( __( 'Skills', 'mosinportfolio' ) ); ?></p>
					<h2 class="section-head__title" id="about-skills-title" data-split>
						<?php echo mosinportfolio_accent_text( mosinportfolio_page_field( 'about_skills_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
					</h2>
					<?php $mosinportfolio_skills_text = mosinportfolio_page_field( 'about_skills_text' ); ?>
					<?php if ( '' !== $mosinportfolio_skills_text ) : ?>
						<p class="section-head__lede" data-reveal><?php echo esc_html( $mosinportfolio_skills_text ); ?></p>
					<?php endif; ?>
				</div>

				<div class="skill-groups">
					<?php foreach ( $mosinportfolio_groups as $mosinportfolio_i => $mosinportfolio_group ) : ?>
						<div class="skill-group" data-reveal>
							<h3 class="skill-group__title">
								<span class="skill-group__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $mosinportfolio_i + 1 ) ); ?></span>
								<?php echo esc_html( $mosinportfolio_group['label'] ); ?>
							</h3>
							<ul class="skill-group__list list-reset">
								<?php
								foreach ( $mosinportfolio_group['skills'] as $mosinportfolio_skill ) :
									$mosinportfolio_level = $mosinportfolio_skill['level'];
									?>
									<li class="skill<?php echo null === $mosinportfolio_level ? '' : ' skill--level'; ?>">
										<span class="skill__name"><?php echo esc_html( $mosinportfolio_skill['name'] ); ?></span>
										<?php if ( null !== $mosinportfolio_level ) : ?>
											<span class="skill__value"><?php echo esc_html( $mosinportfolio_level . '%' ); ?></span>
											<span class="skill__bar" aria-hidden="true"><span class="skill__fill" data-grow style="--level: <?php echo esc_attr( $mosinportfolio_level ); ?>%;"></span></span>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$mosinportfolio_timelines = array(
		'work'      => array( $mosinportfolio_jobs, __( 'Experience', 'mosinportfolio' ), 'about_work_title' ),
		'education' => array( $mosinportfolio_school, __( 'Education', 'mosinportfolio' ), 'about_edu_title' ),
	);
	foreach ( $mosinportfolio_timelines as $mosinportfolio_kind => $mosinportfolio_tl ) :
		if ( ! $mosinportfolio_tl[0] ) {
			continue;
		}
		$mosinportfolio_id = 'about-' . $mosinportfolio_kind . '-title';
		?>
		<section class="section about-timeline about-timeline--<?php echo esc_attr( $mosinportfolio_kind ); ?>" aria-labelledby="<?php echo esc_attr( $mosinportfolio_id ); ?>">
			<div class="container home-experience__grid">
				<div class="home-experience__head">
					<div class="section-head">
						<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( $mosinportfolio_tl[1] ); ?></p>
						<h2 class="section-head__title" id="<?php echo esc_attr( $mosinportfolio_id ); ?>" data-split>
							<?php echo mosinportfolio_accent_text( mosinportfolio_page_field( $mosinportfolio_tl[2] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
						</h2>
						<?php if ( 'work' === $mosinportfolio_kind && $mosinportfolio_cv ) : ?>
							<div data-reveal><?php $mosinportfolio_cv_button( $mosinportfolio_cv ); ?></div>
						<?php endif; ?>
					</div>
				</div>
				<?php get_template_part( 'template-parts/timeline', null, array( 'entries' => $mosinportfolio_tl[0] ) ); ?>
			</div>
		</section>
	<?php endforeach; ?>
</main>
	<?php
endwhile;

get_footer();
