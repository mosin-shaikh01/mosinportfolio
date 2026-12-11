<?php
/**
 * Fallback template.
 *
 * Real templates for the blog, archives and pages arrive in Phase 7.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="main" class="site-main">
	<section class="section">
		<div class="container stack" style="--stack-gap: var(--space-10);">
			<h1 class="h2"><?php echo is_singular() ? esc_html( get_the_title() ) : esc_html( wp_get_document_title() ); ?></h1>
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'stack' ); ?>>
						<?php if ( is_singular() ) : ?>
							<div class="prose"><?php the_content(); ?></div>
						<?php else : ?>
							<h2 class="h4"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
						<?php endif; ?>
					</article>
				<?php endwhile; ?>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Nothing found.', 'mosinportfolio' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
