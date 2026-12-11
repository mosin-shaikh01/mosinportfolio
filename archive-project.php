<?php
/**
 * Projects archive (/projects/) and project type pages (/project-type/<slug>/,
 * through taxonomy-project_type.php).
 *
 * Layout follows the "Selected work" page pattern: numbered eyebrow, huge
 * title, a rule, the intro beside a "06 projects · 2021 — 2026" line, a filter
 * by project type, then a two-column grid of project cards.
 *
 * The filter is a list of real links, so it works without JS. With JS,
 * assets/js/project-filter.js filters the grid in place with GSAP Flip and
 * updates the URL. Every project is in the grid on every view; projects
 * outside the current type are rendered with [hidden].
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_current  = is_tax( 'project_type' ) ? get_queried_object() : null;
$mosinportfolio_projects = mosinportfolio_get_projects();
$mosinportfolio_all_url  = get_post_type_archive_link( 'project' );
$mosinportfolio_range    = mosinportfolio_project_year_range( $mosinportfolio_projects );
$mosinportfolio_sep      = apply_filters( 'document_title_separator', '–' );
$mosinportfolio_site     = get_bloginfo( 'name', 'display' );
$mosinportfolio_terms    = get_terms(
	array(
		'taxonomy'   => 'project_type',
		'hide_empty' => true,
	)
);
$mosinportfolio_terms    = is_wp_error( $mosinportfolio_terms ) ? array() : $mosinportfolio_terms;

$mosinportfolio_intro = (string) apply_filters(
	'mosinportfolio_projects_intro',
	__( 'Custom WordPress themes, WooCommerce stores and interactive sites. Each one built by hand around a clear goal, fast pages and an editor the client actually enjoys using.', 'mosinportfolio' )
);
if ( $mosinportfolio_current && '' !== trim( $mosinportfolio_current->description ) ) {
	$mosinportfolio_intro = wp_strip_all_tags( $mosinportfolio_current->description );
}

// Filter links: "All" plus every type that has projects.
$mosinportfolio_filters = array();
if ( count( $mosinportfolio_terms ) > 1 ) {
	$mosinportfolio_filters[] = array(
		'slug'  => '*',
		'name'  => __( 'All', 'mosinportfolio' ),
		'url'   => $mosinportfolio_all_url,
		'count' => count( $mosinportfolio_projects ),
		'title' => get_post_type_object( 'project' )->labels->name,
	);
	foreach ( $mosinportfolio_terms as $mosinportfolio_term ) {
		$mosinportfolio_filters[] = array(
			'slug'  => $mosinportfolio_term->slug,
			'name'  => $mosinportfolio_term->name,
			'url'   => get_term_link( $mosinportfolio_term ),
			'count' => (int) $mosinportfolio_term->count,
			'title' => $mosinportfolio_term->name,
		);
	}
}
$mosinportfolio_active = $mosinportfolio_current ? $mosinportfolio_current->slug : '*';

get_header();
?>
<main id="main" class="site-main projects-archive">
	<header class="section page-head">
		<div class="container">
			<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( __( 'Portfolio', 'mosinportfolio' ) ); ?></p>
			<h1 class="page-head__title" id="page-title" data-split="chars"><?php esc_html_e( 'Selected work', 'mosinportfolio' ); ?></h1>
			<div class="page-head__foot" data-reveal>
				<p class="page-head__intro"><?php echo esc_html( $mosinportfolio_intro ); ?></p>
				<?php if ( $mosinportfolio_projects ) : ?>
					<p class="page-head__meta">
						<span class="page-head__dot" aria-hidden="true"></span>
						<?php
						$mosinportfolio_count = count( $mosinportfolio_projects );
						printf(
							/* translators: %s: number of projects, zero-padded. */
							esc_html( _n( '%s project', '%s projects', $mosinportfolio_count, 'mosinportfolio' ) ),
							esc_html( sprintf( '%02d', $mosinportfolio_count ) )
						);
						if ( $mosinportfolio_range[0] ) {
							echo ' · ' . esc_html( $mosinportfolio_range[0] === $mosinportfolio_range[1] ? (string) $mosinportfolio_range[0] : $mosinportfolio_range[0] . ' — ' . $mosinportfolio_range[1] );
						}
						?>
					</p>
				<?php endif; ?>
			</div>

			<?php if ( $mosinportfolio_filters ) : ?>
				<nav class="project-filter" aria-label="<?php esc_attr_e( 'Filter projects by type', 'mosinportfolio' ); ?>" data-filter-nav data-reveal>
					<ul class="project-filter__list list-reset">
						<?php foreach ( $mosinportfolio_filters as $mosinportfolio_filter ) : ?>
							<li>
								<a class="tag project-filter__link<?php echo $mosinportfolio_active === $mosinportfolio_filter['slug'] ? ' is-active' : ''; ?>"
									href="<?php echo esc_url( $mosinportfolio_filter['url'] ); ?>"
									data-filter="<?php echo esc_attr( $mosinportfolio_filter['slug'] ); ?>"
									data-title="<?php echo esc_attr( $mosinportfolio_filter['title'] . ' ' . $mosinportfolio_sep . ' ' . $mosinportfolio_site ); ?>"
									<?php echo $mosinportfolio_active === $mosinportfolio_filter['slug'] ? 'aria-current="page"' : ''; ?>>
									<?php echo esc_html( $mosinportfolio_filter['name'] ); ?>
									<span class="project-filter__count"><?php echo esc_html( $mosinportfolio_filter['count'] ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
		</div>
	</header>

	<section class="section section--flush-top projects-grid-section" aria-labelledby="page-title">
		<div class="container">
			<?php if ( $mosinportfolio_projects ) : ?>
				<p class="screen-reader-text" role="status" aria-live="polite" data-filter-status></p>
				<ul class="project-grid list-reset" data-filter-grid data-reveal="stagger"
					data-status-one="<?php /* translators: %d: number of projects shown (always 1). */ esc_attr_e( 'Showing %d project', 'mosinportfolio' ); ?>"
					data-status-many="<?php /* translators: %d: number of projects shown. */ esc_attr_e( 'Showing %d projects', 'mosinportfolio' ); ?>">
					<?php
					global $post;
					foreach ( $mosinportfolio_projects as $mosinportfolio_i => $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- restored below.
						setup_postdata( $post );
						$mosinportfolio_types = get_the_terms( $post, 'project_type' );
						$mosinportfolio_slugs = is_array( $mosinportfolio_types ) ? wp_list_pluck( $mosinportfolio_types, 'slug' ) : array();
						$mosinportfolio_shown = ! $mosinportfolio_current || in_array( $mosinportfolio_current->slug, $mosinportfolio_slugs, true );
						?>
						<li class="project-grid__item" data-categories="<?php echo esc_attr( implode( ' ', $mosinportfolio_slugs ) ); ?>"<?php echo $mosinportfolio_shown ? '' : ' hidden'; ?>>
							<?php
							get_template_part(
								'template-parts/cards/project-card',
								null,
								array(
									'heading' => 'h2',
									'loading' => $mosinportfolio_i < 2 ? 'eager' : 'lazy',
								)
							);
							?>
						</li>
					<?php endforeach; ?>
					<?php wp_reset_postdata(); ?>
				</ul>
			<?php else : ?>
				<p class="lede"><?php esc_html_e( 'New case studies are being written up. Check back soon.', 'mosinportfolio' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
