<?php
/**
 * Theme Header Template
 *
 * @package Christopher_Pena_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cp_name         = get_theme_mod( 'cp_full_name', 'Christopher Peña' );
$cp_monogram     = get_theme_mod( 'cp_monogram', 'CP' );
$cp_linkedin_url = get_theme_mod( 'cp_linkedin_url', 'https://www.linkedin.com/in/pena-christopher/' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="dark">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php if ( ! function_exists( 'has_site_icon' ) || ! has_site_icon() ) : ?>
		<link rel="icon" type="image/png" sizes="512x512" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/site-icon-512.png' ); ?>" />
		<link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/site-icon-512.png' ); ?>" />
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Scroll Telemetry Laser Progress Bar -->
<div class="scroll-laser" aria-hidden="true">
	<div class="scroll-laser__fill"></div>
</div>

<!-- Ambient Cyber Grid & Radial Orbs -->
<div class="ambient-backdrop" aria-hidden="true">
	<div class="ambient-grid"></div>
	<div class="ambient-orb ambient-orb--cyan"></div>
	<div class="ambient-orb ambient-orb--indigo"></div>
	<div class="ambient-orb ambient-orb--emerald"></div>
</div>

<!-- Staged Original-Face <-> 3D Mouse-Tracking Hologram Wireframe Face (Fixed Viewport Position on Scroll) -->
<div class="hero-hologram-stage" id="hero-hologram-stage" aria-hidden="true">
	<canvas
		id="face-hologram-canvas"
		data-color-src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/christopher-face-color.png' ); ?>"
		data-holo-src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/christopher-face-holo.png' ); ?>"
	></canvas>
</div>

<!-- Floating Glassmorphic Command Header -->
<header class="site-header" id="top">
	<div class="nav-shell">
		<a href="<?php echo esc_url( is_front_page() ? '#top' : home_url( '/' ) ); ?>" class="brand" aria-label="<?php echo esc_attr( $cp_name ); ?> Home">
			<span class="brand__monogram"><?php echo esc_html( $cp_monogram ); ?></span>
			<span class="brand__text"><?php echo esc_html( $cp_name ); ?> <span>//</span></span>
		</a>

		<nav class="nav-links" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'christopher-pena' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'depth'          => 1,
					)
				);
			} else {
				?>
				<ul>
					<li><a href="<?php echo esc_url( cp_section_url( 'about' ) ); ?>">About</a></li>
					<li><a href="<?php echo esc_url( cp_section_url( 'portfolio' ) ); ?>">Portfolio</a></li>
					<li><a href="<?php echo esc_url( cp_section_url( 'journey' ) ); ?>">Experience</a></li>
					<li><a href="<?php echo esc_url( cp_section_url( 'credentials' ) ); ?>">Certifications</a></li>
					<li><a href="<?php echo esc_url( cp_section_url( 'stack' ) ); ?>">Skills</a></li>
					<li><a href="<?php echo esc_url( cp_section_url( 'resume' ) ); ?>">Resume</a></li>
					<li><a href="<?php echo esc_url( cp_section_url( 'contact' ) ); ?>">Contact</a></li>
				</ul>
				<?php
			}
			?>
		</nav>

		<div class="nav-actions">
			<span class="telemetry-readout" id="scroll-depth-readout">DEPTH // 00%</span>
			<div class="theme-switch" role="group" aria-label="<?php esc_attr_e( 'Theme mode switch', 'christopher-pena' ); ?>">
				<button type="button" class="theme-switch__btn is-active" data-set-theme="dark" aria-pressed="true">
					<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
						<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
					</svg>
					<span>Dark</span>
				</button>
				<button type="button" class="theme-switch__btn" data-set-theme="light" aria-pressed="false">
					<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
						<circle cx="12" cy="12" r="4"></circle>
						<path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
					</svg>
					<span>Light</span>
				</button>
			</div>
			<a href="<?php echo esc_url( $cp_linkedin_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--primary btn--sm">
				LinkedIn ↗
			</a>
			<button type="button" class="icon-btn mobile-toggle" id="mobile-nav-toggle" aria-label="<?php esc_attr_e( 'Toggle Menu', 'christopher-pena' ); ?>" aria-expanded="false">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M4 7h16M4 12h16M4 17h16"></path>
				</svg>
			</button>
		</div>
	</div>
</header>
