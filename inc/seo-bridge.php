<?php
/**
 * This site's details for the CCS SEO plugin (Nov 2026).
 *
 * The SEO code moved out of the theme into its own plugin (ccs-seo), which
 * works on any site. Everything specific to Continuity of Care Services is
 * handed to it here, through the plugin's filters: contact details and CQC
 * rating from the Customizer, the service and area page wording, the schema
 * for services, areas and the FAQ page, and the old website's redirects.
 * Nothing here runs unless the plugin asks; without the plugin the theme
 * shows WordPress's own titles and nothing else (and says so in the admin).
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const CCS_SEO_PLUGIN = 'ccs-seo/ccs-seo.php';

/** County added to service titles ("Complex care in Kent"). */
const CCS_SEO_COUNTY = 'Kent';

// -----------------------------------------------------------------------------
// The plugin itself: switched on with the theme, and missed if it isn't there.
// -----------------------------------------------------------------------------

/**
 * Switch the plugin on if it's installed but not active. Runs once from the
 * theme's setup and the one-time updates, never against a site owner who
 * turned it off afterwards.
 *
 * @return bool Whether it is now active.
 */
function ccs_activate_seo_plugin() {
	if ( ! function_exists( 'activate_plugin' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	if ( is_plugin_active( CCS_SEO_PLUGIN ) ) {
		return true;
	}
	if ( ! file_exists( WP_PLUGIN_DIR . '/' . CCS_SEO_PLUGIN ) ) {
		return false;
	}
	return null === activate_plugin( CCS_SEO_PLUGIN );
}

/**
 * One-time update: switch the plugin on for a site that already runs the theme.
 */
function ccs_activate_seo_plugin_2026_11() {
	if ( get_option( 'ccs_activate_seo_plugin_2026_11' ) ) {
		return;
	}
	// Retry on later visits until the plugin has been uploaded.
	if ( ccs_activate_seo_plugin() ) {
		update_option( 'ccs_activate_seo_plugin_2026_11', '1', false );
	}
}

/**
 * Warn in the admin when the plugin isn't running: without it the site has
 * no descriptions, sharing tags, schema or old-site redirects.
 */
function ccs_seo_plugin_missing_notice() {
	if ( function_exists( 'ccs_seo_setting' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-error"><p><strong>' . esc_html__( 'The CCS SEO plugin is not active.', 'ccs-wp-theme' ) . '</strong> ' .
		esc_html__( 'Without it the site has no page descriptions, sharing previews, search engine data or redirects from the old website. Install and activate it under Plugins.', 'ccs-wp-theme' ) . '</p></div>';
}
add_action( 'admin_notices', 'ccs_seo_plugin_missing_notice' );

// -----------------------------------------------------------------------------
// Settings defaults: the Customizer values the theme already collects.
// -----------------------------------------------------------------------------

/**
 * Default for a plugin setting, from this site's Customizer.
 *
 * @param mixed  $default Plugin's built-in default.
 * @param string $key     Setting key.
 * @return mixed
 */
function ccs_seo_bridge_setting_default( $default, $key ) {
	$address = trim( (string) get_theme_mod( 'ccs_contact_address', '' ) );
	switch ( $key ) {
		case 'org_legal_name':
			// Companies House: CONTINUITY OF CARE SERVICES LIMITED, 09440482.
			return 'Continuity of Care Services Limited';
		case 'org_alternate_name':
			// The short name the site itself uses ("Care Manager at CCS").
			return 'CCS';
		case 'org_company_number':
			// Companies House: CONTINUITY OF CARE SERVICES LIMITED, checked 27 Nov 2026.
			return '09440482';
		case 'org_founding_date':
			// 2016, confirmed by the client on 27 Nov 2026, as the About page timeline
			// says ("2016 | Where it began"). Companies House shows the company was
			// incorporated on 16 Feb 2015; the year the business gives is used.
			return '2016';
		case 'org_type':
			// MedicalBusiness ("health or care provider"), the client's choice on
			// 27 Nov 2026: a real schema.org type (health-lifesci section, a kind of
			// LocalBusiness). "HomeHealthCareService", used before, isn't a
			// schema.org type at all (schema.org returns 404), so it was dropped.
			return 'MedicalBusiness';
		case 'llms_summary':
			// The site's own wording (homepage description and hero), nothing new.
			return 'Home care for children and adults in Maidstone and across Kent, from a small, matched team of carers. Continuity of Care Services is regulated by the Care Quality Commission (CQC).';
		case 'category_pages':
			// Hidden until there are more articles (client's yes, 23 Dec 2026): "From
			// the team" repeats 6 of the News page's 7, and "News" has one. The
			// switch in SEO > Settings turns them back on.
			return 'off';
		case 'separator':
			return '|';
		case 'phone':
			$phone = trim( (string) get_theme_mod( 'ccs_phone', '' ) );
			return '' !== $phone ? $phone : '+44 1622 809881';
		case 'email':
			// The address the site shows (Customizer, else the office address).
			return function_exists( 'ccs_contact_email' ) ? (string) ccs_contact_email() : trim( (string) get_theme_mod( 'ccs_contact_email', '' ) );
		case 'address_street':
			// The Customizer address is free text, so it all goes in as the street.
			return '' !== $address ? (string) preg_replace( '/\s*\R\s*/u', ', ', $address ) : 'The Maidstone Studios, New Cut Road';
		case 'address_locality':
			return 'Maidstone';
		case 'address_region':
			return 'Kent';
		case 'address_postcode':
			return '' !== $address ? '' : 'ME14 5NZ';
		case 'address_country':
			return 'GB';
		case 'hours':
			// Same default the header and contact page show.
			return trim( (string) get_theme_mod( 'ccs_office_hours', 'Mon–Fri 9am–5pm' ) );
		case 'social_profiles':
			return implode( "\n", ccs_seo_bridge_profiles() );
		case 'share_image':
			return absint( get_theme_mod( 'ccs_share_image', 0 ) );
		case 'google_verification':
			return (string) get_theme_mod( 'ccs_search_console_verification', '' );
		case 'contact_page':
			$pages = get_pages(
				array(
					'meta_key'   => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value' => 'page-templates/template-contact.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
					'number'     => 1,
				)
			);
			return $pages ? (int) $pages[0]->ID : 0;
	}
	return $default;
}
add_filter( 'ccs_seo_setting_default', 'ccs_seo_bridge_setting_default', 10, 2 );

/**
 * Profiles elsewhere: the known ones, replaced by any the Customizer has for
 * the same network, plus the CQC report.
 *
 * @return string[]
 */
function ccs_seo_bridge_profiles() {
	// The profiles the old website linked to (checked 27 Nov 2026).
	$social = array(
		'https://www.facebook.com/continuityofcareservices',
		'https://www.instagram.com/continuityofcareservices',
		'https://www.linkedin.com/company/continuitycareservices',
	);
	foreach ( array( 'ccs_facebook_url', 'ccs_linkedin_url', 'ccs_twitter_url' ) as $mod ) {
		$link = trim( (string) get_theme_mod( $mod, '' ) );
		if ( '' === $link ) {
			continue;
		}
		$host   = strtolower( (string) wp_parse_url( $link, PHP_URL_HOST ) );
		$social = array_values(
			array_filter(
				$social,
				static function ( $existing ) use ( $host ) {
					return '' === $host || false === strpos( strtolower( $existing ), str_replace( 'www.', '', $host ) );
				}
			)
		);
		$social[] = esc_url_raw( $link );
	}
	// The CQC listing: the regulator's page about this service (the same link the site's CQC sections use).
	$social[]   = esc_url_raw( (string) get_theme_mod( 'ccs_cqc_url', 'https://www.cqc.org.uk/location/1-2624556588' ) );
	$cqc_report = trim( (string) get_theme_mod( 'ccs_cqc_report_url', '' ) );
	if ( '' !== $cqc_report ) {
		$social[] = esc_url_raw( $cqc_report );
	}
	return array_values( array_unique( array_filter( $social ) ) );
}

// -----------------------------------------------------------------------------
// Titles and descriptions for services and areas.
// -----------------------------------------------------------------------------

/**
 * Services keep their SEO fields in the Service details box, so they don't get a second one.
 *
 * @param string[] $types Post types.
 * @return string[]
 */
function ccs_seo_bridge_box_types( $types ) {
	return array_values( array_diff( $types, array( 'service' ) ) );
}
add_filter( 'ccs_seo_box_post_types', 'ccs_seo_bridge_box_types' );

/**
 * Service titles: their own SEO title, else "[Service] in Kent", since people
 * search for care with a place in it. Area titles: "Home Care in [Town], [County]".
 *
 * @param string  $title Post title.
 * @param WP_Post $post  Post.
 * @return string
 */
function ccs_seo_bridge_title( $title, $post ) {
	if ( 'service' === $post->post_type ) {
		$custom = get_post_meta( $post->ID, 'service_seo_title', true );
		if ( is_string( $custom ) && '' !== trim( $custom ) ) {
			return trim( $custom );
		}
		if ( '' === $title || false !== stripos( $title, CCS_SEO_COUNTY ) ) {
			return $title;
		}
		return $title . ' in ' . CCS_SEO_COUNTY;
	}
	if ( 'location' === $post->post_type ) {
		$town   = get_post_meta( $post->ID, 'location_town', true );
		$county = get_post_meta( $post->ID, 'location_county', true );
		$town   = is_string( $town ) && '' !== trim( $town ) ? trim( $town ) : get_the_title( $post->ID );
		$county = is_string( $county ) && '' !== trim( $county ) ? trim( $county ) : CCS_SEO_COUNTY;
		/* translators: 1: town name, 2: county name */
		return sprintf( __( 'Home Care in %1$s, %2$s', 'ccs-wp-theme' ), $town, $county );
	}
	return $title;
}
add_filter( 'ccs_seo_title_part', 'ccs_seo_bridge_title', 10, 2 );

/**
 * A service's description lives in its Service details box.
 *
 * @param string  $desc Description from the SEO box.
 * @param WP_Post $post Post.
 * @return string
 */
function ccs_seo_bridge_custom_description( $desc, $post ) {
	return 'service' === $post->post_type ? (string) get_post_meta( $post->ID, 'service_meta_description', true ) : $desc;
}
add_filter( 'ccs_seo_custom_description', 'ccs_seo_bridge_custom_description', 10, 2 );

/**
 * A service's short description comes before its excerpt and body text.
 *
 * @param string  $text '' by default.
 * @param WP_Post $post Post.
 * @return string
 */
function ccs_seo_bridge_description_source( $text, $post ) {
	if ( 'service' !== $post->post_type ) {
		return $text;
	}
	$short = get_post_meta( $post->ID, 'service_short_description', true );
	return is_string( $short ) ? trim( $short ) : $text;
}
add_filter( 'ccs_seo_description_source', 'ccs_seo_bridge_description_source', 10, 2 );

/**
 * Area descriptions start with the place: "Maidstone, Kent – …".
 *
 * @param string  $text Description.
 * @param WP_Post $post Post.
 * @return string
 */
function ccs_seo_bridge_auto_description( $text, $post ) {
	if ( 'location' !== $post->post_type ) {
		return $text;
	}
	$town   = get_post_meta( $post->ID, 'location_town', true );
	$county = get_post_meta( $post->ID, 'location_county', true );
	if ( $town || $county ) {
		$loc  = implode( ', ', array_filter( array( trim( (string) $town ), trim( (string) $county ) ) ) );
		$text = $loc . ' – ' . $text;
	}
	return $text;
}
add_filter( 'ccs_seo_auto_description', 'ccs_seo_bridge_auto_description', 10, 2 );

/**
 * A page's banner intro (ccs_page_intro). inc/switching.php adds the Switch page's.
 *
 * @param string $intro   Intro.
 * @param int    $post_id Page ID.
 * @return string
 */
function ccs_seo_bridge_page_intro( $intro, $post_id ) {
	if ( '' !== trim( (string) $intro ) || ! $post_id ) {
		return $intro;
	}
	$meta = get_post_meta( $post_id, 'ccs_page_intro', true );
	return is_string( $meta ) ? $meta : '';
}
add_filter( 'ccs_seo_page_intro', 'ccs_seo_bridge_page_intro', 5, 2 );

/**
 * Descriptions for the News page and topic pages that have none of their own.
 *
 * @param string $desc    Default.
 * @param string $context 'home' or the taxonomy.
 * @param string $name    Term name.
 * @return string
 */
function ccs_seo_bridge_archive_description( $desc, $context, $name ) {
	if ( 'home' === $context ) {
		return __( 'News and stories from the Continuity of Care Services team, home care in Maidstone and across Kent.', 'ccs-wp-theme' );
	}
	if ( 'category' === $context ) {
		/* translators: %s: topic name. */
		return sprintf( __( '%s: articles from Continuity of Care Services, home care in Maidstone and across Kent.', 'ccs-wp-theme' ), $name );
	}
	// The Areas page (23 Dec 2026). Towns as the page lists them; nothing about which services run where, which the page itself explains.
	if ( 'location' === $context ) {
		return __( 'Care at home in Maidstone and across Kent, including Ashford, Aylesford, Medway, Thanet, Tonbridge, Tunbridge Wells and Whitstable. Find your area.', 'ccs-wp-theme' );
	}
	return $desc;
}
add_filter( 'ccs_seo_archive_description', 'ccs_seo_bridge_archive_description', 10, 3 );

/**
 * The Areas page's title in the browser tab and in search results (client,
 * 23 Dec 2026). WordPress called it "Locations", after the post type; the
 * heading on the page is "Areas we cover".
 *
 * @param string $title   '' by default.
 * @param string $context The post type's name.
 * @return string
 */
function ccs_seo_bridge_archive_title( $title, $context ) {
	return 'location' === $context ? __( 'Areas we cover in Kent', 'ccs-wp-theme' ) : $title;
}
add_filter( 'ccs_seo_archive_title', 'ccs_seo_bridge_archive_title', 10, 2 );

/**
 * Sharing image when a page has no featured image and no share image is set:
 * the homepage hero, as chosen in the Customizer or as packaged.
 *
 * @param string $url '' by default.
 * @return string
 */
function ccs_seo_bridge_share_image( $url ) {
	$id = absint( get_theme_mod( 'ccs_hero_image', 0 ) );
	if ( $id ) {
		$src = wp_get_attachment_image_src( $id, 'large' );
		if ( is_array( $src ) && ! empty( $src[0] ) ) {
			return $src[0];
		}
	}
	$packaged = '/assets/images/site-photos/home-hero-family.jpg';
	if ( file_exists( get_template_directory() . $packaged ) ) {
		return get_template_directory_uri() . $packaged;
	}
	return $url;
}
add_filter( 'ccs_seo_fallback_share_image', 'ccs_seo_bridge_share_image' );

/**
 * What a theme photo used as the sharing image shows, from the photo sheet
 * (assets/images/media-metadata.csv), for og:image:alt.
 *
 * @param string $alt Description from the media library, or ''.
 * @param string $url Image URL.
 * @return string
 */
function ccs_seo_bridge_share_image_alt( $alt, $url ) {
	$base = get_template_directory_uri() . '/assets/images/';
	if ( '' !== $alt || 0 !== strpos( $url, $base ) || ! function_exists( 'ccs_photo_sheet_value' ) ) {
		return $alt;
	}
	return ccs_photo_sheet_value( substr( $url, strlen( $base ) ), 'alt_text' );
}
add_filter( 'ccs_seo_share_image_alt', 'ccs_seo_bridge_share_image_alt', 10, 2 );

// -----------------------------------------------------------------------------
// Sitemap.
// -----------------------------------------------------------------------------

/**
 * Pages, posts, services and areas; not resources or other internal types.
 *
 * @return string[]
 */
function ccs_seo_bridge_sitemap_types() {
	return array( 'post', 'page', 'service', 'location' );
}
add_filter( 'ccs_seo_sitemap_post_types', 'ccs_seo_bridge_sitemap_types' );

/**
 * Leave the form thank-you page out of the sitemap.
 *
 * @param int[]  $post_ids  IDs.
 * @param string $post_type Post type.
 * @return int[]
 */
function ccs_seo_bridge_sitemap_exclude( $post_ids, $post_type ) {
	$thank_you = get_theme_mod( 'ccs_analytics_thank_you_page', '' );
	if ( '' === $thank_you || 'page' !== $post_type ) {
		return $post_ids;
	}
	$page = get_page_by_path( trim( $thank_you ), OBJECT, 'page' );
	if ( $page instanceof WP_Post ) {
		$post_ids[] = $page->ID;
	}
	return $post_ids;
}
add_filter( 'ccs_sitemap_exclude_post_ids', 'ccs_seo_bridge_sitemap_exclude', 10, 2 );

// -----------------------------------------------------------------------------
// Schema: organisation extras, services, areas, the FAQ page.
// -----------------------------------------------------------------------------

/**
 * The logo for search engines when no Site Logo is uploaded: the square brand
 * mark (512 × 512), the version Google's logo guidelines suit best.
 *
 * @param string $url Site Logo URL, or ''.
 * @return string
 */
function ccs_seo_bridge_logo( $url ) {
	$mark = '/assets/images/brand/ccs-logo-mark.png';
	return '' === $url && file_exists( get_template_directory() . $mark ) ? get_template_directory_uri() . $mark : $url;
}
add_filter( 'ccs_seo_logo_url', 'ccs_seo_bridge_logo' );

/**
 * Organisation extras the plugin's settings don't cover: the area served,
 * the published hourly rate and the CQC rating.
 *
 * @param array $schema Organisation node.
 * @return array
 */
function ccs_seo_bridge_organization( $schema ) {
	// Kent is a county: an administrative area, not a state.
	$schema['areaServed'] = array(
		'@type' => 'AdministrativeArea',
		'name'  => 'Kent',
	);
	$schema['priceRange'] = '££';

	// The published rate, from the same setting the homepage shows.
	$rate_raw = (string) get_theme_mod( 'ccs_cost_from_rate', '£36.38' );
	if ( preg_match( '/([\d]+(?:\.[\d]{1,2})?)/', $rate_raw, $rate_match ) ) {
		$schema['makesOffer'] = array(
			'@type'              => 'Offer',
			'name'               => __( 'Home care, hourly', 'ccs-wp-theme' ),
			'priceSpecification' => array(
				'@type'         => 'UnitPriceSpecification',
				'price'         => $rate_match[1],
				'priceCurrency' => 'GBP',
				'unitCode'      => 'HUR',
				'description'   => (string) get_theme_mod( 'ccs_cost_basis', __( 'Personal care, weekdays 7am–10pm', 'ccs-wp-theme' ) ),
			),
		);
	}

	// The CQC rating: issued by the regulator, not self-declared.
	$cqc_rating = trim( (string) get_theme_mod( 'ccs_cqc_rating', '' ) );
	if ( '' !== $cqc_rating ) {
		$credential = array(
			'@type'              => 'EducationalOccupationalCredential',
			'credentialCategory' => 'CQC rating',
			'name'               => sprintf( 'CQC rated %s', $cqc_rating ),
			'recognizedBy'       => array(
				'@type' => 'GovernmentOrganization',
				'name'  => 'Care Quality Commission',
				'url'   => 'https://www.cqc.org.uk',
			),
		);
		$cqc_report = trim( (string) get_theme_mod( 'ccs_cqc_report_url', '' ) );
		if ( '' !== $cqc_report ) {
			$credential['url'] = esc_url_raw( $cqc_report );
		}
		$schema['hasCredential'] = $credential;
	}
	return $schema;
}
add_filter( 'ccs_structured_data_organization', 'ccs_seo_bridge_organization' );

/**
 * Add this site's own nodes to the page's graph.
 *
 * @param array $graphs Nodes.
 * @return array
 */
function ccs_seo_bridge_schema_graph( $graphs ) {
	$post = get_queried_object();
	if ( is_singular( 'service' ) && $post instanceof WP_Post ) {
		$graphs[] = ccs_seo_bridge_service_schema( $post );
		$graphs[] = ccs_seo_bridge_service_faq_schema( $post );
	}
	if ( is_singular( 'location' ) && $post instanceof WP_Post ) {
		$graphs[] = ccs_seo_bridge_location_schema( $post );
	}
	if ( is_page_template( 'page-templates/template-faqs.php' ) && $post instanceof WP_Post ) {
		$graphs[] = ccs_seo_bridge_faq_page_schema( $post );
	}
	return array_values( array_filter( $graphs ) );
}
add_filter( 'ccs_seo_schema_graph', 'ccs_seo_bridge_schema_graph' );

/**
 * Short description for schema: a service's own summary, else the excerpt, else 35 words.
 *
 * @param WP_Post $post Post.
 * @return string
 */
function ccs_seo_bridge_post_description( WP_Post $post ) {
	if ( 'service' === $post->post_type ) {
		$short = get_post_meta( $post->ID, 'service_short_description', true );
		if ( is_string( $short ) && '' !== trim( $short ) ) {
			return wp_strip_all_tags( trim( $short ) );
		}
	}
	$excerpt = has_excerpt( $post->ID ) ? get_the_excerpt( $post->ID ) : '';
	if ( '' !== $excerpt ) {
		return wp_strip_all_tags( trim( $excerpt ) );
	}
	$content = get_post_field( 'post_content', $post->ID );
	return '' !== $content ? wp_trim_words( wp_strip_all_tags( $content ), 35 ) : '';
}

/**
 * Service node, with prices when the service has them.
 *
 * @param WP_Post $post Service.
 * @return array
 */
function ccs_seo_bridge_service_schema( WP_Post $post ) {
	$name = get_the_title( $post->ID );
	$url  = get_permalink( $post->ID );
	if ( empty( $name ) || empty( $url ) ) {
		return array();
	}
	$schema      = array(
		'@type'    => 'Service',
		'@id'      => $url . '#service',
		'name'     => $name,
		'url'      => $url,
		'serviceType' => $name,
		'provider' => array( '@id' => home_url( '/' ) . '#organization' ),
		// Every service is offered across the areas covered, all in Kent.
		'areaServed' => array(
			'@type' => 'AdministrativeArea',
			'name'  => CCS_SEO_COUNTY,
		),
	);
	$description = ccs_seo_bridge_post_description( $post );
	if ( '' !== $description ) {
		$schema['description'] = $description;
	}
	$from = get_post_meta( $post->ID, 'service_price_from', true );
	$to   = get_post_meta( $post->ID, 'service_price_to', true );
	$from = '' !== $from && is_numeric( $from ) ? (float) $from : null;
	$to   = '' !== $to && is_numeric( $to ) ? (float) $to : null;
	if ( null !== $from || null !== $to ) {
		$schema['offers'] = array(
			'@type'         => 'Offer',
			'priceCurrency' => 'GBP',
		);
		if ( null !== $from && null !== $to && $from !== $to ) {
			$schema['offers']['priceSpecification'] = array(
				'@type'    => 'PriceSpecification',
				'minPrice' => $from,
				'maxPrice' => $to,
			);
		} else {
			$schema['offers']['price'] = null !== $from ? $from : $to;
		}
	}
	return $schema;
}

/**
 * FAQPage from a service's own questions.
 *
 * @param WP_Post $post Service.
 * @return array
 */
function ccs_seo_bridge_service_faq_schema( WP_Post $post ) {
	$faqs = get_post_meta( $post->ID, 'service_faqs', true );
	if ( empty( $faqs ) || ! is_array( $faqs ) ) {
		return array();
	}
	$questions = array();
	foreach ( $faqs as $item ) {
		$q = is_array( $item ) && isset( $item['question'] ) ? trim( (string) $item['question'] ) : '';
		$a = is_array( $item ) && isset( $item['answer'] ) ? trim( (string) $item['answer'] ) : '';
		if ( '' !== $q ) {
			$questions[] = ccs_seo_bridge_question( $q, '' !== $a ? $a : $q );
		}
	}
	return $questions ? array(
		'@type'      => 'FAQPage',
		'@id'        => get_permalink( $post->ID ) . '#faq',
		'mainEntity' => $questions,
	) : array();
}

/**
 * Area page node: the home care service in that town, from the one business.
 *
 * Not a LocalBusiness: there is one office (Maidstone), and Google's rules say
 * structured data must describe what is really there. Each area page is about
 * the service reaching that town, so it is a Service with areaServed (research
 * and reasons: docs/SEO-PLUGIN-PLAN.md, Nov 2026). Same @id as before, so links
 * to it keep working.
 *
 * @param WP_Post $post Area.
 * @return array
 */
function ccs_seo_bridge_location_schema( WP_Post $post ) {
	$url  = get_permalink( $post->ID );
	$town = trim( (string) get_post_meta( $post->ID, 'location_town', true ) );
	$town = '' !== $town ? $town : get_the_title( $post->ID );
	if ( empty( $url ) || '' === $town ) {
		return array();
	}
	$county = trim( (string) get_post_meta( $post->ID, 'location_county', true ) );
	$area   = array(
		'@type' => 'City',
		'name'  => $town,
	);
	if ( '' !== $county ) {
		$area['containedInPlace'] = array(
			'@type' => 'AdministrativeArea',
			'name'  => $county,
		);
	}
	$schema = array(
		'@type'       => 'Service',
		'@id'         => $url . '#location',
		/* translators: %s: town name. */
		'name'        => sprintf( __( 'Home care in %s', 'ccs-wp-theme' ), $town ),
		'serviceType' => __( 'Home care', 'ccs-wp-theme' ),
		'url'         => $url,
		'areaServed'  => $area,
		'provider'    => array( '@id' => home_url( '/' ) . '#organization' ),
	);
	$description = ccs_seo_bridge_post_description( $post );
	if ( '' !== $description ) {
		$schema['description'] = $description;
	}
	return $schema;
}

/**
 * FAQPage for the FAQs page: its H2 + paragraph pairs, then the topic questions.
 *
 * @param WP_Post $post FAQs page.
 * @return array
 */
function ccs_seo_bridge_faq_page_schema( WP_Post $post ) {
	$questions = array();
	$content   = (string) get_post_field( 'post_content', $post->ID );
	$content   = function_exists( 'ccs_live_fees_in_text' ) ? ccs_live_fees_in_text( $content ) : $content; // Rates as they are now.
	if ( '' === $content || ! preg_match_all( '#<h2[^>]*>(.*?)</h2>\s*<p>(.*?)</p>#s', $content, $matches, PREG_SET_ORDER ) ) {
		return array();
	}
	foreach ( $matches as $m ) {
		$q = wp_strip_all_tags( trim( $m[1] ) );
		$a = wp_strip_all_tags( trim( $m[2] ) );
		if ( '' !== $q ) {
			$questions[] = ccs_seo_bridge_question( $q, '' !== $a ? $a : $q );
		}
	}
	if ( function_exists( 'ccs_more_faqs' ) ) {
		foreach ( ccs_more_faqs()['groups'] as $group ) {
			foreach ( $group['items'] as $item ) {
				$questions[] = ccs_seo_bridge_question( $item['q'], $item['a'] );
			}
		}
	}
	return $questions ? array(
		'@type'      => 'FAQPage',
		'@id'        => get_permalink( $post->ID ) . '#faq',
		'mainEntity' => $questions,
	) : array();
}

/**
 * One question and answer.
 *
 * @param string $q Question.
 * @param string $a Answer.
 * @return array
 */
function ccs_seo_bridge_question( $q, $a ) {
	return array(
		'@type'          => 'Question',
		'name'           => $q,
		'acceptedAnswer' => array(
			'@type' => 'Answer',
			'text'  => $a,
		),
	);
}

// -----------------------------------------------------------------------------
// Breadcrumbs, page types and team profiles.
// -----------------------------------------------------------------------------

/**
 * Breadcrumb data built from the trail visitors see (ccs_breadcrumb_items()),
 * so the two always match, as Google requires.
 *
 * @param array $items Plugin's own trail.
 * @return array
 */
function ccs_seo_bridge_breadcrumbs( $items ) {
	if ( ! function_exists( 'ccs_breadcrumb_items' ) || ! ( is_singular() || is_home() || is_category() || is_post_type_archive() ) ) {
		return $items;
	}
	$here  = is_singular() ? (string) get_permalink() : '';
	$trail = array();
	foreach ( ccs_breadcrumb_items() as $item ) {
		$url = '' !== $item['url'] ? $item['url'] : $here;
		if ( '' === $url ) {
			if ( is_home() && get_option( 'page_for_posts' ) ) {
				$url = (string) get_permalink( (int) get_option( 'page_for_posts' ) );
			} elseif ( is_category() ) {
				$link = get_term_link( get_queried_object() );
				$url  = is_wp_error( $link ) ? '' : $link;
			} elseif ( is_post_type_archive() ) {
				$url = (string) get_post_type_archive_link( (string) get_query_var( 'post_type' ) );
			}
		}
		$trail[] = array(
			'name' => wp_strip_all_tags( html_entity_decode( (string) $item['label'], ENT_QUOTES, 'UTF-8' ) ),
			'url'  => $url,
		);
	}
	return $trail;
}
add_filter( 'ccs_seo_breadcrumb_items', 'ccs_seo_bridge_breadcrumbs' );

/**
 * The team member a page is the profile of, or null.
 *
 * @return array|null
 */
function ccs_seo_bridge_team_member() {
	if ( ! is_page() || ! function_exists( 'ccs_team_member_by_slug' ) ) {
		return null;
	}
	$slug = (string) get_post_meta( get_queried_object_id(), 'ccs_team_member', true );
	return '' !== $slug ? ccs_team_member_by_slug( $slug ) : null;
}

/**
 * Most specific page type: About page, and team members' profile pages
 * ("an employee page on a company website" is one of Google's own examples).
 *
 * @param array $schema Web page node.
 * @return array
 */
function ccs_seo_bridge_webpage( $schema ) {
	if ( is_page_template( 'page-templates/template-about.php' ) ) {
		$schema['@type'] = 'AboutPage';
	}
	if ( ccs_seo_bridge_team_member() ) {
		$schema['@type']      = 'ProfilePage';
		$schema['mainEntity'] = array( '@id' => get_permalink() . '#person' );
	}
	return $schema;
}
add_filter( 'ccs_seo_webpage_schema', 'ccs_seo_bridge_webpage' );

/**
 * The person a profile page is about: name, role and photo as the page shows them.
 *
 * @param array $graphs Nodes.
 * @return array
 */
function ccs_seo_bridge_person_schema( $graphs ) {
	$member = ccs_seo_bridge_team_member();
	if ( ! $member ) {
		return $graphs;
	}
	$url    = get_permalink();
	$person = array(
		'@type'    => 'Person',
		'@id'      => $url . '#person',
		'name'     => $member['name'],
		'url'      => $url,
		'worksFor' => array( '@id' => home_url( '/' ) . '#organization' ),
	);
	if ( ! empty( $member['role'] ) ) {
		$person['jobTitle'] = $member['role'];
	}
	$photo = ! empty( $member['photo'] ) ? '/assets/images/team/' . $member['photo'] : '';
	if ( '' !== $photo && file_exists( get_template_directory() . $photo ) ) {
		$person['image'] = get_template_directory_uri() . $photo;
	}
	$graphs[] = $person;
	return $graphs;
}
add_filter( 'ccs_seo_schema_graph', 'ccs_seo_bridge_person_schema' );

/**
 * The story video, on the three pages that show it. The player only loads on
 * a click, so search engines can't find the video without being told.
 *
 * @param array $videos Videos on this page.
 * @return array
 */
function ccs_seo_bridge_videos( $videos ) {
	$video  = ccs_story_video();
	$about  = is_page_template( 'page-templates/template-about.php' );
	$member = ccs_seo_bridge_team_member();
	$home   = is_front_page() && apply_filters( 'ccs_story_video_id', $video['id'] ) === $video['id'];
	if ( ! $home && ! $about && ( ! $member || empty( $member['video'] ) || $member['video'] !== $video['id'] ) ) {
		return $videos;
	}
	$videos[] = array(
		'name'        => $video['title'],
		// Only the About page describes the video, in its own editable words.
		'description' => $about ? ccs_copy( 'about_story_text' ) : '',
		'thumbnail'   => 'https://i.ytimg.com/vi/' . rawurlencode( $video['id'] ) . '/maxresdefault.jpg',
		'uploaded'    => $video['uploaded'],
		'duration'    => $video['length'],
		'embed'       => 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $video['id'] ),
	);
	return $videos;
}
add_filter( 'ccs_seo_videos', 'ccs_seo_bridge_videos' );

// -----------------------------------------------------------------------------
// Redirects from the old website.
// -----------------------------------------------------------------------------

add_filter(
	'ccs_seo_redirects',
	static function ( $map ) {
		return array_merge( (array) $map, ccs_old_site_redirects() );
	}
);

add_filter(
	'ccs_seo_redirect_target',
	static function ( $target, $path ) {
		return '' !== $target ? $target : ccs_old_site_redirect_target( $path );
	},
	10,
	2
);

add_filter(
	'ccs_seo_redirect_origin_labels',
	static function ( $labels ) {
		$labels['code'] = __( 'Old website', 'ccs-wp-theme' );
		return $labels;
	}
);

// -----------------------------------------------------------------------------
// Carried over from the theme's own SEO box.
// -----------------------------------------------------------------------------

// -----------------------------------------------------------------------------
// llms.txt: this site's pages in groups a reader (or an AI tool) would expect,
// rather than the plugin's one list per post type.
// -----------------------------------------------------------------------------

/**
 * Group the site's pages for llms.txt. Pages are placed by template, then by
 * the page they sit under; anything not placed goes in "More pages", so a
 * new page is never left out.
 *
 * @param array $sections Plugin's default sections.
 * @return array
 */
function ccs_seo_bridge_llms_sections( $sections ) {
	$pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'post_status' => 'publish',
		)
	);
	$by_template = array();
	$by_id       = array();
	foreach ( $pages as $p ) {
		$by_template[ (string) get_page_template_slug( $p ) ][] = $p->ID;
		$by_id[ $p->ID ] = $p;
	}
	$tpl     = static function ( $name ) use ( $by_template ) {
		return isset( $by_template[ 'page-templates/template-' . $name . '.php' ] ) ? $by_template[ 'page-templates/template-' . $name . '.php' ] : array();
	};
	$under   = static function ( $parents ) use ( $pages ) {
		$out = array();
		foreach ( $pages as $p ) {
			if ( in_array( (int) $p->post_parent, $parents, true ) ) {
				$out[] = $p->ID;
			}
		}
		return $out;
	};
	$slugs   = static function ( $names ) use ( $pages ) {
		$out = array();
		foreach ( $pages as $p ) {
			if ( in_array( $p->post_name, $names, true ) ) {
				$out[] = $p->ID;
			}
		}
		return $out;
	};
	$posts_of = static function ( $type, $limit = 200 ) {
		return get_posts(
			array(
				'post_type'   => $type,
				'post_status' => 'publish',
				'numberposts' => $limit,
				'orderby'     => 'post' === $type ? 'date' : 'menu_order title',
				'order'       => 'post' === $type ? 'DESC' : 'ASC',
				'fields'      => 'ids',
			)
		);
	};
	$front     = (int) get_option( 'page_on_front' );
	$news      = (int) get_option( 'page_for_posts' );
	$privacy   = (int) get_option( 'wp_page_for_privacy_policy' );
	$team      = $tpl( 'team' );
	$careers   = $tpl( 'careers' );
	$resources = $slugs( array( 'resources' ) );

	$groups = array(
		array(
			'title'   => 'Start here',
			'summary' => 'Who we are and how to arrange care.',
			'items'   => array_merge( $front ? array( $front ) : array(), $tpl( 'about' ), $tpl( 'getting-started' ), $tpl( 'contact' ) ),
		),
		array(
			'title'   => 'Care we provide',
			'summary' => 'Each kind of care at home, with what it involves.',
			'items'   => array_merge( $tpl( 'services' ), $posts_of( 'service' ) ),
		),
		array(
			'title'   => 'Where we work',
			'summary' => 'Towns and areas in Kent we cover, from the Maidstone office.',
			'items'   => $posts_of( 'location' ),
		),
		array(
			'title'   => 'Costs, choosing care and switching',
			'summary' => 'Prices and funding, help choosing the right care, questions families ask, and information for professionals.',
			'items'   => array_merge( $tpl( 'costs' ), $tpl( 'care-finder' ), $tpl( 'switch' ), $tpl( 'faqs' ), $resources, $under( $resources ), $tpl( 'care-guides' ) ),
		),
		array(
			'title'   => 'Our team and standards',
			'summary' => 'The people who manage and deliver care, and how the CQC rates us.',
			'items'   => array_merge( $tpl( 'cqc' ), $team, $tpl( 'team-member' ), $under( $team ) ),
		),
		array(
			'title'   => 'Working for us',
			'summary' => 'Jobs, training and what it is like to work here.',
			'items'   => array_merge( $careers, $under( $careers ), $tpl( 'current-vacancies' ) ),
		),
		array(
			'title'   => 'Latest articles',
			'summary' => 'News and stories from the team.',
			'items'   => array_merge( $news ? array( $news ) : array(), $posts_of( 'post', 20 ) ),
		),
		array(
			'title'   => 'About this website',
			'summary' => '',
			'items'   => array_merge( $privacy ? array( $privacy ) : array(), $slugs( array( 'cookies', 'cookie-policy', 'terms-and-conditions', 'accessibility-statement' ) ) ),
		),
	);
	// Each page once, in its first group; the rest in "More pages". The
	// unsubscribe page is a tool, not content, so it's left out.
	$placed = array_fill_keys( $tpl( 'unsubscribe' ), true );
	foreach ( $groups as $i => $g ) {
		$keep = array();
		foreach ( $g['items'] as $id ) {
			if ( ! isset( $placed[ $id ] ) ) {
				$placed[ $id ] = true;
				$keep[]        = $id;
			}
		}
		$groups[ $i ]['items'] = $keep;
	}
	$rest = array();
	foreach ( $pages as $p ) {
		if ( ! isset( $placed[ $p->ID ] ) ) {
			$rest[] = $p->ID;
		}
	}
	if ( $rest ) {
		array_splice(
			$groups,
			count( $groups ) - 1,
			0,
			array(
				array(
					'title'   => 'More pages',
					'summary' => '',
					'items'   => $rest,
				),
			)
		);
	}
	return $groups;
}
add_filter( 'ccs_seo_llms_sections', 'ccs_seo_bridge_llms_sections' );

/**
 * The CQC listing (and rating, when the Customizer has one) in llms.txt's
 * details, from the same values the site shows.
 *
 * @param string[] $lines Detail lines.
 * @return string[]
 */
function ccs_seo_bridge_llms_details( $lines ) {
	$cqc    = esc_url_raw( (string) get_theme_mod( 'ccs_cqc_url', 'https://www.cqc.org.uk/location/1-2624556588' ) );
	$rating = trim( (string) get_theme_mod( 'ccs_cqc_rating', '' ) );
	$line   = '- Regulator: Care Quality Commission (CQC)';
	if ( '' !== $rating ) {
		$line .= ', rated ' . $rating;
	}
	$lines[] = $line . ': [CQC listing](' . $cqc . ')';
	return $lines;
}
add_filter( 'ccs_seo_llms_details', 'ccs_seo_bridge_llms_details' );

/**
 * Leave the handwritten notes out of the Markdown copies: they repeat the
 * heading beside them as decoration ("unhurried help / with everyday tasks").
 *
 * @param string[] $drop XPath queries.
 * @return string[]
 */
function ccs_seo_bridge_llms_md_drop( $drop ) {
	$drop[] = '//*[contains(concat(" ", normalize-space(@class), " "), " hand-note ") or contains(concat(" ", normalize-space(@class), " "), " hand-note-stack ")]';
	return $drop;
}
add_filter( 'ccs_seo_llms_md_drop', 'ccs_seo_bridge_llms_md_drop' );
