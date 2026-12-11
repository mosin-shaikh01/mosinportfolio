<?php
/**
 * Home page: section order, the editable hero and about texts (Customizer →
 * Theme Options → Home page) and small helpers for front-page.php.
 *
 * The rest of the home page comes from the content model (projects, skills,
 * experience, services, testimonials, posts), so there is nothing else to fill in.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Home sections in display order. Each is template-parts/home/<slug>.php.
 *
 * Remove or reorder sections with the 'mosinportfolio_home_sections' filter.
 *
 * @return string[]
 */
function mosinportfolio_home_sections() {
	return (array) apply_filters(
		'mosinportfolio_home_sections',
		array( 'hero', 'about', 'skills', 'projects', 'experience', 'services', 'testimonials', 'posts', 'contact' )
	);
}

/**
 * Defaults for the Home page settings. Placeholder copy until the real bio arrives.
 *
 * @param array $defaults Other defaults.
 * @return array
 */
function mosinportfolio_home_defaults( $defaults ) {
	return array_merge(
		$defaults,
		array(
			'mosinportfolio_home_name'        => __( 'Mosin', 'mosinportfolio' ),
			'mosinportfolio_home_tags'        => __( 'WordPress · WooCommerce · Motion', 'mosinportfolio' ),
			'mosinportfolio_home_eyebrow'     => __( 'Hi, I’m Mosin Shaikh', 'mosinportfolio' ),
			'mosinportfolio_home_title'       => __( 'WordPress developer building *fast, custom* websites.', 'mosinportfolio' ),
			'mosinportfolio_home_text'        => __( 'I design and build custom WordPress themes and WooCommerce stores that load fast, move smoothly and stay easy to edit.', 'mosinportfolio' ),
			'mosinportfolio_home_portrait'    => 0,
			'mosinportfolio_home_about_title' => __( 'Code that ships, sites that *last*.', 'mosinportfolio' ),
			'mosinportfolio_home_about_text'  => __( 'I turn designs into hand-built WordPress sites: no page builders, clean markup, real performance budgets and motion that feels considered. I work closely with designers, agencies and business owners, from the first sketch to launch day and beyond.', 'mosinportfolio' ),
		)
	);
}
add_filter( 'mosinportfolio_customizer_defaults', 'mosinportfolio_home_defaults' );

/**
 * Register the Home page section.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function mosinportfolio_home_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'mosinportfolio_home',
		array(
			'title'       => __( 'Home page', 'mosinportfolio' ),
			'description' => __( 'Wrap words in *asterisks* to colour them in the headings. Everything else on the home page comes from Projects, Experience, Services, Testimonials, Skills and Posts.', 'mosinportfolio' ),
			'panel'       => 'mosinportfolio_options',
			'priority'    => 5,
		)
	);

	$text_fields = array(
		'mosinportfolio_home_name'        => array( __( 'Hero: big name (one short word reads best)', 'mosinportfolio' ), 'text' ),
		'mosinportfolio_home_tags'        => array( __( 'Hero: services line at the top', 'mosinportfolio' ), 'text' ),
		'mosinportfolio_home_eyebrow'     => array( __( 'Hero: greeting (bottom left)', 'mosinportfolio' ), 'text' ),
		'mosinportfolio_home_text'        => array( __( 'Hero: intro (bottom left)', 'mosinportfolio' ), 'textarea' ),
		'mosinportfolio_home_title'       => array( __( 'Hero: statement (bottom right)', 'mosinportfolio' ), 'textarea' ),
		'mosinportfolio_home_about_title' => array( __( 'About: heading', 'mosinportfolio' ), 'text' ),
		'mosinportfolio_home_about_text'  => array( __( 'About: short bio', 'mosinportfolio' ), 'textarea' ),
	);
	foreach ( $text_fields as $id => $field ) {
		mosinportfolio_customize_add(
			$wp_customize,
			$id,
			'textarea' === $field[1] ? 'sanitize_textarea_field' : 'sanitize_text_field',
			array(
				'label'   => $field[0],
				'section' => 'mosinportfolio_home',
				'type'    => $field[1],
			)
		);
	}

	$wp_customize->add_setting(
		'mosinportfolio_home_portrait',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'mosinportfolio_home_portrait',
			array(
				'label'       => __( 'Portrait', 'mosinportfolio' ),
				'description' => __( 'A photo (portrait, about 4:5) shown as the middle card of the hero fan, in front of your featured projects.', 'mosinportfolio' ),
				'section'     => 'mosinportfolio_home',
				'mime_type'   => 'image',
				'priority'    => 35,
			)
		)
	);
}
add_action( 'customize_register', 'mosinportfolio_home_customize_register', 20 );

/**
 * A home text setting, trimmed.
 *
 * @param string $key Setting name without the 'mosinportfolio_home_' prefix.
 * @return string
 */
function mosinportfolio_home_text( $key ) {
	return trim( (string) mosinportfolio_option( 'mosinportfolio_home_' . $key ) );
}

/**
 * Escape a heading and turn *words* into an accent span.
 *
 * @param string $text  Plain text with optional *accent* markers.
 * @param string $class Class for the accent span.
 * @return string Safe HTML.
 */
function mosinportfolio_accent_text( $text, $class = 'text-gradient' ) {
	return preg_replace(
		'/\*([^*]+)\*/',
		'<span class="' . esc_attr( $class ) . '">$1</span>',
		esc_html( $text )
	);
}

/**
 * Echo a section eyebrow numbered in page order: "(01) About me", "(02) …".
 *
 * Each call takes the next number, so the numbers follow the section order
 * whatever mosinportfolio_home_sections() returns.
 *
 * @param string $label Eyebrow text.
 */
function mosinportfolio_numbered_eyebrow( $label ) {
	static $n = 0;
	++$n;
	printf(
		'<span class="eyebrow__num">(%1$s)</span> %2$s',
		esc_html( sprintf( '%02d', $n ) ),
		esc_html( $label )
	);
}

/**
 * The page that lists the blog posts, or '' when posts are on the front page.
 *
 * @return string
 */
function mosinportfolio_blog_url() {
	$page = (int) get_option( 'page_for_posts' );
	return $page ? (string) get_permalink( $page ) : '';
}

/**
 * Permalink of the published page with this slug, or ''.
 *
 * @param string $slug Page slug.
 * @return string
 */
function mosinportfolio_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return ( $page && 'publish' === $page->post_status ) ? (string) get_permalink( $page ) : '';
}
