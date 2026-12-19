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
$cp_theme_uri     = get_template_directory_uri();
$cp_resume_file   = 'christopher-pena-resume-v' . CP_THEME_VERSION . '.pdf';
$cp_resume_mod    = get_theme_mod( 'cp_resume_url', '' );
$cp_resume_url    = ! empty( $cp_resume_mod )
	? $cp_resume_mod
	: $cp_theme_uri . '/assets/docs/' . $cp_resume_file;
$cp_cios_pdf      = $cp_theme_uri . '/assets/docs/christopher-pena-comptia-cios-v' . CP_THEME_VERSION . '.pdf';
$cp_net_pdf       = $cp_theme_uri . '/assets/docs/christopher-pena-comptia-network-plus-v' . CP_THEME_VERSION . '.pdf';
$cp_aplus_pdf     = $cp_theme_uri . '/assets/docs/christopher-pena-comptia-a-plus-v' . CP_THEME_VERSION . '.pdf';

$cp_feat_title    = get_theme_mod( 'cp_featured_title', 'Quality of Life Hospice NV' );
$cp_feat_desc     = get_theme_mod(
	'cp_featured_desc',
	'Designed and built a custom WordPress presence for a Medicare-certified, HIPAA-regulated hospice provider serving patients, families, and referring physicians across the Las Vegas Valley.'
);
$cp_feat_img_mod  = get_theme_mod( 'cp_featured_image', '' );
$cp_feat_img      = ! empty( $cp_feat_img_mod )
	? $cp_feat_img_mod
	: get_template_directory_uri() . '/assets/images/qol-hospice-preview.png';

$cp_nd_url        = get_theme_mod( 'cp_nd_url', 'https://neptunesdomain.com/' );
$cp_nd_title      = get_theme_mod( 'cp_nd_title', "Neptune's Domain — Las Vegas" );
$cp_nd_client     = get_theme_mod( 'cp_nd_client', 'Afhor Blake' );
$cp_nd_desc       = get_theme_mod(
	'cp_nd_desc',
	"Served as the major website developer for client and founder Afhor Blake, architecting and building a custom WordPress theme (neptunes-domain-under-dev) from scratch for Las Vegas's planned year-round indoor aquatic and entertainment destination."
);
$cp_nd_img_mod    = get_theme_mod( 'cp_nd_image', '' );
$cp_nd_img        = ! empty( $cp_nd_img_mod )
	? $cp_nd_img_mod
	: get_template_directory_uri() . '/assets/images/neptunes-domain-preview.png';

$cp_fr_url        = get_theme_mod( 'cp_fr_url', 'https://christopherpena.ink/FortuneRoyale/' );
$cp_fr_title      = get_theme_mod( 'cp_fr_title', 'Fortune Royale 2 — 3D Real Estate Showcase' );
$cp_fr_desc       = get_theme_mod(
	'cp_fr_desc',
	'Architected and built a custom WordPress 7.2 property platform (fortune-royale-house) from scratch for a dual For Sale & For Rent two-story residence showcase featuring instant bilingual localization and Light / Dark UI modes.'
);
$cp_fr_img_mod    = get_theme_mod( 'cp_fr_image', '' );
$cp_fr_img        = ! empty( $cp_fr_img_mod )
	? $cp_fr_img_mod
	: get_template_directory_uri() . '/assets/images/fortune-royale-preview.png';

$cp_dt_url        = get_theme_mod( 'cp_dt_url', 'https://christopherpena.ink/DivineToastt/' );
$cp_dt_title      = get_theme_mod( 'cp_dt_title', 'Divine Toastt — Las Vegas Culinary & Private Dining' );
$cp_dt_desc       = get_theme_mod(
	'cp_dt_desc',
	'Architected and built a custom WordPress theme (divine-toastt) from scratch for a luxury gourmet catering and private dining company in Las Vegas, NV ("Dinner, divinely done."), pairing dark obsidian editorial aesthetics with sub-second media delivery.'
);
$cp_dt_img_mod    = get_theme_mod( 'cp_dt_image', '' );
$cp_dt_img        = ! empty( $cp_dt_img_mod )
	? $cp_dt_img_mod
	: get_template_directory_uri() . '/assets/images/divine-toastt-preview.png';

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
						<a href="<?php echo esc_url( $cp_resume_url ); ?>" download="<?php echo esc_attr( $cp_resume_file ); ?>" class="btn btn--ghost">Download Resume (PDF) ↓</a>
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
						<a href="<?php echo esc_url( $cp_nd_url ); ?>" target="_blank" rel="noopener noreferrer">
							<span>●</span> Portfolio: <?php echo esc_html( wp_parse_url( $cp_nd_url, PHP_URL_HOST ) ?: 'neptunesdomain.com' ); ?>
						</a>
						<a href="<?php echo esc_url( $cp_fr_url ); ?>" target="_blank" rel="noopener noreferrer">
							<span>●</span> Portfolio: christopherpena.ink/FortuneRoyale
						</a>
						<a href="<?php echo esc_url( $cp_dt_url ); ?>" target="_blank" rel="noopener noreferrer">
							<span>●</span> Portfolio: christopherpena.ink/DivineToastt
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
									<span><?php echo esc_html( $cp_nd_url ); ?></span>
								</div>
								<a href="<?php echo esc_url( $cp_nd_url ); ?>" target="_blank" rel="noopener noreferrer" class="tech-chip">Open ↗</a>
							</div>
							<a href="<?php echo esc_url( $cp_nd_url ); ?>" target="_blank" rel="noopener noreferrer" class="browser-mockup__viewport" aria-label="Visit <?php echo esc_attr( $cp_nd_title ); ?> live website">
								<img src="<?php echo esc_url( $cp_nd_img ); ?>" alt="<?php echo esc_attr( $cp_nd_title ); ?> Live Preview" loading="lazy" />
								<span class="browser-mockup__badge">LEAD WEB DEVELOPER // CLIENT: <?php echo esc_html( strtoupper( $cp_nd_client ) ); ?></span>
							</a>
						</div>

						<div class="showcase-info">
							<div class="showcase-info__eyebrow">● Flagship Live Portfolio • Aquatic Resort &amp; Strategic Showcase</div>
							<h3 class="showcase-info__title"><?php echo esc_html( $cp_nd_title ); ?></h3>

							<div class="case-tabs" role="tablist" aria-label="<?php echo esc_attr( $cp_nd_title ); ?> Case Study Details">
								<button type="button" class="case-tab is-active" data-case-target="nd-case-overview">01 // Lead Web Dev</button>
								<button type="button" class="case-tab" data-case-target="nd-case-ux">02 // Interactive UX</button>
								<button type="button" class="case-tab" data-case-target="nd-case-partners">03 // Partner Intake</button>
							</div>

							<div class="case-panel is-active" id="nd-case-overview">
								<p><?php echo esc_html( $cp_nd_desc ); ?></p>
								<ul class="case-highlights">
									<li>Custom WordPress 7.x theme engineered from scratch</li>
									<li>Interactive 6-scene Ken Burns hero stage &amp; animated crest video halo</li>
									<li>Embedded 60-second architectural vision film modal</li>
								</ul>
							</div>

							<div class="case-panel" id="nd-case-ux">
								<p>Engineered a luxury desert-meets-oceanic visual system featuring dual <strong>Dark Onyx &amp; Warm Travertine Light Modes</strong>, Google Sans Flex typography, and high-performance media delivery.</p>
								<ul class="case-highlights">
									<li>Infinite 29-card auto-scrolling concept marquee across Phases 1–4</li>
									<li>Hover-to-pause, fullscreen lightbox inspection &amp; reduced-motion accessibility</li>
									<li>Optimized .webp concept visuals &amp; 720p video pipeline</li>
								</ul>
							</div>

							<div class="case-panel" id="nd-case-partners">
								<p>Structured pre-development diligence roadmap and role-segmented stakeholder capture for institutional partners and operators.</p>
								<ul class="case-highlights">
									<li>4-card pre-development &amp; South Strip corridor diligence roadmap</li>
									<li>Segmented partner/operator/investor launch notification workflow</li>
									<li>Institutional non-offering &amp; pre-development compliance disclosures</li>
								</ul>
							</div>

							<div class="tag-cloud">
								<span class="tech-chip">Custom WordPress Theme</span>
								<span class="tech-chip">Lead Web Developer</span>
								<span class="tech-chip">Client: <?php echo esc_html( $cp_nd_client ); ?></span>
								<span class="tech-chip">Dark / Light Design System</span>
								<span class="tech-chip">Interactive Media &amp; Lightbox</span>
							</div>

							<div class="hero__actions" style="margin-bottom:0;">
								<a href="<?php echo esc_url( $cp_nd_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--primary btn--sm">Visit Live Website ↗</a>
								<a href="#contact" class="btn btn--ghost btn--sm">Connect With Christopher</a>
							</div>
						</div>
					</div>
				</article>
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
									<span><?php echo esc_html( $cp_fr_url ); ?></span>
								</div>
								<a href="<?php echo esc_url( $cp_fr_url ); ?>" target="_blank" rel="noopener noreferrer" class="tech-chip">Open ↗</a>
							</div>
							<a href="<?php echo esc_url( $cp_fr_url ); ?>" target="_blank" rel="noopener noreferrer" class="browser-mockup__viewport" aria-label="Visit <?php echo esc_attr( $cp_fr_title ); ?> live website">
								<img src="<?php echo esc_url( $cp_fr_img ); ?>" alt="<?php echo esc_attr( $cp_fr_title ); ?> Live Preview" loading="lazy" />
								<span class="browser-mockup__badge">CUSTOM WP THEME &amp; THREE.JS 3D DIGITAL TWIN</span>
							</a>
						</div>

						<div class="showcase-info">
							<div class="showcase-info__eyebrow">● Flagship Live Portfolio • PropTech &amp; WebGL 3D Digital Twin</div>
							<h3 class="showcase-info__title"><?php echo esc_html( $cp_fr_title ); ?></h3>

							<div class="case-tabs" role="tablist" aria-label="<?php echo esc_attr( $cp_fr_title ); ?> Case Study Details">
								<button type="button" class="case-tab is-active" data-case-target="fr-case-overview">01 // Custom WP &amp; UX</button>
								<button type="button" class="case-tab" data-case-target="fr-case-3d">02 // Three.js 3D Tour</button>
								<button type="button" class="case-tab" data-case-target="fr-case-tools">03 // Staging &amp; FinTech</button>
							</div>

							<div class="case-panel is-active" id="fr-case-overview">
								<p><?php echo esc_html( $cp_fr_desc ); ?></p>
								<ul class="case-highlights">
									<li>Custom WordPress theme with instant For Sale / For Rent transaction switching</li>
									<li>Bilingual English (<code>EN</code>) &amp; Tagalog (<code>TL</code>) live UI translation</li>
									<li>60-second chaptered HD video tour &amp; 3-mode viewing/offer/rental intake</li>
								</ul>
							</div>

							<div class="case-panel" id="fr-case-3d">
								<p>Engineered an interactive <strong>Three.js WebGL 3D Digital Twin</strong> (<code>house-3d.js</code>) enabling prospective buyers and tenants to tour the freshly painted residence remotely across <strong>13 room waypoints</strong>.</p>
								<ul class="case-highlights">
									<li>3 navigation modes: Scroll Walkthrough, WASD Free Walk &amp; 3D Dollhouse Cutaway</li>
									<li>Dynamic Daylight / Dusk Glow lighting switch &amp; 360° camera look</li>
									<li>Picture-in-picture real-photo reference sync &amp; automated tour scrubber</li>
								</ul>
							</div>

							<div class="case-panel" id="fr-case-tools">
								<p>Built a <strong>37-photo Interactive Virtual Staging Studio</strong> alongside a live <strong>Pag-IBIG / Bank Financing &amp; Rental Calculator</strong> to streamline buyer and tenant decisions.</p>
								<ul class="case-highlights">
									<li>4-mode virtual staging studio (Interactive Slider, Side-by-Side, Modern vs. Original) across 12 room filters</li>
									<li>Real-time mortgage &amp; move-in cost estimator (down payment, term &amp; rate sliders)</li>
									<li>OpenStreetMap landmark routing &amp; multi-channel inquiry reference generator</li>
								</ul>
							</div>

							<div class="tag-cloud">
								<span class="tech-chip">Custom WordPress 7.2</span>
								<span class="tech-chip">Three.js WebGL 3D</span>
								<span class="tech-chip">Virtual Staging Slider</span>
								<span class="tech-chip">Bilingual EN/TL</span>
								<span class="tech-chip">FinTech Calculator</span>
							</div>

							<div class="hero__actions" style="margin-bottom:0;">
								<a href="<?php echo esc_url( $cp_fr_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--primary btn--sm">Visit Live Website ↗</a>
								<a href="#contact" class="btn btn--ghost btn--sm">Connect With Christopher</a>
							</div>
						</div>
					</div>
				</article>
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
									<span><?php echo esc_html( $cp_dt_url ); ?></span>
								</div>
								<a href="<?php echo esc_url( $cp_dt_url ); ?>" target="_blank" rel="noopener noreferrer" class="tech-chip">Open ↗</a>
							</div>
							<a href="<?php echo esc_url( $cp_dt_url ); ?>" target="_blank" rel="noopener noreferrer" class="browser-mockup__viewport" aria-label="Visit <?php echo esc_attr( $cp_dt_title ); ?> live website">
								<img src="<?php echo esc_url( $cp_dt_img ); ?>" alt="<?php echo esc_attr( $cp_dt_title ); ?> Live Preview" loading="lazy" />
								<span class="browser-mockup__badge">CUSTOM WP THEME &amp; REST BOOKING ENGINE // LAS VEGAS, NV</span>
							</a>
						</div>

						<div class="showcase-info">
							<div class="showcase-info__eyebrow">● Flagship Live Portfolio • Luxury Culinary &amp; Private Dining Platform</div>
							<h3 class="showcase-info__title"><?php echo esc_html( $cp_dt_title ); ?></h3>

							<div class="case-tabs" role="tablist" aria-label="<?php echo esc_attr( $cp_dt_title ); ?> Case Study Details">
								<button type="button" class="case-tab is-active" data-case-target="dt-case-overview">01 // Custom WP &amp; SEO</button>
								<button type="button" class="case-tab" data-case-target="dt-case-booking">02 // REST Booking Engine</button>
								<button type="button" class="case-tab" data-case-target="dt-case-cinema">03 // Cinema &amp; Motion UX</button>
							</div>

							<div class="case-panel is-active" id="dt-case-overview">
								<p><?php echo esc_html( $cp_dt_desc ); ?></p>
								<ul class="case-highlights">
									<li>Custom WordPress theme &amp; 5 dedicated PHP templates (<code>menu</code>, <code>services</code>, <code>booking</code>, <code>faq</code>, <code>contact</code>)</li>
									<li>Self-hosted preloaded WOFF2 typography &amp; responsive <code>srcset</code> WebP culinary photography</li>
									<li>Rich Schema.org JSON-LD graphs (<code>FoodEstablishment</code>, <code>Menu</code>, <code>FAQPage</code>, <code>VideoObject</code> &amp; <code>BreadcrumbList</code>)</li>
								</ul>
							</div>

							<div class="case-panel" id="dt-case-booking">
								<p>Engineered a native <strong>2-step interactive date reservation and event inquiry engine</strong> powered by custom WordPress REST API endpoints (<code>/wp-json/divine-toastt/v1</code>)—eliminating heavy third-party booking plugins.</p>
								<ul class="case-highlights">
									<li>Live monthly availability calendar via <code>GET /divine-toastt/v1/availability</code> with service time-slot selection</li>
									<li>Structured multi-step inquiry submission via <code>POST /divine-toastt/v1/bookings</code> (1–2,000 guests)</li>
									<li>Dietary/allergy intake, occasion routing &amp; LiteSpeed Cache / SMTP delivery integration</li>
								</ul>
							</div>

							<div class="case-panel" id="dt-case-cinema">
								<p>Crafted a cinematic storytelling journey combining a pre-entry film gate, synchronized <strong>WebVTT closed-caption engine</strong>, course-by-course menu grids, and tactile scroll-driven motion.</p>
								<ul class="case-highlights">
									<li>Cinematic intro film modal &amp; 30-second HD showcase player with live WebVTT <code>CC</code> &amp; sound toggles</li>
									<li>Curated Starters &amp; Farm course showcase, infinite horizontal event marquee &amp; 4-step process flow</li>
									<li>Scroll-reveal clip masks, interactive 3D card tilt &amp; accessible 7-item FAQ accordion</li>
								</ul>
							</div>

							<div class="tag-cloud">
								<span class="tech-chip">Custom WordPress Theme</span>
								<span class="tech-chip">WP REST API Booking</span>
								<span class="tech-chip">WebVTT Cinema Player</span>
								<span class="tech-chip">Schema.org JSON-LD</span>
								<span class="tech-chip">Las Vegas Hospitality</span>
							</div>

							<div class="hero__actions" style="margin-bottom:0;">
								<a href="<?php echo esc_url( $cp_dt_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--primary btn--sm">Visit Live Website ↗</a>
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

				<article class="spotlight-card project-card" data-category="web" data-reveal="scale" data-delay="60">
					<div>
						<div class="project-card__top">
							<span class="project-card__cat">Aquatic Resort &amp; Partner Showcase • Client: <?php echo esc_html( $cp_nd_client ); ?></span>
							<span class="tech-chip">Live Site</span>
						</div>
						<h3 class="project-card__title">Neptune's Domain — Strategic Showcase</h3>
						<p class="project-card__desc">
							Major website developer for founder <?php echo esc_html( $cp_nd_client ); ?>—custom WordPress 7.x theme built from scratch featuring a 6-scene Ken Burns hero stage, 60-second vision film modal, 29-card concept marquee, dual Dark Onyx / Warm Travertine themes, and partner intake workflows.
						</p>
					</div>
					<div>
						<div class="tag-cloud">
							<span class="tech-chip">Custom WordPress 7.x</span>
							<span class="tech-chip">Interactive Media</span>
							<span class="tech-chip">Dark / Light UI</span>
						</div>
						<a href="<?php echo esc_url( $cp_nd_url ); ?>" target="_blank" rel="noopener noreferrer" class="project-card__link">
							Launch <?php echo esc_html( wp_parse_url( $cp_nd_url, PHP_URL_HOST ) ?: 'neptunesdomain.com' ); ?> ↗
						</a>
					</div>
				</article>

				<article class="spotlight-card project-card" data-category="web" data-reveal="scale" data-delay="70">
					<div>
						<div class="project-card__top">
							<span class="project-card__cat">PropTech &amp; Three.js 3D Digital Twin</span>
							<span class="tech-chip">Live App</span>
						</div>
						<h3 class="project-card__title">Fortune Royale 2 — 3D Real Estate Portal</h3>
						<p class="project-card__desc">
							Custom WordPress 7.2 theme and procedural Three.js WebGL 13-waypoint 3D house walkthrough featuring a 37-photo virtual staging slider, live Pag-IBIG / Bank mortgage calculator, For Sale / For Rent modes, and bilingual EN/TL localization.
						</p>
					</div>
					<div>
						<div class="tag-cloud">
							<span class="tech-chip">Three.js WebGL</span>
							<span class="tech-chip">Custom WordPress</span>
							<span class="tech-chip">FinTech &amp; Staging</span>
						</div>
						<a href="<?php echo esc_url( $cp_fr_url ); ?>" target="_blank" rel="noopener noreferrer" class="project-card__link">
							Launch FortuneRoyale ↗
						</a>
					</div>
				</article>

				<article class="spotlight-card project-card" data-category="web" data-reveal="scale" data-delay="75">
					<div>
						<div class="project-card__top">
							<span class="project-card__cat">Luxury Culinary &amp; Private Dining • Las Vegas, NV</span>
							<span class="tech-chip">Live Site</span>
						</div>
						<h3 class="project-card__title">Divine Toastt — Culinary &amp; Booking Platform</h3>
						<p class="project-card__desc">
							Custom WordPress theme built from scratch featuring a cinematic pre-entry film gate, WebVTT captioned HD video showcase, native WP REST API 2-step availability calendar &amp; booking engine, and rich Schema.org culinary structured data.
						</p>
					</div>
					<div>
						<div class="tag-cloud">
							<span class="tech-chip">Custom WordPress</span>
							<span class="tech-chip">WP REST Booking API</span>
							<span class="tech-chip">Cinema &amp; Schema SEO</span>
						</div>
						<a href="<?php echo esc_url( $cp_dt_url ); ?>" target="_blank" rel="noopener noreferrer" class="project-card__link">
							Launch DivineToastt ↗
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

	<!-- CERTIFICATIONS, OFFICIAL COMPTIA SHOWCASE, CLOUD TRAINING & EDUCATION -->
	<section class="section" id="credentials">
		<div class="container">
			<div class="section-header" data-reveal>
				<span class="section-tag">05 // Verified CompTIA Certificates &amp; Education</span>
				<h2 class="section-title">Official CompTIA Certificates, Cloud Training &amp; Degrees</h2>
				<p class="section-subtitle">
					Official CompTIA IT Operations Specialist (CIOS), Network+, and A+ certificates with verified Candidate ID &amp; verification codes—backed by a Computer Science degree and active AWS/CCNA training.
				</p>
			</div>

			<div class="cert-showcase-banner" data-reveal>
				<div class="cert-showcase-banner__id">
					<span>●</span>
					<span>OFFICIAL COMPTIA CERTIFICATES // CANDIDATE ID: COMP001023023608</span>
				</div>
				<a href="https://verify.comptia.org" target="_blank" rel="noopener noreferrer" class="cert-showcase-banner__verify">
					Verify Credentials at verify.CompTIA.org ↗
				</a>
			</div>

			<div class="cert-showcase-grid">
				<!-- 1. CompTIA CIOS -->
				<article class="spotlight-card cert-frame-card" data-reveal="scale">
					<div>
						<div
							class="cert-frame__preview"
							role="button"
							tabindex="0"
							data-lightbox-src="<?php echo esc_url( $cp_theme_uri . '/assets/images/certs/comptia-cios-certificate.png' ); ?>"
							data-lightbox-title="CompTIA IT Operations Specialist (CIOS) — Candidate ID: COMP001023023608"
							data-lightbox-pdf="<?php echo esc_url( $cp_cios_pdf ); ?>"
							aria-label="Inspect CompTIA CIOS Certificate Fullscreen"
						>
							<img src="<?php echo esc_url( $cp_theme_uri . '/assets/images/certs/comptia-cios-certificate.png' ); ?>" alt="Christopher Peña — Official CompTIA IT Operations Specialist (CIOS) Certificate" loading="lazy" />
							<span class="cert-frame__zoom-pill">Inspect Fullscreen ⤢</span>
						</div>
						<span class="cred-card__badge" style="margin-top:0.85rem;">● Official Stackable Designation</span>
						<h3 class="cred-card__title">CompTIA IT Operations Specialist (CIOS)</h3>
						<p class="cred-card__desc">Recognizes combined validated mastery across CompTIA A+ and CompTIA Network+ IT operations.</p>
						<div class="cert-frame__code">Candidate ID: COMP001023023608 &bull; Certified Oct 16, 2026</div>
					</div>
					<div class="cert-frame__actions">
						<button
							type="button"
							class="cert-action-link"
							data-lightbox-src="<?php echo esc_url( $cp_theme_uri . '/assets/images/certs/comptia-cios-certificate.png' ); ?>"
							data-lightbox-title="CompTIA IT Operations Specialist (CIOS) — Candidate ID: COMP001023023608"
							data-lightbox-pdf="<?php echo esc_url( $cp_cios_pdf ); ?>"
						>
							Inspect ⤢
						</button>
						<a href="<?php echo esc_url( $cp_cios_pdf ); ?>" target="_blank" rel="noopener noreferrer" class="cert-action-link">Official PDF ↗</a>
					</div>
				</article>

				<!-- 2. CompTIA Network+ -->
				<article class="spotlight-card cert-frame-card" data-reveal="scale" data-delay="80">
					<div>
						<div
							class="cert-frame__preview"
							role="button"
							tabindex="0"
							data-lightbox-src="<?php echo esc_url( $cp_theme_uri . '/assets/images/certs/comptia-network-plus-certificate.png' ); ?>"
							data-lightbox-title="CompTIA Network+ ce (N10-009) — Valid through Oct 16, 2029"
							data-lightbox-pdf="<?php echo esc_url( $cp_net_pdf ); ?>"
							aria-label="Inspect CompTIA Network+ Certificate Fullscreen"
						>
							<img src="<?php echo esc_url( $cp_theme_uri . '/assets/images/certs/comptia-network-plus-certificate.png' ); ?>" alt="Christopher Peña — Official CompTIA Network+ ce (N10-009) Certificate" loading="lazy" />
							<span class="cert-frame__zoom-pill">Inspect Fullscreen ⤢</span>
						</div>
						<span class="cred-card__badge" style="margin-top:0.85rem;">● Issued Oct 16, 2026 • Valid thru Oct 16, 2029</span>
						<h3 class="cred-card__title">CompTIA Network+ ce Certified (N10-009)</h3>
						<p class="cred-card__desc">Enterprise network configuration, VPNs, NMS, routing, and network security troubleshooting.</p>
						<div class="cert-frame__code">Verify Code: 390cbc9992df4ef2ad5d740381b4e887</div>
					</div>
					<div class="cert-frame__actions">
						<button
							type="button"
							class="cert-action-link"
							data-lightbox-src="<?php echo esc_url( $cp_theme_uri . '/assets/images/certs/comptia-network-plus-certificate.png' ); ?>"
							data-lightbox-title="CompTIA Network+ ce (N10-009) — Verify Code: 390cbc9992df4ef2ad5d740381b4e887"
							data-lightbox-pdf="<?php echo esc_url( $cp_net_pdf ); ?>"
						>
							Inspect ⤢
						</button>
						<a href="<?php echo esc_url( $cp_net_pdf ); ?>" target="_blank" rel="noopener noreferrer" class="cert-action-link">Official PDF ↗</a>
						<a href="https://verify.comptia.org" target="_blank" rel="noopener noreferrer" class="cert-action-link">Verify ↗</a>
					</div>
				</article>

				<!-- 3. CompTIA A+ -->
				<article class="spotlight-card cert-frame-card" data-reveal="scale" data-delay="140">
					<div>
						<div
							class="cert-frame__preview"
							role="button"
							tabindex="0"
							data-lightbox-src="<?php echo esc_url( $cp_theme_uri . '/assets/images/certs/comptia-a-plus-certificate.png' ); ?>"
							data-lightbox-title="CompTIA A+ ce (220-1201 / 220-1202) — Valid through Oct 16, 2029"
							data-lightbox-pdf="<?php echo esc_url( $cp_aplus_pdf ); ?>"
							aria-label="Inspect CompTIA A+ Certificate Fullscreen"
						>
							<img src="<?php echo esc_url( $cp_theme_uri . '/assets/images/certs/comptia-a-plus-certificate.png' ); ?>" alt="Christopher Peña — Official CompTIA A+ ce Certificate" loading="lazy" />
							<span class="cert-frame__zoom-pill">Inspect Fullscreen ⤢</span>
						</div>
						<span class="cred-card__badge" style="margin-top:0.85rem;">● Issued Jun 26, 2026 • Valid thru Oct 16, 2029</span>
						<h3 class="cred-card__title">CompTIA A+ ce Certified (220-1201 / 220-1202)</h3>
						<p class="cred-card__desc">Core 1 &amp; Core 2 certification across hardware, Linux/Windows OS, virtualization, mobile endpoints, and security.</p>
						<div class="cert-frame__code">Verify Code: d72b63ad53a548fea2017448b5938666</div>
					</div>
					<div class="cert-frame__actions">
						<button
							type="button"
							class="cert-action-link"
							data-lightbox-src="<?php echo esc_url( $cp_theme_uri . '/assets/images/certs/comptia-a-plus-certificate.png' ); ?>"
							data-lightbox-title="CompTIA A+ ce — Verify Code: d72b63ad53a548fea2017448b5938666"
							data-lightbox-pdf="<?php echo esc_url( $cp_aplus_pdf ); ?>"
						>
							Inspect ⤢
						</button>
						<a href="<?php echo esc_url( $cp_aplus_pdf ); ?>" target="_blank" rel="noopener noreferrer" class="cert-action-link">Official PDF ↗</a>
						<a href="https://verify.comptia.org" target="_blank" rel="noopener noreferrer" class="cert-action-link">Verify ↗</a>
					</div>
				</article>
			</div>

			<div class="creds-grid">
				<article class="spotlight-card cred-card" data-reveal="scale">
					<div>
						<span class="cred-card__badge cred-card__badge--progress">⟳ In Progress • Asher College (Las Vegas)</span>
						<h3 class="cred-card__title">AWS Cloud &amp; Cisco CCNA Track</h3>
						<p class="cred-card__desc">AWS Certified Cloud Practitioner, AWS Solutions Architect Associate, and CCNA in progress; enrolled for CompTIA Security+, Server+, and Linux+.</p>
					</div>
					<div class="cred-card__meta">Asher College • Las Vegas, NV</div>
				</article>

				<article class="spotlight-card cred-card" data-reveal="scale" data-delay="80">
					<div>
						<span class="cred-card__badge cred-card__badge--edu">🎓 Bachelor's Degree</span>
						<h3 class="cred-card__title">B.S. in Computer Science / Computational Science</h3>
						<p class="cred-card__desc">Foundational computer science, software engineering, database systems, and computational problem solving.</p>
					</div>
					<div class="cred-card__meta">Computer Systems Specialist Inc. (1998 – 2000)</div>
				</article>

				<article class="spotlight-card cred-card" data-reveal="scale" data-delay="140">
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

	<!-- EXECUTIVE RESUME DOWNLOAD SECTION -->
	<section class="section" id="resume">
		<div class="container">
			<div class="section-header" data-reveal>
				<span class="section-tag">07 // Executive Resume &amp; CV</span>
				<h2 class="section-title">Download My Professional Resume</h2>
				<p class="section-subtitle">
					ATS-optimized 2-page executive PDF—aligned across LinkedIn and this portfolio with verified metrics, full career history, and CompTIA verification codes.
				</p>
			</div>

			<div class="resume-showcase-grid">
				<div class="spotlight-card resume-cta-card" data-reveal="left">
					<div class="resume-cta__eyebrow">
						<span>●</span>
						<span>ATS-Ready PDF • LinkedIn &amp; Website Synced</span>
					</div>
					<h3 class="resume-cta__title"><?php echo esc_html( $cp_name ); ?> — Senior QA Engineer &amp; Technology Consultant</h3>
					<p class="resume-cta__desc">
						Ready for hiring managers, engineering leads, and recruiters. Includes quantified Python &amp; Selenium automation results, REST API &amp; SQL validation experience, medical-device and casino/gaming QA leadership, HIPAA healthcare IT &amp; custom WordPress architecture, and verified CompTIA CIOS, Network+, and A+ credentials.
					</p>

					<ul class="resume-highlights">
						<li><span>✓</span> 10+ Yrs QA &amp; 6-Engineer Leadership</li>
						<li><span>✓</span> Python · Selenium · Pytest · Postman · SQL</li>
						<li><span>✓</span> CompTIA CIOS, Network+ &amp; A+ Verified</li>
						<li><span>✓</span> US Citizen • Las Vegas, NV (Remote / Hybrid / On-Site)</li>
					</ul>

					<div class="resume-cta__actions">
						<a href="<?php echo esc_url( $cp_resume_url ); ?>" download="<?php echo esc_attr( $cp_resume_file ); ?>" class="btn btn--primary">
							Download Resume (PDF) ↓
						</a>
						<a href="<?php echo esc_url( $cp_resume_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--ghost">
							View Full PDF ↗
						</a>
						<a href="<?php echo esc_url( $cp_linkedin_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--ghost">
							LinkedIn ↗
						</a>
					</div>
				</div>

				<div class="spotlight-card resume-preview-card" data-reveal="right" data-delay="120">
					<div class="resume-preview__bar">
						<span>RESUME.PDF // 2 PAGES • EXECUTIVE EDITION</span>
						<a href="<?php echo esc_url( $cp_resume_url ); ?>" download="<?php echo esc_attr( $cp_resume_file ); ?>" class="tech-chip">PDF ↓</a>
					</div>
					<div
						class="resume-preview__sheet"
						role="button"
						tabindex="0"
						data-lightbox-src="<?php echo esc_url( $cp_theme_uri . '/assets/images/christopher-pena-resume-preview.png' ); ?>"
						data-lightbox-title="<?php echo esc_attr( $cp_name ); ?> — Executive Resume (Page 1 Preview)"
						data-lightbox-pdf="<?php echo esc_url( $cp_resume_url ); ?>"
						aria-label="Preview <?php echo esc_attr( $cp_name ); ?> Resume Fullscreen"
					>
						<img src="<?php echo esc_url( $cp_theme_uri . '/assets/images/christopher-pena-resume-preview.png' ); ?>" alt="<?php echo esc_attr( $cp_name ); ?> — Redesigned Professional Resume Preview" loading="lazy" />
						<span class="cert-frame__zoom-pill">Click to Zoom / Download PDF ⤢</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- CONTACT -->
	<section class="section" id="contact">
		<div class="container">
			<div class="section-header" data-reveal>
				<span class="section-tag">08 // Direct Contact</span>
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
							<div class="connect-card__value"><?php echo esc_html( wp_parse_url( $cp_portfolio_url, PHP_URL_HOST ) ?: 'qualityoflifehospicenv.com' ); ?></div>
						</div>
						<span class="tech-chip">Visit ↗</span>
					</a>

					<a href="<?php echo esc_url( $cp_nd_url ); ?>" target="_blank" rel="noopener noreferrer" class="spotlight-card connect-card">
						<div>
							<div class="connect-card__label">Lead Web Developer • Client: <?php echo esc_html( $cp_nd_client ); ?></div>
							<div class="connect-card__value"><?php echo esc_html( wp_parse_url( $cp_nd_url, PHP_URL_HOST ) ?: 'neptunesdomain.com' ); ?></div>
						</div>
						<span class="tech-chip">Visit ↗</span>
					</a>

					<a href="<?php echo esc_url( $cp_fr_url ); ?>" target="_blank" rel="noopener noreferrer" class="spotlight-card connect-card">
						<div>
							<div class="connect-card__label">PropTech &amp; Three.js 3D Digital Twin</div>
							<div class="connect-card__value">christopherpena.ink/FortuneRoyale</div>
						</div>
						<span class="tech-chip">Visit ↗</span>
					</a>

					<a href="<?php echo esc_url( $cp_dt_url ); ?>" target="_blank" rel="noopener noreferrer" class="spotlight-card connect-card">
						<div>
							<div class="connect-card__label">Luxury Culinary &amp; REST Booking Platform</div>
							<div class="connect-card__value">christopherpena.ink/DivineToastt</div>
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
