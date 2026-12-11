<?php
/**
 * Content helpers: queries and formatted values for projects, experience,
 * services, testimonials and skills.
 *
 * Templates call these instead of building their own WP_Query or reading fields
 * directly, so ordering and fallbacks stay the same everywhere. Every helper
 * works without ACF (see inc/acf-helpers.php).
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/* ------------------------------------------------------------------ projects */

/**
 * Get published projects in the manual order (menu_order), then newest first.
 *
 * @param array $args {
 *     Optional.
 *
 *     @type int    $number   How many. -1 for all. Default -1.
 *     @type bool   $featured Only projects marked "Featured". Default false.
 *     @type int[]  $exclude  Post IDs to leave out.
 *     @type string $type     project_type slug to limit to.
 * }
 * @return WP_Post[]
 */
function mosinportfolio_get_projects( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'number'   => -1,
			'featured' => false,
			'exclude'  => array(),
			'type'     => '',
		)
	);

	$query = array(
		'post_type'           => 'project',
		'post_status'         => 'publish',
		'posts_per_page'      => (int) $args['number'],
		'post__not_in'        => array_map( 'intval', (array) $args['exclude'] ),
		'orderby'             => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( $args['featured'] ) {
		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- small table, few posts.
		$query['meta_query'] = array(
			array(
				'key'   => 'project_featured',
				'value' => '1',
			),
		);
	}
	if ( $args['type'] ) {
		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- small table, few posts.
		$query['tax_query'] = array(
			array(
				'taxonomy' => 'project_type',
				'field'    => 'slug',
				'terms'    => $args['type'],
			),
		);
	}

	return get_posts( apply_filters( 'mosinportfolio_projects_query', $query, $args ) );
}

/**
 * Project details for cards and the case-study hero.
 *
 * @param int|WP_Post|null $post Project (default: current post).
 * @return array{tagline:string,role:string,client:string,year:string,url:string,repo:string,accent:string,featured:bool,types:WP_Term[],stack:string[]}
 */
function mosinportfolio_project_meta( $post = null ) {
	$post_id = mosinportfolio_post_id( $post );
	$types   = get_the_terms( $post_id, 'project_type' );

	return array(
		'tagline'  => (string) mosinportfolio_field( 'project_tagline', $post_id ),
		'role'     => (string) mosinportfolio_field( 'project_role', $post_id ),
		'client'   => (string) mosinportfolio_field( 'project_client', $post_id ),
		'year'     => (string) mosinportfolio_field( 'project_year', $post_id ),
		'url'      => (string) mosinportfolio_field( 'project_url', $post_id ),
		'repo'     => (string) mosinportfolio_field( 'project_repo', $post_id ),
		'accent'   => (string) sanitize_hex_color( (string) mosinportfolio_field( 'project_accent', $post_id ) ),
		'featured' => (bool) mosinportfolio_field( 'project_featured', $post_id, false ),
		'types'    => is_array( $types ) ? $types : array(),
		'stack'    => mosinportfolio_post_skill_names( $post_id ),
	);
}

/**
 * Short category line for a project: its first project type and its first skill,
 * e.g. array( 'WooCommerce', 'GSAP' ). Shown as "WooCommerce · GSAP".
 *
 * @param array|int|WP_Post|null $meta Result of mosinportfolio_project_meta(), or a project.
 * @return string[]
 */
function mosinportfolio_project_cats( $meta = null ) {
	if ( ! is_array( $meta ) ) {
		$meta = mosinportfolio_project_meta( $meta );
	}
	return array_values(
		array_filter(
			array_merge(
				array_slice( wp_list_pluck( $meta['types'], 'name' ), 0, 1 ),
				array_slice( $meta['stack'], 0, 1 )
			)
		)
	);
}

/**
 * First and last "Year" across the given projects (0 when none is set).
 *
 * @param WP_Post[] $projects Projects.
 * @return int[] array( first, last ).
 */
function mosinportfolio_project_year_range( $projects ) {
	$years = array();
	foreach ( $projects as $project ) {
		$year = (int) mosinportfolio_field( 'project_year', $project );
		if ( $year ) {
			$years[] = $year;
		}
	}
	return $years ? array( min( $years ), max( $years ) ) : array( 0, 0 );
}

/**
 * The project's headline numbers (up to three).
 *
 * @param int|WP_Post|null $post Project.
 * @return array[] Each array( 'value' => string, 'label' => string ).
 */
function mosinportfolio_project_stats( $post = null ) {
	return mosinportfolio_field_rows( 'project_stat', 3, array( 'value', 'label' ), $post );
}

/**
 * Attachment IDs of the project's gallery, in order.
 *
 * @param int|WP_Post|null $post Project.
 * @return int[]
 */
function mosinportfolio_project_gallery( $post = null ) {
	$ids = array();
	for ( $i = 1; $i <= 6; $i++ ) {
		$value = mosinportfolio_field( "project_gallery_{$i}", $post );
		$id    = is_array( $value ) && isset( $value['ID'] ) ? (int) $value['ID'] : (int) $value;
		if ( $id && wp_attachment_is_image( $id ) ) {
			$ids[] = $id;
		}
	}
	return $ids;
}

/**
 * The project after this one in the archive order, wrapping to the first.
 *
 * @param int|WP_Post|null $post Project.
 * @return WP_Post|null Null when there is no other project.
 */
function mosinportfolio_next_project( $post = null ) {
	$post_id  = mosinportfolio_post_id( $post );
	$projects = mosinportfolio_get_projects();
	$count    = count( $projects );
	if ( $count < 2 ) {
		return null;
	}
	foreach ( $projects as $i => $project ) {
		if ( $project->ID === $post_id ) {
			return $projects[ ( $i + 1 ) % $count ];
		}
	}
	return $projects[0];
}

/* ------------------------------------------------------------------ experience */

/**
 * Get timeline entries, newest start date first.
 *
 * @param string $kind 'work', 'education' or '' for both.
 * @return WP_Post[]
 */
function mosinportfolio_get_experience( $kind = 'work' ) {
	$posts = get_posts(
		array(
			'post_type'      => 'experience',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'no_found_rows'  => true,
		)
	);

	if ( $kind ) {
		$posts = array_values(
			array_filter(
				$posts,
				function ( $post ) use ( $kind ) {
					return mosinportfolio_field( 'experience_kind', $post, 'work' ) === $kind;
				}
			)
		);
	}

	// Sort in PHP so entries with no start date still show (last) and current roles lead ties.
	usort(
		$posts,
		function ( $a, $b ) {
			$sa = (string) mosinportfolio_field( 'experience_start', $a );
			$sb = (string) mosinportfolio_field( 'experience_start', $b );
			if ( $sa !== $sb ) {
				return strcmp( $sb, $sa );
			}
			return (int) mosinportfolio_field( 'experience_current', $b, false ) - (int) mosinportfolio_field( 'experience_current', $a, false );
		}
	);

	return $posts;
}

/**
 * Turn a stored date (Ymd, or anything strtotime reads) into a timestamp.
 *
 * @param string $value Date.
 * @return int|false
 */
function mosinportfolio_parse_date( $value ) {
	$value = (string) $value;
	if ( preg_match( '/^\d{8}$/', $value ) ) {
		$date = DateTimeImmutable::createFromFormat( '!Ymd', $value, wp_timezone() );
		return $date ? $date->getTimestamp() : false;
	}
	return '' !== $value ? strtotime( $value ) : false;
}

/**
 * Timeline entry details.
 *
 * @param int|WP_Post|null $post Experience post.
 * @return array{kind:string,company:string,company_url:string,location:string,type:string,type_label:string,current:bool,start:int|false,end:int|false,dates:string,highlights:string[],skills:string[]}
 */
function mosinportfolio_experience_meta( $post = null ) {
	$post_id = mosinportfolio_post_id( $post );
	$current = (bool) mosinportfolio_field( 'experience_current', $post_id, false );
	$start   = mosinportfolio_parse_date( mosinportfolio_field( 'experience_start', $post_id ) );
	$end     = $current ? false : mosinportfolio_parse_date( mosinportfolio_field( 'experience_end', $post_id ) );
	$type    = (string) mosinportfolio_field( 'experience_type', $post_id );
	$types   = array(
		'full-time'  => __( 'Full-time', 'mosinportfolio' ),
		'part-time'  => __( 'Part-time', 'mosinportfolio' ),
		'contract'   => __( 'Contract', 'mosinportfolio' ),
		'freelance'  => __( 'Freelance', 'mosinportfolio' ),
		'internship' => __( 'Internship', 'mosinportfolio' ),
	);

	$format = _x( 'M Y', 'timeline date format', 'mosinportfolio' );
	$from   = $start ? wp_date( $format, $start ) : '';
	if ( $current ) {
		$to = __( 'Present', 'mosinportfolio' );
	} else {
		$to = $end ? wp_date( $format, $end ) : '';
	}
	if ( $from && $to && $from !== $to ) {
		/* translators: 1: start date, 2: end date or "Present". */
		$dates = sprintf( _x( '%1$s – %2$s', 'date range', 'mosinportfolio' ), $from, $to );
	} else {
		$dates = $from ? $from : $to;
	}

	return array(
		'kind'        => (string) mosinportfolio_field( 'experience_kind', $post_id, 'work' ),
		'company'     => (string) mosinportfolio_field( 'experience_company', $post_id ),
		'company_url' => (string) mosinportfolio_field( 'experience_company_url', $post_id ),
		'location'    => (string) mosinportfolio_field( 'experience_location', $post_id ),
		'type'        => $type,
		'type_label'  => isset( $types[ $type ] ) ? $types[ $type ] : '',
		'current'     => $current,
		'start'       => $start,
		'end'         => $end,
		'dates'       => $dates,
		'highlights'  => mosinportfolio_field_lines( 'experience_highlights', $post_id ),
		'skills'      => mosinportfolio_post_skill_names( $post_id ),
	);
}

/**
 * Whole years since the earliest work start date (for "5+ years" counters).
 *
 * @return int
 */
function mosinportfolio_years_of_experience() {
	$first = 0;
	foreach ( mosinportfolio_get_experience( 'work' ) as $post ) {
		$start = mosinportfolio_parse_date( mosinportfolio_field( 'experience_start', $post ) );
		if ( $start && ( ! $first || $start < $first ) ) {
			$first = $start;
		}
	}
	if ( ! $first ) {
		return 0;
	}
	return (int) floor( ( time() - $first ) / YEAR_IN_SECONDS );
}

/* ------------------------------------------------------------------ services + testimonials */

/**
 * Get services in the manual order.
 *
 * @param int $number How many. -1 for all.
 * @return WP_Post[]
 */
function mosinportfolio_get_services( $number = -1 ) {
	return get_posts(
		array(
			'post_type'      => 'service',
			'post_status'    => 'publish',
			'posts_per_page' => (int) $number,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);
}

/**
 * Service details.
 *
 * @param int|WP_Post|null $post Service.
 * @return array{icon:string,summary:string,deliverables:string[]}
 */
function mosinportfolio_service_meta( $post = null ) {
	$post = get_post( mosinportfolio_post_id( $post ) );
	return array(
		'icon'         => (string) mosinportfolio_field( 'service_icon', $post, 'code' ),
		'summary'      => $post && has_excerpt( $post ) ? get_the_excerpt( $post ) : '',
		'deliverables' => mosinportfolio_field_lines( 'service_deliverables', $post ),
	);
}

/**
 * Get testimonials in the manual order.
 *
 * @param int $project_id Only quotes linked to this project (0 = all).
 * @param int $number     How many. -1 for all.
 * @return WP_Post[]
 */
function mosinportfolio_get_testimonials( $project_id = 0, $number = -1 ) {
	$query = array(
		'post_type'      => 'testimonial',
		'post_status'    => 'publish',
		'posts_per_page' => (int) $number,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'no_found_rows'  => true,
	);
	if ( $project_id ) {
		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- small table, few posts.
		$query['meta_query'] = array(
			array(
				'key'   => 'testimonial_project',
				'value' => (string) (int) $project_id,
			),
		);
	}
	return get_posts( $query );
}

/**
 * Testimonial details.
 *
 * @param int|WP_Post|null $post Testimonial.
 * @return array{name:string,role:string,company:string,byline:string,url:string,project:int}
 */
function mosinportfolio_testimonial_meta( $post = null ) {
	$post_id  = mosinportfolio_post_id( $post );
	$role     = (string) mosinportfolio_field( 'testimonial_role', $post_id );
	$company  = (string) mosinportfolio_field( 'testimonial_company', $post_id );
	$projects = mosinportfolio_field_post_ids( 'testimonial_project', $post_id );

	return array(
		'name'    => get_the_title( $post_id ),
		'role'    => $role,
		'company' => $company,
		'byline'  => implode( ', ', array_filter( array( $role, $company ) ) ),
		'url'     => (string) mosinportfolio_field( 'testimonial_url', $post_id ),
		'project' => $projects ? $projects[0] : 0,
	);
}

/* ------------------------------------------------------------------ skills */

/**
 * Skill group names, in display order.
 *
 * @return array<string,string> slug => label.
 */
function mosinportfolio_skill_groups() {
	return apply_filters(
		'mosinportfolio_skill_groups',
		array(
			'frontend' => __( 'Frontend', 'mosinportfolio' ),
			'backend'  => __( 'Backend', 'mosinportfolio' ),
			'cms'      => __( 'CMS & e-commerce', 'mosinportfolio' ),
			'design'   => __( 'Design', 'mosinportfolio' ),
			'tools'    => __( 'Tools & workflow', 'mosinportfolio' ),
		)
	);
}

/**
 * Get skills with their fields, sorted by group order, then "Order", then name.
 *
 * @param array $args {
 *     Optional.
 *
 *     @type string $group   Only this group slug.
 *     @type bool   $marquee Only skills marked for the marquee. Default false.
 * }
 * @return array[] Each array( 'id', 'name', 'slug', 'group', 'level' (int|null), 'order', 'marquee', 'count' ).
 */
function mosinportfolio_get_skills( $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'group'   => '',
			'marquee' => false,
		)
	);
	$terms = get_terms(
		array(
			'taxonomy'   => 'skill',
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}

	$group_order = array_flip( array_keys( mosinportfolio_skill_groups() ) );
	$skills      = array();
	foreach ( $terms as $term ) {
		$level = mosinportfolio_term_field( 'skill_level', $term, null );
		$skill = array(
			'id'      => (int) $term->term_id,
			'name'    => $term->name,
			'slug'    => $term->slug,
			'group'   => (string) mosinportfolio_term_field( 'skill_group', $term, 'frontend' ),
			'level'   => null === $level ? null : max( 0, min( 100, (int) $level ) ),
			'order'   => (int) mosinportfolio_term_field( 'skill_order', $term, 0 ),
			'marquee' => (bool) mosinportfolio_term_field( 'skill_marquee', $term, true ),
			'count'   => (int) $term->count,
		);
		if ( $args['group'] && $skill['group'] !== $args['group'] ) {
			continue;
		}
		if ( $args['marquee'] && ! $skill['marquee'] ) {
			continue;
		}
		$skills[] = $skill;
	}

	usort(
		$skills,
		function ( $a, $b ) use ( $group_order ) {
			$ga = isset( $group_order[ $a['group'] ] ) ? $group_order[ $a['group'] ] : PHP_INT_MAX;
			$gb = isset( $group_order[ $b['group'] ] ) ? $group_order[ $b['group'] ] : PHP_INT_MAX;
			if ( $ga !== $gb ) {
				return $ga - $gb;
			}
			if ( $a['order'] !== $b['order'] ) {
				return $a['order'] - $b['order'];
			}
			return strnatcasecmp( $a['name'], $b['name'] );
		}
	);

	return $skills;
}

/**
 * Skills grouped for the About page. Empty groups are left out.
 *
 * @return array[] Each array( 'slug', 'label', 'skills' => array[] ).
 */
function mosinportfolio_get_skills_by_group() {
	$groups = array();
	foreach ( mosinportfolio_skill_groups() as $slug => $label ) {
		$groups[ $slug ] = array(
			'slug'   => $slug,
			'label'  => $label,
			'skills' => array(),
		);
	}
	foreach ( mosinportfolio_get_skills() as $skill ) {
		if ( isset( $groups[ $skill['group'] ] ) ) {
			$groups[ $skill['group'] ]['skills'][] = $skill;
		}
	}
	return array_values(
		array_filter(
			$groups,
			function ( $group ) {
				return ! empty( $group['skills'] );
			}
		)
	);
}

/**
 * Names of the skills tagged on a post, in skill order.
 *
 * @param int|WP_Post|null $post Post.
 * @return string[]
 */
function mosinportfolio_post_skill_names( $post = null ) {
	$terms = get_the_terms( mosinportfolio_post_id( $post ), 'skill' );
	if ( ! is_array( $terms ) ) {
		return array();
	}
	static $all = null; // Sorted once per request; cards call this in a loop.
	if ( null === $all ) {
		$all = mosinportfolio_get_skills();
	}
	$ids   = array_map( 'intval', wp_list_pluck( $terms, 'term_id' ) );
	$names = array();
	foreach ( $all as $skill ) {
		if ( in_array( $skill['id'], $ids, true ) ) {
			$names[] = $skill['name'];
		}
	}
	return $names;
}

/**
 * The projects archive intro (also its meta description).
 *
 * @return string
 */
function mosinportfolio_projects_intro() {
	return (string) apply_filters(
		'mosinportfolio_projects_intro',
		__( 'Custom WordPress themes, WooCommerce stores and interactive sites. Each one built by hand around a clear goal, fast pages and an editor the client actually enjoys using.', 'mosinportfolio' )
	);
}
