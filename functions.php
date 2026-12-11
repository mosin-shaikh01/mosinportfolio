<?php
/**
 * MosinPortfolio theme bootstrap.
 *
 * Keep this file thin: every feature lives in its own file under /inc.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

define( 'MOSINPORTFOLIO_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'MOSINPORTFOLIO_DIR', get_template_directory() );
define( 'MOSINPORTFOLIO_URI', get_template_directory_uri() );

/**
 * Files loaded from /inc, in order. Add new modules here as phases progress.
 */
$mosinportfolio_includes = array(
	'setup',
	'enqueue',
	'acf-helpers',
	'acf',
	'admin-notices',
	'post-types',
	'content',
	'customizer',
	'home',
	'pages',
	'contact-form-7',
	'blog',
	'seo',
	'template-tags',
	'walker-nav',
	'widgets',
);

foreach ( $mosinportfolio_includes as $mosinportfolio_file ) {
	$mosinportfolio_path = MOSINPORTFOLIO_DIR . '/inc/' . $mosinportfolio_file . '.php';
	if ( is_readable( $mosinportfolio_path ) ) {
		require_once $mosinportfolio_path;
	}
}
unset( $mosinportfolio_includes, $mosinportfolio_file, $mosinportfolio_path );
