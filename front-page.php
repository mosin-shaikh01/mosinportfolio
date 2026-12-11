<?php
/**
 * Front page: the home sections, in the order of mosinportfolio_home_sections().
 *
 * Each section lives in template-parts/home/<slug>.php and returns early when it
 * has no content (no projects, no services, …). The home page ends with its own
 * contact section, so the footer's call-to-action band is switched off here.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="main" class="site-main site-main--flush home">
	<?php
	foreach ( mosinportfolio_home_sections() as $mosinportfolio_section ) {
		get_template_part( 'template-parts/home/' . sanitize_key( $mosinportfolio_section ) );
	}
	?>
</main>

<?php
if ( in_array( 'contact', mosinportfolio_home_sections(), true ) ) {
	add_filter( 'mosinportfolio_show_footer_cta', '__return_false' );
}
get_footer();
