<?php
/**
 * SEO basics: a meta description fallback.
 *
 * SEO plugins own this job. When none is active, the theme prints a
 * <meta name="description"> built from text the site already has: the
 * excerpt (pages included), the About intro, the term description, the
 * projects or blog intro, or the home intro. Nothing is printed when there is
 * no text to use.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages get an Excerpt box, used as their meta description (and the page head intro).
 */
function mosinportfolio_page_excerpts() {
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'mosinportfolio_page_excerpts' );

/**
 * Whether a known SEO plugin is active (it prints its own description).
 *
 * @return bool
 */
function mosinportfolio_seo_plugin_active() {
	$active = defined( 'WPSEO_VERSION' )          // Yoast SEO.
		|| defined( 'RANK_MATH_VERSION' )          // Rank Math.
		|| defined( 'AIOSEO_VERSION' )             // All in One SEO.
		|| defined( 'SEOPRESS_VERSION' )           // SEOPress.
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' )  // The SEO Framework.
		|| class_exists( 'Slim_SEO\Plugin' );      // Slim SEO.
	return (bool) apply_filters( 'mosinportfolio_seo_plugin_active', $active );
}

/**
 * Clean text for a description: no tags, shortcodes or *accent* markers, one
 * line, about 155 characters.
 *
 * @param string $text Raw text.
 * @return string
 */
function mosinportfolio_description_clean( $text ) {
	$text = wp_strip_all_tags( strip_shortcodes( (string) $text ) );
	$text = trim( preg_replace( '/\s+/', ' ', str_replace( '*', '', $text ) ) );
	if ( mb_strlen( $text ) > 160 ) {
		$cut  = mb_substr( $text, 0, 155 );
		$text = rtrim( mb_substr( $cut, 0, (int) mb_strrpos( $cut, ' ' ) ), ' ,.;:–—' ) . '…';
	}
	return $text;
}

/**
 * The description for the current view.
 *
 * @return string
 */
function mosinportfolio_meta_description() {
	$text = '';

	if ( is_front_page() ) {
		$front = (int) get_option( 'page_on_front' );
		$text  = $front ? get_post_field( 'post_excerpt', $front ) : '';
		if ( '' === trim( $text ) && function_exists( 'mosinportfolio_home_text' ) ) {
			$text = mosinportfolio_home_text( 'text' );
		}
		if ( '' === trim( $text ) ) {
			$text = get_bloginfo( 'description' );
		}
	} elseif ( is_home() ) {
		$text = mosinportfolio_blog_intro_text();
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$text = has_excerpt( $post ) ? $post->post_excerpt : '';
		if ( '' === trim( $text ) && is_page_template( 'page-templates/template-about.php' ) ) {
			$text = mosinportfolio_page_field( 'about_intro', $post );
		}
		if ( '' === trim( $text ) && 'project' === $post->post_type ) {
			$text = (string) mosinportfolio_field( 'project_tagline', $post->ID );
		}
		if ( '' === trim( $text ) && ! post_password_required( $post ) ) {
			$text = wp_trim_words( strip_shortcodes( $post->post_content ), 40, '' );
		}
	} elseif ( is_post_type_archive( 'project' ) ) {
		$text = mosinportfolio_projects_intro();
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$text = term_description();
		if ( '' === trim( wp_strip_all_tags( $text ) ) && is_tax( 'project_type' ) ) {
			$text = mosinportfolio_projects_intro();
		}
	} elseif ( is_author() ) {
		$text = get_the_author_meta( 'description', (int) get_query_var( 'author' ) );
	}

	return (string) apply_filters( 'mosinportfolio_meta_description', mosinportfolio_description_clean( $text ) );
}

/**
 * Print the description in <head> (skipped on search results, 404s, paged
 * archives and when an SEO plugin is active).
 */
function mosinportfolio_print_meta_description() {
	if ( mosinportfolio_seo_plugin_active() || is_search() || is_404() || is_paged() ) {
		return;
	}
	$text = mosinportfolio_meta_description();
	if ( '' !== $text ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $text ) );
	}
}
add_action( 'wp_head', 'mosinportfolio_print_meta_description', 1 );
