<?php
/**
 * Widget areas.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the blog sidebar and three footer columns.
 */
function mosinportfolio_widgets_init() {
	$shared = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget__title">',
		'after_title'   => '</h2>',
	);

	register_sidebar(
		array_merge(
			$shared,
			array(
				'name'        => __( 'Blog Sidebar', 'mosinportfolio' ),
				'id'          => 'sidebar-1',
				'description' => __( 'Shown next to posts and blog archives.', 'mosinportfolio' ),
			)
		)
	);

	$columns = array(
		1 => __( 'Footer Column 1', 'mosinportfolio' ),
		2 => __( 'Footer Column 2', 'mosinportfolio' ),
		3 => __( 'Footer Column 3', 'mosinportfolio' ),
	);
	foreach ( $columns as $index => $name ) {
		register_sidebar(
			array_merge(
				$shared,
				array(
					'name'         => $name,
					'id'           => 'footer-' . $index,
					'description'  => __( 'Leave empty to show the theme default for this column.', 'mosinportfolio' ),
					'before_title' => '<h2 class="widget__title footer__heading">',
				)
			)
		);
	}
}
add_action( 'widgets_init', 'mosinportfolio_widgets_init' );
