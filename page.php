<?php
/**
 * Default page: page head with the title (and the excerpt, if set), the
 * featured image, then the content in a readable column. Page templates live
 * in page-templates/.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$mosinportfolio_title = get_the_title();
	?>
<main id="main" class="site-main">
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<?php
		get_template_part(
			'template-parts/page-head',
			null,
			array(
				'eyebrow' => get_bloginfo( 'name', 'display' ),
				'title'   => $mosinportfolio_title,
				'size'    => mb_strlen( $mosinportfolio_title ) > 18 ? 'md' : '',
				'intro'   => has_excerpt() ? get_the_excerpt() : '',
			)
		);
		?>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="container container--wide">
				<figure class="post-cover" data-clip="up">
					<?php
					the_post_thumbnail(
						'mosinportfolio-hero',
						array(
							'class' => 'post-cover__img',
							'sizes' => '(min-width: 96rem) 96rem, 100vw',
							'alt'   => '',
						)
					);
					?>
				</figure>
			</div>
		<?php endif; ?>

		<div class="section section--flush-top page-body<?php echo has_post_thumbnail() ? ' page-body--after-cover' : ''; ?>">
			<div class="container container--narrow prose post-content">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page sections', 'mosinportfolio' ) . '"><span class="page-links__label">' . esc_html__( 'Pages:', 'mosinportfolio' ) . '</span>',
						'after'  => '</nav>',
					)
				);
				?>
			</div>
		</div>
	</article>

	<?php if ( comments_open() || get_comments_number() ) : ?>
		<div class="container post-comments-wrap">
			<?php comments_template(); ?>
		</div>
	<?php endif; ?>
</main>
	<?php
endwhile;

get_footer();
