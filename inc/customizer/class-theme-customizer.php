<?php
/**
 * Theme Customizer: Contact, Social, Analytics, CQC, Emergency Banner.
 *
 * Uses WordPress Customizer API with sanitization, postMessage transport
 * where possible, and a preview script for live updates.
 *
 * @package CCS_WP_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CCS_Theme_Customizer {

	/**
	 * Theme mod keys (for use in templates and analytics class).
	 */
	const PHONE                 = 'ccs_phone';
	const CONTACT_EMAIL         = 'ccs_contact_email';
	const OFFICE_ADDRESS        = 'ccs_contact_address';
	const OFFICE_HOURS          = 'ccs_office_hours';
	const COST_FROM_RATE        = 'ccs_cost_from_rate';
	const COST_BASIS            = 'ccs_cost_basis';
	const COST_EFFECTIVE_FROM   = 'ccs_cost_effective_from';
	const COST_EXTRAS           = 'ccs_cost_extras';
	const FACEBOOK_URL          = 'ccs_facebook_url';
	const LINKEDIN_URL          = 'ccs_linkedin_url';
	const TWITTER_URL           = 'ccs_twitter_url';
	const GA4_ID                = 'ccs_analytics_ga4_id';
	const GTM_ID                = 'ccs_analytics_gtm_id';
	const FB_PIXEL_ID           = 'ccs_analytics_fb_pixel_id';
	const GADS_ID               = 'ccs_analytics_gads_id';
	const GADS_LABEL            = 'ccs_analytics_gads_label';
	const CQC_REG_NUMBER        = 'ccs_cqc_registration_number';
	const CQC_RATING            = 'ccs_cqc_rating';
	const CQC_REPORT_URL        = 'ccs_cqc_report_url';
	const CQC_URL               = 'ccs_cqc_url';
	const CQC_BADGE_URL         = 'ccs_cqc_badge_url';
	const CQC_WIDGET_DATA_ID    = 'ccs_cqc_widget_data_id';
	const CQC_WIDGET_HIDE      = 'ccs_cqc_widget_hide';
	const CVM_USE              = 'ccs_cvm_use';
	const CVM_IFRAME_SRC       = 'ccs_cvm_iframe_src';
	const EMERGENCY_ENABLED     = 'ccs_emergency_banner_enabled';
	const EMERGENCY_TEXT        = 'ccs_emergency_banner';
	const EMERGENCY_LINK        = 'ccs_emergency_banner_link';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'customize_register', array( $this, 'register' ) );
		add_action( 'customize_preview_init', array( $this, 'preview_script' ) );
	}

	/**
	 * Register all sections and settings.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	public function register( $wp_customize ) {
		$this->register_contact_section( $wp_customize );
		$this->register_costs_section( $wp_customize );
		$this->register_social_section( $wp_customize );
		$this->register_analytics_section( $wp_customize );
		$this->register_cqc_section( $wp_customize );
		$this->register_cvm_section( $wp_customize );
		$this->register_emergency_section( $wp_customize );
		$this->register_home_copy( $wp_customize );
	}

	/**
	 * Homepage content panel: every heading, paragraph and button label on the
	 * homepage, one section per band, in page order.
	 *
	 * Built from the registry in inc/home-content.php, so a string added there
	 * appears here without touching this class. Defaults are left empty in the
	 * control and shown as the placeholder: an empty field means "use the
	 * launch wording", which is what ccs_copy() returns.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_home_copy( $wp_customize ) {
		if ( ! function_exists( 'ccs_copy_fields' ) ) {
			return;
		}

		$wp_customize->add_panel( 'ccs_home_copy', array(
			'title'       => __( 'Homepage content', 'ccs-wp-theme' ),
			'description' => __( 'The words on the homepage, section by section from top to bottom. Leave a field empty to use the original wording, shown in grey.', 'ccs-wp-theme' ),
			'priority'    => 29,
		) );
		$wp_customize->add_panel( 'ccs_page_copy', array(
			'title'       => __( 'Page wording', 'ccs-wp-theme' ),
			'description' => __( 'Headings and short lines on the other pages that are part of the design rather than the page text. Leave a field empty to use the original wording, shown in grey.', 'ccs-wp-theme' ),
			'priority'    => 30,
		) );

		$priority = 10;
		foreach ( ccs_copy_sections() as $section_id => $section ) {
			$wp_customize->add_section( 'ccs_copy_' . $section_id, array(
				'title'       => $section['title'],
				'description' => $section['description'],
				'panel'       => 'pages' === $section['panel'] ? 'ccs_page_copy' : 'ccs_home_copy',
				'priority'    => $priority,
			) );
			$priority += 10;
		}

		foreach ( ccs_copy_fields() as $key => $field ) {
			$is_long = 'textarea' === $field['type'];

			$wp_customize->add_setting( 'ccs_copy_' . $key, array(
				'type'              => 'theme_mod',
				'capability'        => 'edit_theme_options',
				'default'           => '',
				'sanitize_callback' => $is_long ? 'sanitize_textarea_field' : 'sanitize_text_field',
			) );
			$wp_customize->add_control( 'ccs_copy_' . $key, array(
				'label'       => $field['label'],
				'section'     => 'ccs_copy_' . $field['section'],
				'type'        => $is_long ? 'textarea' : 'text',
				'input_attrs' => array( 'placeholder' => $field['default'] ),
			) );
		}
	}

	/**
	 * Care Costs section: the published rates, editable without a release.
	 *
	 * Defaults match the 1 Sept 2026 schedule exactly, so an existing install
	 * renders identically until someone deliberately changes a value.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_costs_section( $wp_customize ) {
		$wp_customize->add_section( 'ccs_costs', array(
			'title'       => __( 'Care Costs', 'ccs-wp-theme' ),
			'priority'    => 31,
			'description' => __( 'The headline rate shown on the homepage. Update these when the annual fee schedule changes — no code edit needed.', 'ccs-wp-theme' ),
		) );

		$wp_customize->add_setting( self::COST_FROM_RATE, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '£36.38',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::COST_FROM_RATE, array(
			'label'       => __( 'Lowest hourly rate', 'ccs-wp-theme' ),
			'description' => __( 'Include the currency symbol, e.g. £36.38', 'ccs-wp-theme' ),
			'section'     => 'ccs_costs',
			'type'        => 'text',
		) );

		$wp_customize->add_setting( self::COST_BASIS, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => __( 'Personal care, weekdays 7am–10pm', 'ccs-wp-theme' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::COST_BASIS, array(
			'label'       => __( 'What that rate covers', 'ccs-wp-theme' ),
			'description' => __( 'Shown beneath "From £… an hour", e.g. Personal care, weekdays 7am–10pm.', 'ccs-wp-theme' ),
			'section'     => 'ccs_costs',
			'type'        => 'text',
		) );

		$wp_customize->add_setting( self::COST_EFFECTIVE_FROM, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => __( 'Rates from 1 September 2026', 'ccs-wp-theme' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::COST_EFFECTIVE_FROM, array(
			'label'       => __( 'Effective from', 'ccs-wp-theme' ),
			'description' => __( 'Dating the rate is a trust signal — leave it filled in.', 'ccs-wp-theme' ),
			'section'     => 'ccs_costs',
			'type'        => 'text',
		) );

		/*
		 * The full fee schedule (Nov 2026): one line per rate, as
		 * "Card | Rate | Monday to Friday | Saturday and Sunday". The homepage
		 * shows one card per group with its rates beneath, so every published
		 * rate is on the page (client asked for a costs section modelled on
		 * helpinghandshomecare.co.uk's cost page).
		 */
		$wp_customize->add_setting( 'ccs_fee_schedule', array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => self::default_fee_schedule(),
			'sanitize_callback' => 'sanitize_textarea_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( 'ccs_fee_schedule', array(
			'label'       => __( 'Fee schedule', 'ccs-wp-theme' ),
			'description' => __( 'One rate per line: group | what it is | Monday to Friday | Saturday and Sunday. Lines with the same group share a card; the first line\'s weekday price is the card\'s "from" price. Put "night" in a rate\'s name for a fixed price per night.', 'ccs-wp-theme' ),
			'section'     => 'ccs_costs',
			'type'        => 'textarea',
			'rows'        => 10,
		) );

		// Bank holidays in the current fee year (page 2 of the fee schedule).
		$wp_customize->add_setting( 'ccs_bank_holidays', array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => self::default_bank_holidays(),
			'sanitize_callback' => 'sanitize_textarea_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( 'ccs_bank_holidays', array(
			'label'       => __( 'Bank holidays this fee year', 'ccs-wp-theme' ),
			'description' => __( 'One per line: date | name, e.g. "25 December 2026 | Christmas Day". Christmas Day, Boxing Day and New Year’s Day show as treble; the rest as double.', 'ccs-wp-theme' ),
			'section'     => 'ccs_costs',
			'type'        => 'textarea',
			'rows'        => 8,
		) );

		$wp_customize->add_setting( self::COST_EXTRAS, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => self::default_cost_extras(),
			'sanitize_callback' => 'sanitize_textarea_field',
			// No live-preview handler exists for this list, so refresh the preview.
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( self::COST_EXTRAS, array(
			'label'       => __( 'Additional charges', 'ccs-wp-theme' ),
			'description' => __( 'One charge per line: what it is, then | and the price, for example "Bank holidays | Double rate". These make the "no hidden fees" promise true, so keep them all listed.', 'ccs-wp-theme' ),
			'section'     => 'ccs_costs',
			'type'        => 'textarea',
			'rows'        => 6,
		) );
	}

	/**
	 * Default bank holidays: the dates printed on page 2 of the 1 September
	 * 2026 to 31 August 2027 fee schedule.
	 *
	 * @return string
	 */
	public static function default_bank_holidays() {
		return implode( "\n", array(
			'25 December 2026 | Christmas Day',
			'26 December 2026 | Boxing Day',
			'28 December 2026 | Boxing Day (substitute day)',
			'1 January 2027 | New Year’s Day',
			'26 March 2027 | Good Friday',
			'28 March 2027 | Easter Sunday',
			'29 March 2027 | Easter Monday',
			'3 May 2027 | Early May bank holiday',
			'31 May 2027 | Spring bank holiday',
			'30 August 2027 | Summer bank holiday',
		) );
	}

	/**
	 * Search Console code: the content of Google's verification tag only.
	 *
	 * @param string $value The whole tag or the code.
	 * @return string
	 */
	public static function sanitize_search_console_code( $value ) {
		$value = trim( (string) $value );
		// Accept the whole <meta> tag Google gives, keeping only its content.
		if ( preg_match( '/content=["\']([^"\']+)["\']/i', $value, $m ) ) {
			$value = $m[1];
		}
		return preg_replace( '/[^A-Za-z0-9_\-]/', '', $value );
	}

	/**
	 * Default fee schedule: the 1 September 2026 to 31 August 2027 rates
	 * (the client's "Care Services Fees 2026 - 2027", checked 10 Dec 2026),
	 * newline separated.
	 *
	 * @return string
	 */
	public static function default_fee_schedule() {
		return implode( "\n", array(
			'Help at home | 7am to 10pm | £36.38 | £43.31',
			'Help at home | 10pm to 7am | £42.16 | £51.54',
			'Complex care | 7am to 10pm | £40.43 | £48.51',
			'Complex care | 10pm to 7am | £46.20 | £53.13',
			'Nights | Sleep-in night | £242.49 | £242.49',
			'Nights | Complex sleep-in night | £287.74 | £307.82',
			'Nights | Waking night | £323.00 | £323.00',
			'Nights | Complex waking night | £323.00 | £350.92',
		) );
	}

	/**
	 * Default "what else you might be charged" list, newline separated.
	 *
	 * Kept as a method rather than a constant so the strings stay translatable.
	 *
	 * @return string
	 */
	public static function default_cost_extras() {
		return implode( "\n", array(
			__( 'Setting up your care package | £30, one-off', 'ccs-wp-theme' ),
			__( 'Bank holidays | Double rate', 'ccs-wp-theme' ),
			__( 'Christmas Day, Boxing Day, New Year’s Day and New Year’s Eve after 7pm | Treble rate', 'ccs-wp-theme' ),
			__( 'Escort visits, per mile | 50p, plus parking', 'ccs-wp-theme' ),
		) );
	}

	/**
	 * Contact Information section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_contact_section( $wp_customize ) {
		$wp_customize->add_section( 'ccs_contact', array(
			'title'    => __( 'Contact Information', 'ccs-wp-theme' ),
			'priority' => 30,
		) );

		$wp_customize->add_setting( self::PHONE, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '01622 809 881',
			'sanitize_callback' => array( $this, 'sanitize_phone' ),
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::PHONE, array(
			'label'   => __( 'Phone number', 'ccs-wp-theme' ),
			'section' => 'ccs_contact',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( self::CONTACT_EMAIL, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => 'office@continuitycareservices.co.uk',
			'sanitize_callback' => 'sanitize_email',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::CONTACT_EMAIL, array(
			'label'   => __( 'Email address', 'ccs-wp-theme' ),
			'section' => 'ccs_contact',
			'type'    => 'email',
		) );

		$wp_customize->add_setting( self::OFFICE_ADDRESS, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'sanitize_textarea_field',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::OFFICE_ADDRESS, array(
			'label'   => __( 'Office address', 'ccs-wp-theme' ),
			'section' => 'ccs_contact',
			'type'    => 'textarea',
			'rows'    => 3,
		) );

		$wp_customize->add_setting( self::OFFICE_HOURS, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => 'Mon–Fri 9am–5pm',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::OFFICE_HOURS, array(
			'label'   => __( 'Office hours', 'ccs-wp-theme' ),
			'section' => 'ccs_contact',
			'type'    => 'text',
		) );
	}

	/**
	 * Social Media section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_social_section( $wp_customize ) {
		$wp_customize->add_section( 'ccs_social', array(
			'title'    => __( 'Social Media', 'ccs-wp-theme' ),
			'priority' => 40,
		) );

		$wp_customize->add_setting( self::FACEBOOK_URL, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::FACEBOOK_URL, array(
			'label'   => __( 'Facebook URL', 'ccs-wp-theme' ),
			'section' => 'ccs_social',
			'type'    => 'url',
		) );

		$wp_customize->add_setting( self::LINKEDIN_URL, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::LINKEDIN_URL, array(
			'label'   => __( 'LinkedIn URL', 'ccs-wp-theme' ),
			'section' => 'ccs_social',
			'type'    => 'url',
		) );

		$wp_customize->add_setting( self::TWITTER_URL, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::TWITTER_URL, array(
			'label'   => __( 'Twitter / X URL', 'ccs-wp-theme' ),
			'section' => 'ccs_social',
			'type'    => 'url',
		) );
	}

	/**
	 * Analytics section (same theme mod keys as CCS_Analytics).
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_analytics_section( $wp_customize ) {
		$wp_customize->add_section( 'ccs_analytics', array(
			'title'       => __( 'Analytics', 'ccs-wp-theme' ),
			'description' => __( 'Tracking codes run on the front end only. Enable "Require cookie consent" and call ccsAnalytics.enableTracking() from your consent banner when the user accepts.', 'ccs-wp-theme' ),
			'priority'    => 160,
		) );

		$wp_customize->add_setting( self::GA4_ID, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( self::GA4_ID, array(
			'label'       => __( 'GA4 Measurement ID', 'ccs-wp-theme' ),
			'description' => __( 'e.g. G-XXXXXXXXXX', 'ccs-wp-theme' ),
			'section'     => 'ccs_analytics',
			'type'        => 'text',
			'input_attrs' => array( 'placeholder' => 'G-XXXXXXXXXX' ),
		) );

		$wp_customize->add_setting( self::GTM_ID, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( self::GTM_ID, array(
			'label'       => __( 'Google Tag Manager container ID', 'ccs-wp-theme' ),
			'description' => __( 'e.g. GTM-XXXXXXX. When set, GA4 is loaded through Tag Manager (set it up there) instead of from the GA4 ID above, and only after someone accepts analytics cookies.', 'ccs-wp-theme' ),
			'section'     => 'ccs_analytics',
			'type'        => 'text',
			'input_attrs' => array( 'placeholder' => 'GTM-XXXXXXX' ),
		) );

		$wp_customize->add_setting( self::FB_PIXEL_ID, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( self::FB_PIXEL_ID, array(
			'label'       => __( 'Facebook Pixel ID', 'ccs-wp-theme' ),
			'description' => __( 'Numeric ID from Events Manager.', 'ccs-wp-theme' ),
			'section'     => 'ccs_analytics',
			'type'        => 'text',
			'input_attrs' => array( 'placeholder' => '123456789012345' ),
		) );

		$wp_customize->add_setting( self::GADS_ID, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( self::GADS_ID, array(
			'label'       => __( 'Google Ads Conversion ID', 'ccs-wp-theme' ),
			'description' => __( 'e.g. AW-123456789', 'ccs-wp-theme' ),
			'section'     => 'ccs_analytics',
			'type'        => 'text',
			'input_attrs' => array( 'placeholder' => 'AW-123456789' ),
		) );

		$wp_customize->add_setting( self::GADS_LABEL, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( self::GADS_LABEL, array(
			'label'   => __( 'Google Ads Conversion Label', 'ccs-wp-theme' ),
			'section' => 'ccs_analytics',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( 'ccs_analytics_require_consent', array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			// On by default: UK law needs consent before analytics cookies are set.
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return ! empty( $value );
			},
		) );
		$wp_customize->add_control( 'ccs_analytics_require_consent', array(
			'label'       => __( 'Ask visitors before loading tracking', 'ccs-wp-theme' ),
			'description' => __( 'Shows a cookie choice bar and loads tracking only after someone accepts. Leave this on unless you have legal advice that you do not need consent.', 'ccs-wp-theme' ),
			'section'     => 'ccs_analytics',
			'type'        => 'checkbox',
		) );

		// Search Console ownership check (Nov 2026). A meta tag, no cookies, so it
		// is printed whatever the consent setting (ccs_print_search_console_tag()).
		$wp_customize->add_setting( 'ccs_search_console_verification', array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => array( __CLASS__, 'sanitize_search_console_code' ),
		) );
		$wp_customize->add_control( 'ccs_search_console_verification', array(
			'label'       => __( 'Google Search Console verification code', 'ccs-wp-theme' ),
			'description' => __( 'In Search Console choose "HTML tag" and paste the whole tag or just the code inside content="…". Then submit the sitemap: /wp-sitemap.xml', 'ccs-wp-theme' ),
			'section'     => 'ccs_analytics',
			'type'        => 'text',
		) );

		$wp_customize->add_setting( 'ccs_analytics_thank_you_page', array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'ccs_analytics_thank_you_page', array(
			'label'       => __( 'Thank you page (conversion)', 'ccs-wp-theme' ),
			'description' => __( 'Page slug, e.g. thank-you.', 'ccs-wp-theme' ),
			'section'     => 'ccs_analytics',
			'type'        => 'text',
			'input_attrs' => array( 'placeholder' => 'thank-you' ),
		) );
	}

	/**
	 * CQC Information section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_cqc_section( $wp_customize ) {
		$wp_customize->add_section( 'ccs_cqc', array(
			'title'    => __( 'CQC Information', 'ccs-wp-theme' ),
			'priority' => 50,
		) );

		$wp_customize->add_setting( self::CQC_REG_NUMBER, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::CQC_REG_NUMBER, array(
			'label'   => __( 'CQC Registration Number', 'ccs-wp-theme' ),
			'section' => 'ccs_cqc',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( self::CQC_RATING, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => array( $this, 'sanitize_cqc_rating' ),
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::CQC_RATING, array(
			'label'   => __( 'CQC Rating', 'ccs-wp-theme' ),
			'section' => 'ccs_cqc',
			'type'    => 'select',
			'choices' => array(
				''                    => __( '— Select —', 'ccs-wp-theme' ),
				'outstanding'         => __( 'Outstanding', 'ccs-wp-theme' ),
				'good'                 => __( 'Good', 'ccs-wp-theme' ),
				'requires-improvement' => __( 'Requires improvement', 'ccs-wp-theme' ),
				'inadequate'           => __( 'Inadequate', 'ccs-wp-theme' ),
			),
		) );

		// Shown beside the rating on the CQC page. Update after each inspection.
		$wp_customize->add_setting( 'ccs_cqc_rating_date', array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '6 December 2023',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'ccs_cqc_rating_date', array(
			'label'       => __( 'Date the rating was published', 'ccs-wp-theme' ),
			'description' => __( 'As shown on your CQC profile, e.g. 6 December 2023. Update this and the rating above after each inspection.', 'ccs-wp-theme' ),
			'section'     => 'ccs_cqc',
			'type'        => 'text',
		) );

		$wp_customize->add_setting( self::CQC_REPORT_URL, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::CQC_REPORT_URL, array(
			'label'       => __( 'CQC Report URL', 'ccs-wp-theme' ),
			'description' => __( 'Link to your CQC profile or latest report.', 'ccs-wp-theme' ),
			'section'     => 'ccs_cqc',
			'type'        => 'url',
		) );

		// Legacy: ccs_cqc_url used in header for CQC link (keep for backward compatibility; can point to same as report).
		$wp_customize->add_setting( self::CQC_URL, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => 'https://www.cqc.org.uk',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::CQC_URL, array(
			'label'   => __( 'CQC profile link (header)', 'ccs-wp-theme' ),
			'section' => 'ccs_cqc',
			'type'    => 'url',
		) );

		$wp_customize->add_setting( self::CQC_BADGE_URL, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::CQC_BADGE_URL, array(
			'label'   => __( 'CQC badge image URL', 'ccs-wp-theme' ),
			'section' => 'ccs_cqc',
			'type'    => 'url',
		) );

		$wp_customize->add_setting( self::CQC_WIDGET_DATA_ID, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '1-2624556588',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( self::CQC_WIDGET_DATA_ID, array(
			'label'       => __( 'CQC widget data-id', 'ccs-wp-theme' ),
			'description' => __( 'Used in the CQC rating widget on the homepage and CQC page. Leave empty to use default.', 'ccs-wp-theme' ),
			'section'     => 'ccs_cqc',
			'type'        => 'text',
			'input_attrs' => array( 'placeholder' => '1-2624556588' ),
		) );

		$wp_customize->add_setting( self::CQC_WIDGET_HIDE, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => false,
			'sanitize_callback' => function( $value ) {
				return ! empty( $value );
			},
		) );
		$wp_customize->add_control( self::CQC_WIDGET_HIDE, array(
			'label'   => __( 'Hide CQC rating widget', 'ccs-wp-theme' ),
			'section' => 'ccs_cqc',
			'type'    => 'checkbox',
		) );
	}

	/**
	 * CV Minder / Careers section (job portal embed).
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_cvm_section( $wp_customize ) {
		$wp_customize->add_section( 'ccs_cvm', array(
			'title'       => __( 'Careers – Job Portal (CV Minder)', 'ccs-wp-theme' ),
			'description' => __( 'Embed the CV Minder job portal on the Current Vacancies page.', 'ccs-wp-theme' ),
			'priority'    => 55,
		) );

		$wp_customize->add_setting( self::CVM_USE, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return ! empty( $value );
			},
		) );
		$wp_customize->add_control( self::CVM_USE, array(
			'label'   => __( 'Show CV Minder job portal on Current Vacancies page', 'ccs-wp-theme' ),
			'section' => 'ccs_cvm',
			'type'    => 'checkbox',
		) );

		$wp_customize->add_setting( self::CVM_IFRAME_SRC, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => 'https://cvminder.com/jobportal/index.php?gid=60&pk=2347289374823605326759060200713',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( self::CVM_IFRAME_SRC, array(
			'label'       => __( 'CV Minder iframe URL', 'ccs-wp-theme' ),
			'description' => __( 'Override the default job portal URL if you use a different CV Minder account.', 'ccs-wp-theme' ),
			'section'     => 'ccs_cvm',
			'type'        => 'url',
		) );
	}

	/**
	 * Emergency Banner section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_emergency_section( $wp_customize ) {
		$wp_customize->add_section( 'ccs_emergency', array(
			'title'    => __( 'Emergency Banner', 'ccs-wp-theme' ),
			'priority' => 60,
		) );

		$wp_customize->add_setting( self::EMERGENCY_ENABLED, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => false,
			'sanitize_callback' => function( $value ) {
				return ! empty( $value );
			},
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::EMERGENCY_ENABLED, array(
			'label'   => __( 'Show emergency banner', 'ccs-wp-theme' ),
			'section' => 'ccs_emergency',
			'type'    => 'checkbox',
		) );

		$wp_customize->add_setting( self::EMERGENCY_TEXT, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::EMERGENCY_TEXT, array(
			'label'   => __( 'Banner text', 'ccs-wp-theme' ),
			'section' => 'ccs_emergency',
			'type'    => 'textarea',
			'rows'    => 2,
		) );

		$wp_customize->add_setting( self::EMERGENCY_LINK, array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( self::EMERGENCY_LINK, array(
			'label'       => __( 'Banner link URL', 'ccs-wp-theme' ),
			'description' => __( 'Optional. Leave empty to use "Call now" with phone number only.', 'ccs-wp-theme' ),
			'section'     => 'ccs_emergency',
			'type'        => 'url',
		) );
	}

	/**
	 * Sanitize phone: allow digits, spaces, plus, hyphens, parentheses.
	 *
	 * @param string $value Raw value.
	 * @return string Sanitized value.
	 */
	public function sanitize_phone( $value ) {
		$value = sanitize_text_field( $value );
		return preg_replace( '/[^\d\s+\-()]/', '', $value ) ?: $value;
	}

	/**
	 * Sanitize CQC rating: must be one of allowed values.
	 *
	 * @param string $value Raw value.
	 * @return string Sanitized value.
	 */
	public function sanitize_cqc_rating( $value ) {
		$allowed = array( '', 'outstanding', 'good', 'requires-improvement', 'inadequate' );
		return in_array( $value, $allowed, true ) ? $value : '';
	}

	/**
	 * Enqueue preview script and pass list of postMessage setting IDs.
	 */
	public function preview_script() {
		wp_enqueue_script(
			'ccs-customizer-preview',
			THEME_URL . '/assets/js/customizer-preview.js',
			array( 'customize-preview' ),
			THEME_VERSION,
			true
		);
	}
}
