<?php
/**
 * Custom post types and taxonomies.
 *
 *   project       /projects/        public, archive, + project_type (/project-type/<slug>/)
 *   experience    (no URL)          admin only: jobs and education for the timeline
 *   service       (no URL)          admin only: what I offer, pulled into sections
 *   testimonial   (no URL)          admin only: client quotes
 *   skill         (taxonomy)        admin only: tech stack tags, shared by projects and experience
 *
 * Rewrite rules are flushed on theme switch and whenever MOSINPORTFOLIO_REWRITE_VERSION
 * changes, so editing a slug here only needs a version bump.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bump when a post type / taxonomy slug or archive changes.
 */
define( 'MOSINPORTFOLIO_REWRITE_VERSION', '1' );

/**
 * Build the standard label set for a post type.
 *
 * @param string $singular Singular name (translated).
 * @param string $plural   Plural name (translated).
 * @param array  $extra    Label overrides.
 * @return array
 */
function mosinportfolio_post_type_labels( $singular, $plural, $extra = array() ) {
	return array_merge(
		array(
			'name'                  => $plural,
			'singular_name'         => $singular,
			'menu_name'             => $plural,
			'all_items'             => $plural,
			/* translators: %s: singular name of the content type. */
			'add_new_item'          => sprintf( __( 'Add New %s', 'mosinportfolio' ), $singular ),
			/* translators: %s: singular name of the content type. */
			'edit_item'             => sprintf( __( 'Edit %s', 'mosinportfolio' ), $singular ),
			/* translators: %s: singular name of the content type. */
			'new_item'              => sprintf( __( 'New %s', 'mosinportfolio' ), $singular ),
			/* translators: %s: singular name of the content type. */
			'view_item'             => sprintf( _x( 'View %s', 'single item', 'mosinportfolio' ), $singular ),
			/* translators: %s: plural name of the content type. */
			'view_items'            => sprintf( _x( 'View %s', 'all items', 'mosinportfolio' ), $plural ),
			/* translators: %s: plural name of the content type. */
			'search_items'          => sprintf( __( 'Search %s', 'mosinportfolio' ), $plural ),
			/* translators: %s: plural name of the content type (lowercase). */
			'not_found'             => sprintf( __( 'No %s found.', 'mosinportfolio' ), strtolower( $plural ) ),
			/* translators: %s: plural name of the content type (lowercase). */
			'not_found_in_trash'    => sprintf( __( 'No %s found in Trash.', 'mosinportfolio' ), strtolower( $plural ) ),
			/* translators: %s: singular name of the content type. */
			'archives'              => sprintf( __( '%s Archive', 'mosinportfolio' ), $singular ),
			'featured_image'        => __( 'Featured image', 'mosinportfolio' ),
			'set_featured_image'    => __( 'Set featured image', 'mosinportfolio' ),
			'remove_featured_image' => __( 'Remove featured image', 'mosinportfolio' ),
			'use_featured_image'    => __( 'Use as featured image', 'mosinportfolio' ),
		),
		$extra
	);
}

/**
 * Build the label set for a taxonomy.
 *
 * @param string $singular Singular name (translated).
 * @param string $plural   Plural name (translated).
 * @return array
 */
function mosinportfolio_taxonomy_labels( $singular, $plural ) {
	return array(
		'name'          => $plural,
		'singular_name' => $singular,
		'menu_name'     => $plural,
		/* translators: %s: plural name of the content type. */
		'all_items'     => sprintf( __( 'All %s', 'mosinportfolio' ), $plural ),
		/* translators: %s: singular name of the content type. */
		'edit_item'     => sprintf( __( 'Edit %s', 'mosinportfolio' ), $singular ),
		/* translators: %s: singular name of the content type. */
		'view_item'     => sprintf( __( 'View %s', 'mosinportfolio' ), $singular ),
		/* translators: %s: singular name of the content type. */
		'add_new_item'  => sprintf( __( 'Add New %s', 'mosinportfolio' ), $singular ),
		/* translators: %s: singular name of the content type. */
		'new_item_name' => sprintf( __( 'New %s Name', 'mosinportfolio' ), $singular ),
		/* translators: %s: plural name of the content type. */
		'search_items'  => sprintf( __( 'Search %s', 'mosinportfolio' ), $plural ),
		/* translators: %s: plural name of the content type (lowercase). */
		'not_found'     => sprintf( __( 'No %s found.', 'mosinportfolio' ), strtolower( $plural ) ),
		/* translators: %s: plural name of the content type. */
		'back_to_items' => sprintf( __( '&larr; Back to %s', 'mosinportfolio' ), $plural ),
	);
}

/**
 * Register post types and taxonomies.
 */
function mosinportfolio_register_post_types() {

	// Project type first, so its rules are matched before the project permastruct.
	register_taxonomy(
		'project_type',
		array( 'project' ),
		array(
			'labels'            => mosinportfolio_taxonomy_labels( __( 'Project Type', 'mosinportfolio' ), __( 'Project Types', 'mosinportfolio' ) ),
			'description'       => __( 'Used for the filters on the projects page.', 'mosinportfolio' ),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'project-type',
				'with_front' => false,
			),
		)
	);

	// Skills have no public archive: they are tags for the stack and the skills sections.
	register_taxonomy(
		'skill',
		array( 'project', 'experience' ),
		array(
			'labels'             => mosinportfolio_taxonomy_labels( __( 'Skill', 'mosinportfolio' ), __( 'Skills', 'mosinportfolio' ) ),
			'description'        => __( 'Languages, frameworks and tools. Tag projects and roles with them; the group and order fields drive the skills sections.', 'mosinportfolio' ),
			'hierarchical'       => false,
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => false,
			'show_tagcloud'      => false,
			'show_admin_column'  => true,
			'show_in_rest'       => true,
			'rewrite'            => false,
			'query_var'          => false,
		)
	);

	register_post_type(
		'project',
		array(
			'labels'          => mosinportfolio_post_type_labels( __( 'Project', 'mosinportfolio' ), __( 'Projects', 'mosinportfolio' ) ),
			'description'     => __( 'Case studies and selected work.', 'mosinportfolio' ),
			'public'          => true,
			'has_archive'     => 'projects',
			'rewrite'         => array(
				'slug'       => 'projects',
				'with_front' => false,
			),
			'menu_position'   => 20,
			'menu_icon'       => 'dashicons-portfolio',
			'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			'taxonomies'      => array( 'project_type', 'skill' ),
			'show_in_rest'    => true,
			'capability_type' => 'post',
		)
	);

	// The rest have no front-end URL of their own.
	$internal = array(
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_nav_menus'   => false,
		'show_in_rest'        => true,
		'exclude_from_search' => true,
		'publicly_queryable'  => false,
		'has_archive'         => false,
		'rewrite'             => false,
		'query_var'           => false,
		'capability_type'     => 'post',
	);

	register_post_type(
		'experience',
		array_merge(
			$internal,
			array(
				'labels'        => mosinportfolio_post_type_labels(
					__( 'Experience', 'mosinportfolio' ),
					__( 'Experience', 'mosinportfolio' ),
					array(
						'all_items'          => __( 'All Experience', 'mosinportfolio' ),
						'featured_image'     => __( 'Company logo', 'mosinportfolio' ),
						'set_featured_image' => __( 'Set company logo', 'mosinportfolio' ),
					)
				),
				'description'   => __( 'Jobs and education for the timeline. Title = role (or degree), content = a short summary.', 'mosinportfolio' ),
				'menu_position' => 21,
				'menu_icon'     => 'dashicons-businessman',
				'supports'      => array( 'title', 'editor', 'thumbnail', 'revisions' ),
				'taxonomies'    => array( 'skill' ),
			)
		)
	);

	register_post_type(
		'service',
		array_merge(
			$internal,
			array(
				'labels'        => mosinportfolio_post_type_labels( __( 'Service', 'mosinportfolio' ), __( 'Services', 'mosinportfolio' ) ),
				'description'   => __( 'What I offer. Title = service, excerpt = one-line summary, content = details.', 'mosinportfolio' ),
				'menu_position' => 22,
				'menu_icon'     => 'dashicons-screenoptions',
				'supports'      => array( 'title', 'editor', 'excerpt', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'testimonial',
		array_merge(
			$internal,
			array(
				'labels'        => mosinportfolio_post_type_labels(
					__( 'Testimonial', 'mosinportfolio' ),
					__( 'Testimonials', 'mosinportfolio' ),
					array(
						'featured_image'     => __( 'Client photo', 'mosinportfolio' ),
						'set_featured_image' => __( 'Set client photo', 'mosinportfolio' ),
					)
				),
				'description'   => __( 'Client quotes. Title = client name, content = the quote.', 'mosinportfolio' ),
				'menu_position' => 23,
				'menu_icon'     => 'dashicons-format-quote',
				'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			)
		)
	);
}
add_action( 'init', 'mosinportfolio_register_post_types' );

/**
 * Better "Enter title here" placeholders.
 *
 * @param string  $text Placeholder.
 * @param WP_Post $post Post.
 * @return string
 */
function mosinportfolio_title_placeholder( $text, $post ) {
	switch ( $post->post_type ) {
		case 'project':
			return __( 'Project name', 'mosinportfolio' );
		case 'experience':
			return __( 'Role or degree, e.g. Senior WordPress Developer', 'mosinportfolio' );
		case 'service':
			return __( 'Service name', 'mosinportfolio' );
		case 'testimonial':
			return __( 'Client name', 'mosinportfolio' );
	}
	return $text;
}
add_filter( 'enter_title_here', 'mosinportfolio_title_placeholder', 10, 2 );

/**
 * The projects archive and project-type pages follow the manual order
 * (menu_order), then newest first, and show every project (the filter is client-side).
 *
 * @param WP_Query $query Query.
 */
function mosinportfolio_order_post_types( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'project' ) || $query->is_tax( 'project_type' ) ) {
		$query->set(
			'orderby',
			array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			)
		);
		$query->set( 'posts_per_page', -1 );
	}
}
add_action( 'pre_get_posts', 'mosinportfolio_order_post_types' );

/**
 * Flush rewrite rules when the theme is activated.
 */
function mosinportfolio_flush_rewrites_on_switch() {
	mosinportfolio_register_post_types();
	flush_rewrite_rules();
	update_option( 'mosinportfolio_rewrite_version', MOSINPORTFOLIO_REWRITE_VERSION );
}
add_action( 'after_switch_theme', 'mosinportfolio_flush_rewrites_on_switch' );

/**
 * Flush once when MOSINPORTFOLIO_REWRITE_VERSION changes (theme already active, or updated).
 */
function mosinportfolio_maybe_flush_rewrites() {
	if ( get_option( 'mosinportfolio_rewrite_version' ) !== MOSINPORTFOLIO_REWRITE_VERSION ) {
		flush_rewrite_rules();
		update_option( 'mosinportfolio_rewrite_version', MOSINPORTFOLIO_REWRITE_VERSION );
	}
}
add_action( 'init', 'mosinportfolio_maybe_flush_rewrites', 99 );

/**
 * Remove the rules when switching away, so /projects/ doesn't linger.
 */
function mosinportfolio_flush_rewrites_on_leave() {
	delete_option( 'mosinportfolio_rewrite_version' );
	unregister_post_type( 'project' );
	unregister_taxonomy( 'project_type' );
	flush_rewrite_rules();
}
add_action( 'switch_theme', 'mosinportfolio_flush_rewrites_on_leave' );
