<?php
/**
 * Home: the three latest blog posts.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_posts = get_posts(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $mosinportfolio_posts ) {
	return;
}
$mosinportfolio_blog = mosinportfolio_blog_url();
?>
<section class="section home-posts" id="home-posts" aria-labelledby="home-posts-title">
	<div class="container container--wide">
		<div class="section-head section-head--split">
			<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( __( 'Journal', 'mosinportfolio' ) ); ?></p>
			<h2 class="section-head__title" id="home-posts-title" data-split>
				<?php echo mosinportfolio_accent_text( __( 'Notes from the *workbench*', 'mosinportfolio' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
			</h2>
			<div class="section-head__aside" data-reveal>
				<p class="section-head__lede"><?php esc_html_e( 'Write-ups on WordPress, performance and motion on the web.', 'mosinportfolio' ); ?></p>
				<?php
				if ( $mosinportfolio_blog ) {
					mosinportfolio_button(
						__( 'All articles', 'mosinportfolio' ),
						$mosinportfolio_blog,
						array(
							'variant' => 'outline',
							'icon'    => 'arrow-up-right',
						)
					);
				}
				?>
			</div>
		</div>

		<ul class="home-posts__grid list-reset" data-reveal="stagger">
			<?php
			global $post;
			foreach ( $mosinportfolio_posts as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- restored below.
				setup_postdata( $post );
				?>
				<li><?php get_template_part( 'template-parts/cards/post-card' ); ?></li>
			<?php endforeach; ?>
			<?php wp_reset_postdata(); ?>
		</ul>
	</div>
</section>
