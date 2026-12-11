<?php
/**
 * Timeline of experience entries (work or education): a rail that fills in
 * with the scroll (motion.js, [data-scrub-line="y"]) and one item per entry.
 * Used by the home page and the About template.
 *
 * @package MosinPortfolio
 *
 * @var array $args {
 *     @type WP_Post[] $entries Experience posts, in display order.
 *     @type string    $heading Heading tag for each entry. Default 'h3'.
 *     @type string    $class   Extra class on the wrapper.
 * }
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_args    = wp_parse_args(
	isset( $args ) ? (array) $args : array(),
	array(
		'entries' => array(),
		'heading' => 'h3',
		'class'   => '',
	)
);
$mosinportfolio_entries = (array) $mosinportfolio_args['entries'];
if ( ! $mosinportfolio_entries ) {
	return;
}
$mosinportfolio_h = in_array( $mosinportfolio_args['heading'], array( 'h2', 'h3', 'h4' ), true ) ? $mosinportfolio_args['heading'] : 'h3';
?>
<div class="timeline<?php echo $mosinportfolio_args['class'] ? ' ' . esc_attr( $mosinportfolio_args['class'] ) : ''; ?>" data-scrub-root>
	<span class="timeline__rail" aria-hidden="true"><span class="timeline__fill" data-scrub-line="y"></span></span>
	<ol class="timeline__list list-reset">
		<?php
		foreach ( $mosinportfolio_entries as $mosinportfolio_entry ) :
			$mosinportfolio_m    = mosinportfolio_experience_meta( $mosinportfolio_entry );
			$mosinportfolio_info = array_filter( array( $mosinportfolio_m['type_label'], $mosinportfolio_m['location'] ) );
			?>
			<li class="timeline__item<?php echo $mosinportfolio_m['current'] ? ' is-current' : ''; ?>" data-reveal data-scrub-step>
				<span class="timeline__dot" aria-hidden="true"></span>
				<p class="timeline__dates">
					<?php echo esc_html( $mosinportfolio_m['dates'] ); ?>
					<?php if ( $mosinportfolio_m['current'] ) : ?>
						<span class="tag tag--accent timeline__now"><?php esc_html_e( 'Now', 'mosinportfolio' ); ?></span>
					<?php endif; ?>
				</p>
				<<?php echo esc_html( $mosinportfolio_h ); ?> class="timeline__title"><?php echo esc_html( get_the_title( $mosinportfolio_entry ) ); ?></<?php echo esc_html( $mosinportfolio_h ); ?>>
				<?php if ( $mosinportfolio_m['company'] ) : ?>
					<p class="timeline__company">
						<?php if ( $mosinportfolio_m['company_url'] ) : ?>
							<a href="<?php echo esc_url( $mosinportfolio_m['company_url'] ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $mosinportfolio_m['company'] ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'mosinportfolio' ); ?></span></a>
						<?php else : ?>
							<?php echo esc_html( $mosinportfolio_m['company'] ); ?>
						<?php endif; ?>
						<?php if ( $mosinportfolio_info ) : ?>
							<span class="timeline__info"><?php echo esc_html( implode( ' · ', $mosinportfolio_info ) ); ?></span>
						<?php endif; ?>
					</p>
				<?php endif; ?>
				<?php if ( $mosinportfolio_m['highlights'] ) : ?>
					<ul class="timeline__highlights">
						<?php foreach ( $mosinportfolio_m['highlights'] as $mosinportfolio_line ) : ?>
							<li><?php echo esc_html( $mosinportfolio_line ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( $mosinportfolio_m['skills'] ) : ?>
					<ul class="tag-list timeline__skills" aria-label="<?php esc_attr_e( 'Tools used', 'mosinportfolio' ); ?>">
						<?php foreach ( array_slice( $mosinportfolio_m['skills'], 0, 5 ) as $mosinportfolio_skill ) : ?>
							<li><span class="tag"><?php echo esc_html( $mosinportfolio_skill ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</div>
