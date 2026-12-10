<?php
/**
 * Fallback template.
 *
 * Phase 0 placeholder: header/footer partials arrive in Phase 2.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> style="background:#07080c;color:#f5f5f7;font-family:system-ui,sans-serif;">
<?php wp_body_open(); ?>
<main id="main" style="max-width:960px;margin:0 auto;padding:4rem 1rem;">
	<h1><?php bloginfo( 'name' ); ?></h1>
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<h2><a href="<?php the_permalink(); ?>" style="color:inherit;"><?php the_title(); ?></a></h2>
				<?php the_excerpt(); ?>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'mosinportfolio' ); ?></p>
	<?php endif; ?>
</main>
<?php wp_footer(); ?>
</body>
</html>
