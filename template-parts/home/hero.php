<?php
/**
 * Home: hero. Greeting, headline, intro, calls to action, portrait (or the
 * logo mark) and a row of numbers taken from the content.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_portrait = absint( mosinportfolio_option( 'mosinportfolio_home_portrait' ) );
$mosinportfolio_location = mosinportfolio_contact_info()['location'];
$mosinportfolio_years    = mosinportfolio_years_of_experience();
$mosinportfolio_projects = (int) wp_count_posts( 'project' )->publish;
$mosinportfolio_skills   = wp_count_terms( array( 'taxonomy' => 'skill' ) );
$mosinportfolio_skills   = is_wp_error( $mosinportfolio_skills ) ? 0 : (int) $mosinportfolio_skills;

$mosinportfolio_stats = array_filter(
	array(
		array( $mosinportfolio_years, __( 'Years building for the web', 'mosinportfolio' ) ),
		array( $mosinportfolio_projects, __( 'Projects shipped', 'mosinportfolio' ) ),
		array( $mosinportfolio_skills, __( 'Tools in the kit', 'mosinportfolio' ) ),
	),
	function ( $stat ) {
		return $stat[0] > 0;
	}
);
?>
<section class="home-hero has-glow" aria-labelledby="home-hero-title">
	<div class="home-hero__grid bg-grid" aria-hidden="true"></div>
	<span class="glow glow--teal glow--float home-hero__glow home-hero__glow--a" aria-hidden="true"></span>
	<span class="glow glow--amber glow--float home-hero__glow home-hero__glow--b" aria-hidden="true"></span>

	<div class="container container--wide home-hero__inner">
		<div class="home-hero__copy">
			<p class="home-hero__hello" data-reveal>
				<span class="home-hero__wave" aria-hidden="true">👋</span>
				<?php echo esc_html( mosinportfolio_home_text( 'eyebrow' ) ); ?>
			</p>
			<h1 class="display home-hero__title" id="home-hero-title" data-split="words">
				<?php echo mosinportfolio_accent_text( mosinportfolio_home_text( 'title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
			</h1>
			<p class="lede home-hero__text" data-reveal data-reveal-delay="0.3"><?php echo esc_html( mosinportfolio_home_text( 'text' ) ); ?></p>
			<div class="cluster home-hero__actions" data-reveal data-reveal-delay="0.45">
				<?php
				mosinportfolio_cta_pair( 'lg' );
				if ( $mosinportfolio_projects ) {
					mosinportfolio_button( __( 'See my work', 'mosinportfolio' ), '#home-projects', array( 'variant' => 'outline', 'size' => 'lg' ) );
				}
				?>
			</div>
		</div>

		<div class="home-hero__visual">
			<figure class="home-hero__frame" data-clip="up">
				<?php
				if ( $mosinportfolio_portrait && wp_attachment_is_image( $mosinportfolio_portrait ) ) {
					echo wp_get_attachment_image(
						$mosinportfolio_portrait,
						'large',
						false,
						array(
							'class'         => 'home-hero__img',
							'loading'       => 'eager',
							'fetchpriority' => 'high',
							'sizes'         => '(min-width: 60em) 36vw, 90vw',
						)
					);
				} else {
					printf(
						'<span class="home-hero__mark" aria-hidden="true"><img src="%s" alt="" width="96" height="96"></span>',
						esc_url( mosinportfolio_logo_url( 'mark-dark' ) )
					);
				}
				?>
			</figure>
			<?php if ( $mosinportfolio_location ) : ?>
				<p class="home-hero__where"><?php mosinportfolio_icon( 'map-pin' ); ?><span><?php echo esc_html( $mosinportfolio_location ); ?></span></p>
			<?php endif; ?>
			<span class="home-hero__chip home-hero__chip--code" aria-hidden="true"><?php mosinportfolio_icon( 'code' ); ?></span>
			<span class="home-hero__chip home-hero__chip--spark" aria-hidden="true"><?php mosinportfolio_icon( 'sparkle' ); ?></span>
		</div>
	</div>

	<div class="container container--wide home-hero__foot">
		<?php if ( $mosinportfolio_stats ) : ?>
			<ul class="home-hero__stats list-reset" data-reveal="stagger" data-reveal-delay="0.6">
				<?php foreach ( $mosinportfolio_stats as $mosinportfolio_stat ) : ?>
					<li class="stat home-hero__stat">
						<span class="stat__value" data-count="<?php echo esc_attr( $mosinportfolio_stat[0] ); ?>"><?php echo esc_html( $mosinportfolio_stat[0] ); ?>+</span>
						<span class="stat__label"><?php echo esc_html( $mosinportfolio_stat[1] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<a class="home-hero__scroll" href="#home-about" data-magnetic="0.3">
			<span class="home-hero__scroll-icon" aria-hidden="true"><?php mosinportfolio_icon( 'arrow-down' ); ?></span>
			<span><?php esc_html_e( 'Scroll', 'mosinportfolio' ); ?></span>
		</a>
	</div>
</section>
