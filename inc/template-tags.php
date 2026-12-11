<?php
/**
 * Template tags: small output helpers used across templates.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return an inline SVG icon (24x24, stroke-based, currentColor).
 *
 * @param string $name  Icon name.
 * @param string $class Optional extra class.
 * @return string SVG markup, or an empty string for an unknown name.
 */
function mosinportfolio_get_icon( $name, $class = '' ) {
	$paths = array(
		'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
		'arrow-right'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrow-left'     => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
		'arrow-up'       => '<path d="M12 19V5M6 11l6-6 6 6"/>',
		'arrow-down'     => '<path d="M12 5v14M6 13l6 6 6-6"/>',
		'sparkle'        => '<path d="M12 3c.6 5.4 3.6 8.4 9 9-5.4.6-8.4 3.6-9 9-.6-5.4-3.6-8.4-9-9 5.4-.6 8.4-3.6 9-9Z"/>',
		'plus'           => '<path d="M12 5v14M5 12h14"/>',
		'close'          => '<path d="M6 6l12 12M18 6 6 18"/>',
		'menu'           => '<path d="M4 8h16M4 16h16"/>',
		'code'           => '<path d="m8 8-4 4 4 4M16 8l4 4-4 4M14 5l-4 14"/>',
		'palette'        => '<path d="M12 3a9 9 0 1 0 0 18c1.1 0 1.5-.8 1.5-1.6 0-1.3-1-1.6-1-2.9 0-1 .8-1.5 1.8-1.5H17a4 4 0 0 0 4-4c0-4.4-4-8-9-8Z"/><circle cx="7.5" cy="11" r="1"/><circle cx="10.5" cy="7" r="1"/><circle cx="15" cy="7.5" r="1"/>',
		'rocket'         => '<path d="M5 15c-1.5 1.3-2 5-2 5s3.7-.5 5-2c.7-.8.7-2.1-.1-2.9a2.1 2.1 0 0 0-2.9-.1Z"/><path d="M12 15 9 12a22 22 0 0 1 2-4 13 13 0 0 1 11-6c0 2.7-.8 7.5-6 11a22 22 0 0 1-4 2Z"/><path d="M9 12H4s.5-3 2-4c1.6-1.1 5 0 5 0M12 15v5s3-.5 4-2c1.1-1.6 0-5 0-5"/>',
		'chart'          => '<path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 6-6"/>',
		'globe'          => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
		'mail'           => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'phone'          => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'sun'            => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
		'moon'           => '<path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5Z"/>',
		'check'          => '<path d="m5 12 5 5L20 7"/>',
		'chevron-down'   => '<path d="m6 9 6 6 6-6"/>',
		'search'         => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'link'           => '<path d="M10 14a4.5 4.5 0 0 0 6.4 0l3-3a4.5 4.5 0 0 0-6.4-6.4l-1 1"/><path d="M14 10a4.5 4.5 0 0 0-6.4 0l-3 3a4.5 4.5 0 0 0 6.4 6.4l1-1"/>',
		'clock'          => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'map-pin'        => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
		// Social (simple stroke drawings that match the set above).
		'linkedin'       => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10.5V17M8 7.25v.01M12 17v-6.5M12 13.5a2.5 2.5 0 0 1 5 0V17"/>',
		'instagram'      => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5v.01"/>',
		'x'              => '<path d="M4 4h4.5L20 20h-4.5L4 4ZM4 20l6.6-6.6M20 4l-6.6 6.6"/>',
		'facebook'       => '<path d="M14 21v-7.5h3l.5-3.5H14V8.2c0-1 .4-1.7 1.8-1.7h1.8V3.4A21 21 0 0 0 15 3.2c-2.6 0-4.4 1.6-4.4 4.5V10H7.6v3.5h3V21"/>',
		'github'         => '<path d="M9 19c-4 1.4-4-2-6-2.5M15 21v-3.5c0-1 .1-1.4-.5-2 2.8-.3 5.5-1.4 5.5-6a4.6 4.6 0 0 0-1.3-3.2 4.2 4.2 0 0 0-.1-3.2s-1.1-.3-3.5 1.3a12 12 0 0 0-6.2 0C6.5 2.8 5.4 3.1 5.4 3.1a4.2 4.2 0 0 0-.1 3.2A4.6 4.6 0 0 0 4 9.5c0 4.6 2.7 5.7 5.5 6-.6.6-.6 1.2-.5 2V21"/>',
		'youtube'        => '<rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="m10 9 5 3-5 3V9Z"/>',
		'dribbble'       => '<circle cx="12" cy="12" r="9"/><path d="M8.6 3.7c3.6 4.3 5.6 9.4 6.4 16.6M3.1 10.6c5.7.4 11.3-1 15.2-5M5.6 18.4c3.4-4.4 8.8-6 15.2-4.3"/>',
		'behance'        => '<path d="M3 6h5a3 3 0 0 1 0 6H3V6Zm0 6h5.5a3 3 0 0 1 0 6H3v-6ZM15 7h5M14 14.5h7a3.5 3.5 0 1 0-1 2.5"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="icon icon-%1$s%2$s" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		$class ? ' ' . esc_attr( $class ) : '',
		$paths[ $name ] // Static, trusted markup.
	);
}

/**
 * Echo an inline SVG icon.
 *
 * @param string $name  Icon name.
 * @param string $class Optional extra class.
 */
function mosinportfolio_icon( $name, $class = '' ) {
	echo mosinportfolio_get_icon( $name, $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
}

/**
 * Build button markup (pill with rolling label, optional icon).
 *
 * @param string $label Visible text (plain text, escaped here).
 * @param string $url   Link URL. Empty string renders a <button>.
 * @param array  $args  {
 *     Optional.
 *
 *     @type string $variant primary|gradient|outline|ghost. Default 'primary'.
 *     @type string $size    sm|md|lg. Default 'md'.
 *     @type string $icon    Icon name from mosinportfolio_get_icon(), or '' for none. Default ''.
 *     @type string $class   Extra classes.
 *     @type string $type    Button type when no URL. Default 'button'.
 *     @type bool   $magnetic Add data-magnetic. Default false.
 *     @type array  $attrs   Extra HTML attributes (name => value).
 * }
 * @return string
 */
function mosinportfolio_get_button( $label, $url = '', $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'variant'  => 'primary',
			'size'     => 'md',
			'icon'     => '',
			'class'    => '',
			'type'     => 'button',
			'magnetic' => false,
			'attrs'    => array(),
		)
	);

	$classes = array( 'btn', 'btn--' . sanitize_html_class( $args['variant'] ) );
	if ( 'md' !== $args['size'] ) {
		$classes[] = 'btn--' . sanitize_html_class( $args['size'] );
	}
	if ( $args['class'] ) {
		$classes[] = $args['class'];
	}

	$attrs          = (array) $args['attrs'];
	$attrs['class'] = implode( ' ', $classes );
	if ( $args['magnetic'] ) {
		$attrs['data-magnetic'] = '';
	}
	if ( $url ) {
		$tag           = 'a';
		$attrs['href'] = esc_url( $url );
	} else {
		$tag           = 'button';
		$attrs['type'] = in_array( $args['type'], array( 'button', 'submit', 'reset' ), true ) ? $args['type'] : 'button';
	}

	$attr_html = '';
	foreach ( $attrs as $name => $value ) {
		$attr_html .= '' === $value
			? ' ' . esc_attr( $name )
			: sprintf( ' %s="%s"', esc_attr( $name ), esc_attr( $value ) );
	}

	// Ghost buttons use an underline instead of the rolling label.
	$data_text = 'ghost' === $args['variant'] ? '' : sprintf( ' data-text="%s"', esc_attr( $label ) );
	$inner     = sprintf( '<span class="btn__label"><span class="btn__text"%s>%s</span></span>', $data_text, esc_html( $label ) );
	if ( $args['icon'] ) {
		$inner .= '<span class="btn__icon">' . mosinportfolio_get_icon( $args['icon'] ) . '</span>';
	}

	return sprintf( '<%1$s%2$s>%3$s</%1$s>', $tag, $attr_html, $inner );
}

/**
 * Echo a button. See mosinportfolio_get_button().
 *
 * @param string $label Visible text.
 * @param string $url   Link URL, or '' for a <button>.
 * @param array  $args  Options.
 */
function mosinportfolio_button( $label, $url = '', $args = array() ) {
	echo mosinportfolio_get_button( $label, $url, $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
}

/**
 * URL of a bundled brand image in assets/img/.
 *
 * @param string $variant 'mark' (blue -> teal, for light backgrounds), 'mark-dark'
 *                        (with the amber tip, for dark backgrounds) or 'favicon'.
 * @return string
 */
function mosinportfolio_logo_url( $variant = 'mark-dark' ) {
	$files = array(
		'mark'      => 'mark.svg',
		'mark-dark' => 'mark-dark.svg',
		'favicon'   => 'favicon.svg',
	);
	$file  = isset( $files[ $variant ] ) ? $files[ $variant ] : $files['mark-dark'];
	return MOSINPORTFOLIO_URI . '/assets/img/' . $file;
}

/**
 * Output the site logo: the Customizer logo if set, otherwise the bundled
 * MS monogram plus the site name as live text (set in Bricolage Grotesque).
 *
 * @param string $class Extra class for the wrapper link.
 * @param bool   $show_name Print the site name next to the mark. Default true.
 */
function mosinportfolio_site_logo( $class = '', $show_name = true ) {
	$classes = trim( 'site-logo ' . $class );
	$name    = get_bloginfo( 'name', 'display' );

	if ( has_custom_logo() ) {
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		printf(
			'<a href="%1$s" class="%2$s" rel="home">%3$s</a>',
			esc_url( home_url( '/' ) ),
			esc_attr( $classes ),
			wp_get_attachment_image( $logo_id, 'full', false, array( 'alt' => $name ) )
		);
		return;
	}

	// Both marks are printed; components.css shows the one for the active theme (dark is the default).
	printf(
		'<a href="%1$s" class="%2$s" rel="home"%5$s><img class="site-logo__img site-logo__img--dark" src="%3$s" alt="" width="96" height="96"><img class="site-logo__img site-logo__img--light" src="%4$s" alt="" width="96" height="96">%6$s</a>',
		esc_url( home_url( '/' ) ),
		esc_attr( $classes ),
		esc_url( mosinportfolio_logo_url( 'mark-dark' ) ),
		esc_url( mosinportfolio_logo_url( 'mark' ) ),
		$show_name ? '' : ' aria-label="' . esc_attr( $name ) . '"',
		$show_name ? '<span class="site-logo__name">' . esc_html( $name ) . '</span>' : ''
	);
}

/**
 * Contact details shown in the header, full-screen menu, footer and contact page.
 *
 * Set in Customize → Theme Options → Contact details. Empty values are not
 * shown. Filter with 'mosinportfolio_contact_info'.
 *
 * @return array{email:string,phone:string,location:string}
 */
function mosinportfolio_contact_info() {
	return apply_filters(
		'mosinportfolio_contact_info',
		array(
			'email'    => sanitize_email( (string) mosinportfolio_option( 'mosinportfolio_email' ) ),
			'phone'    => (string) mosinportfolio_option( 'mosinportfolio_phone' ),
			'location' => (string) mosinportfolio_option( 'mosinportfolio_location' ),
		)
	);
}

/**
 * The main call to action (header pill, menu and footer).
 *
 * URL order: the Customizer URL, the page with the slug "contact", then /contact/.
 * Filter with 'mosinportfolio_cta'.
 *
 * @return array{label:string,url:string}
 */
function mosinportfolio_cta() {
	$label = trim( (string) mosinportfolio_option( 'mosinportfolio_cta_label' ) );
	$url   = (string) mosinportfolio_option( 'mosinportfolio_cta_url' );

	if ( ! $url ) {
		$contact = get_page_by_path( 'contact' );
		$url     = $contact ? get_permalink( $contact ) : home_url( '/contact/' );
	}

	return apply_filters(
		'mosinportfolio_cta',
		array(
			'label' => '' !== $label ? $label : __( 'Let’s talk', 'mosinportfolio' ),
			'url'   => $url,
		)
	);
}

/**
 * Availability badge text, or an empty string when the badge is switched off.
 *
 * Filter with 'mosinportfolio_availability'.
 *
 * @return string
 */
function mosinportfolio_availability() {
	$on    = (bool) mosinportfolio_option( 'mosinportfolio_available' );
	$label = trim( (string) mosinportfolio_option( 'mosinportfolio_available_label' ) );
	$text  = $on ? ( '' !== $label ? $label : __( 'Available for work', 'mosinportfolio' ) ) : '';
	return (string) apply_filters( 'mosinportfolio_availability', $text );
}

/**
 * Echo the pulsing availability badge, if switched on.
 *
 * @param string $class Extra class.
 */
function mosinportfolio_availability_badge( $class = '' ) {
	$text = mosinportfolio_availability();
	if ( '' === $text ) {
		return;
	}
	printf(
		'<span class="status-badge%1$s"><span class="status-badge__dot" aria-hidden="true"></span>%2$s</span>',
		$class ? ' ' . esc_attr( $class ) : '',
		esc_html( $text )
	);
}

/**
 * Echo the main call to action as a round arrow button joined to an amber pill.
 *
 * @param string     $size  sm|md|lg.
 * @param string     $class Extra class on the wrapper.
 * @param array|null $link  Optional array( 'label', 'url' ) instead of the main call to action.
 */
function mosinportfolio_cta_pair( $size = 'md', $class = '', $link = null ) {
	$cta = is_array( $link ) ? wp_parse_args( $link, mosinportfolio_cta() ) : mosinportfolio_cta();
	printf(
		'<a class="cta-pair cta-pair--%1$s%2$s" href="%3$s" data-magnetic><span class="cta-pair__orb" aria-hidden="true">%4$s</span><span class="cta-pair__label">%5$s</span></a>',
		esc_attr( $size ),
		$class ? ' ' . esc_attr( $class ) : '',
		esc_url( $cta['url'] ),
		mosinportfolio_get_icon( 'arrow-right' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
		esc_html( $cta['label'] )
	);
}

/**
 * Social profiles from the Customizer, in display order. Empty ones are left out.
 *
 * Filter with 'mosinportfolio_social_links'.
 *
 * @return array[] Each array( 'network' => icon name, 'label' => string, 'url' => string ).
 */
function mosinportfolio_social_links() {
	$links = array();
	foreach ( mosinportfolio_social_networks() as $network => $label ) {
		$url = (string) mosinportfolio_option( 'mosinportfolio_social_' . $network );
		if ( '' !== $url ) {
			$links[] = array(
				'network' => $network,
				'label'   => $label,
				'url'     => $url,
			);
		}
	}
	return apply_filters( 'mosinportfolio_social_links', $links );
}

/**
 * Whether there are social links to show (a Social Links menu or Customizer URLs).
 *
 * @return bool
 */
function mosinportfolio_has_social() {
	return has_nav_menu( 'social' ) || (bool) mosinportfolio_social_links();
}

/**
 * Output the social links: the menu in the "social" location when one is
 * assigned, otherwise the Customizer profiles, with the same markup.
 *
 * @param string $variant social|social-text|plain.
 */
function mosinportfolio_social_nav( $variant = 'social' ) {
	if ( has_nav_menu( 'social' ) ) {
		mosinportfolio_nav_menu( 'social', $variant );
		return;
	}

	$links = mosinportfolio_social_links();
	if ( ! $links ) {
		return;
	}

	// Feed the profiles through the theme walker as menu-item lookalikes.
	$items = array();
	foreach ( $links as $i => $link ) {
		$items[] = (object) array(
			'ID'               => -1 - $i,
			'db_id'            => -1 - $i,
			'menu_item_parent' => 0,
			'object_id'        => 0,
			'object'           => 'custom',
			'type'             => 'custom',
			'title'            => $link['label'],
			'url'              => $link['url'],
			'target'           => '',
			'attr_title'       => '',
			'xfn'              => 'me',
			'classes'          => array( 'menu-item', 'menu-item-type-custom', 'menu-item--' . $link['network'] ),
			'current'          => false,
		);
	}
	$args = (object) array(
		'mosinportfolio_variant' => $variant,
		'walker'                 => new MosinPortfolio_Walker_Nav(),
		'item_spacing'           => 'discard',
		'before'                 => '',
		'after'                  => '',
		'link_before'            => '',
		'link_after'             => '',
	);

	printf(
		'<ul class="menu menu--%1$s">%2$s</ul>',
		esc_attr( $variant ),
		walk_nav_menu_tree( $items, 1, $args ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the walker.
	);
}

/**
 * The CV download, if a file is set in the Customizer.
 *
 * @return array{url:string,label:string,size:string}|null
 */
function mosinportfolio_cv() {
	$id  = absint( mosinportfolio_option( 'mosinportfolio_cv' ) );
	$url = $id ? wp_get_attachment_url( $id ) : '';
	if ( ! $url ) {
		return null;
	}
	$label = trim( (string) mosinportfolio_option( 'mosinportfolio_cv_label' ) );
	$file  = get_attached_file( $id );
	return array(
		'url'   => $url,
		'label' => '' !== $label ? $label : __( 'Download CV', 'mosinportfolio' ),
		'size'  => ( $file && file_exists( $file ) ) ? size_format( filesize( $file ) ) : '',
	);
}
