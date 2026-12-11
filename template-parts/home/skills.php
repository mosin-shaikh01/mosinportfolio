<?php
/**
 * Home: skills marquee. Two rows running in opposite directions; motion.js
 * speeds them up with the scroll. Screen readers get one plain list instead.
 *
 * Skills come from the "skill" taxonomy (those marked "In marquee").
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_names = wp_list_pluck( mosinportfolio_get_skills( array( 'marquee' => true ) ), 'name' );
if ( ! $mosinportfolio_names ) {
	return;
}

// Split into two rows; a short list repeats in both.
$mosinportfolio_half = (int) ceil( count( $mosinportfolio_names ) / 2 );
$mosinportfolio_rows = count( $mosinportfolio_names ) >= 8
	? array( array_slice( $mosinportfolio_names, 0, $mosinportfolio_half ), array_slice( $mosinportfolio_names, $mosinportfolio_half ) )
	: array( $mosinportfolio_names, array_reverse( $mosinportfolio_names ) );
?>
<section class="home-skills" aria-labelledby="home-skills-title">
	<h2 class="screen-reader-text" id="home-skills-title"><?php esc_html_e( 'Skills and tools', 'mosinportfolio' ); ?></h2>
	<ul class="screen-reader-text">
		<?php foreach ( $mosinportfolio_names as $mosinportfolio_name ) : ?>
			<li><?php echo esc_html( $mosinportfolio_name ); ?></li>
		<?php endforeach; ?>
	</ul>

	<?php foreach ( $mosinportfolio_rows as $mosinportfolio_r => $mosinportfolio_row ) : ?>
		<div class="marquee marquee--animate home-skills__row<?php echo $mosinportfolio_r ? ' home-skills__row--reverse' : ''; ?>" aria-hidden="true">
			<?php for ( $mosinportfolio_copy = 0; $mosinportfolio_copy < 2; $mosinportfolio_copy++ ) : ?>
				<ul class="marquee__track list-reset">
					<?php foreach ( $mosinportfolio_row as $mosinportfolio_i => $mosinportfolio_name ) : ?>
						<li class="marquee__item<?php echo ( $mosinportfolio_i + $mosinportfolio_r ) % 3 === 1 ? ' text-outline' : ''; ?>"><?php echo esc_html( $mosinportfolio_name ); ?></li>
						<li class="marquee__item home-skills__sep"><?php mosinportfolio_icon( 'sparkle' ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endfor; ?>
		</div>
	<?php endforeach; ?>
</section>
