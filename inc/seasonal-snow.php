<?php
/**
 * December snow across the site (client, 30 Nov 2026: first the homepage
 * hero, then "across the site").
 *
 * Loads assets/js/snow.js and assets/css/snow.css on every page in December
 * only (site time zone), unless switched off in Appearance > Customise > Seasonal touches.
 * The script does the rest: snow in front of the page but under the header,
 * none for reduced motion, and "Less snow" and "Pause snow" buttons on every page.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Preview outside December, for someone who can change the theme: add
 * ?snow=preview to any page's address (client, 30 Nov 2026: "I can't see
 * it", the day before it starts). Visitors never get it.
 *
 * @return bool
 */
function ccs_snow_preview() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only display switch.
	return isset( $_GET['snow'] ) && 'preview' === $_GET['snow'] && current_user_can( 'edit_theme_options' );
}

/**
 * Whether snow is shown today.
 *
 * @return bool
 */
function ccs_snow_active() {
	$on = ! is_admin()
		&& ( '12' === wp_date( 'n' ) || ccs_snow_preview() )
		&& (bool) get_theme_mod( 'ccs_snow', true );
	/**
	 * Filters whether the homepage shows December snow.
	 *
	 * @param bool $on Whether it's on.
	 */
	return (bool) apply_filters( 'ccs_snow_enabled', $on );
}

/**
 * Load the snow script when it's on.
 */
function ccs_snow_enqueue() {
	if ( ! ccs_snow_active() ) {
		return;
	}
	$css = get_template_directory() . '/assets/css/snow.css';
	wp_enqueue_style(
		'ccs-snow',
		get_template_directory_uri() . '/assets/css/snow.css',
		array(),
		file_exists( $css ) ? (string) filemtime( $css ) : wp_get_theme()->get( 'Version' )
	);
	$file = get_template_directory() . '/assets/js/snow.js';
	wp_enqueue_script(
		'ccs-snow',
		get_template_directory_uri() . '/assets/js/snow.js',
		array(),
		file_exists( $file ) ? (string) filemtime( $file ) : wp_get_theme()->get( 'Version' ),
		true
	);
	wp_localize_script(
		'ccs-snow',
		'ccsSnow',
		array(
			'stop'    => __( 'Pause snow', 'ccs-wp-theme' ),
			'show'    => __( 'Bring the snow back', 'ccs-wp-theme' ),
			'less'    => __( 'Less snow', 'ccs-wp-theme' ),
			'more'    => __( 'More snow', 'ccs-wp-theme' ),
			'preview' => ccs_snow_preview(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ccs_snow_enqueue', 20 );

/**
 * The on/off switch, so the snow can be turned off without code.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function ccs_snow_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'ccs_seasonal',
		array(
			'title'       => __( 'Seasonal touches', 'ccs-wp-theme' ),
			'description' => __( 'Snow across the site during December. It never shows for visitors whose device asks for reduced motion, and anyone can make it lighter or pause it with the "Less snow" and "Pause snow" buttons.', 'ccs-wp-theme' ),
			'priority'    => 160,
		)
	);
	$wp_customize->add_setting(
		'ccs_snow',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'ccs_snow',
		array(
			'section' => 'ccs_seasonal',
			'label'   => __( 'Show snow across the site in December', 'ccs-wp-theme' ),
			'type'    => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'ccs_snow_customizer' );
