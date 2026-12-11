<?php
/**
 * Project card (.project-card) for the current post in the loop.
 *
 * Args:
 *   num      int     number shown on the image (0 = none)
 *   size     string  image size (default mosinportfolio-wide)
 *   sizes    string  sizes attribute
 *   heading  string  h2|h3 (default h3)
 *   loading  string  lazy|eager (default lazy)
 *
 * The project's accent colour (if set) tints the hover state through --accent.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_card = wp_parse_args(
	$args,
	array(
		'num'     => 0,
		'size'    => 'mosinportfolio-wide',
		'sizes'   => '(min-width: 60em) 50vw, 92vw',
		'heading' => 'h3',
		'loading' => 'lazy',
	)
);
$mosinportfolio_tag  = 'h2' === $mosinportfolio_card['heading'] ? 'h2' : 'h3';
$mosinportfolio_meta = mosinportfolio_project_meta();
$mosinportfolio_text = '' !== $mosinportfolio_meta['tagline'] ? $mosinportfolio_meta['tagline'] : wp_trim_words( get_the_excerpt(), 16 );
$mosinportfolio_tags = array_slice( wp_list_pluck( $mosinportfolio_meta['types'], 'name' ), 0, 2 );
$mosinportfolio_css  = $mosinportfolio_meta['accent'] ? '--accent:' . $mosinportfolio_meta['accent'] : '';
?>
<article class="project-card"<?php echo $mosinportfolio_css ? ' style="' . esc_attr( $mosinportfolio_css ) . '"' : ''; ?>>
	<a class="project-card__media" href="<?php the_permalink(); ?>" data-cursor="<?php esc_attr_e( 'View', 'mosinportfolio' ); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				$mosinportfolio_card['size'],
				array(
					'sizes'   => $mosinportfolio_card['sizes'],
					'alt'     => '',
					'loading' => 'eager' === $mosinportfolio_card['loading'] ? 'eager' : 'lazy',
				)
			);
		} else {
			echo '<span class="project-card__placeholder"></span>';
		}
		?>
		<?php if ( $mosinportfolio_card['num'] ) : ?>
			<span class="project-card__num"><?php echo esc_html( sprintf( '%02d', (int) $mosinportfolio_card['num'] ) ); ?></span>
		<?php endif; ?>
		<?php if ( $mosinportfolio_meta['year'] ) : ?>
			<span class="project-card__year"><?php echo esc_html( $mosinportfolio_meta['year'] ); ?></span>
		<?php endif; ?>
	</a>
	<div class="project-card__body">
		<div class="project-card__copy">
			<<?php echo esc_html( $mosinportfolio_tag ); ?> class="project-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo esc_html( $mosinportfolio_tag ); ?>>
			<?php if ( '' !== $mosinportfolio_text ) : ?>
				<p class="project-card__text"><?php echo esc_html( $mosinportfolio_text ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $mosinportfolio_tags || $mosinportfolio_meta['role'] ) : ?>
			<ul class="tag-list project-card__tags">
				<?php foreach ( $mosinportfolio_tags as $mosinportfolio_name ) : ?>
					<li><span class="tag"><?php echo esc_html( $mosinportfolio_name ); ?></span></li>
				<?php endforeach; ?>
				<?php if ( $mosinportfolio_meta['role'] ) : ?>
					<li><span class="tag tag--solid"><?php echo esc_html( $mosinportfolio_meta['role'] ); ?></span></li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>
	</div>
</article>
