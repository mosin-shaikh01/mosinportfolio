<?php
/**
 * Field helpers that work with or without ACF.
 *
 * Templates call these instead of get_field(), so the site never fatals when ACF
 * is deactivated: values fall back to the raw post meta ACF saved (same meta key
 * as the field name), and then to the default.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether ACF is active.
 *
 * @return bool
 */
function mosinportfolio_has_acf() {
	return function_exists( 'get_field' );
}

/**
 * Resolve a post ID argument (null = current post).
 *
 * @param int|WP_Post|null $post Post.
 * @return int
 */
function mosinportfolio_post_id( $post = null ) {
	if ( $post instanceof WP_Post ) {
		return (int) $post->ID;
	}
	return $post ? (int) $post : (int) get_the_ID();
}

/**
 * Get a field value.
 *
 * Only null, '' and empty arrays count as "empty" and return $default, so a
 * true/false field that is off still returns false.
 *
 * @param string           $name    Field name.
 * @param int|WP_Post|null $post    Post (default: current post).
 * @param mixed            $default Value when the field is empty.
 * @return mixed
 */
function mosinportfolio_field( $name, $post = null, $default = '' ) {
	$post_id = mosinportfolio_post_id( $post );
	if ( ! $post_id ) {
		return $default;
	}

	$value = mosinportfolio_has_acf()
		? get_field( $name, $post_id )
		: get_post_meta( $post_id, $name, true );

	if ( null === $value || '' === $value || array() === $value ) {
		return $default;
	}
	return $value;
}

/**
 * Get a rich-text (WYSIWYG) field as HTML. Without ACF the raw meta is run
 * through the same formatting ACF applies.
 *
 * @param string           $name Field name.
 * @param int|WP_Post|null $post Post.
 * @return string HTML (trusted editor content).
 */
function mosinportfolio_rich_field( $name, $post = null ) {
	$value = mosinportfolio_field( $name, $post );
	if ( ! is_string( $value ) || '' === trim( $value ) ) {
		return '';
	}
	return mosinportfolio_has_acf() ? $value : wpautop( do_shortcode( $value ) );
}

/**
 * Split a textarea field into a list (one item per line, blanks dropped).
 *
 * @param string           $name Field name.
 * @param int|WP_Post|null $post Post.
 * @return string[]
 */
function mosinportfolio_field_lines( $name, $post = null ) {
	$value = mosinportfolio_field( $name, $post );
	if ( ! is_string( $value ) ) {
		return array();
	}
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', $value ) ), 'strlen' ) );
}

/**
 * Collect numbered field sets (ACF free has no repeater).
 *
 * mosinportfolio_field_rows( 'project_result', 3, array( 'value', 'label' ) ) reads
 * project_result_1_value, project_result_1_label, … and returns
 * array( array( 'value' => …, 'label' => … ), … ). A row is skipped when its first
 * sub-field is empty.
 *
 * @param string           $prefix Field prefix, without the trailing underscore.
 * @param int              $count  Highest number.
 * @param string[]         $keys   Sub-field suffixes; the first one is required.
 * @param int|WP_Post|null $post   Post.
 * @return array[]
 */
function mosinportfolio_field_rows( $prefix, $count, $keys, $post = null ) {
	$rows = array();
	for ( $i = 1; $i <= $count; $i++ ) {
		$row = array();
		foreach ( $keys as $key ) {
			$row[ $key ] = mosinportfolio_field( "{$prefix}_{$i}_{$key}", $post );
		}
		if ( '' !== $row[ $keys[0] ] ) {
			$rows[] = $row;
		}
	}
	return $rows;
}

/**
 * Get a list of post IDs from a relationship / post-object field. Unpublished
 * posts are dropped, so templates can link to every ID returned.
 *
 * @param string           $name Field name.
 * @param int|WP_Post|null $post Post.
 * @return int[]
 */
function mosinportfolio_field_post_ids( $name, $post = null ) {
	$value = mosinportfolio_field( $name, $post, array() );
	$ids   = array();
	foreach ( (array) $value as $item ) {
		$id = $item instanceof WP_Post ? $item->ID : (int) $item;
		if ( $id && 'publish' === get_post_status( $id ) ) {
			$ids[] = $id;
		}
	}
	return $ids;
}

/**
 * Get a term field value (ACF term fields are stored as term meta).
 *
 * @param string      $name    Field name.
 * @param int|WP_Term $term    Term.
 * @param mixed       $default Value when the field is empty.
 * @return mixed
 */
function mosinportfolio_term_field( $name, $term, $default = '' ) {
	$term_id = $term instanceof WP_Term ? (int) $term->term_id : (int) $term;
	if ( ! $term_id ) {
		return $default;
	}

	$value = mosinportfolio_has_acf()
		? get_field( $name, 'term_' . $term_id )
		: get_term_meta( $term_id, $name, true );

	if ( null === $value || '' === $value || array() === $value ) {
		return $default;
	}
	return $value;
}
