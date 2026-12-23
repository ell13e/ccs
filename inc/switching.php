<?php
/**
 * The "Switch to us" route: families moving their home care from another
 * provider.
 *
 * The header button used to drop these visitors on the general contact page,
 * which asks first-time questions (what type of care, how soon) and says
 * nothing about the thing on their mind: how to leave the current provider
 * without a gap in care. The route is now its own page
 * (page-templates/template-switch.php) with a short form that asks the
 * switching questions and is tagged as a switching enquiry in the inbox.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slug of the switching page.
 */
const CCS_SWITCH_SLUG = 'switch-to-us';

/**
 * URL for "Switch to us": a Customizer override if set, else the switching
 * page, else the contact page (so the button never 404s).
 *
 * @return string
 */
function ccs_switch_url() {
	$override = (string) get_theme_mod( 'ccs_switch_to_us_url', '' );
	if ( '' !== $override ) {
		return $override;
	}

	$page = get_page_by_path( CCS_SWITCH_SLUG );
	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}

	return function_exists( 'ccs_page_url' ) ? ccs_page_url( 'contact-us' ) : home_url( '/contact-us/' );
}

/**
 * Labels for the "when does your current care end?" answers. Shared by the
 * form and the handler, so the inbox shows words rather than codes.
 *
 * @return array<string,string>
 */
function ccs_switch_timing_options() {
	return array(
		'no-notice'  => __( 'I have not given notice yet', 'ccs-wp-theme' ),
		'two-weeks'  => __( 'Within the next two weeks', 'ccs-wp-theme' ),
		'later'      => __( 'In more than two weeks', 'ccs-wp-theme' ),
		'not-sure'   => __( 'Not sure', 'ccs-wp-theme' ),
	);
}

/**
 * The Switch to us intro as the page's search description: the page is built
 * from its template, so there is no body text to summarise (pre-launch audit,
 * Nov 2026). Answers the SEO code's ccs_seo_page_intro filter.
 *
 * @param string $intro   Intro found so far.
 * @param int    $post_id Page ID.
 * @return string
 */
function ccs_switch_seo_intro( $intro, $post_id ) {
	if ( '' !== trim( (string) $intro ) || 'page-templates/template-switch.php' !== get_page_template_slug( $post_id ) || ! function_exists( 'ccs_copy' ) ) {
		return $intro;
	}
	return (string) ccs_copy( 'switch_intro' );
}
add_filter( 'ccs_seo_page_intro', 'ccs_switch_seo_intro', 10, 2 );
