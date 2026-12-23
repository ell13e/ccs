<?php
/**
 * Care guides are off the site for now (client, 22 Dec 2026: "for now, we
 * remove the care guides segment of the website").
 *
 * On 23 Dec 2026 she confirmed she doesn't want them back, and had the
 * printable PDFs and their preview pages taken out of the theme (kept outside
 * it, in ../archive/care-guides); the page template, download pop-ups and
 * "coming soon" code followed the same day (that folder's README says how to
 * put them back). The page and its text are still in WordPress
 * but not reachable. While the guides are off:
 * - the menus leave out the Care guides link;
 * - the Resources page leaves out its Care guides section;
 * - the Care guides page sends visitors to Resources (a temporary redirect);
 * - search engines are asked not to index it, it leaves the sitemap, and the
 *   site's own search leaves it out;
 * - article text is no longer linked to it automatically.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the care guides are shown on the site.
 *
 * @return bool
 */
function ccs_care_guides_live() {
	return (bool) apply_filters( 'ccs_care_guides_live', false );
}

/**
 * The Care guides page ID, or 0.
 *
 * @return int
 */
function ccs_care_guides_page_id() {
	static $id = null;
	if ( null === $id ) {
		$page = get_page_by_path( 'resources/care-guides' );
		$id   = $page instanceof WP_Post ? (int) $page->ID : 0;
	}
	return $id;
}

/**
 * Whether a link goes to the Care guides page.
 *
 * @param string $url Link address.
 * @return bool
 */
function ccs_is_care_guides_url( $url ) {
	$path = (string) wp_parse_url( (string) $url, PHP_URL_PATH );
	return 'care-guides' === basename( untrailingslashit( $path ) );
}

/**
 * Leave the Care guides link out of every menu.
 *
 * @param array $items Menu item objects.
 * @return array
 */
function ccs_care_guides_off_menu( $items ) {
	if ( ccs_care_guides_live() ) {
		return $items;
	}
	$id = ccs_care_guides_page_id();
	foreach ( $items as $key => $item ) {
		$is_page = $id && isset( $item->object, $item->object_id ) && 'page' === $item->object && (int) $item->object_id === $id;
		if ( $is_page || ( isset( $item->url ) && ccs_is_care_guides_url( $item->url ) ) ) {
			unset( $items[ $key ] );
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'ccs_care_guides_off_menu', 20 );

/**
 * Send visitors from the Care guides page to Resources. Temporary (302), so
 * search engines keep the address for when the guides return.
 *
 * @return void
 */
function ccs_care_guides_off_redirect() {
	$id = ccs_care_guides_page_id();
	if ( ccs_care_guides_live() || ! $id || ! is_page( $id ) || is_preview() ) {
		return;
	}
	$hub = get_page_by_path( 'resources' );
	wp_safe_redirect( $hub instanceof WP_Post ? get_permalink( $hub ) : home_url( '/' ), 302 );
	exit;
}
add_action( 'template_redirect', 'ccs_care_guides_off_redirect', 2 );

/**
 * Ask search engines not to index the page while it is off.
 *
 * @param bool $noindex Whether hidden already.
 * @param int  $post_id Post ID.
 * @return bool
 */
function ccs_care_guides_off_noindex( $noindex, $post_id ) {
	return $noindex || ( ! ccs_care_guides_live() && (int) $post_id === ccs_care_guides_page_id() && 0 !== (int) $post_id );
}
add_filter( 'ccs_seo_noindex', 'ccs_care_guides_off_noindex', 10, 2 );

/**
 * Leave the page out of the sitemap while it is off.
 *
 * @param int[]  $ids       IDs left out.
 * @param string $post_type Post type.
 * @return int[]
 */
function ccs_care_guides_off_sitemap( $ids, $post_type ) {
	if ( 'page' !== $post_type || ccs_care_guides_live() || ! ccs_care_guides_page_id() ) {
		return $ids;
	}
	return array_merge( (array) $ids, array( ccs_care_guides_page_id() ) );
}
add_filter( 'ccs_sitemap_exclude_post_ids', 'ccs_care_guides_off_sitemap', 10, 2 );

/**
 * Leave the page out of the site's own search while it is off.
 *
 * @param WP_Query $query Query.
 * @return void
 */
function ccs_care_guides_off_search( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() || ccs_care_guides_live() || ! ccs_care_guides_page_id() ) {
		return;
	}
	$query->set( 'post__not_in', array_merge( (array) $query->get( 'post__not_in' ), array( ccs_care_guides_page_id() ) ) );
}
add_action( 'pre_get_posts', 'ccs_care_guides_off_search' );
