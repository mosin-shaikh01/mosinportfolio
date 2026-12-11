<?php
/**
 * Template Name: Styleguide
 *
 * Preview of every design token and component in the MosinPortfolio design system.
 * Assign it to a private or draft page, e.g. "Styleguide".
 *
 * Uses the theme header and footer, so it also previews the layout shell and motion hooks.
 *
 * @package MosinPortfolio
 */

defined( 'ABSPATH' ) || exit;

$mosinportfolio_colors = array(
	__( 'Brand', 'mosinportfolio' )    => array(
		'--c-teal'      => '#2DD4BF',
		'--c-teal-300'  => '#5EEAD4',
		'--c-teal-700'  => '#0F766E',
		'--c-amber'     => '#F5A524',
		'--c-amber-300' => '#FCC25A',
		'--c-amber-700' => '#B45309',
		'--c-blue'      => '#4C7DFF',
	),
	__( 'Neutrals', 'mosinportfolio' ) => array(
		'--c-bg'          => '#0C1114',
		'--c-surface-1'   => '#10171B',
		'--c-surface-2'   => '#152024',
		'--c-surface-3'   => '#1C292E',
		'--c-border'      => 'rgba(214,240,236,.08)',
		'--c-text'        => '#F1F5F4',
		'--c-text-muted'  => '#A9BABD',
		'--c-text-subtle' => '#7C8E92',
	),
);

$mosinportfolio_type = array(
	'display' => 'fs-display',
	'h1'      => 'fs-4xl',
	'h2'      => 'fs-3xl',
	'h3'      => 'fs-xl',
	'h4'      => 'fs-lg',
	'h5'      => 'fs-md',
	'h6'      => 'fs-base',
);

$mosinportfolio_services = array(
	array( 'code', __( 'WordPress development', 'mosinportfolio' ), __( 'Sample card copy: custom themes and plugins, built to be fast and easy to edit.', 'mosinportfolio' ) ),
	array( 'palette', __( 'UI build', 'mosinportfolio' ), __( 'Sample card copy: turning designs into accessible, responsive front ends.', 'mosinportfolio' ) ),
	array( 'rocket', __( 'Performance', 'mosinportfolio' ), __( 'Sample card copy: speed audits and fixes that move Core Web Vitals.', 'mosinportfolio' ) ),
	array( 'globe', __( 'E-commerce', 'mosinportfolio' ), __( 'Sample card copy: WooCommerce stores with clean checkout flows.', 'mosinportfolio' ) ),
);

// Keep the styleguide out of search engines and add its page-only styles.
add_filter( 'wp_robots', 'wp_robots_no_robots' );
add_action(
	'wp_head',
	static function () {
		?>
	<style>
		.sg-nav { position: sticky; top: var(--header-h); z-index: calc(var(--z-header) - 1); backdrop-filter: blur(12px); background: var(--c-header-bg); border-bottom: 1px solid var(--c-border); }
		.sg-nav .container { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: var(--space-4) var(--space-6); min-height: 4.5rem; padding-block: var(--space-3); }
		.sg-nav ul { display: flex; flex-wrap: wrap; gap: var(--space-4); font-size: var(--fs-xs); }
		.sg-nav a { color: var(--c-text-muted); text-decoration: none; }
		.sg-nav a:hover { color: var(--c-text); }
		.sg-section { border-top: 1px solid var(--c-border); }
		.sg-label { color: var(--c-text-subtle); font-family: var(--font-mono); font-size: var(--fs-xs); }
		.sg-swatches { display: grid; grid-template-columns: repeat(auto-fill, minmax(8rem, 1fr)); gap: var(--space-4); }
		.sg-swatch { border: 1px solid var(--c-border); border-radius: var(--radius-md); overflow: hidden; background: var(--c-surface-1); }
		.sg-swatch__chip { height: 5.5rem; border-bottom: 1px solid var(--c-border); }
		.sg-swatch__meta { padding: var(--space-3); display: grid; gap: 2px; }
		.sg-row { display: grid; gap: var(--space-2); padding-block: var(--space-6); border-bottom: 1px solid var(--c-border); }
		.sg-brand { display: grid; gap: var(--space-6); grid-template-columns: repeat(auto-fit, minmax(min(100%, 18rem), 1fr)); }
		.sg-panel { display: grid; place-items: center; min-height: 14rem; padding: var(--space-10); border: 1px solid var(--c-border); border-radius: var(--radius-lg); background: var(--c-surface-1); }
		.sg-panel--light { background: #fbfaf7; }
		.sg-panel img { max-height: 6rem; width: auto; }
		.sg-gradient { height: 6rem; border-radius: var(--radius-lg); }
		.sg-glows { position: relative; height: 22rem; overflow: hidden; border: 1px solid var(--c-border); border-radius: var(--radius-lg); display: grid; place-items: center; text-align: center; }
		.sg-cols-4 { display: grid; gap: var(--space-6); grid-template-columns: repeat(auto-fit, minmax(min(100%, 15rem), 1fr)); }
		.sg-cols-2 { display: grid; gap: var(--space-12); grid-template-columns: repeat(auto-fit, minmax(min(100%, 24rem), 1fr)); }
		.sg-scale { display: grid; gap: var(--space-2); }
		.sg-spacer { height: 1rem; background: var(--gradient-brand); border-radius: 2px; }
	</style>
		<?php
	}
);

get_header();
?>

<main id="main" class="site-main">

<nav class="sg-nav" aria-label="<?php esc_attr_e( 'Styleguide sections', 'mosinportfolio' ); ?>">
	<div class="container">
		<span class="sg-label"><?php esc_html_e( 'Styleguide', 'mosinportfolio' ); ?></span>
		<ul class="list-reset">
			<li><a href="#brand"><?php esc_html_e( 'Brand', 'mosinportfolio' ); ?></a></li>
			<li><a href="#colour"><?php esc_html_e( 'Colour', 'mosinportfolio' ); ?></a></li>
			<li><a href="#type"><?php esc_html_e( 'Type', 'mosinportfolio' ); ?></a></li>
			<li><a href="#buttons"><?php esc_html_e( 'Buttons', 'mosinportfolio' ); ?></a></li>
			<li><a href="#cards"><?php esc_html_e( 'Cards', 'mosinportfolio' ); ?></a></li>
			<li><a href="#forms"><?php esc_html_e( 'Forms', 'mosinportfolio' ); ?></a></li>
			<li><a href="#effects"><?php esc_html_e( 'Effects', 'mosinportfolio' ); ?></a></li>
		</ul>
	</div>
</nav>

	<!-- Hero -->
	<section class="section has-glow">
		<span class="glow glow--amber glow--float" style="top:-20%;right:-10%;"></span>
		<span class="glow glow--teal glow--float" style="bottom:-30%;left:-15%;animation-delay:-6s;"></span>
		<div class="container stack" style="--stack-gap: var(--space-8);">
			<span class="eyebrow" data-reveal><?php esc_html_e( 'Design system v1', 'mosinportfolio' ); ?></span>
			<h1 class="display" data-split="chars"><?php esc_html_e( 'Selected', 'mosinportfolio' ); ?> <span class="text-gradient"><?php esc_html_e( 'work.', 'mosinportfolio' ); ?></span></h1>
			<p class="lede" data-reveal data-reveal-delay="0.2"><?php esc_html_e( 'Tokens, type, colour and components for the MosinPortfolio theme. Everything on this page is built from tokens.css.', 'mosinportfolio' ); ?></p>
			<div class="cluster" data-reveal="stagger">
				<?php
				mosinportfolio_button(
					__( 'View projects', 'mosinportfolio' ),
					'#cards',
					array(
						'size'     => 'lg',
						'icon'     => 'arrow-up-right',
						'magnetic' => true,
					)
				);
				mosinportfolio_button(
					__( 'Get in touch', 'mosinportfolio' ),
					'#forms',
					array(
						'variant' => 'outline',
						'size'    => 'lg',
					)
				);
				?>
				<span class="tag tag--accent"><?php esc_html_e( 'Available for work', 'mosinportfolio' ); ?></span>
			</div>
		</div>
	</section>

	<!-- Brand -->
	<section id="brand" class="section sg-section">
		<div class="container">
			<div class="section-head">
				<span class="eyebrow"><?php esc_html_e( 'Brand', 'mosinportfolio' ); ?></span>
				<h2 class="section-head__title"><?php esc_html_e( 'The MS monogram', 'mosinportfolio' ); ?></h2>
				<p class="section-head__lede"><?php esc_html_e( 'A vector redraw of the logo: one stroke runs from the M into the S. The dark-ground version ends in amber.', 'mosinportfolio' ); ?></p>
			</div>
			<div class="sg-brand">
				<figure class="stack">
					<div class="sg-panel"><img src="<?php echo esc_url( mosinportfolio_logo_url( 'mark-dark' ) ); ?>" alt="" width="96" height="96"></div>
					<figcaption class="sg-label">assets/img/mark-dark.svg</figcaption>
				</figure>
				<figure class="stack">
					<div class="sg-panel sg-panel--light"><img src="<?php echo esc_url( mosinportfolio_logo_url( 'mark' ) ); ?>" alt="" width="96" height="96"></div>
					<figcaption class="sg-label">assets/img/mark.svg</figcaption>
				</figure>
				<figure class="stack">
					<div class="sg-panel cluster" style="--cluster-gap: var(--space-8); justify-content:center;">
						<img src="<?php echo esc_url( mosinportfolio_logo_url( 'favicon' ) ); ?>" alt="" width="64" height="64" style="height:4rem;">
						<img src="<?php echo esc_url( MOSINPORTFOLIO_URI . '/assets/img/apple-touch-icon.png' ); ?>" alt="" width="48" height="48" style="height:3rem;">
						<img src="<?php echo esc_url( MOSINPORTFOLIO_URI . '/assets/img/favicon-32.png' ); ?>" alt="" width="32" height="32" style="height:2rem;">
					</div>
					<figcaption class="sg-label">favicon.svg · apple-touch-icon.png · favicon-32.png</figcaption>
				</figure>
			</div>
		</div>
	</section>

	<!-- Colour -->
	<section id="colour" class="section sg-section">
		<div class="container stack" style="--stack-gap: var(--space-12);">
			<div class="section-head" style="margin-bottom:0;">
				<span class="eyebrow"><?php esc_html_e( 'Colour', 'mosinportfolio' ); ?></span>
				<h2 class="section-head__title"><?php esc_html_e( 'Teal and amber on a deep teal-black', 'mosinportfolio' ); ?></h2>
			</div>
			<?php foreach ( $mosinportfolio_colors as $mosinportfolio_group => $mosinportfolio_list ) : ?>
				<div class="stack">
					<h3 class="h5"><?php echo esc_html( $mosinportfolio_group ); ?></h3>
					<div class="sg-swatches">
						<?php foreach ( $mosinportfolio_list as $mosinportfolio_var => $mosinportfolio_hex ) : ?>
							<div class="sg-swatch">
								<div class="sg-swatch__chip" style="background: var(<?php echo esc_attr( $mosinportfolio_var ); ?>);"></div>
								<div class="sg-swatch__meta">
									<code class="sg-label" style="background:none;border:0;padding:0;"><?php echo esc_html( $mosinportfolio_var ); ?></code>
									<span class="text-xs text-muted"><?php echo esc_html( $mosinportfolio_hex ); ?></span>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
			<div class="stack">
				<h3 class="h5"><?php esc_html_e( 'Gradients', 'mosinportfolio' ); ?></h3>
				<div class="sg-cols-2" style="gap: var(--space-4);">
					<div class="stack"><div class="sg-gradient" style="background: var(--gradient-brand);"></div><span class="sg-label">--gradient-brand</span></div>
					<div class="stack"><div class="sg-gradient" style="background: var(--gradient-brand-bright);"></div><span class="sg-label">--gradient-brand-bright (text)</span></div>
					<div class="stack"><div class="sg-gradient" style="background: var(--gradient-logo);"></div><span class="sg-label">--gradient-logo</span></div>
					<div class="stack"><div class="sg-gradient" style="background: var(--gradient-warm);"></div><span class="sg-label">--gradient-warm</span></div>
				</div>
			</div>
		</div>
	</section>

	<!-- Type -->
	<section id="type" class="section sg-section">
		<div class="container">
			<div class="section-head section-head--split">
				<span class="eyebrow"><?php esc_html_e( 'Typography', 'mosinportfolio' ); ?></span>
				<h2 class="section-head__title"><?php esc_html_e( 'Bricolage Grotesque for headlines, Figtree for reading', 'mosinportfolio' ); ?></h2>
				<div class="section-head__aside">
					<p class="section-head__lede"><?php esc_html_e( 'Fluid sizes scale from a 360px to a 1440px viewport with clamp(). Both fonts are self-hosted variable woff2 files.', 'mosinportfolio' ); ?></p>
				</div>
			</div>
			<?php foreach ( $mosinportfolio_type as $mosinportfolio_tag => $mosinportfolio_token ) : ?>
				<div class="sg-row">
					<span class="sg-label"><?php echo esc_html( $mosinportfolio_tag . ' · --' . $mosinportfolio_token ); ?></span>
					<p class="<?php echo esc_attr( 'display' === $mosinportfolio_tag ? 'display' : $mosinportfolio_tag ); ?>" style="max-width:none;"><?php esc_html_e( 'Built with care', 'mosinportfolio' ); ?></p>
				</div>
			<?php endforeach; ?>
			<div class="sg-cols-2" style="margin-top: var(--space-16);">
				<div class="prose">
					<p class="lede"><?php esc_html_e( 'Lede: a short introduction that sets up the section in one or two lines.', 'mosinportfolio' ); ?></p>
					<p><?php esc_html_e( 'Body copy is Figtree at 16–18px with a 1.65 line height and a 68ch measure. It stays comfortable to read in long case studies and blog posts.', 'mosinportfolio' ); ?> <a href="#type"><?php esc_html_e( 'This is a link', 'mosinportfolio' ); ?></a>, <strong><?php esc_html_e( 'this is strong', 'mosinportfolio' ); ?></strong>, <em><?php esc_html_e( 'this is italic', 'mosinportfolio' ); ?></em> <?php esc_html_e( 'and this is', 'mosinportfolio' ); ?> <code>inline code</code>.</p>
					<ul>
						<li><?php esc_html_e( 'List items use a teal marker', 'mosinportfolio' ); ?></li>
						<li><?php esc_html_e( 'Spacing comes from the token scale', 'mosinportfolio' ); ?></li>
					</ul>
					<blockquote><p><?php esc_html_e( 'A blockquote with a gradient rule, for pull quotes in posts.', 'mosinportfolio' ); ?></p></blockquote>
				</div>
				<div class="stack" style="--stack-gap: var(--space-6);">
					<p class="h2 text-outline" style="max-width:none;"><?php esc_html_e( 'Outlined', 'mosinportfolio' ); ?></p>
					<p class="h2 text-gradient"><?php esc_html_e( 'Gradient', 'mosinportfolio' ); ?></p>
					<p class="text-sm text-muted"><?php esc_html_e( 'Small muted text for meta and captions.', 'mosinportfolio' ); ?></p>
					<div class="sg-scale">
						<?php foreach ( array( 1, 2, 4, 6, 8, 12, 16, 24, 32 ) as $mosinportfolio_step ) : ?>
							<div class="cluster" style="--cluster-gap: var(--space-4);">
								<span class="sg-label" style="width:5.5rem;">--space-<?php echo esc_html( $mosinportfolio_step ); ?></span>
								<span class="sg-spacer" style="width: var(--space-<?php echo esc_attr( $mosinportfolio_step ); ?>);"></span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Buttons + tags -->
	<section id="buttons" class="section sg-section">
		<div class="container stack" style="--stack-gap: var(--space-10);">
			<div class="section-head" style="margin-bottom:0;">
				<span class="eyebrow"><?php esc_html_e( 'Actions', 'mosinportfolio' ); ?></span>
				<h2 class="section-head__title"><?php esc_html_e( 'Buttons and tags', 'mosinportfolio' ); ?></h2>
			</div>
			<div class="cluster">
				<?php
				mosinportfolio_button( 'Primary', '#buttons', array( 'icon' => 'arrow-up-right' ) );
				mosinportfolio_button(
					'Gradient',
					'#buttons',
					array(
						'variant' => 'gradient',
						'icon'    => 'arrow-up-right',
					)
				);
				mosinportfolio_button( 'Outline', '#buttons', array( 'variant' => 'outline' ) );
				mosinportfolio_button(
					'Ghost link',
					'#buttons',
					array(
						'variant' => 'ghost',
						'icon'    => 'arrow-right',
					)
				);
				?>
				<button class="btn btn--outline btn--circle" type="button" aria-label="<?php esc_attr_e( 'Back to top', 'mosinportfolio' ); ?>"><span class="btn__icon"><?php mosinportfolio_icon( 'arrow-up' ); ?></span></button>
				<button class="btn btn--primary" type="button" disabled>Disabled</button>
			</div>
			<div class="cluster">
				<?php
				mosinportfolio_button( 'Small', '#buttons', array( 'size' => 'sm' ) );
				mosinportfolio_button( 'Default', '#buttons' );
				mosinportfolio_button( 'Large', '#buttons', array( 'size' => 'lg' ) );
				?>
				<a class="btn-orb" href="#buttons" data-magnetic><?php esc_html_e( 'Say hello', 'mosinportfolio' ); ?></a>
			</div>
			<ul class="tag-list">
				<li><span class="tag">WordPress</span></li>
				<li><span class="tag tag--solid">PHP</span></li>
				<li><span class="tag tag--accent">Featured</span></li>
				<li><button class="tag" type="button" aria-pressed="true">All projects</button></li>
				<li><button class="tag" type="button" aria-pressed="false">Themes</button></li>
				<li><button class="tag" type="button" aria-pressed="false">Plugins</button></li>
			</ul>
		</div>
	</section>

	<!-- Cards -->
	<section id="cards" class="section sg-section">
		<div class="container">
			<div class="section-head section-head--split">
				<span class="eyebrow"><?php esc_html_e( 'Services', 'mosinportfolio' ); ?></span>
				<h2 class="section-head__title"><?php esc_html_e( 'What I', 'mosinportfolio' ); ?> <span class="text-gradient"><?php esc_html_e( 'build', 'mosinportfolio' ); ?></span></h2>
				<div class="section-head__aside">
					<p class="section-head__lede"><?php esc_html_e( 'Section heading, split variant: title on the left, lede and action on the right.', 'mosinportfolio' ); ?></p>
					<?php
					mosinportfolio_button(
						__( 'All services', 'mosinportfolio' ),
						'#cards',
						array(
							'variant' => 'outline',
							'size'    => 'sm',
							'icon'    => 'arrow-up-right',
						)
					);
					?>
				</div>
			</div>
			<div class="sg-cols-4" data-reveal="stagger">
				<?php foreach ( $mosinportfolio_services as $mosinportfolio_i => $mosinportfolio_service ) : ?>
					<article class="card card--glow">
						<div class="cluster" style="justify-content:space-between;">
							<span class="card__icon"><?php mosinportfolio_icon( $mosinportfolio_service[0] ); ?></span>
							<span class="card__index"><?php echo esc_html( sprintf( '%02d', $mosinportfolio_i + 1 ) ); ?></span>
						</div>
						<h3 class="card__title"><a href="#cards"><?php echo esc_html( $mosinportfolio_service[1] ); ?></a></h3>
						<p class="card__text"><?php echo esc_html( $mosinportfolio_service[2] ); ?></p>
						<div class="card__footer">
							<span class="tag"><?php esc_html_e( 'Tag', 'mosinportfolio' ); ?></span>
							<span class="card__arrow"><?php mosinportfolio_icon( 'arrow-up-right' ); ?></span>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<div class="sg-cols-2" style="margin-top: var(--space-16);">
				<article class="card">
					<div class="card__media" style="background: var(--gradient-brand-diag);" data-cursor="View"></div>
					<ul class="tag-list"><li><span class="tag">WordPress</span></li><li><span class="tag">WooCommerce</span></li></ul>
					<h3 class="card__title"><a href="#cards"><?php esc_html_e( 'Project card with media', 'mosinportfolio' ); ?></a></h3>
					<p class="card__text"><?php esc_html_e( 'The image zooms on hover. The title link covers the whole card.', 'mosinportfolio' ); ?></p>
				</article>
				<div class="stack" style="--stack-gap: var(--space-10);">
					<div class="sg-cols-2" style="gap: var(--space-8); grid-template-columns: repeat(2, 1fr);">
						<div class="stat"><span class="stat__value text-gradient">00+</span><span class="stat__label"><?php esc_html_e( 'Stat label (sample)', 'mosinportfolio' ); ?></span></div>
						<div class="stat"><span class="stat__value">00</span><span class="stat__label"><?php esc_html_e( 'Stat label (sample)', 'mosinportfolio' ); ?></span></div>
					</div>
					<figure class="card quote-card">
						<blockquote class="quote-card__text"><?php esc_html_e( '“Testimonial card. Real quotes come from the testimonial post type in Phase 3.”', 'mosinportfolio' ); ?></blockquote>
						<figcaption class="quote-card__author" style="margin:0;color:inherit;font-size:var(--fs-sm);">
							<span class="quote-card__avatar" aria-hidden="true"></span>
							<span><span class="quote-card__name"><?php esc_html_e( 'Client name', 'mosinportfolio' ); ?></span><span class="quote-card__role"><?php esc_html_e( 'Role, Company', 'mosinportfolio' ); ?></span></span>
						</figcaption>
					</figure>
					<article class="card card--flat">
						<span class="card__index">01 / <?php esc_html_e( 'Discover', 'mosinportfolio' ); ?></span>
						<h3 class="card__title"><?php esc_html_e( 'Flat card for process steps', 'mosinportfolio' ); ?></h3>
					</article>
				</div>
			</div>
		</div>
	</section>

	<!-- Forms -->
	<section id="forms" class="section sg-section">
		<div class="container sg-cols-2">
			<div class="section-head" style="margin-bottom:0;">
				<span class="eyebrow"><?php esc_html_e( 'Forms', 'mosinportfolio' ); ?></span>
				<h2 class="section-head__title"><?php esc_html_e( 'Let’s work together', 'mosinportfolio' ); ?></h2>
				<p class="section-head__lede"><?php esc_html_e( 'Field styles for the contact form, comments and search.', 'mosinportfolio' ); ?></p>
			</div>
			<form class="stack" style="--stack-gap: var(--space-6);" onsubmit="return false;">
				<div class="field">
					<label class="field__label" for="sg-name"><?php esc_html_e( 'Name', 'mosinportfolio' ); ?> <span class="required">*</span></label>
					<input class="input" id="sg-name" type="text" placeholder="<?php esc_attr_e( 'Your name', 'mosinportfolio' ); ?>" required>
				</div>
				<div class="field is-invalid">
					<label class="field__label" for="sg-email"><?php esc_html_e( 'Email', 'mosinportfolio' ); ?> <span class="required">*</span></label>
					<input class="input" id="sg-email" type="email" value="not-an-email" aria-invalid="true" aria-describedby="sg-email-error">
					<span class="field__error" id="sg-email-error"><?php esc_html_e( 'Please enter a valid email address.', 'mosinportfolio' ); ?></span>
				</div>
				<div class="field">
					<label class="field__label" for="sg-type"><?php esc_html_e( 'Project type', 'mosinportfolio' ); ?></label>
					<select class="select" id="sg-type">
						<option><?php esc_html_e( 'New website', 'mosinportfolio' ); ?></option>
						<option><?php esc_html_e( 'Theme or plugin', 'mosinportfolio' ); ?></option>
						<option><?php esc_html_e( 'Something else', 'mosinportfolio' ); ?></option>
					</select>
				</div>
				<div class="field">
					<label class="field__label" for="sg-msg"><?php esc_html_e( 'Message', 'mosinportfolio' ); ?></label>
					<textarea class="textarea" id="sg-msg" placeholder="<?php esc_attr_e( 'A few lines about goals, timeline and scope', 'mosinportfolio' ); ?>"></textarea>
					<span class="field__hint"><?php esc_html_e( 'Hint text under a field.', 'mosinportfolio' ); ?></span>
				</div>
				<div class="field">
					<label class="field__label" for="sg-line"><?php esc_html_e( 'Underline input', 'mosinportfolio' ); ?></label>
					<input class="input input--line" id="sg-line" type="text" placeholder="<?php esc_attr_e( 'Your website', 'mosinportfolio' ); ?>">
				</div>
				<div class="cluster" style="--cluster-gap: var(--space-6);">
					<label class="check"><input type="checkbox" checked> <?php esc_html_e( 'Design', 'mosinportfolio' ); ?></label>
					<label class="check"><input type="checkbox"> <?php esc_html_e( 'Development', 'mosinportfolio' ); ?></label>
					<label class="check"><input type="radio" name="sg-r" checked> <?php esc_html_e( 'ASAP', 'mosinportfolio' ); ?></label>
					<label class="check"><input type="radio" name="sg-r"> <?php esc_html_e( 'Flexible', 'mosinportfolio' ); ?></label>
				</div>
				<div class="notice notice--success" role="status"><?php esc_html_e( 'Thanks! Your message is on its way.', 'mosinportfolio' ); ?></div>
				<div>
				<?php
				mosinportfolio_button(
					__( 'Send message', 'mosinportfolio' ),
					'',
					array(
						'variant' => 'gradient',
						'size'    => 'lg',
						'icon'    => 'arrow-up-right',
						'type'    => 'submit',
					)
				);
				?>
				</div>
			</form>
		</div>
	</section>

	<!-- Effects -->
	<section id="effects" class="section sg-section">
		<div class="container stack" style="--stack-gap: var(--space-10);">
			<div class="section-head" style="margin-bottom:0;">
				<span class="eyebrow"><?php esc_html_e( 'Effects', 'mosinportfolio' ); ?></span>
				<h2 class="section-head__title"><?php esc_html_e( 'Glows, grid, grain and marquee', 'mosinportfolio' ); ?></h2>
			</div>
			<div class="sg-glows has-glow bg-grid">
				<span class="glow glow--brand glow--float" style="top:-30%;left:20%;"></span>
				<span class="glow glow--teal" style="bottom:-40%;right:0;"></span>
				<p class="h3"><?php esc_html_e( 'Glow blobs sit behind content', 'mosinportfolio' ); ?></p>
			</div>
			<hr class="divider divider--brand">
		</div>
		<div class="marquee marquee--animate" style="margin-top: var(--space-12);" aria-hidden="true">
			<?php for ( $mosinportfolio_m = 0; $mosinportfolio_m < 2; $mosinportfolio_m++ ) : ?>
				<ul class="marquee__track">
					<li class="marquee__item">WordPress</li>
					<li class="marquee__item text-outline">PHP</li>
					<li class="marquee__item">JavaScript</li>
					<li class="marquee__item text-gradient">WooCommerce</li>
					<li class="marquee__item">CSS</li>
				</ul>
			<?php endfor; ?>
		</div>
	</section>

</main>

<?php
get_footer();
