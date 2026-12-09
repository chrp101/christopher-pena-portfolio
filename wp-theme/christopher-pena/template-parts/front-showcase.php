<?php
/**
 * Dynamic Hi-Tech Front-Page Showcase Partial
 *
 * @package Christopher_Pena_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cp_status_badge  = get_theme_mod( 'cp_status_badge', 'SYSTEM ONLINE // OPEN FOR ARCHITECTURE & ENGINEERING' );
$cp_name          = get_theme_mod( 'cp_full_name', 'Christopher Pena' );
$cp_monogram      = get_theme_mod( 'cp_monogram', 'CP' );
$cp_hero_lead     = get_theme_mod(
	'cp_hero_lead',
	'Architecting high-performance web ecosystems, accessible healthcare digital experiences, custom WordPress platforms, and intelligent software automation engineered for reliability, speed, and human trust.'
);
$cp_linkedin_url  = get_theme_mod( 'cp_linkedin_url', 'https://www.linkedin.com/in/pena-christopher/' );
$cp_portfolio_url = get_theme_mod( 'cp_portfolio_url', 'https://qualityoflifehospicenv.com/' );
$cp_github_url    = get_theme_mod( 'cp_github_url', 'https://github.com/chrp101' );

$cp_feat_title    = get_theme_mod( 'cp_featured_title', 'Quality of Life Hospice NV' );
$cp_feat_desc     = get_theme_mod(
	'cp_featured_desc',
	'Full-scale digital platform for a Medicare-certified hospice care provider serving families and referring physicians across the Las Vegas Valley (Las Vegas, Henderson, Summerlin, and North Las Vegas).'
);
$cp_feat_img_mod  = get_theme_mod( 'cp_featured_image', '' );
$cp_feat_img      = ! empty( $cp_feat_img_mod )
	? $cp_feat_img_mod
	: get_template_directory_uri() . '/assets/images/qol-hospice-preview.png';

$roles_raw        = get_theme_mod(
	'cp_hero_roles',
	'Web & WordPress Platform Architect, Full-Stack & AI Workflow Builder, Digital Healthcare UX Engineer, Performance & Automation Specialist'
);
$roles_arr        = array_values( array_filter( array_map( 'trim', explode( ',', $roles_raw ) ) ) );
$first_role       = ! empty( $roles_arr[0] ) ? $roles_arr[0] : 'Web & WordPress Platform Architect';

$timeline_entries = array(
	1 => array(
		'period' => get_theme_mod( 'cp_tl_1_period', 'FEATURED PRODUCTION' ),
		'org'    => get_theme_mod( 'cp_tl_1_org', 'Las Vegas, NV • Healthcare Web' ),
		'title'  => get_theme_mod( 'cp_tl_1_title', 'Web Platform Architecture — Quality of Life Hospice NV' ),
		'desc'   => get_theme_mod( 'cp_tl_1_desc', 'Delivered and optimized qualityoflifehospicenv.com—integrating responsive WordPress & Elementor design, custom LiteSpeed UCSS performance stylesheets, bilingual English/Spanish care resources, accessibility widgets, and streamlined family/physician referral workflows.' ),
	),
	2 => array(
		'period' => get_theme_mod( 'cp_tl_2_period', 'SYSTEMS & AI ENGINEERING' ),
		'org'    => get_theme_mod( 'cp_tl_2_org', 'GitHub @chrp101' ),
		'title'  => get_theme_mod( 'cp_tl_2_title', 'Full-Stack Web, Custom WP Themes & Desktop Automation' ),
		'desc'   => get_theme_mod( 'cp_tl_2_desc', 'Building modern portable WordPress themes, AI-augmented developer workflows, and native Windows 11 utilities such as PatchPulse (.NET 8 WPF) for automated software and OS lifecycle management.' ),
	),
	3 => array(
		'period' => get_theme_mod( 'cp_tl_3_period', 'VERIFIED PROFILE' ),
		'org'    => get_theme_mod( 'cp_tl_3_org', 'linkedin.com/in/pena-christopher' ),
		'title'  => get_theme_mod( 'cp_tl_3_title', 'Complete Work History, Education & Network on LinkedIn' ),
		'desc'   => get_theme_mod( 'cp_tl_3_desc', 'View complete role history, certifications, recommendations, and direct messaging on LinkedIn.' ),
	),
);
?>
<main>
	<!-- HERO SECTION -->
	<section class="hero" id="hero">
		<canvas id="neural-canvas" aria-hidden="true"></canvas>

		<div class="container">
			<div class="hero__grid">
				<div data-reveal="left">
					<div class="status-pill">
						<span class="status-pill__dot"></span>
						<span><?php echo esc_html( $cp_status_badge ); ?></span>
					</div>

					<p class="hero__eyebrow">Personal Engineering &amp; Digital Portfolio</p>
					<h1 class="hero__title">
						Hi, I'm <span class="text-gradient"><?php echo esc_html( $cp_name ); ?></span>
					</h1>

					<div class="hero__role-line" aria-live="polite">
						<span class="hero__role-prefix">&gt;_</span>
						<span id="typewriter-role"><?php echo esc_html( $first_role ); ?></span>
						<span class="typewriter-cursor" aria-hidden="true"></span>
					</div>

					<p class="hero__lead"><?php echo esc_html( $cp_hero_lead ); ?></p>

					<div class="hero__actions">
						<a href="#portfolio" class="btn btn--primary">Explore Featured Portfolio ↓</a>
						<a href="<?php echo esc_url( $cp_linkedin_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--ghost">View LinkedIn Profile ↗</a>
					</div>

					<div class="hero__quick-links">
						<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer">
							<span>●</span> Featured Live Site: <?php echo esc_html( wp_parse_url( $cp_portfolio_url, PHP_URL_HOST ) ?: 'qualityoflifehospicenv.com' ); ?>
						</a>
						<a href="<?php echo esc_url( $cp_github_url ); ?>" target="_blank" rel="noopener noreferrer">
							<span>●</span> GitHub: @chrp101
						</a>
					</div>
				</div>

				<div data-reveal="right" data-delay="120">
					<aside class="hud-card" id="hero-hud-card" aria-label="Architect Telemetry Summary">
						<div class="hud-card__header">
							<div class="hud-dots" aria-hidden="true">
								<span></span><span></span><span></span>
							</div>
							<span>ARCHITECT.TELEMETRY // v<?php echo esc_html( CP_THEME_VERSION ); ?></span>
						</div>

						<div class="hud-profile">
							<div class="hud-avatar"><?php echo esc_html( $cp_monogram ); ?></div>
							<div>
								<div class="hud-profile__name"><?php echo esc_html( $cp_name ); ?></div>
								<div class="hud-profile__meta">linkedin.com/in/pena-christopher</div>
							</div>
						</div>

						<div class="hud-specs">
							<div class="hud-spec">
								<span class="hud-spec__label">PRIMARY DOMAIN</span>
								<span class="hud-spec__val">Web, WordPress &amp; Software</span>
							</div>
							<div class="hud-spec">
								<span class="hud-spec__label">PERFORMANCE STACK</span>
								<span class="hud-spec__val">Custom Themes • UCSS • SEO</span>
							</div>
							<div class="hud-spec">
								<span class="hud-spec__label">SYSTEMS &amp; AI</span>
								<span class="hud-spec__val">.NET 8 • Automation • AI Workflows</span>
							</div>
							<div class="hud-spec">
								<span class="hud-spec__label">PRODUCTION STATUS</span>
								<span class="hud-spec__val hud-spec__val--accent">● VERIFIED LIVE</span>
							</div>
						</div>

						<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer" class="hud-featured">
							<div>
								<div class="hud-featured__label">Flagship Deployment</div>
								<div class="hud-featured__title"><?php echo esc_html( $cp_feat_title ); ?></div>
							</div>
							<span class="tech-chip">Live ↗</span>
						</a>
					</aside>
				</div>
			</div>
		</div>

		<a href="#about" class="scroll-cue" aria-label="Scroll down to About section">
			<span class="scroll-cue__mouse"><span class="scroll-cue__wheel"></span></span>
			<span>Scroll</span>
		</a>
	</section>

	<!-- Infinite Marquee -->
	<div class="tech-ticker" aria-hidden="true">
		<div class="tech-ticker__track">
			<span class="tech-ticker__item">WordPress Theme Engineering</span>
			<span class="tech-ticker__item">Elementor Pro Architecture</span>
			<span class="tech-ticker__item">Healthcare Digital UX</span>
			<span class="tech-ticker__item">LiteSpeed UCSS Optimization</span>
			<span class="tech-ticker__item">WCAG &amp; Ally Accessibility</span>
			<span class="tech-ticker__item">Bilingual EN / ES Platforms</span>
			<span class="tech-ticker__item">C# &amp; .NET 8 Automation</span>
			<span class="tech-ticker__item">AI-Augmented Engineering</span>
			<span class="tech-ticker__item">WordPress Theme Engineering</span>
			<span class="tech-ticker__item">Elementor Pro Architecture</span>
			<span class="tech-ticker__item">Healthcare Digital UX</span>
			<span class="tech-ticker__item">LiteSpeed UCSS Optimization</span>
			<span class="tech-ticker__item">WCAG &amp; Ally Accessibility</span>
			<span class="tech-ticker__item">Bilingual EN / ES Platforms</span>
			<span class="tech-ticker__item">C# &amp; .NET 8 Automation</span>
			<span class="tech-ticker__item">AI-Augmented Engineering</span>
		</div>
	</div>

	<!-- ABOUT & INTERACTIVE CONSOLE -->
	<section class="section" id="about">
		<div class="container">
			<div class="about-grid">
				<div class="about-prose" data-reveal="left">
					<span class="section-tag">01 // Profile Overview</span>
					<h2 class="section-title">Bridging Modern Aesthetics, Technical Precision &amp; Real-World Impact</h2>
					<p>
						I build digital platforms and software tools designed to look sharp, load fast, and solve meaningful operational problems. From patient-first healthcare web platforms serving families across the Las Vegas Valley to native desktop automation utilities, every build balances clean design with resilient engineering.
					</p>
					<p>
						My workflow unites custom WordPress &amp; modern frontend engineering—complete with scroll-reactive UX, Core Web Vitals optimization, accessibility compliance, and multilingual architecture—with AI-assisted development and systems automation.
					</p>

					<div class="metrics-row">
						<div class="metric-box spotlight-card">
							<div class="metric-box__value" data-count-to="100" data-suffix="%">100%</div>
							<div class="metric-box__label">Responsive &amp; Mobile-First</div>
						</div>
						<div class="metric-box spotlight-card">
							<div class="metric-box__value" data-count-to="24" data-suffix="/7">24/7</div>
							<div class="metric-box__label">Production Care Uptime</div>
						</div>
						<div class="metric-box spotlight-card">
							<div class="metric-box__value" data-count-to="2" data-suffix="x">2x</div>
							<div class="metric-box__label">Bilingual EN / ES Reach</div>
						</div>
					</div>
				</div>

				<div data-reveal="right" data-delay="120">
					<div class="terminal-card">
						<div class="terminal-bar">
							<div class="hud-dots" aria-hidden="true">
								<span></span><span></span><span></span>
							</div>
							<div class="terminal-tabs" role="tablist" aria-label="Profile Console Commands">
								<button type="button" class="terminal-tab is-active" data-term-tab="whoami">whoami</button>
								<button type="button" class="terminal-tab" data-term-tab="stack">stack</button>
								<button type="button" class="terminal-tab" data-term-tab="links">endpoints</button>
							</div>
						</div>
						<div class="terminal-body">
							<div>
								<span class="terminal-prompt">christopher@pena:~$</span>
								<span class="terminal-cmd" id="terminal-cmd-text">whoami --profile --json</span>
							</div>
							<pre class="terminal-output" id="terminal-output-text">{
  "name": "<?php echo esc_html( $cp_name ); ?>",
  "focus": ["WordPress Architecture", "Full-Stack Web", "AI &amp; Desktop Automation"],
  "featured_production": "<?php echo esc_url( $cp_portfolio_url ); ?>",
  "linkedin": "<?php echo esc_url( $cp_linkedin_url ); ?>",
  "github": "<?php echo esc_url( $cp_github_url ); ?>",
  "status": "Building fast, accessible, high-trust digital systems"
}</pre>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- PORTFOLIO SHOWCASE -->
	<section class="section" id="portfolio">
		<div class="container">
			<div class="section-header" data-reveal>
				<span class="section-tag">02 // Featured Portfolio</span>
				<h2 class="section-title">Production Digital Platforms &amp; Software Builds</h2>
				<p class="section-subtitle">
					Scroll-reactive showcase featuring live production healthcare web architecture alongside custom systems engineering.
				</p>
			</div>

			<div class="portfolio-stage">
				<article class="showcase-shell">
					<div class="showcase-grid">
						<div class="browser-mockup">
							<div class="browser-mockup__chrome">
								<div class="hud-dots" aria-hidden="true">
									<span></span><span></span><span></span>
								</div>
								<div class="browser-mockup__url">
									<span>🔒</span>
									<span><?php echo esc_html( $cp_portfolio_url ); ?></span>
								</div>
								<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer" class="tech-chip">Open ↗</a>
							</div>
							<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer" class="browser-mockup__viewport" aria-label="Visit <?php echo esc_attr( $cp_feat_title ); ?> live website">
								<img src="<?php echo esc_url( $cp_feat_img ); ?>" alt="<?php echo esc_attr( $cp_feat_title ); ?> Live Preview" loading="lazy" />
								<span class="browser-mockup__badge">LIVE PRODUCTION // LAS VEGAS, NV</span>
							</a>
						</div>

						<div class="showcase-info">
							<div class="showcase-info__eyebrow">● Flagship Case Study • Healthcare Web Platform</div>
							<h3 class="showcase-info__title"><?php echo esc_html( $cp_feat_title ); ?></h3>

							<div class="case-tabs" role="tablist" aria-label="Case Study Details">
								<button type="button" class="case-tab is-active" data-case-target="case-overview">01 // Impact</button>
								<button type="button" class="case-tab" data-case-target="case-stack">02 // Architecture</button>
								<button type="button" class="case-tab" data-case-target="case-ux">03 // Care UX</button>
							</div>

							<div class="case-panel is-active" id="case-overview">
								<p><?php echo esc_html( $cp_feat_desc ); ?></p>
								<ul class="case-highlights">
									<li>Clear 4-step patient &amp; family care onboarding journey</li>
									<li>Dedicated physician &amp; hospital provider referral pathways</li>
									<li>24/7 on-call nurse support visibility &amp; click-to-call conversion</li>
								</ul>
							</div>

							<div class="case-panel" id="case-stack">
								<p>Engineered on modern WordPress &amp; Elementor with custom performance CSS pipelines and asset optimization for rapid mobile and desktop rendering.</p>
								<ul class="case-highlights">
									<li>LiteSpeed Cache UCSS &amp; custom <code>qol-performance</code> optimization</li>
									<li>Bilingual English &amp; Spanish (<code>/es/</code>) site architecture</li>
									<li>Custom interactive video storytelling &amp; transcript accessibility</li>
								</ul>
							</div>

							<div class="case-panel" id="case-ux">
								<p>Designed around warmth, clarity, accessibility, and healthcare privacy standards for families making critical care decisions.</p>
								<ul class="case-highlights">
									<li>Integrated WCAG / Ally floating accessibility controls</li>
									<li>HIPAA-conscious consultation forms &amp; health data privacy notices</li>
									<li>Interactive eligibility FAQs &amp; localized educational guides</li>
								</ul>
							</div>

							<div class="tag-cloud">
								<span class="tech-chip">WordPress</span>
								<span class="tech-chip">Elementor</span>
								<span class="tech-chip">LiteSpeed UCSS</span>
								<span class="tech-chip">Bilingual EN/ES</span>
								<span class="tech-chip">Healthcare UX</span>
								<span class="tech-chip">Accessibility</span>
							</div>

							<div class="hero__actions" style="margin-bottom:0;">
								<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--primary btn--sm">Visit Live Website ↗</a>
								<a href="#contact" class="btn btn--ghost btn--sm">Inquire About Similar Builds</a>
							</div>
						</div>
					</div>
				</article>
			</div>

			<div class="filter-bar" data-reveal>
				<div style="font-family: var(--font-mono); font-size: 0.82rem; color: var(--text-muted);">
					PROJECT.INDEX // FILTER BY SYSTEM TYPE
				</div>
				<div class="filter-pills">
					<button type="button" class="filter-pill is-active" data-filter="all">All Builds</button>
					<button type="button" class="filter-pill" data-filter="web">Web &amp; WordPress</button>
					<button type="button" class="filter-pill" data-filter="software">Desktop &amp; Automation</button>
				</div>
			</div>

			<div class="projects-grid">
				<article class="spotlight-card project-card" data-category="web" data-reveal="scale">
					<div>
						<div class="project-card__top">
							<span class="project-card__cat">Healthcare Web &amp; WordPress</span>
							<span class="tech-chip">Production</span>
						</div>
						<h3 class="project-card__title"><?php echo esc_html( $cp_feat_title ); ?></h3>
						<p class="project-card__desc">
							Compassionate, conversion-focused Las Vegas healthcare portal featuring bilingual EN/ES routing, provider referral workflows, interactive video transcripts, and custom LiteSpeed UCSS performance tuning.
						</p>
					</div>
					<div>
						<div class="tag-cloud">
							<span class="tech-chip">WordPress</span>
							<span class="tech-chip">Custom CSS/JS</span>
							<span class="tech-chip">SEO &amp; Schema</span>
						</div>
						<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer" class="project-card__link">
							Launch Live Site ↗
						</a>
					</div>
				</article>

				<article class="spotlight-card project-card" data-category="software" data-reveal="scale" data-delay="120">
					<div>
						<div class="project-card__top">
							<span class="project-card__cat">Native Systems &amp; Automation</span>
							<span class="tech-chip">Open Source</span>
						</div>
						<h3 class="project-card__title">PatchPulse — Windows Update Dashboard</h3>
						<p class="project-card__desc">
							Native Windows 11 desktop automation dashboard built with .NET 8 WPF integrating Winget application patching, Windows Update Agent COM APIs, system tray monitoring, and smart reboot policies.
						</p>
					</div>
					<div>
						<div class="tag-cloud">
							<span class="tech-chip">C# / .NET 8</span>
							<span class="tech-chip">WPF Desktop</span>
							<span class="tech-chip">Winget &amp; COM API</span>
						</div>
						<a href="<?php echo esc_url( trailingslashit( $cp_github_url ) . 'PatchPulse' ); ?>" target="_blank" rel="noopener noreferrer" class="project-card__link">
							View Repository on GitHub ↗
						</a>
					</div>
				</article>
			</div>
		</div>
	</section>

	<!-- CAPABILITIES -->
	<section class="section" id="capabilities">
		<div class="container">
			<div class="section-header section-header--center" data-reveal>
				<span class="section-tag">03 // Core Capabilities</span>
				<h2 class="section-title">End-to-End Digital Engineering</h2>
				<p class="section-subtitle">
					Combining modern frontend motion, rock-solid WordPress theme architecture, and intelligent automation.
				</p>
			</div>

			<div class="bento-grid">
				<div class="spotlight-card bento-card" data-reveal="left">
					<div class="bento-card__icon">01</div>
					<h3 class="bento-card__title">Custom WordPress &amp; Theme Architecture</h3>
					<p class="bento-card__text">
						Portable, standards-compliant WordPress themes and Elementor systems engineered with clean PHP templates, Live Customizer controls, and zero-bloat frontend performance.
					</p>
					<div class="tag-cloud" style="margin-bottom:0;">
						<span class="tech-chip">Custom Themes</span>
						<span class="tech-chip">WP Customizer</span>
						<span class="tech-chip">Elementor Pro</span>
					</div>
				</div>

				<div class="spotlight-card bento-card" data-reveal="right" data-delay="80">
					<div class="bento-card__icon">02</div>
					<h3 class="bento-card__title">Healthcare &amp; High-Trust Web Platforms</h3>
					<p class="bento-card__text">
						Patient-centered user journeys, provider referral funnels, WCAG accessibility controls, bilingual localization, and privacy-conscious intake forms built for real-world organizations.
					</p>
					<div class="tag-cloud" style="margin-bottom:0;">
						<span class="tech-chip">Conversion UX</span>
						<span class="tech-chip">WCAG Accessibility</span>
						<span class="tech-chip">Bilingual EN/ES</span>
					</div>
				</div>

				<div class="spotlight-card bento-card" data-reveal="left" data-delay="120">
					<div class="bento-card__icon">03</div>
					<h3 class="bento-card__title">Dynamic Scroll Motion &amp; Core Web Vitals</h3>
					<p class="bento-card__text">
						GPU-accelerated 60fps scroll choreography, interactive canvas visuals, LiteSpeed UCSS asset delivery, and semantic SEO markup that keeps sites both visually memorable and fast.
					</p>
					<div class="tag-cloud" style="margin-bottom:0;">
						<span class="tech-chip">60fps Motion</span>
						<span class="tech-chip">LiteSpeed UCSS</span>
						<span class="tech-chip">Technical SEO</span>
					</div>
				</div>

				<div class="spotlight-card bento-card" data-reveal="right" data-delay="180">
					<div class="bento-card__icon">04</div>
					<h3 class="bento-card__title">AI Workflows &amp; Systems Automation</h3>
					<p class="bento-card__text">
						From AI-assisted development pipelines to native Windows .NET tools and automated maintenance scripts that eliminate repetitive operational friction.
					</p>
					<div class="tag-cloud" style="margin-bottom:0;">
						<span class="tech-chip">.NET 8 / C#</span>
						<span class="tech-chip">PowerShell</span>
						<span class="tech-chip">AI Agents &amp; Tooling</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- SCROLL TIMELINE -->
	<section class="section" id="journey">
		<div class="container">
			<div class="section-header section-header--center" data-reveal>
				<span class="section-tag">04 // Experience &amp; Focus</span>
				<h2 class="section-title">Engineering Highlights &amp; Career Profile</h2>
				<p class="section-subtitle">
					Customizable directly in WordPress Admin (Appearance → Customize) and synced with LinkedIn.
				</p>
			</div>

			<div class="timeline">
				<div class="timeline__rail" aria-hidden="true">
					<div class="timeline__beam"></div>
				</div>

				<?php foreach ( $timeline_entries as $idx => $entry ) : ?>
					<article class="spotlight-card timeline-item" data-reveal data-delay="<?php echo esc_attr( ( $idx - 1 ) * 90 ); ?>">
						<span class="timeline-item__node" aria-hidden="true"></span>
						<div class="timeline-item__meta">
							<span class="timeline-item__period"><?php echo esc_html( $entry['period'] ); ?></span>
							<span class="timeline-item__org"><?php echo esc_html( $entry['org'] ); ?></span>
						</div>
						<h3 class="timeline-item__title"><?php echo esc_html( $entry['title'] ); ?></h3>
						<p class="timeline-item__desc"><?php echo esc_html( $entry['desc'] ); ?></p>
						<?php if ( 3 === $idx ) : ?>
							<div style="margin-top: 1rem;">
								<a href="<?php echo esc_url( $cp_linkedin_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--ghost btn--sm">
									Open LinkedIn Profile ↗
								</a>
							</div>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- TECH STACK -->
	<section class="section" id="stack">
		<div class="container">
			<div class="section-header" data-reveal>
				<span class="section-tag">05 // Technical Matrix</span>
				<h2 class="section-title">Core Technologies &amp; Tooling</h2>
				<p class="section-subtitle">
					Production-tested stack across WordPress CMS architecture, interactive frontend motion, and systems engineering.
				</p>
			</div>

			<div class="stack-grid">
				<div class="spotlight-card stack-card" data-reveal="scale">
					<div class="stack-card__header">
						<h3 class="stack-card__title">Web &amp; WordPress Ecosystem</h3>
						<span class="stack-card__code">SYS.WEB // 01</span>
					</div>
					<div class="skill-bars">
						<div>
							<div class="skill-bar__info"><span>WordPress &amp; Custom PHP Theme Dev</span><span class="skill-bar__pct">96%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 96%;"></div></div>
						</div>
						<div>
							<div class="skill-bar__info"><span>Elementor Pro &amp; Design Systems</span><span class="skill-bar__pct">95%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 95%;"></div></div>
						</div>
						<div>
							<div class="skill-bar__info"><span>HTML5 / Modern CSS3 / Responsive UI</span><span class="skill-bar__pct">95%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 95%;"></div></div>
						</div>
						<div>
							<div class="skill-bar__info"><span>JavaScript (ES6+) &amp; Scroll Choreography</span><span class="skill-bar__pct">90%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 90%;"></div></div>
						</div>
					</div>
				</div>

				<div class="spotlight-card stack-card" data-reveal="scale" data-delay="120">
					<div class="stack-card__header">
						<h3 class="stack-card__title">Performance, AI &amp; Software Systems</h3>
						<span class="stack-card__code">SYS.OPS // 02</span>
					</div>
					<div class="skill-bars">
						<div>
							<div class="skill-bar__info"><span>LiteSpeed UCSS, Core Web Vitals &amp; SEO</span><span class="skill-bar__pct">94%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 94%;"></div></div>
						</div>
						<div>
							<div class="skill-bar__info"><span>WCAG Accessibility &amp; Bilingual UX</span><span class="skill-bar__pct">92%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 92%;"></div></div>
						</div>
						<div>
							<div class="skill-bar__info"><span>AI-Assisted Engineering &amp; Automation</span><span class="skill-bar__pct">93%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 93%;"></div></div>
						</div>
						<div>
							<div class="skill-bar__info"><span>C# / .NET 8 / Git / PowerShell Tooling</span><span class="skill-bar__pct">88%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 88%;"></div></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- CONTACT -->
	<section class="section" id="contact">
		<div class="container">
			<div class="section-header" data-reveal>
				<span class="section-tag">06 // Initiate Connection</span>
				<h2 class="section-title">Let's Build Something Exceptional</h2>
				<p class="section-subtitle">
					Available for web architecture, custom WordPress platforms, digital consulting, and software engineering collaborations.
				</p>
			</div>

			<div class="contact-grid">
				<div class="connect-cards" data-reveal="left">
					<a href="<?php echo esc_url( $cp_linkedin_url ); ?>" target="_blank" rel="noopener noreferrer" class="spotlight-card connect-card">
						<div>
							<div class="connect-card__label">Primary Professional Network</div>
							<div class="connect-card__value">linkedin.com/in/pena-christopher</div>
						</div>
						<span class="tech-chip">Connect ↗</span>
					</a>

					<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer" class="spotlight-card connect-card">
						<div>
							<div class="connect-card__label">Featured Live Portfolio</div>
							<div class="connect-card__value">qualityoflifehospicenv.com</div>
						</div>
						<span class="tech-chip">Visit ↗</span>
					</a>

					<a href="<?php echo esc_url( $cp_github_url ); ?>" target="_blank" rel="noopener noreferrer" class="spotlight-card connect-card">
						<div>
							<div class="connect-card__label">Code &amp; Open Source</div>
							<div class="connect-card__value">github.com/chrp101</div>
						</div>
						<span class="tech-chip">GitHub ↗</span>
					</a>
				</div>

				<div class="spotlight-card contact-form-shell" data-reveal="right" data-delay="120">
					<form id="cp-contact-form" novalidate>
						<div class="form-grid">
							<div class="form-field">
								<label for="cp-name">Your Name *</label>
								<input type="text" id="cp-name" name="name" placeholder="Jane Doe" required />
							</div>
							<div class="form-field">
								<label for="cp-email">Email Address *</label>
								<input type="email" id="cp-email" name="email" placeholder="jane@example.com" required />
							</div>
							<div class="form-field form-field--full">
								<label for="cp-subject">Project or Inquiry Topic</label>
								<input type="text" id="cp-subject" name="subject" placeholder="Custom WordPress Platform / Engineering Collaboration" />
							</div>
							<div class="form-field form-field--full">
								<label for="cp-message">Message *</label>
								<textarea id="cp-message" name="message" rows="4" placeholder="Tell me about your project, timeline, or opportunity..." required></textarea>
							</div>
						</div>
						<button type="submit" class="btn btn--primary">Transmit Message →</button>
						<div class="form-status" id="cp-form-status" role="status" aria-live="polite"></div>
					</form>
				</div>
			</div>
		</div>
	</section>
</main>
