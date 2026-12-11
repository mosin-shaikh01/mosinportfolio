<?php
/**
 * Blog sidebar (widget area sidebar-1), shown beside single posts.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside class="blog-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'mosinportfolio' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
