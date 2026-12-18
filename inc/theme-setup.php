<?php
/**
 * Theme setup: supports, menus, scripts, styles.
 *
 * @package CCS_WP_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sets up theme defaults and registers support for WordPress features.
 */
function ccs_theme_setup() {
	load_theme_textdomain( 'ccs-wp-theme', THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );
	add_theme_support( 'custom-logo', array(
		'height'      => 100,
		'width'       => 300,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );

	add_post_type_support( 'page', 'editor' );

	register_nav_menus( array(
		'primary'        => __( 'Primary Navigation', 'ccs-wp-theme' ),
		'careers'        => __( 'Careers Navigation', 'ccs-wp-theme' ),
		'footer'         => __( 'Footer Navigation', 'ccs-wp-theme' ),
		'footer_company' => __( 'Footer – Company', 'ccs-wp-theme' ),
		'footer_help'    => __( 'Footer – Help', 'ccs-wp-theme' ),
	) );
}
add_action( 'after_setup_theme', 'ccs_theme_setup' );

/**
 * Add design-system root class to body so typography and tokens apply site-wide.
 *
 * @param array $classes Body classes.
 * @return array
 */
function ccs_body_class_ds_root( $classes ) {
	$classes[] = 'ds-root';
	return $classes;
}
add_filter( 'body_class', 'ccs_body_class_ds_root', 10, 1 );

/**
 * Whether a post's featured image is big enough to fill a full-bleed hero.
 *
 * A full-bleed banner is about 1440px wide on a laptop. A 500–550px source
 * stretched across it was blurred even on ordinary screens (CCS/CLAUDE.md rule
 * 15), and the user's photo rule forbids upscaling. Below this width the hero
 * uses the inset variant instead (text on the tint band, the photo framed at a
 * size its own pixels can fill), so the page is never blurrier than its photo.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function ccs_hero_photo_fills_banner( $post_id ) {
	/*
	 * One header everywhere (Nov 2026). A design review found three header
	 * styles in use, and the dark full-bleed banner was the odd one: it cropped
	 * faces at the forehead and its text and the CQC card sat over them. Every
	 * page with a photo now uses the framed photo beside the heading (the
	 * "inset" header), whatever the photo's size. The full-bleed banner stays
	 * in the code behind this filter, off by default.
	 */
	if ( ! apply_filters( 'ccs_full_bleed_hero_enabled', false ) ) {
		return false;
	}
	$thumb = get_post_thumbnail_id( $post_id );
	if ( ! $thumb ) {
		return false;
	}
	$meta   = wp_get_attachment_metadata( $thumb );
	$width  = is_array( $meta ) && isset( $meta['width'] ) ? (int) $meta['width'] : 0;
	$height = is_array( $meta ) && isset( $meta['height'] ) ? (int) $meta['height'] : 0;
	/*
	 * Height matters as much as width: the banner is about 612px tall, so a
	 * wide but shallow strip (Care Guides' 1350×400) was blown up 1.5x to
	 * cover it, blurred on every screen despite passing the width test.
	 */
	/*
	 * Shape matters too. The banner is a wide strip (about 2.4:1), so a portrait
	 * photo keeps only a thin slice of itself: the CQC page's 1535x2048 portrait
	 * showed two foreheads under the menu. A photo taller than it is wide uses
	 * the inset frame instead, where it is cropped to 4:3 and stays readable.
	 */
	return $width >= (int) apply_filters( 'ccs_full_bleed_min_width', 1200 )
		&& $height >= (int) apply_filters( 'ccs_full_bleed_min_height', 600 )
		&& $width > $height;
}

/**
 * Pixel width at which an inset hero photo stops being sharp on a 2x screen:
 * the file's own width divided by 1.4. Printed as a CSS custom property, so the
 * frame never displays a photo larger than it can render cleanly.
 *
 * @param int $post_id Post ID.
 * @return int
 */
function ccs_hero_photo_max_width( $post_id ) {
	$meta   = wp_get_attachment_metadata( get_post_thumbnail_id( $post_id ) );
	$width  = is_array( $meta ) && isset( $meta['width'] ) ? (int) $meta['width'] : 0;
	$height = is_array( $meta ) && isset( $meta['height'] ) ? (int) $meta['height'] : 0;
	if ( ! $width || ! $height ) {
		return 0;
	}
	/*
	 * The frame is 4:3 and crops to cover, so both dimensions limit it: at width
	 * w the frame is 0.75w tall, and each needs 1.4 source pixels per CSS pixel.
	 */
	return (int) floor( min( $width / 1.4, $height / 1.05 ) );
}

/**
 * Whether a page opens with the full-bleed photo hero.
 *
 * Single source of truth, and it needs to be. Two separate places decide things
 * that must agree: template-parts/page-header.php picks the hero variant, and
 * ccs_body_class_photo_hero() below tells the header to go transparent with a
 * white logo and white nav. If those two ever disagree, the header paints white
 * text onto a light background and the whole thing disappears — which is
 * exactly the bug this theme has already shipped twice. They both call this.
 *
 * Policy pages are excluded: they are plain text documents with no featured
 * image and no business carrying a photo hero.
 *
 * @param int|null $post_id Page ID. Defaults to the current post.
 * @return bool
 */
function ccs_page_uses_photo_hero( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	if ( ! $post_id ) {
		return false;
	}

	$post = get_post( $post_id );

	if ( ! $post instanceof WP_Post ) {
		return false;
	}

	/**
	 * Filter the slugs that never receive a photo hero.
	 *
	 * @param array $slugs Excluded page slugs.
	 */
	$excluded = apply_filters(
		'ccs_photo_hero_excluded_slugs',
		array(
			'privacy-policy',
			'terms-and-conditions',
			'accessibility-statement',
			'cookies',
		)
	);

	if ( in_array( $post->post_name, $excluded, true ) ) {
		return false;
	}

	return has_post_thumbnail( $post_id ) && ccs_hero_photo_fills_banner( $post_id );
}

/**
 * Flag pages that open with a dark full-bleed photo directly under the header
 * (the homepage hero, or an inner page's page-hero--photo — see
 * template-parts/home/hero.php and template-parts/page-header.php) so the header
 * can start transparent over the photo and only pick up its usual blurred
 * background once .is-scrolled is added (assets/js/navigation.js).
 *
 * Uses get_queried_object_id() rather than get_the_ID(): body_class runs outside
 * the loop, where get_the_ID() is not dependable.
 *
 * @param array $classes Body classes.
 * @return array
 */
function ccs_body_class_photo_hero( $classes ) {
	/*
	 * is_singular( 'service' ) added alongside is_page(): single-service.php has
	 * its own hero markup (page-hero classes now, formerly a separate
	 * service-hero implementation — see assets/css/service-page.css), but it is
	 * a CPT singular, not a page, so this check never matched it before. The
	 * header stayed solid and dark-text even when the service hero itself had
	 * gone full-bleed and dark, because nothing told it to.
	 *
	 * Location posts are deliberately NOT included. single-location.php's
	 * featured-image slot is a map image, not a decorative photo — most
	 * location pages have no image at all and show a plain gradient "Map"
	 * placeholder there. Full-bleed-photo-behind-white-text is the wrong
	 * treatment for that content even where a map image exists.
	 */
	/*
	 * The front page is no longer included (Nov 2026): its hero is now two
	 * photos on a light ground, so the header keeps its dark text there.
	 */
	/*
	 * Retired (Nov 2026; client: "maybe we need a different header design as
	 * the contrast ratio gets worse the further across"). White nav over a
	 * photo is only legible where the photo is dark, and these photos are
	 * dark on the left and light on the right. The header is now solid white
	 * with dark text on every page and photo heroes start below it, so the
	 * class is no longer added. The header.css rules keyed on it stay inert.
	 */
	return $classes;
}
add_filter( 'body_class', 'ccs_body_class_photo_hero', 10, 1 );

/**
 * Repair rewrite rules generated before the permalink structure took effect.
 *
 * Sites activated before the ensure_permalinks() fix (inc/class-theme-activation.php)
 * have /%postname%/ saved but rules still built for the install default
 * (/%year%/%monthnum%/%day%/%postname%/), so a post URL and any unknown URL
 * match nothing, parse as the front page, and 301 to the homepage.
 *
 * Rebuilds the rules once per permalink structure, after the CPTs have
 * registered at default priority, and records it so it never runs again for
 * that structure. A soft flush, so no .htaccess write.
 */
function ccs_repair_stale_rewrite_rules() {
	$structure = (string) get_option( 'permalink_structure' );
	if ( '' === $structure || get_option( 'ccs_rewrite_rules_for' ) === $structure ) {
		return;
	}
	flush_rewrite_rules( false );
	update_option( 'ccs_rewrite_rules_for', $structure, false );
}
add_action( 'init', 'ccs_repair_stale_rewrite_rules', 99 );

/**
 * Use classic editor for pages (Visual/Code tabs).
 *
 * @param bool   $use_block_editor Whether to use the block editor.
 * @param string $post_type       Post type.
 * @return bool
 */
function ccs_use_classic_editor_for_pages( $use_block_editor, $post_type ) {
	if ( $post_type === 'page' ) {
		return false;
	}
	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post_type', 'ccs_use_classic_editor_for_pages', 10, 2 );

/**
 * Ensure custom logo has descriptive alt text for accessibility.
 * When the logo image has no alt, use the site name.
 *
 * @param string $html    Logo HTML.
 * @param int    $blog_id Blog ID.
 * @param int    $logo_id Attachment ID.
 * @return string
 */
function ccs_custom_logo_alt( $html, $blog_id, $logo_id ) {
	if ( ! $html || ! $logo_id ) {
		return $html;
	}
	$site_name = get_bloginfo( 'name' );
	if ( $site_name === '' ) {
		return $html;
	}
	$alt = get_post_meta( $logo_id, '_wp_attachment_image_alt', true );
	if ( is_string( $alt ) && trim( $alt ) !== '' ) {
		return $html;
	}
	$safe_name = esc_attr( $site_name );
	if ( preg_match( '/<img\s[^>]*\balt=""[^>]*>/i', $html ) ) {
		return preg_replace( '/(<img\s[^>]*)\balt=""([^>]*>)/i', '$1alt="' . $safe_name . '"$2', $html );
	}
	if ( preg_match( '/<img((?![^>]*\balt=)[^>]*)>/i', $html ) ) {
		return preg_replace( '/<img(\s+)([^>]*)>/i', '<img$1alt="' . $safe_name . '"$2>', $html );
	}
	return $html;
}
add_filter( 'get_custom_logo', 'ccs_custom_logo_alt', 10, 3 );

/**
 * Register meta boxes (Service, Location, Enquiry).
 * Must run on add_meta_boxes: add_meta_box() is only available in admin.
 */
function ccs_register_meta_boxes() {
	$service_meta_box = new CCS_Service_Meta_Box();
	$service_meta_box->register();
	$location_meta_box = new CCS_Location_Meta_Box();
	$location_meta_box->register();
	$enquiry_meta_box = new CCS_Enquiry_Meta_Box();
	$enquiry_meta_box->register();
}
add_action( 'add_meta_boxes', 'ccs_register_meta_boxes' );

/**
 * Register email notifications (admin enquiry, user confirmation, urgent Slack/SMS/on-call).
 */
function ccs_register_email_notifications() {
	new CCS_Email_Notifications();
}
add_action( 'init', 'ccs_register_email_notifications', 4 );

/**
 * Register front-end form handlers (enquiry, callback).
 */
function ccs_register_form_handlers() {
	new CCS_Form_Handlers();
}
add_action( 'init', 'ccs_register_form_handlers', 5 );

/**
 * Enqueue scripts and styles.
 */
function ccs_theme_scripts() {
	$theme_uri = THEME_URL;
	$version   = THEME_VERSION;

	wp_enqueue_style(
		'ccs-design-system',
		$theme_uri . '/assets/css/design-system.css',
		array(),
		$version
	);
	wp_enqueue_style(
		'ccs-components',
		$theme_uri . '/assets/css/components.css',
		array( 'ccs-design-system' ),
		$version
	);
	// Shared section components (cards, steps, closing card): used by the
	// homepage and the inner pages alike, so it loads everywhere.
	wp_enqueue_style(
		'ccs-sections',
		$theme_uri . '/assets/css/sections.css',
		array( 'ccs-design-system', 'ccs-components' ),
		$version
	);
	wp_enqueue_style(
		'ccs-header',
		$theme_uri . '/assets/css/header.css',
		array( 'ccs-design-system', 'ccs-components' ),
		$version
	);
	wp_enqueue_style(
		'ccs-footer',
		$theme_uri . '/assets/css/footer.css',
		array( 'ccs-design-system', 'ccs-components', 'ccs-header' ),
		$version
	);
	wp_enqueue_style(
		'ccs-responsive',
		$theme_uri . '/assets/css/responsive.css',
		array( 'ccs-design-system', 'ccs-components', 'ccs-header', 'ccs-footer' ),
		$version
	);
	wp_enqueue_style(
		'ccs-theme-style',
		get_stylesheet_uri(),
		array( 'ccs-design-system' ),
		$version
	);
	wp_style_add_data( 'ccs-theme-style', 'rtl', 'replace' );

	// Inner pages in the homepage's language (Nov 2026): the centred hero,
	// the strip lapping its foot, the numbered accordion and panels. One file
	// for every page but the homepage, which has its own.
	if ( ! is_page_template( 'page-templates/template-homepage.php' ) ) {
		wp_enqueue_style(
			'ccs-inner-pages',
			$theme_uri . '/assets/css/inner-pages.css',
			array( 'ccs-design-system', 'ccs-components', 'ccs-sections' ),
			$version
		);
		wp_enqueue_script(
			'ccs-inner-pages',
			$theme_uri . '/assets/js/inner-pages.js',
			array(),
			$version,
			true
		);
	}

	if ( is_page_template( 'page-templates/template-homepage.php' ) ) {
		wp_enqueue_style(
			'ccs-homepage',
			$theme_uri . '/assets/css/homepage.css',
			array( 'ccs-design-system', 'ccs-components', 'ccs-sections' ),
			$version
		);
	}

	if ( is_singular( 'service' ) ) {
		wp_enqueue_style(
			'ccs-service-page',
			$theme_uri . '/assets/css/service-page.css',
			array( 'ccs-design-system', 'ccs-components' ),
			$version
		);
	}

	if ( is_singular( 'location' ) || is_post_type_archive( 'location' ) ) {
		wp_enqueue_style(
			'ccs-location-page',
			$theme_uri . '/assets/css/location-page.css',
			array( 'ccs-design-system', 'ccs-components', 'ccs-sections' ),
			$version
		);
	}

	// The switching page reuses the contact form card and call card; the
	// referral page reuses the call card.
	if ( is_page_template( 'page-templates/template-contact.php' ) || is_page_template( 'page-templates/template-switch.php' ) || is_page( 'referral-information' ) ) {
		wp_enqueue_style(
			'ccs-contact-page',
			$theme_uri . '/assets/css/contact-page.css',
			array( 'ccs-design-system', 'ccs-components' ),
			$version
		);
	}

	// The weekly cost estimator, on the Costs and funding page only.
	if ( is_page_template( 'page-templates/template-costs.php' ) ) {
		wp_enqueue_script(
			'ccs-cost-estimator',
			$theme_uri . '/assets/js/cost-estimator.js',
			array(),
			$version,
			true
		);
	}

	if ( is_page_template( 'page-templates/template-current-vacancies.php' ) ) {
		wp_enqueue_style(
			'ccs-current-vacancies',
			$theme_uri . '/assets/css/current-vacancies.css',
			array( 'ccs-design-system', 'ccs-components' ),
			$version
		);
	}

	// Stepper (Getting started, the About journey) and the partner-logo
	// marquee's pause button (homepage), and the area pages' services row. One small file; without it both show as plain, complete content.
	if ( is_page_template( 'page-templates/template-homepage.php' ) || is_page_template( 'page-templates/template-getting-started.php' ) || is_page_template( 'page-templates/template-about.php' ) || is_page_template( 'page-templates/template-current-vacancies.php' ) || is_page( array( 'working-with-us', 'professional-development' ) ) || is_singular( 'service' ) || is_page_template( 'page-templates/template-care-guides.php' ) || is_singular( 'location' ) ) {
		wp_enqueue_script(
			'ccs-interactive',
			$theme_uri . '/assets/js/interactive.js',
			array(),
			$version,
			true
		);
	}

	wp_enqueue_script(
		'ccs-navigation',
		$theme_uri . '/assets/js/navigation.js',
		array(),
		$version,
		true
	);
	// Accessibility menu (template-parts/a11y-menu.php), on every page.
	wp_enqueue_script(
		'ccs-a11y-menu',
		$theme_uri . '/assets/js/a11y-menu.js',
		array(),
		$version,
		true
	);
	// Tiny, dependency-free, and a safe no-op on pages with no .video-embed —
	// cheaper to load everywhere than to thread a per-template conditional.
	wp_enqueue_script(
		'ccs-video-embed',
		$theme_uri . '/assets/js/video-embed.js',
		array(),
		$version,
		true
	);
	wp_localize_script(
		'ccs-navigation',
		'ccsNavigation',
		array(
			'openMenu'       => __( 'Open menu', 'ccs-wp-theme' ),
			'closeMenu'      => __( 'Close menu', 'ccs-wp-theme' ),
			'expandSubmenu'  => __( 'Expand submenu', 'ccs-wp-theme' ),
			'collapseSubmenu' => __( 'Collapse submenu', 'ccs-wp-theme' ),
			/* translators: %s: a menu section's name, e.g. "Our services". */
			'overview'       => __( '%s overview', 'ccs-wp-theme' ),
		)
	);

	if ( ! is_admin() ) {
		wp_enqueue_script(
			'ccs-form-handler',
			$theme_uri . '/assets/js/form-handler.js',
			array(),
			$version,
			true
		);
		wp_localize_script(
			'ccs-form-handler',
			'ccsFormHandler',
			array(
				'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
				'nonceEnquiry'  => wp_create_nonce( 'ccs_enquiry_form' ),
				'nonceCallback' => wp_create_nonce( 'ccs_callback_form' ),
				'failed'        => ccs_form_message( 'failed' ),
				'phone'         => ccs_get_contact_info()['phone'],
				'phoneLink'     => ccs_get_contact_info()['phone_link'],
			)
		);

		// Resource-download modal assets: only where a download can actually be triggered.
		if ( ! function_exists( 'ccs_needs_resource_downloads' ) || ccs_needs_resource_downloads() ) {
			wp_enqueue_style(
				'ccs-resource-download-modal',
				$theme_uri . '/assets/css/resource-download-modal.css',
				array( 'ccs-design-system', 'ccs-components' ),
				$version
			);
			wp_enqueue_script(
				'ccs-resource-download',
				$theme_uri . '/assets/js/resource-download.js',
				array(),
				$version,
				true
			);
			wp_localize_script(
				'ccs-resource-download',
				'ccsResourceDownload',
				array(
					'ajaxUrl' => admin_url( 'admin-ajax.php' ),
					'nonce'   => wp_create_nonce( 'ccs_resource_download' ),
				)
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'ccs_theme_scripts' );

/**
 * Defer non-critical scripts for better LCP (they run after HTML parse; no document.write).
 */
function ccs_defer_scripts( $tag, $handle, $src ) {
	$defer_handles = array( 'ccs-navigation', 'ccs-form-handler', 'ccs-resource-download' );
	if ( in_array( $handle, $defer_handles, true ) ) {
		return str_replace( ' src', ' defer src', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'ccs_defer_scripts', 10, 3 );

/**
 * Register admin dashboard widget (stats, chart, recent enquiries).
 */
function ccs_register_dashboard_widget() {
	if ( ! is_admin() ) {
		return;
	}
	new CCS_Dashboard_Widget();
}
add_action( 'init', 'ccs_register_dashboard_widget', 20 );

/**
 * Register enquiry list table customizations (columns, filters, bulk/row actions, export).
 */
function ccs_register_enquiry_manager() {
	if ( ! is_admin() ) {
		return;
	}
	new CCS_Enquiry_Manager();
}
add_action( 'init', 'ccs_register_enquiry_manager', 20 );

// SEO (titles, descriptions, schema, sitemap rules, redirects) lives in the
// CCS SEO plugin since Nov 2026; this site's details reach it from inc/seo-bridge.php.

/**
 * Native lazy loading for images (content, thumbnails, attachment images) with JS fallback for older browsers.
 */
function ccs_register_lazy_load() {
	if ( ! is_admin() ) {
		new CCS_Lazy_Load();
	}
}
add_action( 'init', 'ccs_register_lazy_load', 15 );

/**
 * Image optimisation: WebP generation on upload, WebP serving, max dimensions, custom sizes, responsive srcset.
 */
function ccs_register_image_optimization() {
	new CCS_Image_Optimization();
}
add_action( 'init', 'ccs_register_image_optimization', 10 );

/**
 * Cache control: Cache-Control, Expires, ETag, Vary; per-content durations; no-cache for logged-in/preview/search.
 */
function ccs_register_cache_control() {
	new CCS_Cache_Control();
}
add_action( 'init', 'ccs_register_cache_control', 10 );

/**
 * Security: HTTP security headers (X-Frame-Options, X-Content-Type-Options, Referrer-Policy) and optional security event logging.
 */
function ccs_register_security() {
	new CCS_Security();
}
add_action( 'init', 'ccs_register_security', 10 );

/**
 * Critical CSS: inline above-the-fold styles, defer rest with media="print" onload.
 */
function ccs_register_critical_css() {
	if ( ! is_admin() ) {
		new CCS_Critical_CSS();
	}
}
add_action( 'init', 'ccs_register_critical_css', 15 );

/**
 * Allow admins to clear stored critical CSS without WP-CLI (theme will fall back to assets/css/critical.css).
 * Visit: add_query_arg( 'ccs_clear_critical_css', '1', home_url( '/' ) ) with _wpnonce=wp_create_nonce( 'ccs_clear_critical_css' ).
 */
function ccs_handle_clear_critical_css() {
	if ( ! isset( $_GET['ccs_clear_critical_css'] ) || $_GET['ccs_clear_critical_css'] !== '1' ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'ccs_clear_critical_css' ) ) {
		return;
	}
	CCS_Critical_CSS::clear_stored_css();
	wp_safe_redirect( add_query_arg( 'ccs_critical_css_cleared', '1', admin_url() ) );
	exit;
}
add_action( 'init', 'ccs_handle_clear_critical_css', 5 );

/**
 * One-time admin notice after clearing stored critical CSS.
 */
function ccs_notice_critical_css_cleared() {
	if ( ! current_user_can( 'manage_options' ) || ! isset( $_GET['ccs_critical_css_cleared'] ) ) {
		return;
	}
	echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Stored critical CSS cleared. Theme is using assets/css/critical.css.', 'ccs-wp-theme' ) . '</p></div>';
}
add_action( 'admin_notices', 'ccs_notice_critical_css_cleared' );

/**
 * Analytics & conversion tracking (GA4, Facebook Pixel, Google Ads). Customizer runs in admin; tracking runs on front.
 */
function ccs_register_analytics() {
	new CCS_Analytics();
}
add_action( 'init', 'ccs_register_analytics', 20 );

/**
 * Theme Customizer: Contact, Social, Analytics, CQC, Emergency Banner.
 */
function ccs_register_theme_customizer() {
	new CCS_Theme_Customizer();
}
add_action( 'init', 'ccs_register_theme_customizer', 20 );

/**
 * Gutenberg blocks (Testimonial, CTA, FAQ).
 */
function ccs_register_blocks() {
	new CCS_Testimonial_Block();
	new CCS_CTA_Block();
	new CCS_FAQ_Block();
}
add_action( 'init', 'ccs_register_blocks', 20 );

/**
 * WCAG 2.1 AA accessibility checker (admin notices and checklist).
 */
function ccs_register_accessibility_checker() {
	if ( is_admin() ) {
		CCS_Accessibility_Checker::register();
	}
}
add_action( 'init', 'ccs_register_accessibility_checker', 25 );

/**
 * Version theme CSS/JS by file modification time, not THEME_VERSION.
 *
 * THEME_VERSION never changes, so an edited stylesheet kept its URL and
 * browsers painted fresh HTML with a cached copy (seen during the Nov 2026
 * homepage rebuild). With the file's mtime as ?ver, a changed file gets a new
 * URL. Applied here to every theme asset; plugin and core assets are left alone.
 *
 * @param string $src Asset URL as enqueued.
 * @return string URL with ?ver set to the file's mtime when it is a theme file.
 */
function ccs_version_theme_asset_by_mtime( $src ) {
	$theme_uri = get_template_directory_uri();
	$clean     = strtok( (string) $src, '?' );

	if ( ! is_string( $clean ) || strpos( $clean, $theme_uri ) !== 0 ) {
		return $src;
	}

	$path = get_template_directory() . substr( $clean, strlen( $theme_uri ) );
	if ( ! is_file( $path ) ) {
		return $src;
	}

	return add_query_arg( 'ver', (string) filemtime( $path ), $src );
}
add_filter( 'style_loader_src', 'ccs_version_theme_asset_by_mtime', 20 );
add_filter( 'script_loader_src', 'ccs_version_theme_asset_by_mtime', 20 );

/**
 * Strip comments and spare whitespace from CSS, changing nothing else.
 *
 * The stylesheets carry long design notes, which made them about twice the
 * size of their rules. Only comments go and runs of whitespace become one
 * space (none beside { } or ;); quoted strings are left exactly as written,
 * so selectors, values and content are unchanged. A comment that starts
 * with /*! is kept.
 *
 * @param string $css Stylesheet text.
 * @return string
 */
function ccs_minify_css( $css ) {
	$css = (string) $css;
	$out = preg_replace_callback(
		'~("(?:[^"\\\\\n]|\\\\.)*"|\'(?:[^\'\\\\\n]|\\\\.)*\')|(/\*.*?\*/)|(\s+)~s',
		static function ( $m ) {
			if ( '' !== $m[1] ) {
				return $m[1];
			}
			if ( isset( $m[2] ) && '' !== $m[2] ) {
				return 0 === strpos( $m[2], '/*!' ) ? $m[2] : ' ';
			}
			return ' ';
		},
		$css
	);
	if ( null === $out ) {
		return $css;
	}
	$parts = preg_split( '~("(?:[^"\\\\\n]|\\\\.)*"|\'(?:[^\'\\\\\n]|\\\\.)*\')~', $out, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( false === $parts ) {
		return $css;
	}
	foreach ( $parts as $i => $part ) {
		if ( 0 === $i % 2 ) {
			$part        = preg_replace( '~ {2,}~', ' ', $part );
			$parts[ $i ] = preg_replace( '~ ?([{};]) ?~', '$1', $part );
		}
	}
	return trim( implode( '', $parts ) ) . "\n";
}

/**
 * Serve a minified copy of each theme stylesheet (Nov 2026).
 *
 * Phones waited on about 340KB of stylesheets before drawing anything, half
 * of it comments. The first request for a stylesheet writes a minified copy
 * to uploads/ccs-css/, named after a hash of the source file's path, date and
 * size, so an edited stylesheet gets a fresh copy at a new address and a
 * stale one is never served. Relative url()s are rewritten from the site
 * root, since the copy lives elsewhere. If uploads cannot be written, the
 * original is used.
 *
 * Both the copy's address and the url()s inside it are root-relative
 * (/wp-content/...), never http://host/... (Nov 2026: on a Local Live Link
 * the page is https but these kept the Mac's http address, so browsers
 * blocked every stylesheet and the site showed unstyled). Root-relative
 * works on any host and scheme: the preview, a Live Link, the live domain.
 * Off when SCRIPT_DEBUG is on, or through the ccs_minify_css filter.
 *
 * @param string $src Stylesheet URL as enqueued (after ccs_version_theme_asset_by_mtime).
 * @return string
 */
function ccs_minified_style_src( $src ) {
	if ( ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) || ! apply_filters( 'ccs_minify_css', true ) ) {
		return $src;
	}
	$theme_uri = get_template_directory_uri();
	$clean     = strtok( (string) $src, '?' );
	if ( ! is_string( $clean ) || 0 !== strpos( $clean, $theme_uri . '/assets/css/' ) || '.css' !== substr( $clean, -4 ) ) {
		return $src;
	}
	$path = get_template_directory() . substr( $clean, strlen( $theme_uri ) );
	if ( ! is_file( $path ) ) {
		return $src;
	}

	$uploads = wp_upload_dir( null, false );
	if ( ! empty( $uploads['error'] ) ) {
		return $src;
	}
	$name = basename( $path, '.css' );
	// "|rel" retires copies written with full http:// addresses inside.
	$hash = substr( md5( $path . '|' . filemtime( $path ) . '|' . filesize( $path ) . '|rel' ), 0, 10 );
	$dir  = trailingslashit( $uploads['basedir'] ) . 'ccs-css';
	$file = $dir . '/' . $name . '.' . $hash . '.css';
	$url  = wp_make_link_relative( trailingslashit( $uploads['baseurl'] ) . 'ccs-css/' . $name . '.' . $hash . '.css' );

	if ( ! is_file( $file ) ) {
		if ( ! wp_mkdir_p( $dir ) ) {
			return $src;
		}
		$css = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a theme file.
		if ( false === $css ) {
			return $src;
		}
		$base = trailingslashit( wp_make_link_relative( dirname( $clean ) ) );
		$css  = preg_replace_callback(
			'~url\(\s*([\'"]?)(?![\'"]?(?:data:|https?:|/|#))([^\'")]+)\1\s*\)~i',
			static function ( $m ) use ( $base ) {
				$abs = $base . $m[2];
				while ( preg_match( '~/[^/]+/\.\./~', $abs ) ) {
					$abs = preg_replace( '~/[^/]+/\.\./~', '/', $abs, 1 );
				}
				return 'url("' . $abs . '")';
			},
			$css
		);
		// Older copies of this stylesheet are no longer referenced.
		foreach ( (array) glob( $dir . '/' . $name . '.*.css' ) as $old ) {
			wp_delete_file( $old );
		}
		$tmp = $file . '.' . wp_generate_password( 6, false ) . '.tmp';
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- a cache file in uploads.
		if ( false === file_put_contents( $tmp, ccs_minify_css( $css ) ) || ! rename( $tmp, $file ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename
			wp_delete_file( $tmp );
			return $src;
		}
	}
	return $url;
}
add_filter( 'style_loader_src', 'ccs_minified_style_src', 30 );

/**
 * Drop WordPress's emoji script and styles. Every browser the site supports
 * draws emoji itself, and the script's test starts a worker that the site's
 * Content-Security-Policy blocks, which logged an error on every page.
 *
 * @return void
 */
function ccs_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'ccs_disable_emoji' );

/**
 * Apply saved accessibility choices before the page draws (Dec 2026), so
 * nothing jumps when the menu's script loads at the foot of the page.
 * Inline, a few bytes; the CSP allows inline scripts (inc/class-security.php).
 *
 * @return void
 */
function ccs_a11y_early() {
	echo "<script>try{var p=JSON.parse(localStorage.getItem('ccs-a11y')||'{}')||{},c=document.documentElement.classList;if(p.size==='lg'||p.size==='xl'){c.add('a11y-size-'+p.size);}['font','spacing','links','still'].forEach(function(o){if(p[o]){c.add('a11y-'+o);}});}catch(e){}</script>\n";
}
add_action( 'wp_head', 'ccs_a11y_early', 1 );
