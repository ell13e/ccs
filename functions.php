<?php
/**
 * Kent Care Provider – Theme functions and loader
 *
 * @package CCS_WP_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme constants.
 */
define( 'THEME_VERSION', '1.0.0' );
define( 'THEME_DIR', get_template_directory() );
define( 'THEME_URL', get_template_directory_uri() );

/**
 * Autoloader: load classes from inc/ and inc/* using WordPress naming
 * (Class_Name → class-class-name.php).
 */
require_once THEME_DIR . '/inc/class-autoloader.php';
CCS_Autoloader::register();

/**
 * Custom post types (Services, Locations, Enquiries, Testimonials).
 */
new CCS_Register_Post_Types();

/**
 * Custom taxonomies (Service Category, Condition, Location Areas).
 */
new CCS_Register_Taxonomies();

/**
 * Theme setup (supports, menus, enqueue).
 */
require_once THEME_DIR . '/inc/theme-setup.php';

/**
 * Header and footer helpers (contact info, footer fallback menus).
 */
require_once THEME_DIR . '/inc/header-footer-helpers.php';
require_once THEME_DIR . '/inc/team.php';
require_once THEME_DIR . '/inc/icons.php';
require_once THEME_DIR . '/inc/auto-dark.php';
require_once THEME_DIR . '/inc/seasonal-snow.php';
require_once THEME_DIR . '/inc/theme-images.php';
require_once THEME_DIR . '/inc/home-content.php';
require_once THEME_DIR . '/inc/switching.php';
require_once THEME_DIR . '/inc/costs-page.php';
require_once THEME_DIR . '/inc/menu-update.php';
require_once THEME_DIR . '/inc/services-2026-11b.php';
require_once THEME_DIR . '/inc/services-2026-11c.php';
require_once THEME_DIR . '/inc/service-guides.php';
require_once THEME_DIR . '/inc/service-copy.php';
require_once THEME_DIR . '/inc/locations-2026-11.php';
require_once THEME_DIR . '/inc/location-services.php';
require_once THEME_DIR . '/inc/area-local-support.php';
require_once THEME_DIR . '/inc/articles-2026-11.php';
require_once THEME_DIR . '/inc/article-keelie-2026-11.php';
require_once THEME_DIR . '/inc/care-finder.php';
require_once THEME_DIR . '/inc/care-finder-email.php';
require_once THEME_DIR . '/inc/care-finder-followups.php';
require_once THEME_DIR . '/inc/care-chat.php';
require_once THEME_DIR . '/inc/care-guide-bold.php';
require_once THEME_DIR . '/inc/care-guide-pages.php';
require_once THEME_DIR . '/inc/care-guide-sheets.php';
require_once THEME_DIR . '/inc/care-guide-booklets.php';
require_once THEME_DIR . '/inc/internal-links.php';
require_once THEME_DIR . '/inc/forms.php';
require_once THEME_DIR . '/inc/content-updates.php';
require_once THEME_DIR . '/inc/old-site-redirects.php';
require_once THEME_DIR . '/inc/seo-bridge.php';
require_once THEME_DIR . '/inc/coming-soon.php';
require_once THEME_DIR . '/inc/care-guides-off.php';
require_once THEME_DIR . '/inc/content-sections.php';

/**
 * News display helpers (reading time, primary category, related posts).
 */
require_once THEME_DIR . '/inc/news-helpers.php';

/**
 * Block patterns (CCS Patterns category).
 */
require_once THEME_DIR . '/inc/block-patterns.php';

/**
 * Resource downloads: CPT ccs_resource, taxonomy, download table, metaboxes (care guides).
 */
require_once THEME_DIR . '/inc/resource-downloads.php';

/**
 * Resource download: AJAX request handler, email delivery, token-based download URL.
 */
require_once THEME_DIR . '/inc/resource-download-ajax.php';

/**
 * Theme activation: demo pages, services, menus, Reading, permalinks. Idempotent; handles Reset Demo Content.
 */
new CCS_Theme_Activation();

/**
 * Appearance → CCS Theme Setup: welcome message, quick start checklist, theme info, Reset Demo Content, server requirements.
 */
new CCS_Welcome_Screen();

/**
 * Appearance → Care finder map: the care finder's questions drawn as a tree,
 * worked out from the live questions (inc/care-finder.php).
 */
if ( is_admin() ) {
	require_once THEME_DIR . '/inc/admin/class-care-finder-map.php';
	new CCS_Care_Finder_Map();
}

// The old consultation form (shortcode [ccs_consultation_form], list
// "Consultation Enquiries") was removed in Nov 2026: no page showed it, and
// every form on the site saves to Enquiries (inc/api/class-ccs-form-handlers.php).
// Old entries are moved across by ccs_merge_consultation_enquiries_2026_11().

/**
 * WP-CLI: wp ccs regenerate-critical-css (only when running via WP-CLI).
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once THEME_DIR . '/inc/cli/class-ccs-critical-css-command.php';
}
