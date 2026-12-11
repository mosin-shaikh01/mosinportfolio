<?php
/**
 * Home: hero. A meta row, the name set huge across the page, a fan of
 * featured project cards (the portrait, if set, sits in the middle), and two
 * corners: the greeting + intro + socials on the left, the statement, the call
 * to action and one number on the right. Behind it, slow-moving silk light.
 *
 * Texts: Customize → Theme Options → Home page.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_name     = mosinportfolio_home_text( 'name' );
$mosinportfolio_location = mosinportfolio_contact_info()['location'];
$mosinportfolio_portrait = absint( mosinportfolio_option( 'mosinportfolio_home_portrait' ) );
$mosinportfolio_years    = mosinportfolio_years_of_experience();
$mosinportfolio_count    = (int) wp_count_posts( 'project' )->publish;

// One number for the corner: years if known, otherwise projects.
$mosinportfolio_stat = $mosinportfolio_years
	? array( $mosinportfolio_years, __( 'Years of experience', 'mosinportfolio' ) )
	: array( $mosinportfolio_count, __( 'Projects shipped', 'mosinportfolio' ) );

// Fan cards: the portrait (if any) in the middle, then featured projects alternating left and right.
$mosinportfolio_cards = array();
if ( $mosinportfolio_portrait && wp_attachment_is_image( $mosinportfolio_portrait ) ) {
	$mosinportfolio_cards[] = array(
		'image' => $mosinportfolio_portrait,
		'url'   => mosinportfolio_page_url( 'about' ),
		'label' => __( 'About me', 'mosinportfolio' ),
	);
}
$mosinportfolio_projects = mosinportfolio_get_projects(
	array(
		'featured' => true,
		'number'   => 5,
	)
);
if ( count( $mosinportfolio_projects ) < 5 ) {
	// Top up with the latest projects so the fan stays symmetrical.
	$mosinportfolio_projects = array_merge(
		$mosinportfolio_projects,
		mosinportfolio_get_projects(
			array(
				'number'  => 5 - count( $mosinportfolio_projects ),
				'exclude' => wp_list_pluck( $mosinportfolio_projects, 'ID' ),
			)
		)
	);
}
foreach ( $mosinportfolio_projects as $mosinportfolio_project ) {
	if ( count( $mosinportfolio_cards ) >= 5 ) {
		break;
	}
	if ( has_post_thumbnail( $mosinportfolio_project ) ) {
		$mosinportfolio_cards[] = array(
			'image' => get_post_thumbnail_id( $mosinportfolio_project ),
			'url'   => get_permalink( $mosinportfolio_project ),
			'label' => get_the_title( $mosinportfolio_project ),
		);
	}
}
$mosinportfolio_offsets = array( 0, -1, 1, -2, 2 );
foreach ( $mosinportfolio_cards as $mosinportfolio_i => $mosinportfolio_card ) {
	$mosinportfolio_cards[ $mosinportfolio_i ]['k'] = $mosinportfolio_offsets[ $mosinportfolio_i ];
}
// Paint the outer cards first, so the middle one is on top.
usort(
	$mosinportfolio_cards,
	function ( $a, $b ) {
		return abs( $b['k'] ) - abs( $a['k'] );
	}
);
?>
<section class="home-hero" aria-labelledby="home-hero-title">
	<div class="home-hero__bg" aria-hidden="true">
		<span class="home-hero__silk home-hero__silk--a"></span>
		<span class="home-hero__silk home-hero__silk--b"></span>
		<span class="home-hero__silk home-hero__silk--c"></span>
	</div>

	<div class="container container--wide home-hero__inner">
		<div class="home-hero__meta" data-reveal="fade">
			<p class="home-hero__meta-item">(<?php esc_html_e( 'Portfolio', 'mosinportfolio' ); ?>) &copy;<?php echo esc_html( wp_date( 'Y' ) ); ?></p>
			<?php if ( mosinportfolio_home_text( 'tags' ) ) : ?>
				<p class="home-hero__meta-item home-hero__meta-item--center"><?php echo esc_html( mosinportfolio_home_text( 'tags' ) ); ?></p>
			<?php endif; ?>
			<?php
			// The header shows the availability badge on wide screens; the hero shows the location there instead.
			mosinportfolio_availability_badge( $mosinportfolio_location ? 'home-hero__status home-hero__status--narrow' : 'home-hero__status' );
			if ( $mosinportfolio_location ) :
				?>
				<p class="home-hero__meta-item home-hero__where"><?php mosinportfolio_icon( 'map-pin' ); ?><?php echo esc_html( $mosinportfolio_location ); ?></p>
			<?php endif; ?>
		</div>

		<h1 class="home-hero__name" id="home-hero-title">
			<span class="home-hero__name-text" data-split="chars"><?php echo esc_html( $mosinportfolio_name ); ?></span>
			<span class="screen-reader-text">, <?php echo esc_html( wp_strip_all_tags( str_replace( '*', '', mosinportfolio_home_text( 'title' ) ) ) ); ?></span>
		</h1>

		<div class="home-hero__stage">
			<div class="home-hero__intro" data-reveal data-reveal-delay="0.4">
				<p class="home-hero__hello"><?php echo esc_html( mosinportfolio_home_text( 'eyebrow' ) ); ?></p>
				<p class="home-hero__text"><?php echo esc_html( mosinportfolio_home_text( 'text' ) ); ?></p>
				<?php if ( mosinportfolio_has_social() ) : ?>
					<nav class="home-hero__social" aria-label="<?php esc_attr_e( 'Social profiles', 'mosinportfolio' ); ?>"><?php mosinportfolio_social_nav( 'social-text' ); ?></nav>
				<?php endif; ?>
			</div>

			<?php if ( $mosinportfolio_cards ) : ?>
				<div class="home-hero__fan-wrap" data-reveal="up" data-reveal-delay="0.25">
					<ul class="home-hero__fan list-reset" aria-label="<?php esc_attr_e( 'Selected work', 'mosinportfolio' ); ?>">
						<?php foreach ( $mosinportfolio_cards as $mosinportfolio_card ) : ?>
							<li class="home-hero__card" style="<?php echo esc_attr( '--k:' . $mosinportfolio_card['k'] . ';--ak:' . abs( $mosinportfolio_card['k'] ) ); ?>">
								<?php
								$mosinportfolio_img = wp_get_attachment_image(
									$mosinportfolio_card['image'],
									'large',
									false,
									array(
										'alt'           => '',
										'sizes'         => '(min-width: 60em) 240px, 40vw',
										'loading'       => 'eager',
										'fetchpriority' => 0 === $mosinportfolio_card['k'] ? 'high' : 'auto',
									)
								);
								if ( $mosinportfolio_card['url'] ) {
									printf(
										'<a href="%1$s" data-cursor="%2$s">%3$s<span class="screen-reader-text">%4$s</span></a>',
										esc_url( $mosinportfolio_card['url'] ),
										esc_attr__( 'View', 'mosinportfolio' ),
										$mosinportfolio_img, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup.
										esc_html( $mosinportfolio_card['label'] )
									);
								} else {
									echo $mosinportfolio_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup.
								}
								?>
							</li>
						<?php endforeach; ?>
					</ul>
					<span class="home-hero__pill" aria-hidden="true"><?php mosinportfolio_icon( 'sparkle' ); ?><?php esc_html_e( 'Selected work', 'mosinportfolio' ); ?></span>
				</div>
			<?php else : ?>
				<div class="home-hero__fan-wrap home-hero__fan-wrap--mark" aria-hidden="true">
					<img src="<?php echo esc_url( mosinportfolio_logo_url( 'mark-dark' ) ); ?>" alt="" width="96" height="96">
				</div>
			<?php endif; ?>

			<div class="home-hero__aside" data-reveal data-reveal-delay="0.5">
				<p class="home-hero__statement"><?php echo mosinportfolio_accent_text( mosinportfolio_home_text( 'title' ), 'home-hero__accent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></p>
				<?php mosinportfolio_cta_pair( 'md' ); ?>
				<?php if ( $mosinportfolio_stat[0] > 0 ) : ?>
					<p class="home-hero__stat">
						<span class="home-hero__stat-value" data-count="<?php echo esc_attr( $mosinportfolio_stat[0] ); ?>"><?php echo esc_html( $mosinportfolio_stat[0] ); ?>+</span>
						<span class="home-hero__stat-label"><?php echo esc_html( $mosinportfolio_stat[1] ); ?></span>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
