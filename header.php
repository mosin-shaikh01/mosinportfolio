<?php
/**
 * Site header: document head, header bar and full-screen menu.
 *
 * Templates open <main id="main" class="site-main"> themselves, after get_header().
 *
 * Layout: logo | availability + socials + email | CTA, theme toggle, Menu.
 * The primary menu lives in the full-screen menu at every width. Without JS
 * (no toggle) it shows as a plain link bar instead (see layout.css).
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_contact = mosinportfolio_contact_info();
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'mosinportfolio' ); ?></a>

<div id="page" class="site">

<header class="site-header" id="site-header">
	<div class="site-header__inner container container--wide">
		<?php mosinportfolio_site_logo( 'site-header__logo' ); ?>

		<div class="site-header__meta">
			<?php mosinportfolio_availability_badge( 'site-header__status' ); ?>
			<?php if ( has_nav_menu( 'social' ) ) : ?>
				<nav class="site-header__social" aria-label="<?php esc_attr_e( 'Social links', 'mosinportfolio' ); ?>">
					<?php mosinportfolio_nav_menu( 'social', 'social-text' ); ?>
				</nav>
			<?php endif; ?>
			<?php if ( $mosinportfolio_contact['email'] ) : ?>
				<a class="site-header__email" href="<?php echo esc_url( 'mailto:' . $mosinportfolio_contact['email'] ); ?>"><?php mosinportfolio_icon( 'mail' ); ?><span><?php echo esc_html( $mosinportfolio_contact['email'] ); ?></span></a>
			<?php endif; ?>
		</div>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'mosinportfolio' ); ?>">
			<?php mosinportfolio_nav_menu( 'primary', 'bar' ); ?>
		</nav>

		<div class="site-header__actions">
			<?php mosinportfolio_cta_pair( 'sm', 'site-header__cta' ); ?>
			<button class="theme-toggle site-header__theme" type="button" aria-pressed="false" data-theme-toggle title="<?php esc_attr_e( 'Switch to light theme', 'mosinportfolio' ); ?>" data-title-light="<?php esc_attr_e( 'Switch to light theme', 'mosinportfolio' ); ?>" data-title-dark="<?php esc_attr_e( 'Switch to dark theme', 'mosinportfolio' ); ?>">
				<span class="screen-reader-text"><?php esc_html_e( 'Light theme', 'mosinportfolio' ); ?></span>
				<span class="theme-toggle__icon theme-toggle__icon--sun" aria-hidden="true"><?php mosinportfolio_icon( 'sun' ); ?></span>
				<span class="theme-toggle__icon theme-toggle__icon--moon" aria-hidden="true"><?php mosinportfolio_icon( 'moon' ); ?></span>
			</button>
			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-menu" data-menu-toggle>
				<span class="menu-toggle__label" data-open="<?php esc_attr_e( 'Menu', 'mosinportfolio' ); ?>" data-close="<?php esc_attr_e( 'Close', 'mosinportfolio' ); ?>"><?php esc_html_e( 'Menu', 'mosinportfolio' ); ?></span>
				<span class="menu-toggle__icon" aria-hidden="true"><span></span><span></span></span>
			</button>
		</div>
	</div>
</header>

<div class="site-menu" id="site-menu" hidden data-lenis-prevent>
	<span class="glow glow--teal glow--float site-menu__glow" aria-hidden="true"></span>
	<span class="glow glow--amber site-menu__glow site-menu__glow--amber" aria-hidden="true"></span>
	<div class="site-menu__inner container container--wide">
		<nav class="site-menu__nav" aria-label="<?php esc_attr_e( 'Main menu', 'mosinportfolio' ); ?>">
			<?php mosinportfolio_nav_menu( 'primary', 'overlay' ); ?>
		</nav>

		<div class="site-menu__aside">
			<?php mosinportfolio_availability_badge(); ?>
			<?php if ( $mosinportfolio_contact['email'] || $mosinportfolio_contact['phone'] ) : ?>
				<div class="stack" style="--stack-gap: var(--space-2);">
					<p class="eyebrow"><?php esc_html_e( 'Get in touch', 'mosinportfolio' ); ?></p>
					<?php if ( $mosinportfolio_contact['email'] ) : ?>
						<a class="site-menu__contact" href="<?php echo esc_url( 'mailto:' . $mosinportfolio_contact['email'] ); ?>"><?php echo esc_html( $mosinportfolio_contact['email'] ); ?></a>
					<?php endif; ?>
					<?php if ( $mosinportfolio_contact['phone'] ) : ?>
						<a class="site-menu__contact site-menu__contact--sm" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $mosinportfolio_contact['phone'] ) ); ?>"><?php echo esc_html( $mosinportfolio_contact['phone'] ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( has_nav_menu( 'social' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Social links', 'mosinportfolio' ); ?>">
					<?php mosinportfolio_nav_menu( 'social', 'social' ); ?>
				</nav>
			<?php endif; ?>
			<?php mosinportfolio_cta_pair( 'lg' ); ?>
			<button class="theme-toggle site-menu__theme" type="button" aria-pressed="false" data-theme-toggle title="<?php esc_attr_e( 'Switch to light theme', 'mosinportfolio' ); ?>" data-title-light="<?php esc_attr_e( 'Switch to light theme', 'mosinportfolio' ); ?>" data-title-dark="<?php esc_attr_e( 'Switch to dark theme', 'mosinportfolio' ); ?>">
				<span class="screen-reader-text"><?php esc_html_e( 'Light theme', 'mosinportfolio' ); ?></span>
				<span class="theme-toggle__icon theme-toggle__icon--sun" aria-hidden="true"><?php mosinportfolio_icon( 'sun' ); ?></span>
				<span class="theme-toggle__icon theme-toggle__icon--moon" aria-hidden="true"><?php mosinportfolio_icon( 'moon' ); ?></span>
			</button>
		</div>
	</div>
</div>
