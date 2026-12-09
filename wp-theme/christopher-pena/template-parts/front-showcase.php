<?php
/**
 * Dynamic Hi-Tech Front-Page Showcase Partial (v1.1.0 — Full LinkedIn & Resume Sync)
 *
 * @package Christopher_Pena_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cp_status_badge  = get_theme_mod( 'cp_status_badge', 'LAS VEGAS, NV // OPEN TO REMOTE (US), HYBRID & ON-SITE' );
$cp_name          = get_theme_mod( 'cp_full_name', 'Christopher Peña' );
$cp_monogram      = get_theme_mod( 'cp_monogram', 'CP' );
$cp_hero_lead     = get_theme_mod(
	'cp_hero_lead',
	'Senior QA Engineer with 10+ years of software quality assurance across regulated medical hearing-device and casino/gaming systems—automating 70%+ of manual suites in Python & Selenium, validating REST APIs & SQL backends, leading QA teams, and delivering HIPAA-compliant IT infrastructure & custom WordPress platforms.'
);
$cp_email         = get_theme_mod( 'cp_contact_email', 'pena.christopher@gmail.com' );
$cp_phone         = get_theme_mod( 'cp_contact_phone', '630-825-5043' );
$cp_phone_digits  = preg_replace( '/[^0-9+]/', '', $cp_phone );
$cp_linkedin_url  = get_theme_mod( 'cp_linkedin_url', 'https://www.linkedin.com/in/pena-christopher/' );
$cp_portfolio_url = get_theme_mod( 'cp_portfolio_url', 'https://qualityoflifehospicenv.com/' );
$cp_github_url    = get_theme_mod( 'cp_github_url', 'https://github.com/chrp101' );

$cp_feat_title    = get_theme_mod( 'cp_featured_title', 'Quality of Life Hospice NV' );
$cp_feat_desc     = get_theme_mod(
	'cp_featured_desc',
	'Designed and built a custom WordPress presence for a Medicare-certified, HIPAA-regulated hospice provider serving patients, families, and referring physicians across the Las Vegas Valley.'
);
$cp_feat_img_mod  = get_theme_mod( 'cp_featured_image', '' );
$cp_feat_img      = ! empty( $cp_feat_img_mod )
	? $cp_feat_img_mod
	: get_template_directory_uri() . '/assets/images/qol-hospice-preview.png';

$roles_raw        = get_theme_mod(
	'cp_hero_roles',
	'Senior Software QA & Automation Engineer, Python · Selenium · Pytest · API Testing · SQL, Regulated Healthcare & Gaming Software QA, IT Operations & Custom WordPress Developer'
);
$roles_arr        = array_values( array_filter( array_map( 'trim', explode( ',', $roles_raw ) ) ) );
$first_role       = ! empty( $roles_arr[0] ) ? $roles_arr[0] : 'Senior Software QA & Automation Engineer';
?>
<main>
	<!-- HERO SECTION -->
	<section class="hero" id="hero">
		<canvas id="neural-canvas" aria-hidden="true"></canvas>

		<!-- 3D Mouse-Tracking Hologram Wireframe Face (Anchored in Left Hero Zone) -->
		<div class="hero-hologram-stage" id="hero-hologram-stage" aria-hidden="true">
			<canvas id="face-hologram-canvas" data-holo-src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/christopher-face-holo.png' ); ?>"></canvas>
		</div>

		<div class="container">
			<div class="hero__grid">
				<div data-reveal="left">
					<div class="status-pill">
						<span class="status-pill__dot"></span>
						<span><?php echo esc_html( $cp_status_badge ); ?></span>
					</div>

					<p class="hero__eyebrow">Senior QA Engineer • Regulated Software • Healthcare IT &amp; Web</p>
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
						<a href="#portfolio" class="btn btn--primary">Explore Portfolio &amp; Case Studies ↓</a>
						<a href="<?php echo esc_url( $cp_linkedin_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--ghost">LinkedIn Profile ↗</a>
					</div>

					<div class="hero__quick-links">
						<a href="mailto:<?php echo esc_attr( $cp_email ); ?>">
							<span>●</span> <?php echo esc_html( $cp_email ); ?>
						</a>
						<a href="tel:<?php echo esc_attr( $cp_phone_digits ); ?>">
							<span>●</span> <?php echo esc_html( $cp_phone ); ?>
						</a>
						<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer">
							<span>●</span> Portfolio: <?php echo esc_html( wp_parse_url( $cp_portfolio_url, PHP_URL_HOST ) ?: 'qualityoflifehospicenv.com' ); ?>
						</a>
					</div>
				</div>

				<div data-reveal="right" data-delay="120">
					<aside class="hud-card" id="hero-hud-card" aria-label="Engineer Telemetry Summary">
						<div class="hud-card__header">
							<div class="hud-dots" aria-hidden="true">
								<span></span><span></span><span></span>
							</div>
							<span>ENGINEER.TELEMETRY // v<?php echo esc_html( CP_THEME_VERSION ); ?></span>
						</div>

						<div class="hud-profile">
							<div class="hud-avatar"><?php echo esc_html( $cp_monogram ); ?></div>
							<div>
								<div class="hud-profile__name"><?php echo esc_html( $cp_name ); ?></div>
								<div class="hud-profile__meta">Las Vegas, NV • US Citizen</div>
							</div>
						</div>

						<div class="hud-specs">
							<div class="hud-spec">
								<span class="hud-spec__label">AUTOMATION &amp; API</span>
								<span class="hud-spec__val">Python • Selenium • Pytest • Postman</span>
							</div>
							<div class="hud-spec">
								<span class="hud-spec__label">DATA &amp; CI/CD</span>
								<span class="hud-spec__val">SQL (Oracle/MySQL) • Jira • GitHub CI</span>
							</div>
							<div class="hud-spec">
								<span class="hud-spec__label">CERTIFICATIONS</span>
								<span class="hud-spec__val">CompTIA CIOS • Network+ • A+</span>
							</div>
							<div class="hud-spec">
								<span class="hud-spec__label">QA LEADERSHIP</span>
								<span class="hud-spec__val hud-spec__val--accent">● LED TEAM OF 6 ENGINEERS</span>
							</div>
						</div>

						<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer" class="hud-featured">
							<div>
								<div class="hud-featured__label">Custom WP Theme &amp; Healthcare IT</div>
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
			<span class="tech-ticker__item">Python &amp; Selenium Automation</span>
			<span class="tech-ticker__item">Pytest • Cypress • Playwright</span>
			<span class="tech-ticker__item">Postman REST API Validation</span>
			<span class="tech-ticker__item">SQL (Oracle &amp; MySQL)</span>
			<span class="tech-ticker__item">Regulated Medical-Device &amp; Gaming QA</span>
			<span class="tech-ticker__item">CompTIA CIOS • Network+ • A+</span>
			<span class="tech-ticker__item">HIPAA IT &amp; Custom WordPress Themes</span>
			<span class="tech-ticker__item">CI/CD • GitHub Actions • Jenkins • Jira</span>
			<span class="tech-ticker__item">Python &amp; Selenium Automation</span>
			<span class="tech-ticker__item">Pytest • Cypress • Playwright</span>
			<span class="tech-ticker__item">Postman REST API Validation</span>
			<span class="tech-ticker__item">SQL (Oracle &amp; MySQL)</span>
			<span class="tech-ticker__item">Regulated Medical-Device &amp; Gaming QA</span>
			<span class="tech-ticker__item">CompTIA CIOS • Network+ • A+</span>
			<span class="tech-ticker__item">HIPAA IT &amp; Custom WordPress Themes</span>
			<span class="tech-ticker__item">CI/CD • GitHub Actions • Jenkins • Jira</span>
		</div>
	</div>

	<!-- ABOUT & INTERACTIVE CONSOLE -->
	<section class="section" id="about">
		<div class="container">
			<div class="about-grid">
				<div class="about-prose" data-reveal="left">
					<span class="section-tag">01 // Professional Summary</span>
					<h2 class="section-title">Precision Quality Engineering for Regulated Healthcare, Gaming &amp; Web Systems</h2>
					<p>
						I am a Senior QA Engineer with <strong>10+ years</strong> of software quality assurance experience—including <strong>6+ years</strong> as a Senior Software QA Engineer in a regulated medical hearing-device environment (GN ReSound), <strong>2 years</strong> in regulated casino/gaming technology (Passport Technology), and current HIPAA-regulated IT &amp; web consulting for Quality of Life Hospice in Las Vegas.
					</p>
					<p>
						I define end-to-end test strategies, translate complex requirements into clear scenarios, build maintainable Python/Selenium/Pytest automation suites, validate REST APIs &amp; SQL databases, tie QA workflows directly into Jira &amp; CI pipelines, and mentor engineering teams—while also building custom WordPress platforms and hardened healthcare IT infrastructure.
					</p>

					<div class="metrics-row">
						<div class="metric-box spotlight-card">
							<div class="metric-box__value" data-count-to="10" data-suffix="+">10+</div>
							<div class="metric-box__label">Years QA &amp; Engineering</div>
						</div>
						<div class="metric-box spotlight-card">
							<div class="metric-box__value" data-count-to="70" data-suffix="%+">70%+</div>
							<div class="metric-box__label">Manual Suites Automated</div>
						</div>
						<div class="metric-box spotlight-card">
							<div class="metric-box__value" data-count-to="50" data-suffix="%">50%</div>
							<div class="metric-box__label">Faster Regression Cycles</div>
						</div>
						<div class="metric-box spotlight-card">
							<div class="metric-box__value" data-count-to="6" data-suffix="">6</div>
							<div class="metric-box__label">QA Engineers Led</div>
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
								<button type="button" class="terminal-tab" data-term-tab="certs">certs</button>
								<button type="button" class="terminal-tab" data-term-tab="links">contact</button>
							</div>
						</div>
						<div class="terminal-body">
							<div>
								<span class="terminal-prompt">christopher@pena:~$</span>
								<span class="terminal-cmd" id="terminal-cmd-text">whoami --profile --json</span>
							</div>
							<pre class="terminal-output" id="terminal-output-text">{
  "name": "<?php echo esc_html( $cp_name ); ?>",
  "title": "Senior QA Engineer | IT &amp; Web Consultant",
  "location": "Las Vegas, NV (Remote US / Hybrid / On-Site)",
  "experience": "10+ yrs QA (6+ yrs Medical-Device, 2 yrs Gaming, HIPAA IT)",
  "leadership": "Led &amp; mentored team of 6 QA engineers",
  "work_auth": "US Citizen — No sponsorship required"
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
				<span class="section-tag">02 // Featured Portfolio &amp; Engineering Impact</span>
				<h2 class="section-title">Live Web Architecture, QA Automation &amp; Systems</h2>
				<p class="section-subtitle">
					Scroll-reactive showcase featuring custom WordPress development, infrastructure recovery, and enterprise test automation deliverables.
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
								<span class="browser-mockup__badge">CUSTOM WP THEME &amp; HIPAA IT // LAS VEGAS, NV</span>
							</a>
						</div>

						<div class="showcase-info">
							<div class="showcase-info__eyebrow">● Flagship Live Portfolio • Healthcare Web &amp; IT</div>
							<h3 class="showcase-info__title"><?php echo esc_html( $cp_feat_title ); ?></h3>

							<div class="case-tabs" role="tablist" aria-label="Case Study Details">
								<button type="button" class="case-tab is-active" data-case-target="case-overview">01 // Custom WP &amp; SEO</button>
								<button type="button" class="case-tab" data-case-target="case-stack">02 // Audit &amp; Security</button>
								<button type="button" class="case-tab" data-case-target="case-ux">03 // HIPAA IT Ops</button>
							</div>

							<div class="case-panel is-active" id="case-overview">
								<p><?php echo esc_html( $cp_feat_desc ); ?></p>
								<ul class="case-highlights">
									<li>Designed and built a custom WordPress theme from scratch</li>
									<li>Executed competitor SEO analysis, 30-day SEO roadmap &amp; ongoing content optimization</li>
									<li>Bilingual EN/ES care journeys, accessibility tools &amp; provider referral flows</li>
								</ul>
							</div>

							<div class="case-panel" id="case-stack">
								<p>Led full-stack diagnostics, recovery, and compliance hardening across the organization's web infrastructure.</p>
								<ul class="case-highlights">
									<li>Diagnosed and resolved a critical website infrastructure outage restoring visibility</li>
									<li>Performed comprehensive technical audit hardening security &amp; HIPAA compliance posture</li>
									<li>LiteSpeed UCSS asset optimization &amp; privacy-safe consultation workflows</li>
								</ul>
							</div>

							<div class="case-panel" id="case-ux">
								<p>Provide ongoing end-to-end IT support and technical operations for clinical and administrative teams.</p>
								<ul class="case-highlights">
									<li>Deploy, configure &amp; maintain workstations, mobile devices &amp; network connectivity</li>
									<li>Authored repeatable SOPs &amp; knowledge-base articles reducing recurring tickets</li>
									<li>Created print-ready clinical brochure &amp; 30-day educational video content calendar</li>
								</ul>
							</div>

							<div class="tag-cloud">
								<span class="tech-chip">Custom WordPress Theme</span>
								<span class="tech-chip">Technical Audit &amp; Security</span>
								<span class="tech-chip">HIPAA Compliance</span>
								<span class="tech-chip">Technical SEO</span>
								<span class="tech-chip">Bilingual EN/ES</span>
							</div>

							<div class="hero__actions" style="margin-bottom:0;">
								<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--primary btn--sm">Visit Live Website ↗</a>
								<a href="#contact" class="btn btn--ghost btn--sm">Connect With Christopher</a>
							</div>
						</div>
					</div>
				</article>
			</div>

			<div class="filter-bar" data-reveal>
				<div style="font-family: var(--font-mono); font-size: 0.82rem; color: var(--text-muted);">
					DELIVERABLES.INDEX // FILTER BY DOMAIN
				</div>
				<div class="filter-pills">
					<button type="button" class="filter-pill is-active" data-filter="all">All Highlights</button>
					<button type="button" class="filter-pill" data-filter="web">Web &amp; WordPress</button>
					<button type="button" class="filter-pill" data-filter="qa">QA &amp; Automation</button>
				</div>
			</div>

			<div class="projects-grid">
				<article class="spotlight-card project-card" data-category="web" data-reveal="scale">
					<div>
						<div class="project-card__top">
							<span class="project-card__cat">Healthcare Web, SEO &amp; IT</span>
							<span class="tech-chip">Live Site</span>
						</div>
						<h3 class="project-card__title"><?php echo esc_html( $cp_feat_title ); ?> Platform</h3>
						<p class="project-card__desc">
							Custom WordPress theme built from scratch, critical infrastructure issue resolution, full security &amp; HIPAA compliance audit, bilingual EN/ES architecture, and ongoing technical SEO for Las Vegas hospice care.
						</p>
					</div>
					<div>
						<div class="tag-cloud">
							<span class="tech-chip">WordPress</span>
							<span class="tech-chip">Infrastructure Audit</span>
							<span class="tech-chip">SEO Strategy</span>
						</div>
						<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer" class="project-card__link">
							Launch Live Site ↗
						</a>
					</div>
				</article>

				<article class="spotlight-card project-card" data-category="qa" data-reveal="scale" data-delay="80">
					<div>
						<div class="project-card__top">
							<span class="project-card__cat">Regulated Gaming QA Automation</span>
							<span class="tech-chip">70%+ Automated</span>
						</div>
						<h3 class="project-card__title">Python &amp; Selenium Regression Suite (Passport Tech)</h3>
						<p class="project-card__desc">
							Automated 70%+ of manual test suites in Python &amp; Selenium for regulated casino/gaming software—increasing regression efficiency by 50%, cutting post-release defects by 40%, and boosting CI/Jira traceability by 85%.
						</p>
					</div>
					<div>
						<div class="tag-cloud">
							<span class="tech-chip">Python</span>
							<span class="tech-chip">Selenium &amp; Pytest</span>
							<span class="tech-chip">Postman &amp; Jira CI</span>
						</div>
						<a href="#journey" class="project-card__link">See Experience Breakdown ↓</a>
					</div>
				</article>

				<article class="spotlight-card project-card" data-category="web" data-reveal="scale" data-delay="120">
					<div>
						<div class="project-card__top">
							<span class="project-card__cat">Web Optimization &amp; VM Test Labs</span>
							<span class="tech-chip">+35% Perf</span>
						</div>
						<h3 class="project-card__title">Parallel VM Lab &amp; Web Tuning (LabExpress Corp.)</h3>
						<p class="project-card__desc">
							Architected virtual machine environments for parallel QA execution (cutting QA cycle time by 45%) while optimizing front-end and server-side web/mobile lab systems for a 35% site performance gain.
						</p>
					</div>
					<div>
						<div class="tag-cloud">
							<span class="tech-chip">Web Performance</span>
							<span class="tech-chip">Parallel VM Labs</span>
							<span class="tech-chip">UI/UX Delivery</span>
						</div>
						<a href="#journey" class="project-card__link">See Experience Breakdown ↓</a>
					</div>
				</article>

				<article class="spotlight-card project-card" data-category="qa" data-reveal="scale" data-delay="160">
					<div>
						<div class="project-card__top">
							<span class="project-card__cat">Open-Source Systems Automation</span>
							<span class="tech-chip">GitHub</span>
						</div>
						<h3 class="project-card__title">PatchPulse — Windows 11 Update Automation</h3>
						<p class="project-card__desc">
							Native Windows 11 desktop automation dashboard built with .NET 8 WPF integrating Winget application updates, Windows Update Agent COM APIs, system tray telemetry, and scheduled reboot policies.
						</p>
					</div>
					<div>
						<div class="tag-cloud">
							<span class="tech-chip">C# / .NET 8</span>
							<span class="tech-chip">WPF Desktop</span>
							<span class="tech-chip">Systems Automation</span>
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
				<span class="section-tag">03 // Core Specializations</span>
				<h2 class="section-title">Quality Engineering, Automation &amp; IT Systems</h2>
				<p class="section-subtitle">
					End-to-end reliability across automated regression, API/SQL verification, regulated compliance, and web infrastructure.
				</p>
			</div>

			<div class="bento-grid">
				<div class="spotlight-card bento-card" data-reveal="left">
					<div class="bento-card__icon">01</div>
					<h3 class="bento-card__title">Test Automation &amp; QA Strategy</h3>
					<p class="bento-card__text">
						Designing comprehensive test plans and converting high-volume manual regression suites into reliable automated frameworks using Python, Selenium, Pytest, Cypress, and Playwright.
					</p>
					<div class="tag-cloud" style="margin-bottom:0;">
						<span class="tech-chip">Python &amp; Selenium</span>
						<span class="tech-chip">Pytest &amp; Cypress</span>
						<span class="tech-chip">Playwright</span>
					</div>
				</div>

				<div class="spotlight-card bento-card" data-reveal="right" data-delay="80">
					<div class="bento-card__icon">02</div>
					<h3 class="bento-card__title">REST API, SQL &amp; CI/CD Integration</h3>
					<p class="bento-card__text">
						Validating RESTful APIs and OAuth/SAML/SSO flows with Postman, running deep backend data integrity checks in Oracle &amp; MySQL, and linking Jira defect lifecycles to GitHub Actions &amp; Jenkins pipelines.
					</p>
					<div class="tag-cloud" style="margin-bottom:0;">
						<span class="tech-chip">Postman API</span>
						<span class="tech-chip">Oracle / MySQL</span>
						<span class="tech-chip">CI/CD &amp; Jira</span>
					</div>
				</div>

				<div class="spotlight-card bento-card" data-reveal="left" data-delay="120">
					<div class="bento-card__icon">03</div>
					<h3 class="bento-card__title">Regulated Medical-Device, HIPAA &amp; Gaming QA</h3>
					<p class="bento-card__text">
						Proven leadership in audit-heavy domains: 6+ years testing iOS/Android medical hearing-device ecosystems and leading a 6-engineer QA team, 2 years in regulated gaming tech, and HIPAA healthcare compliance.
					</p>
					<div class="tag-cloud" style="margin-bottom:0;">
						<span class="tech-chip">Medical-Device QA</span>
						<span class="tech-chip">iOS &amp; Android</span>
						<span class="tech-chip">HIPAA &amp; Gaming</span>
					</div>
				</div>

				<div class="spotlight-card bento-card" data-reveal="right" data-delay="180">
					<div class="bento-card__icon">04</div>
					<h3 class="bento-card__title">IT Operations, Networking &amp; Custom WordPress</h3>
					<p class="bento-card__text">
						CompTIA CIOS, Network+, and A+ certified IT operations—managing virtual test labs, VPNs, endpoints, custom WordPress theme engineering from scratch, security audits, and technical SEO.
					</p>
					<div class="tag-cloud" style="margin-bottom:0;">
						<span class="tech-chip">CompTIA Network+ / A+</span>
						<span class="tech-chip">Custom WordPress</span>
						<span class="tech-chip">VM Labs &amp; VPN</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- FULL CAREER TIMELINE -->
	<section class="section" id="journey">
		<div class="container">
			<div class="section-header section-header--center" data-reveal>
				<span class="section-tag">04 // Professional Experience</span>
				<h2 class="section-title">Career Timeline &amp; Quantified Impact</h2>
				<p class="section-subtitle">
					Over a decade of progressive software quality assurance leadership, web development, and healthcare IT consulting.
				</p>
			</div>

			<div class="timeline">
				<div class="timeline__rail" aria-hidden="true">
					<div class="timeline__beam"></div>
				</div>

				<article class="spotlight-card timeline-item" data-reveal>
					<span class="timeline-item__node" aria-hidden="true"></span>
					<div class="timeline-item__meta">
						<span class="timeline-item__period">NOV 2024 – PRESENT</span>
						<span class="timeline-item__org">Quality of Life Hospice • Las Vegas, NV</span>
					</div>
					<h3 class="timeline-item__title">IT Support &amp; Technology Consultant</h3>
					<ul class="timeline-bullets">
						<li>Provide end-to-end IT support for a <strong>HIPAA-regulated healthcare provider</strong>—deploying, configuring, and maintaining workstations, mobile devices, and secure network connectivity for clinical and administrative staff.</li>
						<li>Diagnosed and resolved a critical website infrastructure issue and performed a full technical audit on <a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--accent-cyan);">qualityoflifehospicenv.com</a>, restoring visibility and hardening security and compliance posture.</li>
						<li>Designed and built a <strong>custom WordPress theme</strong> for the hospice's website from scratch and execute ongoing SEO, competitor analysis, and 30-day SEO/content plans.</li>
						<li>Built and documented repeatable technical processes and knowledge-base articles to reduce recurring support issues.</li>
					</ul>
				</article>

				<article class="spotlight-card timeline-item" data-reveal data-delay="80">
					<span class="timeline-item__node" aria-hidden="true"></span>
					<div class="timeline-item__meta">
						<span class="timeline-item__period">MAY 2024 – OCT 2024</span>
						<span class="timeline-item__org">LabExpress Corp. • Las Vegas, NV</span>
					</div>
					<h3 class="timeline-item__title">Web Developer</h3>
					<ul class="timeline-bullets">
						<li>Configured and managed virtual machine environments for parallel testing, <strong>cutting QA cycle time by 45%</strong>.</li>
						<li>Supported and optimized web and mobile lab systems through front-end and server-side tuning, <strong>improving site performance by 35%</strong>.</li>
						<li>Partnered with UI/UX teams and stakeholders to deploy enhancements, translating technical detail into clear, user-friendly communication.</li>
					</ul>
				</article>

				<article class="spotlight-card timeline-item" data-reveal data-delay="120">
					<span class="timeline-item__node" aria-hidden="true"></span>
					<div class="timeline-item__meta">
						<span class="timeline-item__period">MAY 2022 – APR 2024</span>
						<span class="timeline-item__org">Passport Technology • Las Vegas, NV</span>
					</div>
					<h3 class="timeline-item__title">Software QA Analyst</h3>
					<ul class="timeline-bullets">
						<li>Automated <strong>70%+ of manual test suites</strong> with Python and Selenium, <strong>increasing regression efficiency by 50%</strong>.</li>
						<li>Owned defects from identification through resolution for regulated casino/gaming technology in a global environment, <strong>reducing post-release defects by 40%</strong>.</li>
						<li>Managed Jira-based ticket workflows tied to CI pipelines, <strong>improving traceability by 85%</strong> and reducing human error.</li>
						<li>Validated REST APIs with Postman, tested PHP applications across GitHub/Linux environments, and authored test plans <strong>expanding coverage by 30%</strong>.</li>
					</ul>
				</article>

				<article class="spotlight-card timeline-item" data-reveal data-delay="160">
					<span class="timeline-item__node" aria-hidden="true"></span>
					<div class="timeline-item__meta">
						<span class="timeline-item__period">NOV 2014 – MAR 2021 (6 YRS 5 MOS)</span>
						<span class="timeline-item__org">GN ReSound • Chicago, IL</span>
					</div>
					<h3 class="timeline-item__title">Senior Software QA Engineer</h3>
					<ul class="timeline-bullets">
						<li><strong>Led and mentored a team of 6 QA engineers</strong> in a regulated medical hearing-device environment requiring rigorous compliance documentation.</li>
						<li>Tested mobile hearing-aid companion apps on <strong>iOS and Android</strong> and executed cross-browser functional and regression test plans.</li>
						<li>Spearheaded creation of a <strong>virtual QA lab (hardware + remote access)</strong> for medical hearing-device testing, sustaining operations through COVID-19 lockdowns and <strong>lifting team productivity 25%</strong>.</li>
						<li>Diagnosed complex hardware, software, and connectivity defects, <strong>cutting average resolution time from 7 days to 2 days</strong>.</li>
					</ul>
				</article>

				<article class="spotlight-card timeline-item" data-reveal data-delay="200">
					<span class="timeline-item__node" aria-hidden="true"></span>
					<div class="timeline-item__meta">
						<span class="timeline-item__period">2004 – 2010</span>
						<span class="timeline-item__org">Headstrong (Macquarie) • Branders.com • Unisys • Citiphil (Citibank)</span>
					</div>
					<h3 class="timeline-item__title">Senior QA Automation Engineer &amp; Senior QA Analyst</h3>
					<ul class="timeline-bullets">
						<li><strong>Headstrong (Macquarie &amp; Doc1 Interactive Data Editor)</strong>: Developed end-to-end automated regression scripts, reusable test frameworks, defect prioritization, and QA team reporting.</li>
						<li><strong>Branders.com &amp; Unisys (Bureau of Customs Project)</strong>: Conducted web app QA certifications, tested Linux/Oracle ASYCUDA systems, and implemented Bugzilla defect tracking.</li>
						<li><strong>Citiphil (Citibank) &amp; Devco</strong>: Executed functional &amp; automated testing for banking platforms and system upgrades.</li>
					</ul>
				</article>
			</div>
		</div>
	</section>

	<!-- CERTIFICATIONS, CLOUD TRAINING & EDUCATION -->
	<section class="section" id="credentials">
		<div class="container">
			<div class="section-header" data-reveal>
				<span class="section-tag">05 // Credentials &amp; Education</span>
				<h2 class="section-title">Certifications, Cloud Training &amp; Degrees</h2>
				<p class="section-subtitle">
					Verified CompTIA IT Operations, Networking &amp; Hardware credentials backed by a Computer Science degree and active AWS/CCNA training.
				</p>
			</div>

			<div class="creds-grid">
				<article class="spotlight-card cred-card" data-reveal="scale">
					<div>
						<span class="cred-card__badge">● Active Certification</span>
						<h3 class="cred-card__title">CompTIA IT Operations Specialist (CIOS)</h3>
						<p class="cred-card__desc">Stackable certification combining validated CompTIA A+ and Network+ operational mastery.</p>
					</div>
					<div class="cred-card__meta">Issued Oct 2026 • Verify at verify.CompTIA.org</div>
				</article>

				<article class="spotlight-card cred-card" data-reveal="scale" data-delay="60">
					<div>
						<span class="cred-card__badge">● Active Certification</span>
						<h3 class="cred-card__title">CompTIA Network+ Certified (N10-009)</h3>
						<p class="cred-card__desc">Enterprise network configuration, VPNs, Network Management Systems (NMS), routing, and network security troubleshooting.</p>
					</div>
					<div class="cred-card__meta">Oct 2026 – Valid through Oct 2029</div>
				</article>

				<article class="spotlight-card cred-card" data-reveal="scale" data-delay="120">
					<div>
						<span class="cred-card__badge">● Active Certification</span>
						<h3 class="cred-card__title">CompTIA A+ Certified (220-1201 / 220-1202)</h3>
						<p class="cred-card__desc">Core 1 &amp; Core 2 certification across hardware, operating systems, virtualization, mobile endpoints, and operational security.</p>
					</div>
					<div class="cred-card__meta">June 2026 – Valid through June 2029</div>
				</article>

				<article class="spotlight-card cred-card" data-reveal="scale" data-delay="160">
					<div>
						<span class="cred-card__badge cred-card__badge--progress">⟳ In Progress • Asher College (Las Vegas)</span>
						<h3 class="cred-card__title">AWS Cloud &amp; Cisco CCNA Track</h3>
						<p class="cred-card__desc">AWS Certified Cloud Practitioner, AWS Solutions Architect Associate, and CCNA in progress; enrolled for CompTIA Security+, Server+, and Linux+.</p>
					</div>
					<div class="cred-card__meta">Asher College • Las Vegas, NV</div>
				</article>

				<article class="spotlight-card cred-card" data-reveal="scale" data-delay="200">
					<div>
						<span class="cred-card__badge cred-card__badge--edu">🎓 Bachelor's Degree</span>
						<h3 class="cred-card__title">B.S. in Computer Science / Computational Science</h3>
						<p class="cred-card__desc">Foundational computer science, software engineering, database systems, and computational problem solving.</p>
					</div>
					<div class="cred-card__meta">Computer Systems Specialist Inc. (1998 – 2000)</div>
				</article>

				<article class="spotlight-card cred-card" data-reveal="scale" data-delay="240">
					<div>
						<span class="cred-card__badge cred-card__badge--edu">🎓 Associate's Degree</span>
						<h3 class="cred-card__title">A.S. in Computational Science</h3>
						<p class="cred-card__desc">Undergraduate computational science foundation. Spoken communication in English, with elementary Spanish and French.</p>
					</div>
					<div class="cred-card__meta">Angeles University Foundation (1993 – 1995)</div>
				</article>
			</div>
		</div>
	</section>

	<!-- TECH STACK -->
	<section class="section" id="stack">
		<div class="container">
			<div class="section-header" data-reveal>
				<span class="section-tag">06 // Technical Matrix</span>
				<h2 class="section-title">Core Skills &amp; Tooling</h2>
				<p class="section-subtitle">
					Production-proven stack across automated testing, API &amp; database verification, CI/CD pipelines, and web/IT operations.
				</p>
			</div>

			<div class="stack-grid">
				<div class="spotlight-card stack-card" data-reveal="scale">
					<div class="stack-card__header">
						<h3 class="stack-card__title">Test Automation, API &amp; Data QA</h3>
						<span class="stack-card__code">SYS.QA // 01</span>
					</div>
					<div class="skill-bars">
						<div>
							<div class="skill-bar__info"><span>Python, Selenium &amp; Pytest ( Cypress / Playwright )</span><span class="skill-bar__pct">96%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 96%;"></div></div>
						</div>
						<div>
							<div class="skill-bar__info"><span>REST API Testing (Postman, JSON, OAuth / SAML / SSO)</span><span class="skill-bar__pct">95%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 95%;"></div></div>
						</div>
						<div>
							<div class="skill-bar__info"><span>SQL Backend Validation (Oracle &amp; MySQL)</span><span class="skill-bar__pct">92%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 92%;"></div></div>
						</div>
						<div>
							<div class="skill-bar__info"><span>Test Strategy, Mobile QA (iOS/Android) &amp; Team Leadership</span><span class="skill-bar__pct">96%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 96%;"></div></div>
						</div>
					</div>
				</div>

				<div class="spotlight-card stack-card" data-reveal="scale" data-delay="120">
					<div class="stack-card__header">
						<h3 class="stack-card__title">CI/CD, IT Operations &amp; Web Platforms</h3>
						<span class="stack-card__code">SYS.OPS // 02</span>
					</div>
					<div class="skill-bars">
						<div>
							<div class="skill-bar__info"><span>Jira, GitHub Actions, Jenkins &amp; Agile/Scrum CI</span><span class="skill-bar__pct">94%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 94%;"></div></div>
						</div>
						<div>
							<div class="skill-bar__info"><span>Regulated QA (Medical-Device, Gaming &amp; HIPAA)</span><span class="skill-bar__pct">97%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 97%;"></div></div>
						</div>
						<div>
							<div class="skill-bar__info"><span>Linux, VM Parallel Labs, Network Config, VPN &amp; NMS</span><span class="skill-bar__pct">92%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 92%;"></div></div>
						</div>
						<div>
							<div class="skill-bar__info"><span>Custom WordPress Themes, PHP, Technical Audits &amp; SEO</span><span class="skill-bar__pct">93%</span></div>
							<div class="skill-bar__track"><div class="skill-bar__fill" style="--target-width: 93%;"></div></div>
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
				<span class="section-tag">07 // Direct Contact</span>
				<h2 class="section-title">Let's Connect</h2>
				<p class="section-subtitle">
					Based in Las Vegas, NV (US Citizen, no sponsorship required). Open to Remote (US), Las Vegas Hybrid, or On-Site opportunities in Las Vegas &amp; Henderson.
				</p>
			</div>

			<div class="contact-grid">
				<div class="connect-cards" data-reveal="left">
					<a href="mailto:<?php echo esc_attr( $cp_email ); ?>" class="spotlight-card connect-card">
						<div>
							<div class="connect-card__label">Direct Email</div>
							<div class="connect-card__value"><?php echo esc_html( $cp_email ); ?></div>
						</div>
						<span class="tech-chip">Email ↗</span>
					</a>

					<a href="tel:<?php echo esc_attr( $cp_phone_digits ); ?>" class="spotlight-card connect-card">
						<div>
							<div class="connect-card__label">Mobile Phone</div>
							<div class="connect-card__value"><?php echo esc_html( $cp_phone ); ?></div>
						</div>
						<span class="tech-chip">Call ↗</span>
					</a>

					<a href="<?php echo esc_url( $cp_linkedin_url ); ?>" target="_blank" rel="noopener noreferrer" class="spotlight-card connect-card">
						<div>
							<div class="connect-card__label">LinkedIn Profile</div>
							<div class="connect-card__value">linkedin.com/in/pena-christopher</div>
						</div>
						<span class="tech-chip">Connect ↗</span>
					</a>

					<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer" class="spotlight-card connect-card">
						<div>
							<div class="connect-card__label">Featured Live Web Portfolio</div>
							<div class="connect-card__value">qualityoflifehospicenv.com</div>
						</div>
						<span class="tech-chip">Visit ↗</span>
					</a>
				</div>

				<div class="spotlight-card contact-form-shell" data-reveal="right" data-delay="120">
					<form id="cp-contact-form" data-recipient="<?php echo esc_attr( $cp_email ); ?>" novalidate>
						<div class="form-grid">
							<div class="form-field">
								<label for="cp-name">Your Name *</label>
								<input type="text" id="cp-name" name="name" placeholder="Jane Doe" required />
							</div>
							<div class="form-field">
								<label for="cp-email">Email Address *</label>
								<input type="email" id="cp-email" name="email" placeholder="jane@company.com" required />
							</div>
							<div class="form-field form-field--full">
								<label for="cp-subject">Role or Project Inquiry</label>
								<input type="text" id="cp-subject" name="subject" placeholder="Senior QA Automation Role / Healthcare IT &amp; Web Consulting" />
							</div>
							<div class="form-field form-field--full">
								<label for="cp-message">Message *</label>
								<textarea id="cp-message" name="message" rows="4" placeholder="Hello Christopher, we'd love to connect regarding..." required></textarea>
							</div>
						</div>
						<button type="submit" class="btn btn--primary">Send Message →</button>
						<div class="form-status" id="cp-form-status" role="status" aria-live="polite"></div>
					</form>
				</div>
			</div>
		</div>
	</section>
</main>
