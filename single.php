<?php
/**
 * Single post: reading progress bar, head (back link, categories, title,
 * excerpt, author / date / reading time), cover image, the article with share
 * links (and the Blog Sidebar when it has widgets), tags, author box,
 * previous/next, related posts and comments.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$mosinportfolio_id      = get_the_ID();
	$mosinportfolio_cats    = get_the_category();
	$mosinportfolio_sidebar = is_active_sidebar( 'sidebar-1' );
	$mosinportfolio_bio     = get_the_author_meta( 'description' );
	?>
<main id="main" class="site-main post-single-page">
	<div class="read-progress" aria-hidden="true"></div>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-single' ); ?>>
		<header class="section post-hero">
			<div class="container">
				<div class="post-hero__top" data-reveal="fade">
					<a class="back-link" href="<?php echo esc_url( mosinportfolio_posts_url() ); ?>"><?php mosinportfolio_icon( 'arrow-left' ); ?><?php esc_html_e( 'All articles', 'mosinportfolio' ); ?></a>
					<?php if ( $mosinportfolio_cats ) : ?>
						<ul class="tag-list post-hero__cats">
							<?php foreach ( $mosinportfolio_cats as $mosinportfolio_cat ) : ?>
								<li><a class="tag" href="<?php echo esc_url( get_category_link( $mosinportfolio_cat ) ); ?>"><?php echo esc_html( $mosinportfolio_cat->name ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
				<h1 class="post-hero__title" data-split="words"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="post-hero__lede" data-reveal data-reveal-delay="0.2"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<div class="post-meta" data-reveal data-reveal-delay="0.25">
					<?php echo get_avatar( get_the_author_meta( 'ID' ), 44, '', '', array( 'class' => 'post-meta__avatar' ) ); ?>
					<span class="post-meta__item">
						<span class="post-meta__label"><?php esc_html_e( 'Written by', 'mosinportfolio' ); ?></span>
						<?php the_author_posts_link(); ?>
					</span>
					<span class="post-meta__item">
						<span class="post-meta__label"><?php esc_html_e( 'Published', 'mosinportfolio' ); ?></span>
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					</span>
					<span class="post-meta__item">
						<span class="post-meta__label"><?php esc_html_e( 'Reading time', 'mosinportfolio' ); ?></span>
						<span><?php mosinportfolio_reading_time_label(); ?></span>
					</span>
				</div>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="container container--wide">
				<figure class="post-cover" data-clip="up">
					<?php
					the_post_thumbnail(
						'mosinportfolio-hero',
						array(
							'class'         => 'post-cover__img',
							'sizes'         => '(min-width: 96rem) 96rem, 100vw',
							'alt'           => '',
							'fetchpriority' => 'high',
							'loading'       => 'eager',
						)
					);
					?>
				</figure>
			</div>
		<?php endif; ?>

		<div class="container container--wide post-layout<?php echo $mosinportfolio_sidebar ? ' has-sidebar' : ''; ?>">
			<aside class="post-share" aria-label="<?php esc_attr_e( 'Share this article', 'mosinportfolio' ); ?>">
				<span class="post-share__label"><?php esc_html_e( 'Share', 'mosinportfolio' ); ?></span>
				<ul class="post-share__list list-reset">
					<?php foreach ( mosinportfolio_share_links() as $mosinportfolio_network => $mosinportfolio_share ) : ?>
						<li>
							<a class="post-share__link" href="<?php echo esc_url( $mosinportfolio_share['url'] ); ?>" target="_blank" rel="noopener">
								<?php mosinportfolio_icon( $mosinportfolio_network ); ?>
								<span class="screen-reader-text"><?php echo esc_html( $mosinportfolio_share['label'] ); ?> <?php esc_html_e( '(opens in a new tab)', 'mosinportfolio' ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
					<li>
						<button type="button" class="post-share__link" data-copy-link="<?php echo esc_url( get_permalink() ); ?>" data-copied-label="<?php esc_attr_e( 'Link copied', 'mosinportfolio' ); ?>">
							<?php mosinportfolio_icon( 'link' ); ?>
							<span class="screen-reader-text"><?php esc_html_e( 'Copy link', 'mosinportfolio' ); ?></span>
						</button>
					</li>
				</ul>
				<span class="post-share__status" role="status"></span>
			</aside>

			<div class="post-body">
				<div class="prose post-content">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Article pages', 'mosinportfolio' ) . '"><span class="page-links__label">' . esc_html__( 'Pages:', 'mosinportfolio' ) . '</span>',
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<?php
				$mosinportfolio_tags = get_the_tags();
				if ( $mosinportfolio_tags ) :
					?>
					<ul class="tag-list post-tags" aria-label="<?php esc_attr_e( 'Tags', 'mosinportfolio' ); ?>">
						<?php foreach ( $mosinportfolio_tags as $mosinportfolio_tag ) : ?>
							<li><a class="tag" href="<?php echo esc_url( get_tag_link( $mosinportfolio_tag ) ); ?>">#<?php echo esc_html( $mosinportfolio_tag->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<?php if ( $mosinportfolio_bio ) : ?>
					<section class="author-box" aria-label="<?php esc_attr_e( 'About the author', 'mosinportfolio' ); ?>">
						<?php
						echo get_avatar(
							get_the_author_meta( 'ID' ),
							80,
							'',
							'',
							array(
								'class'   => 'author-box__avatar',
								'loading' => 'lazy',
							)
						);
						?>
						<div class="author-box__body">
							<p class="author-box__label"><?php esc_html_e( 'About the author', 'mosinportfolio' ); ?></p>
							<h2 class="author-box__name"><?php the_author_posts_link(); ?></h2>
							<p class="author-box__bio"><?php echo esc_html( $mosinportfolio_bio ); ?></p>
						</div>
					</section>
				<?php endif; ?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</article>

	<?php
	$mosinportfolio_prev = get_previous_post();
	$mosinportfolio_next = get_next_post();
	if ( $mosinportfolio_prev || $mosinportfolio_next ) :
		?>
		<nav class="container post-nav" aria-label="<?php esc_attr_e( 'More articles', 'mosinportfolio' ); ?>">
			<?php if ( $mosinportfolio_prev ) : ?>
				<a class="post-nav__link post-nav__link--prev" href="<?php echo esc_url( get_permalink( $mosinportfolio_prev ) ); ?>">
					<span class="post-nav__label"><?php mosinportfolio_icon( 'arrow-left' ); ?><?php esc_html_e( 'Previous article', 'mosinportfolio' ); ?></span>
					<span class="post-nav__title"><?php echo esc_html( get_the_title( $mosinportfolio_prev ) ); ?></span>
				</a>
			<?php endif; ?>
			<?php if ( $mosinportfolio_next ) : ?>
				<a class="post-nav__link post-nav__link--next" href="<?php echo esc_url( get_permalink( $mosinportfolio_next ) ); ?>">
					<span class="post-nav__label"><?php esc_html_e( 'Next article', 'mosinportfolio' ); ?><?php mosinportfolio_icon( 'arrow-right' ); ?></span>
					<span class="post-nav__title"><?php echo esc_html( get_the_title( $mosinportfolio_next ) ); ?></span>
				</a>
			<?php endif; ?>
		</nav>
	<?php endif; ?>

	<?php if ( comments_open() || get_comments_number() ) : ?>
		<div class="container post-comments-wrap">
			<?php comments_template(); ?>
		</div>
	<?php endif; ?>

	<?php
	$mosinportfolio_related = mosinportfolio_related_posts( $mosinportfolio_id, 3 );
	if ( $mosinportfolio_related ) :
		?>
		<section class="section post-related" aria-labelledby="post-related-title">
			<div class="container">
				<div class="section-head section-head--split">
					<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( __( 'Keep reading', 'mosinportfolio' ) ); ?></p>
					<h2 class="section-head__title" id="post-related-title" data-split>
						<?php echo mosinportfolio_accent_text( __( 'More from the *journal*', 'mosinportfolio' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
					</h2>
					<div class="section-head__aside" data-reveal>
						<?php
						mosinportfolio_button(
							__( 'All articles', 'mosinportfolio' ),
							mosinportfolio_posts_url(),
							array(
								'variant' => 'outline',
								'icon'    => 'arrow-up-right',
							)
						);
						?>
					</div>
				</div>
				<ul class="blog-list__grid list-reset" data-reveal="stagger">
					<?php
					global $post;
					foreach ( $mosinportfolio_related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- restored by wp_reset_postdata().
						setup_postdata( $post );
						echo '<li>';
						get_template_part( 'template-parts/cards/post-card' );
						echo '</li>';
					endforeach;
					wp_reset_postdata();
					?>
				</ul>
			</div>
		</section>
	<?php endif; ?>
</main>
	<?php
endwhile;

get_footer();
