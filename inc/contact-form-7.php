<?php
/**
 * Contact Form 7 integration.
 *
 * - The theme styles the forms (assets/css/pages.css), so CF7's stylesheet is off.
 * - CF7's script loads only on pages that show a form.
 * - CF7's automatic <p>/<br> wrapping is off; form templates use the theme's
 *   .field / .field__label / .input markup (see the demo form in tools/demo-content.php, outside the repo).
 * - The submit input is rendered as the theme's pill button.
 *
 * The form shown on the Contact template is picked in Appearance → Customize →
 * Theme Options → Contact details (mosinportfolio_contact_form).
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether Contact Form 7 is active.
 *
 * @return bool
 */
function mosinportfolio_has_cf7() {
	return defined( 'WPCF7_VERSION' );
}

add_filter( 'wpcf7_load_css', '__return_false' );
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/**
 * Load CF7's script only where a form is shown.
 *
 * @param bool $load Load.
 * @return bool
 */
function mosinportfolio_cf7_load_js( $load ) {
	if ( ! $load || is_admin() ) {
		return $load;
	}
	if ( is_page_template( 'page-templates/template-contact.php' ) ) {
		return true;
	}
	$post = get_queried_object();
	return is_singular() && $post instanceof WP_Post && has_shortcode( $post->post_content, 'contact-form-7' );
}
add_filter( 'wpcf7_load_js', 'mosinportfolio_cf7_load_js' );

/**
 * Turn CF7's submit <input> into the theme button (rolling label + icon).
 *
 * @param string $html Form inner HTML.
 * @return string
 */
function mosinportfolio_cf7_submit_button( $html ) {
	return preg_replace_callback(
		'/<input\b[^>]*\btype="submit"[^>]*>/i',
		static function ( $m ) {
			$label = preg_match( '/\bvalue="([^"]*)"/', $m[0], $v ) ? html_entity_decode( $v[1], ENT_QUOTES ) : __( 'Send', 'mosinportfolio' );
			$class = preg_match( '/\bclass="([^"]*)"/', $m[0], $c ) ? $c[1] : 'wpcf7-form-control wpcf7-submit';
			return mosinportfolio_get_button(
				$label,
				'',
				array(
					'variant' => 'primary',
					'size'    => 'lg',
					'icon'    => 'arrow-up-right',
					'type'    => 'submit',
					'class'   => $class,
				)
			);
		},
		$html
	);
}
add_filter( 'wpcf7_form_elements', 'mosinportfolio_cf7_submit_button' );

/**
 * CF7 forms as id => title, for the Customizer.
 *
 * @return array<int,string>
 */
function mosinportfolio_cf7_forms() {
	if ( ! mosinportfolio_has_cf7() ) {
		return array();
	}
	$forms = get_posts(
		array(
			'post_type'      => 'wpcf7_contact_form',
			'posts_per_page' => 50,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	$list  = array();
	foreach ( $forms as $form ) {
		$list[ $form->ID ] = $form->post_title;
	}
	return $list;
}

/**
 * Markup of the form chosen for the contact page ('' when none).
 *
 * Uses the chosen form, or the first form when none is chosen.
 *
 * @return string
 */
function mosinportfolio_contact_form_html() {
	if ( ! mosinportfolio_has_cf7() || ! function_exists( 'wpcf7_contact_form' ) ) {
		return '';
	}
	$id = (int) mosinportfolio_option( 'mosinportfolio_contact_form' );
	if ( ! $id ) {
		$ids = array_keys( mosinportfolio_cf7_forms() );
		$id  = $ids ? (int) $ids[0] : 0;
	}
	$form = $id ? wpcf7_contact_form( $id ) : null;
	return $form ? do_shortcode( $form->shortcode() ) : '';
}

/**
 * Add the form picker to the Customizer's Contact details section.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function mosinportfolio_cf7_customize_register( $wp_customize ) {
	if ( ! mosinportfolio_has_cf7() ) {
		return;
	}
	$wp_customize->add_setting(
		'mosinportfolio_contact_form',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'mosinportfolio_contact_form',
		array(
			'label'       => __( 'Contact page form', 'mosinportfolio' ),
			'description' => __( 'Contact Form 7 form shown on pages using the Contact template.', 'mosinportfolio' ),
			'section'     => 'mosinportfolio_contact',
			'type'        => 'select',
			'choices'     => array( 0 => __( '— First form —', 'mosinportfolio' ) ) + mosinportfolio_cf7_forms(),
		)
	);
}
add_action( 'customize_register', 'mosinportfolio_cf7_customize_register', 20 );
