<?php
/**
 * Blog post card (.post-card) for the current post in the loop.
 *
 * Args:
 *   heading   string  h2|h3 (default h3)
 *   sizes     string  sizes attribute
 *   featured  bool    large card: image beside the text from 60em (default false)
 *   loading   string  lazy|eager (default lazy)
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_card = wp_parse_args(
	$args,
	array(
		'heading'  => 'h3',
		'sizes'    => '(min-width: 60em) 30vw, (min-width: 40em) 50vw, 92vw',
		'featured' => false,
		'loading'  => 'lazy',
	)
);
$mosinportfolio_tag  = 'h2' === $mosinportfolio_card['heading'] ? 'h2' : 'h3';
$mosinportfolio_cats = get_the_category();
$mosinportfolio_big  = (bool) $mosinportfolio_card['featured'];
?>
<article <?php post_class( 'card post-card' . ( $mosinportfolio_big ? ' post-card--featured' : '' ) ); ?>>
	<div class="card__media post-card__media">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				$mosinportfolio_big ? 'mosinportfolio-wide' : 'mosinportfolio-card',
				array(
					'sizes'   => $mosinportfolio_card['sizes'],
					'alt'     => '',
					'loading' => 'eager' === $mosinportfolio_card['loading'] ? 'eager' : 'lazy',
				)
			);
		} else {
			echo '<span class="post-card__placeholder" aria-hidden="true">' . mosinportfolio_get_icon( 'sparkle' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
		}
		?>
	</div>
	<div class="post-card__body">
		<p class="post-card__meta">
			<?php if ( $mosinportfolio_big ) : ?>
				<span class="tag tag--accent post-card__latest"><?php esc_html_e( 'Latest', 'mosinportfolio' ); ?></span>
			<?php endif; ?>
			<?php if ( $mosinportfolio_cats ) : ?>
				<span class="post-card__cat"><?php echo esc_html( $mosinportfolio_cats[0]->name ); ?></span>
			<?php endif; ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<span><?php mosinportfolio_reading_time_label(); ?></span>
		</p>
		<<?php echo esc_html( $mosinportfolio_tag ); ?> class="card__title post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo esc_html( $mosinportfolio_tag ); ?>>
		<p class="card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), $mosinportfolio_big ? 40 : 20 ) ); ?></p>
		<div class="card__footer">
			<span class="post-card__more"><?php echo esc_html( 'post' === get_post_type() ? __( 'Read article', 'mosinportfolio' ) : __( 'Read more', 'mosinportfolio' ) ); ?></span>
			<span class="card__arrow" aria-hidden="true"><?php mosinportfolio_icon( 'arrow-up-right' ); ?></span>
		</div>
	</div>
</article>
