<?php
/**
 * Archives: categories, tags, authors and dates. (Projects and project types
 * have their own templates.) Categories also get the blog filter.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_total = (int) $GLOBALS['wp_query']->found_posts;
$mosinportfolio_desc  = trim( wp_strip_all_tags( get_the_archive_description() ) );

get_header();
?>
<main id="main" class="site-main blog-archive">
	<?php
	get_template_part(
		'template-parts/page-head',
		null,
		array(
			'eyebrow' => mosinportfolio_archive_label(),
			'title'   => wp_strip_all_tags( get_the_archive_title() ),
			'size'    => is_date() ? 'md' : '',
			'intro'   => $mosinportfolio_desc,
			/* translators: %s: number of articles, zero-padded. */
			'meta'    => sprintf( _n( '%s article', '%s articles', $mosinportfolio_total, 'mosinportfolio' ), sprintf( '%02d', $mosinportfolio_total ) ),
			'after'   => is_category() ? 'mosinportfolio_blog_filter_bar' : null,
		)
	);

	get_template_part( 'template-parts/blog/loop' );
	?>
</main>
<?php
get_footer();
