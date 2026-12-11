<?php
/**
 * Blog: helpers for the posts page, archives, search, single posts, comments
 * and 404 (home.php, archive.php, search.php, single.php, comments.php, 404.php).
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * URL of the posts page, or the home URL when posts are the front page.
 * (mosinportfolio_blog_url() in inc/home.php returns '' in that case.)
 *
 * @return string
 */
function mosinportfolio_posts_url() {
	$url = mosinportfolio_blog_url();
	return $url ? $url : home_url( '/' );
}

/**
 * Estimated reading time in minutes (220 words a minute, at least 1).
 *
 * @param int|WP_Post|null $post Post.
 * @return int
 */
function mosinportfolio_reading_time( $post = null ) {
	$post  = get_post( $post );
	$words = $post ? str_word_count( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) ) : 0;
	return max( 1, (int) ceil( $words / 220 ) );
}

/**
 * Print "5 min read".
 *
 * @param int|WP_Post|null $post Post.
 */
function mosinportfolio_reading_time_label( $post = null ) {
	$minutes = mosinportfolio_reading_time( $post );
	/* translators: %d: minutes. */
	echo esc_html( sprintf( _n( '%d min read', '%d min read', $minutes, 'mosinportfolio' ), $minutes ) );
}

/**
 * Archive titles without the "Category:" / "Tag:" prefix (the hero eyebrow says it).
 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Short label for the current archive type, used as the hero eyebrow.
 *
 * @return string
 */
function mosinportfolio_archive_label() {
	if ( is_category() ) {
		return __( 'Category', 'mosinportfolio' );
	}
	if ( is_tag() ) {
		return __( 'Tag', 'mosinportfolio' );
	}
	if ( is_author() ) {
		return __( 'Author', 'mosinportfolio' );
	}
	if ( is_date() ) {
		return __( 'Archive', 'mosinportfolio' );
	}
	return __( 'Blog', 'mosinportfolio' );
}

/**
 * Excerpts: shorter, and end with an ellipsis instead of [&hellip;].
 *
 * @param int $length Words.
 * @return int
 */
function mosinportfolio_excerpt_length( $length ) {
	return is_admin() ? $length : 28;
}
add_filter( 'excerpt_length', 'mosinportfolio_excerpt_length' );

/**
 * Excerpt "more" string.
 *
 * @return string
 */
function mosinportfolio_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'mosinportfolio_excerpt_more' );

/**
 * Numbered pagination for the main query (archives, blog, search).
 */
function mosinportfolio_pagination() {
	$links = paginate_links(
		array(
			'type'      => 'array',
			'mid_size'  => 1,
			'prev_text' => mosinportfolio_get_icon( 'arrow-left' ) . '<span class="screen-reader-text">' . esc_html__( 'Previous page', 'mosinportfolio' ) . '</span>',
			'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Next page', 'mosinportfolio' ) . '</span>' . mosinportfolio_get_icon( 'arrow-right' ),
		)
	);
	if ( ! $links ) {
		return;
	}
	echo '<nav class="pagination" aria-label="' . esc_attr__( 'Pages', 'mosinportfolio' ) . '"><ul class="pagination__list list-reset">';
	foreach ( $links as $link ) {
		echo '<li>' . $link . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core paginate_links() markup.
	}
	echo '</ul></nav>';
}

/**
 * Category links for the blog filter bar (categories with posts).
 *
 * @return array[] { name, url, count, current }
 */
function mosinportfolio_blog_filters() {
	$current = is_category() ? (int) get_queried_object_id() : 0;
	$filters = array(
		array(
			'name'    => __( 'All', 'mosinportfolio' ),
			'url'     => mosinportfolio_posts_url(),
			'count'   => (int) wp_count_posts( 'post' )->publish,
			'current' => is_home(),
		),
	);
	$cats    = get_categories(
		array(
			'hide_empty' => true,
			'orderby'    => 'name',
		)
	);
	foreach ( $cats as $cat ) {
		$filters[] = array(
			'name'    => $cat->name,
			'url'     => get_category_link( $cat ),
			'count'   => (int) $cat->count,
			'current' => $current === (int) $cat->term_id,
		);
	}
	return count( $filters ) > 2 ? $filters : array();
}

/**
 * Print the blog category filter bar (plain links).
 */
function mosinportfolio_blog_filter_bar() {
	$filters = mosinportfolio_blog_filters();
	if ( ! $filters ) {
		return;
	}
	?>
	<nav class="project-filter blog-filter" aria-label="<?php esc_attr_e( 'Blog categories', 'mosinportfolio' ); ?>" data-reveal>
		<ul class="project-filter__list list-reset">
			<?php foreach ( $filters as $filter ) : ?>
				<li>
					<a class="tag project-filter__link<?php echo $filter['current'] ? ' is-active' : ''; ?>" href="<?php echo esc_url( $filter['url'] ); ?>"<?php echo $filter['current'] ? ' aria-current="page"' : ''; ?>>
						<?php echo esc_html( $filter['name'] ); ?>
						<span class="project-filter__count"><?php echo esc_html( $filter['count'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
}

/**
 * Up to $limit other posts sharing a category with the post (newest first),
 * topped up with the latest posts.
 *
 * @param int $post_id Post ID.
 * @param int $limit   Number of posts.
 * @return WP_Post[]
 */
function mosinportfolio_related_posts( $post_id, $limit = 3 ) {
	$args    = array(
		'post_type'           => 'post',
		'posts_per_page'      => $limit,
		'post__not_in'        => array( $post_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	$cats    = wp_get_post_categories( $post_id );
	$related = $cats ? get_posts( array_merge( $args, array( 'category__in' => $cats ) ) ) : array();
	if ( count( $related ) < $limit ) {
		$exclude = array_merge( array( $post_id ), wp_list_pluck( $related, 'ID' ) );
		$related = array_merge(
			$related,
			get_posts(
				array_merge(
					$args,
					array(
						'posts_per_page' => $limit - count( $related ),
						'post__not_in'   => $exclude,
					)
				)
			)
		);
	}
	return $related;
}

/**
 * Share links for the current post.
 *
 * @return array<string,array> network => { label, url }
 */
function mosinportfolio_share_links() {
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( wp_strip_all_tags( get_the_title() ) );
	return apply_filters(
		'mosinportfolio_share_links',
		array(
			'linkedin' => array(
				'label' => __( 'Share on LinkedIn', 'mosinportfolio' ),
				'url'   => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url,
			),
			'x'        => array(
				'label' => __( 'Share on X', 'mosinportfolio' ),
				'url'   => 'https://x.com/intent/post?url=' . $url . '&text=' . $title,
			),
			'facebook' => array(
				'label' => __( 'Share on Facebook', 'mosinportfolio' ),
				'url'   => 'https://www.facebook.com/sharer/sharer.php?u=' . $url,
			),
		)
	);
}

/**
 * Comment markup (wp_list_comments callback). The closing </li> is added by core.
 *
 * @param WP_Comment $comment Comment.
 * @param array      $args    Arguments.
 * @param int        $depth   Depth.
 */
function mosinportfolio_comment( $comment, $args, $depth ) {
	$is_author = $comment->user_id && (int) get_post_field( 'post_author', $comment->comment_post_ID ) === (int) $comment->user_id;
	?>
	<li id="comment-<?php comment_ID(); ?>" <?php comment_class( $is_author ? 'comment--author' : '', $comment ); ?>>
		<article class="comment__body">
			<header class="comment__head">
				<?php
				echo get_avatar(
					$comment,
					48,
					'',
					'',
					array(
						'class'   => 'comment__avatar',
						'loading' => 'lazy',
					)
				);
				?>
				<div>
					<span class="comment__name"><?php comment_author_link( $comment ); ?></span>
					<?php if ( $is_author ) : ?>
						<span class="tag tag--accent comment__badge"><?php esc_html_e( 'Author', 'mosinportfolio' ); ?></span>
					<?php endif; ?>
					<a class="comment__date" href="<?php echo esc_url( get_comment_link( $comment ) ); ?>">
						<time datetime="<?php comment_time( DATE_W3C ); ?>">
							<?php
							/* translators: %s: time ago, e.g. "3 days". */
							echo esc_html( sprintf( __( '%s ago', 'mosinportfolio' ), human_time_diff( get_comment_time( 'U', true ), time() ) ) );
							?>
						</time>
					</a>
				</div>
			</header>
			<?php if ( '0' === $comment->comment_approved ) : ?>
				<p class="notice comment__pending"><?php esc_html_e( 'Your comment is awaiting moderation.', 'mosinportfolio' ); ?></p>
			<?php endif; ?>
			<div class="comment__text prose"><?php comment_text(); ?></div>
			<?php
			comment_reply_link(
				array_merge(
					$args,
					array(
						'depth'      => $depth,
						'max_depth'  => $args['max_depth'],
						'before'     => '<div class="comment__reply">',
						'after'      => '</div>',
						'reply_text' => __( 'Reply', 'mosinportfolio' ),
					)
				)
			);
			edit_comment_link( __( 'Edit', 'mosinportfolio' ), '<span class="comment__edit">', '</span>' );
			?>
		</article>
	<?php
}

/**
 * Comment form submit button in the theme style.
 *
 * @param string $button Default markup.
 * @param array  $args   Form args.
 * @return string
 */
function mosinportfolio_comment_submit_button( $button, $args ) {
	return mosinportfolio_get_button(
		$args['label_submit'],
		'',
		array(
			'variant' => 'primary',
			'icon'    => 'arrow-up-right',
			'type'    => 'submit',
			'attrs'   => array(
				'id'   => $args['id_submit'],
				'name' => $args['name_submit'],
			),
		)
	);
}
add_filter( 'comment_form_submit_button', 'mosinportfolio_comment_submit_button', 10, 2 );

/**
 * The blog intro: the posts page excerpt, else a default (also the posts
 * page's meta description).
 *
 * @return string
 */
function mosinportfolio_blog_intro_text() {
	$page = (int) get_option( 'page_for_posts' );
	$text = $page ? trim( wp_strip_all_tags( get_post_field( 'post_excerpt', $page ) ) ) : '';
	return '' !== $text ? $text : __( 'Notes from the workbench: WordPress, WooCommerce, performance and motion on the web, written up as I build.', 'mosinportfolio' );
}
