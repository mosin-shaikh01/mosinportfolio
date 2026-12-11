<?php
/**
 * Search results: page head with the search form, then results from every
 * public post type (posts and pages as post cards, projects as project cards).
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_total = (int) $GLOBALS['wp_query']->found_posts;
$mosinportfolio_query = trim( str_replace( '*', '', get_search_query( false ) ) );

get_header();
?>
<main id="main" class="site-main search-results-page">
	<?php
	get_template_part(
		'template-parts/page-head',
		null,
		array(
			'eyebrow' => __( 'Search', 'mosinportfolio' ),
			/* translators: %s: the search query. */
			'title'   => '' === $mosinportfolio_query ? __( 'Search', 'mosinportfolio' ) : sprintf( __( 'Results for *“%s”*', 'mosinportfolio' ), $mosinportfolio_query ),
			'size'    => 'md',
			/* translators: %d: number of results. */
			'meta'    => sprintf( _n( '%d result', '%d results', $mosinportfolio_total, 'mosinportfolio' ), $mosinportfolio_total ),
			'after'   => static function () {
				echo '<div class="page-head__search" data-reveal>';
				get_search_form();
				echo '</div>';
			},
		)
	);

	get_template_part(
		'template-parts/blog/loop',
		null,
		array(
			'empty'  => __( 'Nothing matched your search. Try different or fewer words.', 'mosinportfolio' ),
			'label'  => __( 'Search results', 'mosinportfolio' ),
			'search' => false,
		)
	);
	?>
</main>
<?php
get_footer();
