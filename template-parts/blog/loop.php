<?php
/**
 * Main-query list with pagination, used by home.php, archive.php, search.php
 * and index.php. Posts get the post card; projects (in search results) get
 * the project card.
 *
 * @package MosinPortfolio
 *
 * @var array $args {
 *     @type bool   $featured First post of page 1 as a large card. Default false.
 *     @type string $empty    Message when there is nothing to show.
 *     @type string $label    Accessible name of the section.
 *     @type bool   $search   Search form in the empty state. Default true.
 * }
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_loop     = wp_parse_args(
	isset( $args ) ? (array) $args : array(),
	array(
		'featured' => false,
		'empty'    => __( 'Nothing here yet. Check back soon.', 'mosinportfolio' ),
		'label'    => __( 'Articles', 'mosinportfolio' ),
		'search'   => true,
	)
);
$mosinportfolio_featured = $mosinportfolio_loop['featured'] && ! is_paged();
?>
<section class="section section--flush-top blog-list" aria-label="<?php echo esc_attr( $mosinportfolio_loop['label'] ); ?>">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<?php
			if ( $mosinportfolio_featured ) :
				the_post();
				?>
				<div class="blog-list__featured" data-reveal>
					<?php
					get_template_part(
						'template-parts/cards/post-card',
						null,
						array(
							'featured' => true,
							'heading'  => 'h2',
							'loading'  => 'eager',
							'sizes'    => '(min-width: 60em) 50vw, 92vw',
						)
					);
					?>
				</div>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<ul class="blog-list__grid list-reset" data-reveal="stagger">
					<?php
					while ( have_posts() ) :
						the_post();
						echo '<li>';
						if ( 'project' === get_post_type() ) {
							get_template_part( 'template-parts/cards/project-card', null, array( 'heading' => 'h2' ) );
						} else {
							get_template_part( 'template-parts/cards/post-card', null, array( 'heading' => 'h2' ) );
						}
						echo '</li>';
					endwhile;
					?>
				</ul>
			<?php endif; ?>

			<?php mosinportfolio_pagination(); ?>
		<?php else : ?>
			<div class="blog-list__empty" data-reveal>
				<p class="lede"><?php echo esc_html( $mosinportfolio_loop['empty'] ); ?></p>
				<?php
				if ( $mosinportfolio_loop['search'] ) {
					get_search_form();
				}
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
