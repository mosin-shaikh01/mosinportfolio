<?php
/**
 * Blog posts page (Settings → Reading → Posts page): page head with the
 * category filter, the newest post as a large card, then a grid with
 * pagination. The intro is the posts page's excerpt, or a default (filter
 * 'mosinportfolio_blog_intro').
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_page  = (int) get_option( 'page_for_posts' );
$mosinportfolio_text  = $mosinportfolio_page ? trim( get_post_field( 'post_excerpt', $mosinportfolio_page ) ) : '';
$mosinportfolio_total = (int) wp_count_posts( 'post' )->publish;

get_header();
?>
<main id="main" class="site-main blog-index">
	<?php
	get_template_part(
		'template-parts/page-head',
		null,
		apply_filters(
			'mosinportfolio_blog_intro',
			array(
				'eyebrow' => $mosinportfolio_page ? get_the_title( $mosinportfolio_page ) : __( 'Blog', 'mosinportfolio' ),
				'title'   => __( 'Journal', 'mosinportfolio' ),
				'intro'   => '' !== $mosinportfolio_text ? wp_strip_all_tags( $mosinportfolio_text ) : __( 'Notes from the workbench: WordPress, WooCommerce, performance and motion on the web, written up as I build.', 'mosinportfolio' ),
				/* translators: %s: number of articles, zero-padded. */
				'meta'    => $mosinportfolio_total ? sprintf( _n( '%s article', '%s articles', $mosinportfolio_total, 'mosinportfolio' ), sprintf( '%02d', $mosinportfolio_total ) ) : '',
				'after'   => 'mosinportfolio_blog_filter_bar',
			)
		)
	);

	get_template_part( 'template-parts/blog/loop', null, array( 'featured' => true ) );
	?>
</main>
<?php
get_footer();
