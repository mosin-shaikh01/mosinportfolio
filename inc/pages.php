<?php
/**
 * About and Contact page templates: field defaults and helpers.
 *
 * The short texts on page-templates/template-about.php and template-contact.php
 * are ACF fields on the page itself ("About page" / "Contact page" groups in
 * acf-json/). Every empty field falls back to a default here, so both templates
 * are complete with no fields filled in, or with ACF off. The long texts are
 * the page content: the story on About, the intro on Contact.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default text for the About and Contact fields (field name => value).
 *
 * @return array<string,string>
 */
function mosinportfolio_page_defaults() {
	return apply_filters(
		'mosinportfolio_page_defaults',
		array(
			// About.
			'about_title'          => __( 'About me', 'mosinportfolio' ),
			'about_intro'          => __( 'WordPress developer who cares about the details: fast pages, considered motion and an editor clients enjoy using.', 'mosinportfolio' ),
			'about_story_title'    => __( 'Hi, I’m *Mosin*', 'mosinportfolio' ),
			'about_skills_title'   => __( 'Tools of *the trade*', 'mosinportfolio' ),
			'about_skills_text'    => __( 'The stack I reach for every day, grouped by where it sits in a project.', 'mosinportfolio' ),
			'about_work_title'     => __( 'Where I’ve *worked*', 'mosinportfolio' ),
			'about_edu_title'      => __( 'Where I *learned*', 'mosinportfolio' ),

			// Contact.
			'contact_title'        => __( 'Let’s talk', 'mosinportfolio' ),
			'contact_response'     => __( 'I usually reply within one working day.', 'mosinportfolio' ),
			'contact_form_title'   => __( 'Start a project', 'mosinportfolio' ),
			'contact_faq_title'    => __( 'Questions, *answered*', 'mosinportfolio' ),
			'contact_faq_1_q'      => __( 'What kind of projects do you take on?', 'mosinportfolio' ),
			'contact_faq_1_a'      => __( 'Custom WordPress themes, WooCommerce stores, landing pages with motion, and ongoing improvements to existing sites. If it runs on WordPress, ask.', 'mosinportfolio' ),
			'contact_faq_2_q'      => __( 'How long does a website take?', 'mosinportfolio' ),
			'contact_faq_2_a'      => __( 'A typical custom theme takes three to six weeks from the first call to launch. Smaller sites can be quicker; stores with custom features take longer. You get a timeline with dates before work starts.', 'mosinportfolio' ),
			'contact_faq_3_q'      => __( 'How do you price your work?', 'mosinportfolio' ),
			'contact_faq_3_a'      => __( 'Per project, with a fixed quote after a short call about scope. Smaller changes and support are billed by the hour or as a monthly plan.', 'mosinportfolio' ),
			'contact_faq_4_q'      => __( 'Will I be able to edit the site myself?', 'mosinportfolio' ),
			'contact_faq_4_a'      => __( 'Yes. Every site gets editing screens built around its content, no page builder to fight with, and a walkthrough at launch.', 'mosinportfolio' ),
			'contact_faq_5_q'      => __( 'Do you work with agencies and designers?', 'mosinportfolio' ),
			'contact_faq_5_a'      => __( 'Often. I can build from your Figma files under your brand, join your project board and work with your team’s workflow.', 'mosinportfolio' ),
			'contact_faq_6_q'      => '',
			'contact_faq_6_a'      => '',
		)
	);
}

/**
 * A page-template field with its default (current page).
 *
 * @param string           $name Field name.
 * @param int|WP_Post|null $post Page (default: current post).
 * @return string
 */
function mosinportfolio_page_field( $name, $post = null ) {
	$defaults = mosinportfolio_page_defaults();
	return trim( (string) mosinportfolio_field( $name, $post, isset( $defaults[ $name ] ) ? $defaults[ $name ] : '' ) );
}

/**
 * FAQ items on the contact page, each array( question, answer ). An item shows
 * when both parts are filled (defaults count). A question of "-" removes that
 * item, default included.
 *
 * @param int|WP_Post|null $post Page.
 * @return array[]
 */
function mosinportfolio_contact_faqs( $post = null ) {
	$items = array();
	for ( $i = 1; $i <= 6; $i++ ) {
		$question = mosinportfolio_page_field( "contact_faq_{$i}_q", $post );
		$answer   = mosinportfolio_page_field( "contact_faq_{$i}_a", $post );
		if ( '' !== $question && '-' !== $question && '' !== $answer ) {
			$items[] = array( $question, $answer );
		}
	}
	return $items;
}

/**
 * The portrait set in Customize → Theme Options → Home page (attachment ID or 0).
 *
 * @return int
 */
function mosinportfolio_portrait_id() {
	$id = absint( mosinportfolio_option( 'mosinportfolio_home_portrait' ) );
	return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
}
