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

/**
 * Preload the two variable fonts used above the fold.
 */
function mosinportfolio_preload_fonts() {
	$fonts = array( 'bricolage-grotesque-variable.woff2', 'figtree-variable.woff2' );
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( MOSINPORTFOLIO_URI . '/assets/fonts/' . $font )
		);
	}
}
add_action( 'wp_head', 'mosinportfolio_preload_fonts', 1 );

/**
 * Theme favicon, used only until a Site Icon is set in the Customizer.
 */
function mosinportfolio_fallback_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	$img = MOSINPORTFOLIO_URI . '/assets/img/';
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( $img . 'favicon.svg' ) );
	printf( '<link rel="icon" href="%s" sizes="32x32" type="image/png">' . "\n", esc_url( $img . 'favicon-32.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $img . 'apple-touch-icon.png' ) );
	echo '<meta name="theme-color" content="#0c1114">' . "\n";
}
add_action( 'wp_head', 'mosinportfolio_fallback_favicon', 2 );
