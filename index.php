<?php
/**
 * Fallback template. The blog, archives, search, single posts and pages have
 * their own templates; this covers anything else with the blog list.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<?php
	get_template_part(
		'template-parts/page-head',
		null,
		array(
			'eyebrow' => __( 'Blog', 'mosinportfolio' ),
			'title'   => wp_strip_all_tags( wp_get_document_title() ),
			'size'    => 'md',
		)
	);
	get_template_part( 'template-parts/blog/loop' );
	?>
</main>
<?php
get_footer();
