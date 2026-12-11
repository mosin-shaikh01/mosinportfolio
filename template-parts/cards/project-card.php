<?php
/**
 * Project card (.project-card) for the current post in the loop: the image
 * with a round arrow badge, then the title with a year pill and a
 * "type · type" line. Used by the projects archive and "More projects".
 *
 * Args:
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
		'size'    => 'mosinportfolio-wide',
		'sizes'   => '(min-width: 60em) 50vw, 92vw',
		'heading' => 'h3',
		'loading' => 'lazy',
	)
);
$mosinportfolio_tag  = 'h2' === $mosinportfolio_card['heading'] ? 'h2' : 'h3';
$mosinportfolio_meta = mosinportfolio_project_meta();
$mosinportfolio_cats = mosinportfolio_project_cats( $mosinportfolio_meta );
$mosinportfolio_css  = $mosinportfolio_meta['accent'] ? '--accent:' . $mosinportfolio_meta['accent'] : '';
?>
<article class="project-card"<?php echo $mosinportfolio_css ? ' style="' . esc_attr( $mosinportfolio_css ) . '"' : ''; ?>>
	<div class="project-card__media" data-cursor="<?php esc_attr_e( 'View', 'mosinportfolio' ); ?>">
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
		<span class="project-card__badge" aria-hidden="true"><?php mosinportfolio_icon( 'arrow-up-right' ); ?></span>
	</div>
	<div class="project-card__body">
		<<?php echo esc_html( $mosinportfolio_tag ); ?> class="project-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo esc_html( $mosinportfolio_tag ); ?>>
		<?php if ( $mosinportfolio_meta['year'] ) : ?>
			<span class="project-card__year"><?php echo esc_html( $mosinportfolio_meta['year'] ); ?></span>
		<?php endif; ?>
		<?php if ( $mosinportfolio_cats ) : ?>
			<p class="project-card__cats"><?php echo esc_html( implode( ' · ', $mosinportfolio_cats ) ); ?></p>
		<?php endif; ?>
	</div>
</article>
