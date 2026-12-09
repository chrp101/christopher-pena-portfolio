<?php
/**
 * Christopher Pena HiTech Portfolio — Theme Functions & Customizer
 *
 * @package Christopher_Pena_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CP_THEME_VERSION', '1.0.0' );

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
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap',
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

	$roles_raw = get_theme_mod(
		'cp_hero_roles',
		'Web & WordPress Platform Architect, Full-Stack & AI Workflow Builder, Digital Healthcare UX Engineer, Performance & Automation Specialist'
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
 * WordPress Live Customizer Settings (Edit LinkedIn, Bio, Portfolio & Timeline in WP Admin)
 */
function cp_portfolio_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'cp_portfolio_panel',
		array(
			'title'       => __( 'Christopher Pena Portfolio Settings', 'christopher-pena' ),
			'description' => __( 'Customize your hero headline, LinkedIn & GitHub links, featured portfolio showcase, and experience timeline.', 'christopher-pena' ),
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
		'cp_status_badge' => array( 'Status Telemetry Badge', 'SYSTEM ONLINE // OPEN FOR ARCHITECTURE & ENGINEERING', 'sanitize_text_field', 'text' ),
		'cp_full_name'    => array( 'Display Name', 'Christopher Pena', 'sanitize_text_field', 'text' ),
		'cp_monogram'     => array( 'Monogram Initials', 'CP', 'sanitize_text_field', 'text' ),
		'cp_hero_roles'   => array( 'Typewriter Roles (comma-separated)', 'Web & WordPress Platform Architect, Full-Stack & AI Workflow Builder, Digital Healthcare UX Engineer, Performance & Automation Specialist', 'sanitize_text_field', 'textarea' ),
		'cp_hero_lead'    => array( 'Hero Bio Summary', 'Architecting high-performance web ecosystems, accessible healthcare digital experiences, custom WordPress platforms, and intelligent software automation engineered for reliability, speed, and human trust.', 'sanitize_textarea_field', 'textarea' ),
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

	/* 2. LinkedIn, Portfolio & Social Endpoints */
	$wp_customize->add_section(
		'cp_section_links',
		array(
			'title' => __( '2. LinkedIn, Portfolio & Links', 'christopher-pena' ),
			'panel' => 'cp_portfolio_panel',
		)
	);

	$link_fields = array(
		'cp_linkedin_url'  => array( 'LinkedIn Profile URL', 'https://www.linkedin.com/in/pena-christopher/', 'esc_url_raw', 'url' ),
		'cp_portfolio_url' => array( 'Featured Portfolio Live URL', 'https://qualityoflifehospicenv.com/', 'esc_url_raw', 'url' ),
		'cp_github_url'    => array( 'GitHub Profile URL', 'https://github.com/chrp101', 'esc_url_raw', 'url' ),
		'cp_contact_email' => array( 'Contact Form Recipient Email (blank uses Admin Email)', '', 'sanitize_email', 'email' ),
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
			'default'           => 'Full-scale digital platform for a Medicare-certified hospice care provider serving families and referring physicians across the Las Vegas Valley (Las Vegas, Henderson, Summerlin, and North Las Vegas).',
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

	/* 4. Experience & LinkedIn Timeline */
	$wp_customize->add_section(
		'cp_section_timeline',
		array(
			'title' => __( '4. Experience & LinkedIn Timeline', 'christopher-pena' ),
			'panel' => 'cp_portfolio_panel',
		)
	);

	$timeline_defaults = array(
		1 => array(
			'period' => 'FEATURED PRODUCTION',
			'org'    => 'Las Vegas, NV • Healthcare Web',
			'title'  => 'Web Platform Architecture — Quality of Life Hospice NV',
			'desc'   => 'Delivered and optimized qualityoflifehospicenv.com—integrating responsive WordPress & Elementor design, custom LiteSpeed UCSS performance stylesheets, bilingual English/Spanish care resources, accessibility widgets, and streamlined family/physician referral workflows.',
		),
		2 => array(
			'period' => 'SYSTEMS & AI ENGINEERING',
			'org'    => 'GitHub @chrp101',
			'title'  => 'Full-Stack Web, Custom WP Themes & Desktop Automation',
			'desc'   => 'Building modern portable WordPress themes, AI-augmented developer workflows, and native Windows 11 utilities such as PatchPulse (.NET 8 WPF) for automated software and OS lifecycle management.',
		),
		3 => array(
			'period' => 'VERIFIED PROFILE',
			'org'    => 'linkedin.com/in/pena-christopher',
			'title'  => 'Complete Work History, Education & Network on LinkedIn',
			'desc'   => 'View complete role history, certifications, recommendations, and direct messaging on LinkedIn.',
		),
	);

	foreach ( $timeline_defaults as $idx => $item ) {
		foreach ( $item as $field => $default_val ) {
			$setting_id = "cp_tl_{$idx}_{$field}";
			$wp_customize->add_setting(
				$setting_id,
				array(
					'default'           => $default_val,
					'sanitize_callback' => ( 'desc' === $field ) ? 'sanitize_textarea_field' : 'sanitize_text_field',
				)
			);
			$wp_customize->add_control(
				$setting_id,
				array(
					'label'   => sprintf( 'Entry %d — %s', $idx, ucfirst( $field ) ),
					'section' => 'cp_section_timeline',
					'type'    => ( 'desc' === $field ) ? 'textarea' : 'text',
				)
			);
		}
	}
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

	$recipient = get_theme_mod( 'cp_contact_email', '' );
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
