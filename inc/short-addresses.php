<?php
/**
 * Short addresses for About us and Our services (client, 22 Dec 2026).
 *
 * The two pages kept the old site's keyword-stuffed names:
 * /about-home-care-maidstone/ and /home-care-services-kent/. Every other
 * address on the site is short and plain, /services/ itself was "not found"
 * although every service sits under it, and /about-us/ is the address people
 * type (and the one that 404s on the old live site). They are now:
 *
 *   /about-us/   and   /services/
 *
 * The pages themselves are NOT renamed. About eighty places in the theme, and
 * the one-time content steps, find these two pages by their original name,
 * and a rename would break those on a new install. Instead:
 * - WordPress is told that the short address shows the page (a rewrite rule);
 * - every link WordPress builds to the page uses the short address;
 * - the long address, and links to it in page text, go to the short one (301).
 * The page titles and headings still carry "home care in Maidstone" and
 * "home care services in Kent", which is where search engines read them.
 *
 * To undo: remove this file's line from functions.php and save Permalinks.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Page name => the short address it is shown at. Top-level pages only.
 *
 * @return array<string, string>
 */
function ccs_short_addresses() {
	return (array) apply_filters(
		'ccs_short_addresses',
		array(
			'about-home-care-maidstone' => 'about-us',
			'home-care-services-kent'   => 'services',
		)
	);
}

/**
 * The short address shows the page. Rules are saved once per version of the
 * list, so a changed list takes effect without anyone saving Permalinks.
 *
 * @return void
 */
function ccs_short_address_rules() {
	$map = ccs_short_addresses();
	foreach ( $map as $name => $short ) {
		add_rewrite_rule( '^' . preg_quote( $short, '#' ) . '/?$', 'index.php?pagename=' . $name, 'top' );
	}
	$version = md5( wp_json_encode( $map ) );
	if ( get_option( 'ccs_short_addresses_rules' ) !== $version ) {
		update_option( 'ccs_short_addresses_rules', $version, false );
		flush_rewrite_rules( false );
	}
}
add_action( 'init', 'ccs_short_address_rules', 20 );

/**
 * Links WordPress builds to these pages use the short address.
 *
 * @param string $link    The page's address.
 * @param int    $post_id Page ID.
 * @return string
 */
function ccs_short_address_link( $link, $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post instanceof WP_Post || 0 !== (int) $post->post_parent || 'publish' !== $post->post_status ) {
		return $link;
	}
	$map = ccs_short_addresses();
	return isset( $map[ $post->post_name ] ) ? home_url( user_trailingslashit( '/' . $map[ $post->post_name ] ) ) : $link;
}
add_filter( 'page_link', 'ccs_short_address_link', 10, 2 );

/**
 * The long address goes to the short one, for good (301).
 *
 * @return void
 */
function ccs_short_address_redirect() {
	if ( ! is_page() || is_preview() || is_admin() ) {
		return;
	}
	$path  = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );
	$home  = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	$path  = '' !== $home && 0 === strpos( $path, $home ) ? trim( substr( $path, strlen( $home ) ), '/' ) : $path;
	$map   = ccs_short_addresses();
	if ( isset( $map[ $path ] ) && is_page( $path ) ) {
		$query = isset( $_SERVER['QUERY_STRING'] ) ? sanitize_text_field( wp_unslash( $_SERVER['QUERY_STRING'] ) ) : '';
		wp_safe_redirect( home_url( user_trailingslashit( '/' . $map[ $path ] ) ) . ( '' !== $query ? '?' . $query : '' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'ccs_short_address_redirect', 1 );

/**
 * Links to the long address inside page text point at the short one, so
 * visitors don't take a redirect on the way. The saved text is not changed.
 *
 * @param string $html Page text.
 * @return string
 */
function ccs_short_address_in_text( $html ) {
	if ( ! is_string( $html ) || '' === $html ) {
		return $html;
	}
	foreach ( ccs_short_addresses() as $name => $short ) {
		if ( false === strpos( $html, $name ) ) {
			continue;
		}
		$html = preg_replace( '#(href=["\'])([^"\']*?)/' . preg_quote( $name, '#' ) . '(/?)(["\'\#?])#', '$1$2/' . $short . '$3$4', $html );
	}
	return (string) $html;
}
add_filter( 'the_content', 'ccs_short_address_in_text', 99 );
add_filter( 'the_excerpt', 'ccs_short_address_in_text', 99 );
add_filter( 'widget_text', 'ccs_short_address_in_text', 99 );

/**
 * Menu links typed in by hand (the two group headings in the services menu
 * go to /home-care-services-kent/#everyday and #conditions) use the short
 * address too. The saved menu is not changed.
 *
 * @param array $items Menu item objects.
 * @return array
 */
function ccs_short_address_menu( $items ) {
	$map = ccs_short_addresses();
	foreach ( $items as $item ) {
		if ( empty( $item->url ) ) {
			continue;
		}
		foreach ( $map as $name => $short ) {
			if ( false !== strpos( $item->url, '/' . $name ) ) {
				$item->url = preg_replace( '#/' . preg_quote( $name, '#' ) . '(?=/|\#|\?|$)#', '/' . $short, $item->url );
			}
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'ccs_short_address_menu', 30 );

