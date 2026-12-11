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
	$styles = array( 'tokens', 'base', 'layout', 'components', 'sections', 'pages', 'blog', 'projects', 'motion' );
	$prev   = array();
	foreach ( $styles as $name ) {
		$handle = 'mosinportfolio-' . $name;
		mosinportfolio_enqueue_style( $handle, 'assets/css/' . $name . '.css', $prev );
		if ( wp_style_is( $handle, 'enqueued' ) ) {
			$prev = array( $handle );
		}
	}

	// Vendored libraries (see assets/vendor/README.md for versions and licences).
	$vendor = MOSINPORTFOLIO_URI . '/assets/vendor/';
	$defer  = array(
		'in_footer' => true,
		'strategy'  => 'defer',
	);
	wp_register_style( 'lenis', $vendor . 'lenis/lenis.css', array(), '1.3.30' );
	wp_register_script( 'gsap', $vendor . 'gsap/gsap.min.js', array(), '3.15.1', $defer );
	wp_register_script( 'gsap-scrolltrigger', $vendor . 'gsap/ScrollTrigger.min.js', array( 'gsap' ), '3.15.1', $defer );
	wp_register_script( 'gsap-splittext', $vendor . 'gsap/SplitText.min.js', array( 'gsap' ), '3.15.1', $defer );
	wp_register_script( 'gsap-flip', $vendor . 'gsap/Flip.min.js', array( 'gsap' ), '3.15.1', $defer ); // The project filter.
	wp_register_script( 'lenis', $vendor . 'lenis/lenis.min.js', array(), '1.3.30', $defer );

	wp_enqueue_style( 'lenis' );

	// main.js has no dependencies, so navigation works even if the motion stack fails.
	wp_enqueue_script( 'mosinportfolio-main', MOSINPORTFOLIO_URI . '/assets/js/main.js', array(), mosinportfolio_asset_version( 'assets/js/main.js' ), $defer );
	wp_enqueue_script(
		'mosinportfolio-motion',
		MOSINPORTFOLIO_URI . '/assets/js/motion.js',
		array( 'gsap', 'gsap-scrolltrigger', 'gsap-splittext', 'lenis' ),
		mosinportfolio_asset_version( 'assets/js/motion.js' ),
		$defer
	);

	// Project archive and type pages: filter the grid in place (GSAP Flip).
	if ( is_post_type_archive( 'project' ) || is_tax( 'project_type' ) ) {
		wp_enqueue_script(
			'mosinportfolio-project-filter',
			MOSINPORTFOLIO_URI . '/assets/js/project-filter.js',
			array( 'gsap', 'gsap-flip', 'mosinportfolio-motion' ),
			mosinportfolio_asset_version( 'assets/js/project-filter.js' ),
			$defer
		);
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'mosinportfolio_enqueue_assets' );

/**
 * Preload the fonts used above the fold.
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
 * Browser UI colour (main.js swaps it with the theme), plus the theme favicon
 * until a Site Icon is set in the Customizer.
 */
function mosinportfolio_head_icons() {
	echo '<meta name="theme-color" content="#0c1114" data-theme-color>' . "\n";
	if ( has_site_icon() ) {
		return;
	}
	$img = MOSINPORTFOLIO_URI . '/assets/img/';
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( $img . 'favicon.svg' ) );
	printf( '<link rel="icon" href="%s" sizes="32x32" type="image/png">' . "\n", esc_url( $img . 'favicon-32.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $img . 'apple-touch-icon.png' ) );
}
add_action( 'wp_head', 'mosinportfolio_head_icons', 2 );

/**
 * Inline boot script, printed first in <head> so states apply before paint.
 *
 * Swaps no-js for has-js and, unless the visitor prefers reduced motion, adds
 * motion-ok (CSS may then hide [data-reveal] / [data-split] until motion.js shows
 * them). It sets data-theme="light" on <html> when the visitor chose the light
 * theme (localStorage "mp-theme"; dark is the default), so there is no flash.
 * If motion.js has not added motion-ready after 4s (blocked or failed), motion-ok
 * is removed again so all content is visible.
 */
function mosinportfolio_boot_script() {
	?>
<script>
(function(d,w){var h=d.documentElement;
h.classList.remove('no-js');h.classList.add('has-js');
try{if(w.localStorage.getItem('mp-theme')==='light'){h.setAttribute('data-theme','light');}}catch(e){}
if(!(w.matchMedia&&w.matchMedia('(prefers-reduced-motion: reduce)').matches)){h.classList.add('motion-ok');}
w.setTimeout(function(){if(!h.classList.contains('motion-ready')){h.classList.remove('motion-ok');}},4000);
})(document,window);
</script>
	<?php
}
add_action( 'wp_head', 'mosinportfolio_boot_script', 0 );

/**
 * Body classes: the subtle grain overlay (base.css).
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function mosinportfolio_body_classes( $classes ) {
	$classes[] = 'has-grain';
	return $classes;
}
add_filter( 'body_class', 'mosinportfolio_body_classes' );
