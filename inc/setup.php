<?php
/**
 * Theme setup: supports, menus, image sizes.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function mosinportfolio_setup() {
	load_theme_textdomain( 'mosinportfolio', MOSINPORTFOLIO_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'mosinportfolio' ),
			'footer'  => __( 'Footer Menu', 'mosinportfolio' ),
			'social'  => __( 'Social Links', 'mosinportfolio' ),
		)
	);

	add_image_size( 'mosinportfolio-card', 800, 600, true );
	add_image_size( 'mosinportfolio-wide', 1600, 900, true );
	add_image_size( 'mosinportfolio-hero', 1920, 1080, true );
}
add_action( 'after_setup_theme', 'mosinportfolio_setup' );

/**
 * Content width for embeds.
 */
function mosinportfolio_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'mosinportfolio_content_width', 1200 );
}
add_action( 'after_setup_theme', 'mosinportfolio_content_width', 0 );
