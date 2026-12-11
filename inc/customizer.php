<?php
/**
 * Customizer: contact details, availability, the main call to action,
 * social profiles and the CV file.
 *
 * Appearance → Customize → Theme Options. Templates read these through the
 * helpers in inc/template-tags.php (mosinportfolio_contact_info(),
 * mosinportfolio_availability(), mosinportfolio_cta(), mosinportfolio_social_links(),
 * mosinportfolio_cv()), never with get_theme_mod() directly.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Social networks offered in the Customizer, in display order.
 *
 * The keys match icon names in mosinportfolio_get_icon().
 *
 * @return array<string,string> key => label.
 */
function mosinportfolio_social_networks() {
	return array(
		'linkedin'  => 'LinkedIn',
		'github'    => 'GitHub',
		'x'         => 'X',
		'instagram' => 'Instagram',
		'dribbble'  => 'Dribbble',
		'behance'   => 'Behance',
		'youtube'   => 'YouTube',
	);
}

/**
 * Setting defaults.
 *
 * @return array
 */
function mosinportfolio_customizer_defaults() {
	$defaults = array(
		'mosinportfolio_email'           => '',
		'mosinportfolio_phone'           => '',
		'mosinportfolio_location'        => '',
		'mosinportfolio_available'       => true,
		'mosinportfolio_available_label' => '',
		'mosinportfolio_cta_label'       => '',
		'mosinportfolio_cta_url'         => '',
		'mosinportfolio_footer_cta'      => true,
		'mosinportfolio_cv'              => 0,
		'mosinportfolio_cv_label'        => '',
	);
	foreach ( array_keys( mosinportfolio_social_networks() ) as $network ) {
		$defaults[ 'mosinportfolio_social_' . $network ] = '';
	}
	// Other modules (inc/home.php) add their settings' defaults here.
	return apply_filters( 'mosinportfolio_customizer_defaults', $defaults );
}

/**
 * Read a theme option with its default.
 *
 * @param string $name Setting ID.
 * @return mixed
 */
function mosinportfolio_option( $name ) {
	$defaults = mosinportfolio_customizer_defaults();
	return get_theme_mod( $name, isset( $defaults[ $name ] ) ? $defaults[ $name ] : '' );
}

/**
 * Sanitize a checkbox.
 *
 * @param mixed $value Value.
 * @return bool
 */
function mosinportfolio_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitize a phone number: keep digits, spaces and + ( ) - . characters.
 *
 * @param string $value Value.
 * @return string
 */
function mosinportfolio_sanitize_phone( $value ) {
	return trim( preg_replace( '/[^0-9+()\-. ]/', '', (string) $value ) );
}

/**
 * Sanitize the CV: an attachment ID of a PDF or Word file, or 0.
 *
 * @param mixed $value Attachment ID.
 * @return int
 */
function mosinportfolio_sanitize_cv( $value ) {
	$id      = absint( $value );
	$allowed = array( 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' );
	return ( $id && in_array( get_post_mime_type( $id ), $allowed, true ) ) ? $id : 0;
}

/**
 * Add a setting and its control in one call.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 * @param string               $id           Setting ID.
 * @param string               $sanitize     Sanitize callback.
 * @param array                $control      Control args (label, section, type, …).
 */
function mosinportfolio_customize_add( $wp_customize, $id, $sanitize, $control ) {
	$defaults = mosinportfolio_customizer_defaults();
	$wp_customize->add_setting(
		$id,
		array(
			'default'           => isset( $defaults[ $id ] ) ? $defaults[ $id ] : '',
			'sanitize_callback' => $sanitize,
		)
	);
	$wp_customize->add_control( $id, $control );
}

/**
 * Register settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function mosinportfolio_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'mosinportfolio_options',
		array(
			'title'    => __( 'Theme Options', 'mosinportfolio' ),
			'priority' => 30,
		)
	);

	/* Contact details. */
	$wp_customize->add_section(
		'mosinportfolio_contact',
		array(
			'title'       => __( 'Contact details', 'mosinportfolio' ),
			'description' => __( 'Shown in the header, the menu, the footer and the contact page. Leave a field empty to hide it.', 'mosinportfolio' ),
			'panel'       => 'mosinportfolio_options',
		)
	);
	mosinportfolio_customize_add(
		$wp_customize,
		'mosinportfolio_email',
		'sanitize_email',
		array(
			'label'   => __( 'Email', 'mosinportfolio' ),
			'section' => 'mosinportfolio_contact',
			'type'    => 'email',
		)
	);
	mosinportfolio_customize_add(
		$wp_customize,
		'mosinportfolio_phone',
		'mosinportfolio_sanitize_phone',
		array(
			'label'       => __( 'Phone', 'mosinportfolio' ),
			'description' => __( 'Shown as written; the call link uses the digits only.', 'mosinportfolio' ),
			'section'     => 'mosinportfolio_contact',
			'type'        => 'tel',
		)
	);
	mosinportfolio_customize_add(
		$wp_customize,
		'mosinportfolio_location',
		'sanitize_text_field',
		array(
			'label'       => __( 'Location', 'mosinportfolio' ),
			'description' => __( 'e.g. “Based in Pune, India · working worldwide”.', 'mosinportfolio' ),
			'section'     => 'mosinportfolio_contact',
			'type'        => 'text',
		)
	);

	/* Availability. */
	$wp_customize->add_section(
		'mosinportfolio_availability',
		array(
			'title'       => __( 'Availability', 'mosinportfolio' ),
			'description' => __( 'The pulsing badge in the header, the menu and the footer.', 'mosinportfolio' ),
			'panel'       => 'mosinportfolio_options',
		)
	);
	mosinportfolio_customize_add(
		$wp_customize,
		'mosinportfolio_available',
		'mosinportfolio_sanitize_checkbox',
		array(
			'label'   => __( 'Show the “available for work” badge', 'mosinportfolio' ),
			'section' => 'mosinportfolio_availability',
			'type'    => 'checkbox',
		)
	);
	mosinportfolio_customize_add(
		$wp_customize,
		'mosinportfolio_available_label',
		'sanitize_text_field',
		array(
			'label'       => __( 'Badge text', 'mosinportfolio' ),
			'section'     => 'mosinportfolio_availability',
			'type'        => 'text',
			'input_attrs' => array( 'placeholder' => __( 'Available for work', 'mosinportfolio' ) ),
		)
	);

	/* Call to action. */
	$wp_customize->add_section(
		'mosinportfolio_cta',
		array(
			'title'       => __( 'Call to action', 'mosinportfolio' ),
			'description' => __( 'The amber button in the header, the menu and the footer.', 'mosinportfolio' ),
			'panel'       => 'mosinportfolio_options',
		)
	);
	mosinportfolio_customize_add(
		$wp_customize,
		'mosinportfolio_cta_label',
		'sanitize_text_field',
		array(
			'label'       => __( 'Button label', 'mosinportfolio' ),
			'section'     => 'mosinportfolio_cta',
			'type'        => 'text',
			'input_attrs' => array( 'placeholder' => __( 'Let’s talk', 'mosinportfolio' ) ),
		)
	);
	mosinportfolio_customize_add(
		$wp_customize,
		'mosinportfolio_cta_url',
		'esc_url_raw',
		array(
			'label'       => __( 'Button link', 'mosinportfolio' ),
			'description' => __( 'Empty links to the page with the slug “contact”. Use a full URL for a booking link.', 'mosinportfolio' ),
			'section'     => 'mosinportfolio_cta',
			'type'        => 'url',
		)
	);
	mosinportfolio_customize_add(
		$wp_customize,
		'mosinportfolio_footer_cta',
		'mosinportfolio_sanitize_checkbox',
		array(
			'label'   => __( 'Show the “Let’s work together” band in the footer', 'mosinportfolio' ),
			'section' => 'mosinportfolio_cta',
			'type'    => 'checkbox',
		)
	);

	/* Social profiles. */
	$wp_customize->add_section(
		'mosinportfolio_social',
		array(
			'title'       => __( 'Social profiles', 'mosinportfolio' ),
			'description' => sprintf(
				/* translators: %s: link to the Menus screen. */
				__( 'Full profile URLs; empty ones are hidden. A menu assigned to the “Social Links” location (%s) replaces this list, if you need other sites or a custom order.', 'mosinportfolio' ),
				'<a href="' . esc_url( admin_url( 'nav-menus.php?action=locations' ) ) . '">' . esc_html__( 'Menus', 'mosinportfolio' ) . '</a>'
			),
			'panel'       => 'mosinportfolio_options',
		)
	);
	foreach ( mosinportfolio_social_networks() as $network => $label ) {
		mosinportfolio_customize_add(
			$wp_customize,
			'mosinportfolio_social_' . $network,
			'esc_url_raw',
			array(
				'label'       => $label,
				'section'     => 'mosinportfolio_social',
				'type'        => 'url',
				'input_attrs' => array( 'placeholder' => 'https://' ),
			)
		);
	}

	/* CV. */
	$wp_customize->add_section(
		'mosinportfolio_cv',
		array(
			'title'       => __( 'CV / résumé', 'mosinportfolio' ),
			'description' => __( 'A PDF (or Word file) offered as a download on the About page. Leave empty to hide the button.', 'mosinportfolio' ),
			'panel'       => 'mosinportfolio_options',
		)
	);
	$defaults = mosinportfolio_customizer_defaults();
	$wp_customize->add_setting(
		'mosinportfolio_cv',
		array(
			'default'           => $defaults['mosinportfolio_cv'],
			'sanitize_callback' => 'mosinportfolio_sanitize_cv',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'mosinportfolio_cv',
			array(
				'label'     => __( 'CV file', 'mosinportfolio' ),
				'section'   => 'mosinportfolio_cv',
				'mime_type' => 'application',
			)
		)
	);
	mosinportfolio_customize_add(
		$wp_customize,
		'mosinportfolio_cv_label',
		'sanitize_text_field',
		array(
			'label'       => __( 'Button label', 'mosinportfolio' ),
			'section'     => 'mosinportfolio_cv',
			'type'        => 'text',
			'input_attrs' => array( 'placeholder' => __( 'Download CV', 'mosinportfolio' ) ),
		)
	);
}
add_action( 'customize_register', 'mosinportfolio_customize_register' );

/**
 * Apply the footer CTA toggle (templates can still turn it off with the filter).
 *
 * @param bool $show Show.
 * @return bool
 */
function mosinportfolio_customizer_footer_cta( $show ) {
	return $show && (bool) mosinportfolio_option( 'mosinportfolio_footer_cta' );
}
add_filter( 'mosinportfolio_show_footer_cta', 'mosinportfolio_customizer_footer_cta', 5 );
