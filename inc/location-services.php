<?php
/**
 * Which kinds of care each area gets (Nov 2026).
 *
 * The client confirmed that domiciliary care is not offered in Herne Bay,
 * Snodland, Tunbridge Wells, Ashford, Medway, Thanet, West Malling, Paddock
 * Wood, Tonbridge or Whitstable: those areas get respite and complex care.
 * (Medway was first described as complex care only; the client corrected
 * that the same day.) Domiciliary care is offered in Maidstone and Aylesford.
 *
 * 23 Nov 2026: the client confirmed that every other service is offered in
 * every area. The setting below still records only these three, which is
 * what decides domiciliary care; the wording and the hub's group headings
 * say "all our services except domiciliary care".
 *
 * An area page stores what it offers in the location_services meta, a
 * comma-separated list of service slugs; empty means all three. The page's
 * service cards, the areas hub and the page's own wording all
 * read it, so no page claims a service the area does not get.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Service slugs offered in an area, in the site's order.
 *
 * @param int $post_id Location post ID.
 * @return string[]
 */
function ccs_location_services( $post_id ) {
	$all  = array( 'domiciliary-care', 'respite-care', 'complex-care' );
	$only = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $post_id, 'location_services', true ) ) ) );
	return $only ? array_values( array_intersect( $all, $only ) ) : $all;
}

/**
 * A short line naming the care offered in an area, for the area page and
 * the areas hub: "All our services except domiciliary care", "Complex care
 * only", or everything where the area gets domiciliary care too.
 *
 * @param int $post_id Location post ID.
 * @return string
 */
function ccs_location_services_label( $post_id ) {
	$offered = ccs_location_services( $post_id );
	if ( 3 === count( $offered ) ) {
		return __( 'All our services, including domiciliary care', 'ccs-wp-theme' );
	}
	if ( array( 'complex-care' ) === $offered ) {
		return __( 'Complex care only', 'ccs-wp-theme' );
	}
	if ( array( 'respite-care', 'complex-care' ) === $offered ) {
		// Every service but domiciliary care is offered in every area (client, 23 Nov 2026).
		return __( 'All our services except domiciliary care', 'ccs-wp-theme' );
	}
	$names = array(
		'domiciliary-care' => __( 'domiciliary care', 'ccs-wp-theme' ),
		'respite-care'     => __( 'respite care', 'ccs-wp-theme' ),
		'complex-care'     => __( 'complex care', 'ccs-wp-theme' ),
	);
	$list = array_map(
		static function ( $slug ) use ( $names ) {
			return $names[ $slug ];
		},
		$offered
	);
	return ucfirst( implode( _x( ' and ', 'list separator', 'ccs-wp-theme' ), $list ) );
}

/**
 * Each area's own photos for its main service cards (client, 25 Nov 2026:
 * "use different photos on each area page"). Every area page used to show
 * the same nineteen photos; now respite, complex and (where offered)
 * domiciliary care each have a photo used on no other area page, from the
 * client's own photos (all with consent; crop and resize only), and the
 * other services show their icon. The service pages, hub and homepage keep
 * each service's usual photo.
 *
 * @param string $area Area slug.
 * @return array<string, string> Service slug => path inside assets/images.
 */
function ccs_area_card_photos( $area ) {
	$photos = array(
		'maidstone'       => array( 'respite-care' => 'site-photos-extra/area-card-maidstone-respite.webp', 'complex-care' => 'site-photos-extra/area-card-maidstone-complex.webp', 'domiciliary-care' => 'site-photos-extra/area-card-maidstone-domiciliary.webp' ),
		'aylesford'       => array( 'respite-care' => 'site-photos-extra/area-card-aylesford-respite.webp', 'complex-care' => 'site-photos-extra/area-card-aylesford-complex.webp', 'domiciliary-care' => 'site-photos-extra/area-card-aylesford-domiciliary.webp' ),
		'ashford'         => array( 'respite-care' => 'site-photos-extra/area-card-ashford-respite.webp', 'complex-care' => 'site-photos-extra/area-card-ashford-complex.webp' ),
		'herne-bay'       => array( 'respite-care' => 'site-photos-extra/area-card-herne-bay-respite.webp', 'complex-care' => 'site-photos-extra/area-card-herne-bay-complex.webp' ),
		'whitstable'      => array( 'respite-care' => 'site-photos-extra/area-card-whitstable-respite.webp', 'complex-care' => 'site-photos-extra/area-card-whitstable-complex.webp' ),
		'paddock-wood'    => array( 'respite-care' => 'site-photos-extra/area-card-paddock-wood-respite.webp', 'complex-care' => 'site-photos-extra/area-card-paddock-wood-complex.webp' ),
		'thanet'          => array( 'respite-care' => 'site-photos-extra/area-card-thanet-respite.webp', 'complex-care' => 'site-photos-extra/area-card-thanet-complex.webp' ),
		'medway'          => array( 'respite-care' => 'site-photos-extra/area-card-medway-respite.webp', 'complex-care' => 'site-photos-extra/area-card-medway-complex.webp' ),
		'west-malling'    => array( 'respite-care' => 'site-photos-extra/area-card-west-malling-respite.webp', 'complex-care' => 'site-photos-extra/area-card-west-malling-complex.webp' ),
		'snodland'        => array( 'respite-care' => 'site-photos-extra/area-card-snodland-respite.webp', 'complex-care' => 'site-photos-extra/area-card-snodland-complex.webp' ),
		'tonbridge'       => array( 'respite-care' => 'site-photos-extra/area-card-tonbridge-respite.webp', 'complex-care' => 'site-photos-extra/area-card-tonbridge-complex.webp' ),
		'tunbridge-wells' => array( 'respite-care' => 'site-photos-extra/area-card-tunbridge-wells-respite.webp', 'complex-care' => 'site-photos-extra/area-card-tunbridge-wells-complex.webp' ),
	);
	return isset( $photos[ $area ] ) ? $photos[ $area ] : array();
}
