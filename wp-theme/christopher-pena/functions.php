<?php
/**
 * Christopher Peña HiTech Portfolio — Theme Functions & Customizer (v1.1.0)
 *
 * @package Christopher_Pena_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CP_THEME_VERSION', '1.7.0' );

/**
 * Theme Setup
 */
function cp_portfolio_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 72,
			'width'       => 72,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Header Navigation', 'christopher-pena' ),
			'footer'  => __( 'Footer Links Navigation', 'christopher-pena' ),
		)
	);
}
add_action( 'after_setup_theme', 'cp_portfolio_setup' );

/**
 * Enqueue Google Fonts, Core Hi-Tech Stylesheet, and Scroll Dynamics Script
 */
function cp_portfolio_enqueue_assets() {
	wp_enqueue_style(
		'cp-google-fonts',
		'https://fonts.googleapis.com/css2?family=Google+Sans+Flex:opsz,wght@6..144,1..1000&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'cp-main-style',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'cp-google-fonts' ),
		CP_THEME_VERSION
	);

	wp_enqueue_script(
		'cp-main-script',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		CP_THEME_VERSION,
		true
	);

	wp_enqueue_script(
		'cp-hologram-face',
		get_template_directory_uri() . '/assets/js/hologram-face.js',
		array(),
		CP_THEME_VERSION,
		true
	);

	$roles_raw = get_theme_mod(
		'cp_hero_roles',
		'Senior Software QA & Automation Engineer, Python · Selenium · Pytest · API Testing · SQL, Regulated Healthcare & Gaming Software QA, IT Operations & Custom WordPress Developer'
	);
	$roles_arr = array_values( array_filter( array_map( 'trim', explode( ',', $roles_raw ) ) ) );

	$inline_config = sprintf(
		'window.CP_WP = %s; window.CP_CONFIG = %s;',
		wp_json_encode(
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'cp_contact_nonce' ),
			)
		),
		wp_json_encode(
			array(
				'roles' => $roles_arr,
			)
		)
	);

	wp_add_inline_script( 'cp-main-script', $inline_config, 'before' );
}
add_action( 'wp_enqueue_scripts', 'cp_portfolio_enqueue_assets' );

/**
 * Helper: Return anchor link properly scoped to front-page or inner pages
 */
function cp_section_url( $hash ) {
	$clean_hash = '#' . ltrim( $hash, '#' );
	if ( is_front_page() ) {
		return $clean_hash;
	}
	return home_url( '/' . $clean_hash );
}

/**
 * WordPress Live Customizer Settings
 */
function cp_portfolio_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'cp_portfolio_panel',
		array(
			'title'       => __( 'Christopher Peña Portfolio Settings', 'christopher-pena' ),
			'description' => __( 'Customize your hero headline, contact details, LinkedIn & GitHub links, featured portfolio showcase, and career timeline.', 'christopher-pena' ),
			'priority'    => 25,
		)
	);

	/* 1. Hero & Identity Section */
	$wp_customize->add_section(
		'cp_section_hero',
		array(
			'title' => __( '1. Hero & Identity', 'christopher-pena' ),
			'panel' => 'cp_portfolio_panel',
		)
	);

	$hero_fields = array(
		'cp_status_badge' => array( 'Status Telemetry Badge', 'LAS VEGAS, NV // OPEN TO REMOTE (US), HYBRID & ON-SITE', 'sanitize_text_field', 'text' ),
		'cp_full_name'    => array( 'Display Name', 'Christopher Peña', 'sanitize_text_field', 'text' ),
		'cp_monogram'     => array( 'Monogram Initials', 'CP', 'sanitize_text_field', 'text' ),
		'cp_hero_roles'   => array( 'Typewriter Roles (comma-separated)', 'Senior Software QA & Automation Engineer, Python · Selenium · Pytest · API Testing · SQL, Regulated Healthcare & Gaming Software QA, IT Operations & Custom WordPress Developer', 'sanitize_text_field', 'textarea' ),
		'cp_hero_lead'    => array( 'Hero Bio Summary', 'Senior QA Engineer with 10+ years of software quality assurance across regulated medical hearing-device and casino/gaming systems—automating 70%+ of manual suites in Python & Selenium, validating REST APIs & SQL backends, leading QA teams, and delivering HIPAA-compliant IT infrastructure & custom WordPress platforms.', 'sanitize_textarea_field', 'textarea' ),
	);

	foreach ( $hero_fields as $id => $cfg ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $cfg[1],
				'sanitize_callback' => $cfg[2],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $cfg[0],
				'section' => 'cp_section_hero',
				'type'    => $cfg[3],
			)
		);
	}

	/* 2. Contact, LinkedIn, Portfolio & Social Endpoints */
	$wp_customize->add_section(
		'cp_section_links',
		array(
			'title' => __( '2. Contact, LinkedIn & Links', 'christopher-pena' ),
			'panel' => 'cp_portfolio_panel',
		)
	);

	$link_fields = array(
		'cp_contact_email' => array( 'Direct Email & Form Recipient', 'pena.christopher@gmail.com', 'sanitize_email', 'email' ),
		'cp_contact_phone' => array( 'Phone Number', '630-825-5043', 'sanitize_text_field', 'text' ),
		'cp_linkedin_url'  => array( 'LinkedIn Profile URL', 'https://www.linkedin.com/in/pena-christopher/', 'esc_url_raw', 'url' ),
		'cp_portfolio_url' => array( 'Featured Portfolio Live URL', 'https://qualityoflifehospicenv.com/', 'esc_url_raw', 'url' ),
		'cp_github_url'    => array( 'GitHub Profile URL', 'https://github.com/chrp101', 'esc_url_raw', 'url' ),
		'cp_resume_url'    => array( 'Custom Resume PDF URL (Optional — defaults to bundled executive PDF)', '', 'esc_url_raw', 'url' ),
	);

	foreach ( $link_fields as $id => $cfg ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $cfg[1],
				'sanitize_callback' => $cfg[2],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $cfg[0],
				'section' => 'cp_section_links',
				'type'    => $cfg[3],
			)
		);
	}

	/* 3. Featured Portfolio Case Study */
	$wp_customize->add_section(
		'cp_section_portfolio',
		array(
			'title' => __( '3. Featured Portfolio Showcase', 'christopher-pena' ),
			'panel' => 'cp_portfolio_panel',
		)
	);

	$wp_customize->add_setting(
		'cp_featured_title',
		array(
			'default'           => 'Quality of Life Hospice NV',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'cp_featured_title',
		array(
			'label'   => __( 'Featured Project Title', 'christopher-pena' ),
			'section' => 'cp_section_portfolio',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'cp_featured_desc',
		array(
			'default'           => 'Designed and built a custom WordPress presence for a Medicare-certified, HIPAA-regulated hospice provider serving patients, families, and referring physicians across the Las Vegas Valley.',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'cp_featured_desc',
		array(
			'label'   => __( 'Featured Project Overview', 'christopher-pena' ),
			'section' => 'cp_section_portfolio',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'cp_featured_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'cp_featured_image',
			array(
				'label'       => __( 'Featured Portfolio Screenshot (Optional Override)', 'christopher-pena' ),
				'description' => __( 'Defaults to the bundled Quality of Life Hospice NV live screenshot.', 'christopher-pena' ),
				'section'     => 'cp_section_portfolio',
			)
		)
	);

	/* Flagship Showcase #2: Neptune's Domain */
	$nd_fields = array(
		'cp_nd_url'    => array( "Neptune's Domain Live URL", 'https://neptunesdomain.com/', 'esc_url_raw', 'url' ),
		'cp_nd_title'  => array( "Neptune's Domain Project Title", "Neptune's Domain — Las Vegas", 'sanitize_text_field', 'text' ),
		'cp_nd_client' => array( "Neptune's Domain Client / Founder", 'Afhor Blake', 'sanitize_text_field', 'text' ),
		'cp_nd_desc'   => array(
			"Neptune's Domain Project Overview",
			"Served as the major website developer for client and founder Afhor Blake, architecting and building a custom WordPress theme (neptunes-domain-under-dev) from scratch for Las Vegas's planned year-round indoor aquatic and entertainment destination.",
			'sanitize_textarea_field',
			'textarea',
		),
	);

	foreach ( $nd_fields as $id => $cfg ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $cfg[1],
				'sanitize_callback' => $cfg[2],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $cfg[0],
				'section' => 'cp_section_portfolio',
				'type'    => $cfg[3],
			)
		);
	}

	$wp_customize->add_setting(
		'cp_nd_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'cp_nd_image',
			array(
				'label'       => __( "Neptune's Domain Screenshot (Optional Override)", 'christopher-pena' ),
				'description' => __( "Defaults to the bundled Neptune's Domain live screenshot.", 'christopher-pena' ),
				'section'     => 'cp_section_portfolio',
			)
		)
	);

	/* Flagship Showcase #3: Fortune Royale 2 */
	$fr_fields = array(
		'cp_fr_url'   => array( 'Fortune Royale Live URL', 'https://christopherpena.ink/FortuneRoyale/', 'esc_url_raw', 'url' ),
		'cp_fr_title' => array( 'Fortune Royale Project Title', 'Fortune Royale 2 — 3D Real Estate Showcase', 'sanitize_text_field', 'text' ),
		'cp_fr_desc'  => array(
			'Fortune Royale Project Overview',
			'Architected and built a custom WordPress 7.2 property platform (fortune-royale-house) from scratch for a dual For Sale & For Rent two-story residence showcase featuring instant bilingual localization and Light / Dark UI modes.',
			'sanitize_textarea_field',
			'textarea',
		),
	);

	foreach ( $fr_fields as $id => $cfg ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $cfg[1],
				'sanitize_callback' => $cfg[2],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $cfg[0],
				'section' => 'cp_section_portfolio',
				'type'    => $cfg[3],
			)
		);
	}

	$wp_customize->add_setting(
		'cp_fr_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'cp_fr_image',
			array(
				'label'       => __( 'Fortune Royale Screenshot (Optional Override)', 'christopher-pena' ),
				'description' => __( 'Defaults to the bundled Fortune Royale 2 live screenshot.', 'christopher-pena' ),
				'section'     => 'cp_section_portfolio',
			)
		)
	);

	/* Flagship Showcase #4: Divine Toastt */
	$dt_fields = array(
		'cp_dt_url'   => array( 'Divine Toastt Live URL', 'https://christopherpena.ink/DivineToastt/', 'esc_url_raw', 'url' ),
		'cp_dt_title' => array( 'Divine Toastt Project Title', 'Divine Toastt — Las Vegas Culinary & Private Dining', 'sanitize_text_field', 'text' ),
		'cp_dt_desc'  => array(
			'Divine Toastt Project Overview',
			'Architected and built a custom WordPress theme (divine-toastt) from scratch for a luxury gourmet catering and private dining company in Las Vegas, NV ("Dinner, divinely done."), pairing dark obsidian editorial aesthetics with sub-second media delivery.',
			'sanitize_textarea_field',
			'textarea',
		),
	);

	foreach ( $dt_fields as $id => $cfg ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $cfg[1],
				'sanitize_callback' => $cfg[2],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $cfg[0],
				'section' => 'cp_section_portfolio',
				'type'    => $cfg[3],
			)
		);
	}

	$wp_customize->add_setting(
		'cp_dt_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'cp_dt_image',
			array(
				'label'       => __( 'Divine Toastt Screenshot (Optional Override)', 'christopher-pena' ),
				'description' => __( 'Defaults to the bundled Divine Toastt live screenshot.', 'christopher-pena' ),
				'section'     => 'cp_section_portfolio',
			)
		)
	);
}
add_action( 'customize_register', 'cp_portfolio_customize_register' );

/**
 * Native WordPress AJAX Contact Handler
 */
function cp_portfolio_handle_contact() {
	check_ajax_referer( 'cp_contact_nonce', 'nonce' );

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : 'Website Portfolio Inquiry';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( empty( $name ) || empty( $email ) || empty( $message ) || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Invalid input fields.' ), 400 );
	}

	$recipient = get_theme_mod( 'cp_contact_email', 'pena.christopher@gmail.com' );
	if ( empty( $recipient ) || ! is_email( $recipient ) ) {
		$recipient = get_option( 'admin_email' );
	}

	$mail_subject = sprintf( '[%s] %s — from %s', get_bloginfo( 'name' ), $subject, $name );
	$mail_body    = sprintf(
		"Name: %s\nEmail: %s\nSubject: %s\n\nMessage:\n%s\n",
		$name,
		$email,
		$subject,
		$message
	);
	$headers      = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	$sent = wp_mail( $recipient, $mail_subject, $mail_body, $headers );

	if ( $sent ) {
		wp_send_json_success( array( 'message' => 'Message sent.' ) );
	} else {
		wp_send_json_error( array( 'message' => 'Mail transport unavailable.' ), 500 );
	}
}
add_action( 'wp_ajax_cp_send_message', 'cp_portfolio_handle_contact' );
add_action( 'wp_ajax_nopriv_cp_send_message', 'cp_portfolio_handle_contact' );
