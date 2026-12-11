<?php
/**
 * Page head for the blog views, search, archives and default pages: numbered
 * eyebrow, huge uppercase title, a rule, then the intro beside a meta line.
 * Same look as the projects archive and the About/Contact templates
 * (.page-head in pages.css).
 *
 * @package MosinPortfolio
 *
 * @var array $args {
 *     @type string          $eyebrow Eyebrow label (numbered in page order).
 *     @type string          $title   Title (plain text; *words* get the accent).
 *     @type string          $size    '' (huge) or 'md' for long titles.
 *     @type string          $intro   Intro text (plain).
 *     @type string          $meta    Meta line beside the intro (plain).
 *     @type callable|null   $after   Printed after the foot (filters, search form).
 *     @type string          $class   Extra class on the header.
 * }
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_head = wp_parse_args(
	isset( $args ) ? (array) $args : array(),
	array(
		'eyebrow' => '',
		'title'   => '',
		'size'    => '',
		'intro'   => '',
		'meta'    => '',
		'after'   => null,
		'class'   => '',
	)
);
$mosinportfolio_size = 'md' === $mosinportfolio_head['size'] ? ' page-head__title--md' : '';
?>
<header class="section page-head<?php echo $mosinportfolio_head['class'] ? ' ' . esc_attr( $mosinportfolio_head['class'] ) : ''; ?>">
	<div class="container">
		<?php if ( '' !== $mosinportfolio_head['eyebrow'] ) : ?>
			<p class="eyebrow eyebrow--num" data-reveal><?php mosinportfolio_numbered_eyebrow( $mosinportfolio_head['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h1 class="page-head__title<?php echo esc_attr( $mosinportfolio_size ); ?>" id="page-title" data-split="<?php echo $mosinportfolio_size ? 'words' : 'chars'; ?>">
			<?php echo mosinportfolio_accent_text( $mosinportfolio_head['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
		</h1>
		<?php if ( '' !== $mosinportfolio_head['intro'] || '' !== $mosinportfolio_head['meta'] ) : ?>
			<div class="page-head__foot" data-reveal>
				<?php if ( '' !== $mosinportfolio_head['intro'] ) : ?>
					<p class="page-head__intro"><?php echo esc_html( $mosinportfolio_head['intro'] ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $mosinportfolio_head['meta'] ) : ?>
					<p class="page-head__meta"><span class="page-head__dot" aria-hidden="true"></span><?php echo esc_html( $mosinportfolio_head['meta'] ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php
		if ( is_callable( $mosinportfolio_head['after'] ) ) {
			call_user_func( $mosinportfolio_head['after'] );
		}
		?>
	</div>
</header>
