<?php
/**
 * Front-end assets.
 *
 * No build step: plain CSS/JS files, versioned by file modification time.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version string for a theme asset (filemtime for cache-busting).
 *
 * @param string $relative Path relative to the theme root.
 * @return string
 */
function mosinportfolio_asset_version( $relative ) {
	$path = MOSINPORTFOLIO_DIR . '/' . ltrim( $relative, '/' );
	return file_exists( $path ) ? (string) filemtime( $path ) : MOSINPORTFOLIO_VERSION;
}

/**
 * Enqueue a stylesheet only if the file exists (lets phases add files incrementally).
 *
 * @param string $handle   Handle.
 * @param string $relative Path relative to the theme root.
 * @param array  $deps     Dependencies.
 */
function mosinportfolio_enqueue_style( $handle, $relative, $deps = array() ) {
	if ( file_exists( MOSINPORTFOLIO_DIR . '/' . $relative ) ) {
		wp_enqueue_style( $handle, MOSINPORTFOLIO_URI . '/' . $relative, $deps, mosinportfolio_asset_version( $relative ) );
	}
}

/**
 * Enqueue styles and scripts.
 */
function mosinportfolio_enqueue_assets() {
	// CSS layers, loaded in order (files are added in later phases).
	$styles = array( 'tokens', 'base', 'layout', 'components', 'sections', 'motion' );
	$prev   = array();
	foreach ( $styles as $name ) {
		$handle = 'mosinportfolio-' . $name;
		mosinportfolio_enqueue_style( $handle, 'assets/css/' . $name . '.css', $prev );
		if ( wp_style_is( $handle, 'enqueued' ) ) {
			$prev = array( $handle );
		}
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'mosinportfolio_enqueue_assets' );
