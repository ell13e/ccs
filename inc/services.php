<?php
/**
 * The services: the order they appear in, their icons, and the two groups.
 *
 * The wording of each service page is in WordPress (Services > edit).
 *
 * No photographs are set for most services: none in the theme is known to
 * show them, and a client's photo on, say, the palliative care page would be a
 * guess about a real person. Cards show the icon until the client chooses a
 * photo (Services > edit > Featured image).
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Every service, in order: slug => icon and group.
 *
 * @return array<string, array<string, string>>
 */
function ccs_service_list() {
	return array(
		'domiciliary-care'     => array( 'icon' => 'home',    'group' => 'everyday' ),
		'respite-care'         => array( 'icon' => 'cup',     'group' => 'everyday' ),
		'complex-care'         => array( 'icon' => 'pulse',   'group' => 'everyday' ),
		'companionship-care'   => array( 'icon' => 'people',  'group' => 'everyday' ),
		'overnight-care'       => array( 'icon' => 'moon',    'group' => 'everyday' ),
		'continuous-care'      => array( 'icon' => 'clock',   'group' => 'everyday' ),
		'palliative-care'      => array( 'icon' => 'heart',   'group' => 'everyday' ),
		'disability-care'      => array( 'icon' => 'shield',  'group' => 'condition' ),
		'personal-care'        => array( 'icon' => 'shirt',   'group' => 'everyday' ),
		'elderly-care'         => array( 'icon' => 'cup',     'group' => 'everyday' ),
		'long-term-care'       => array( 'icon' => 'clock',   'group' => 'everyday' ),
		'younger-adults-care'  => array( 'icon' => 'people',  'group' => 'everyday' ),
		'dementia-care'        => array( 'icon' => 'heart',   'group' => 'condition' ),
		'stroke-care'          => array( 'icon' => 'pulse',   'group' => 'condition' ),
		'parkinsons-care'      => array( 'icon' => 'shield',  'group' => 'condition' ),
		'cancer-care'          => array( 'icon' => 'heart',   'group' => 'condition' ),
		'nursing-care'         => array( 'icon' => 'badge',   'group' => 'everyday' ),
		'cerebral-palsy-care'  => array( 'icon' => 'shield',  'group' => 'condition' ),
		'spinal-injury-care'   => array( 'icon' => 'pulse',   'group' => 'condition' ),
		'brain-injury-care'    => array( 'icon' => 'pulse',   'group' => 'condition' ),
	);
}

/**
 * Every service's icon, by slug: one map for cards, the menu and the pages.
 *
 * @param string $slug Service slug.
 * @return string Icon name for ccs_icon().
 */
function ccs_service_icon( $slug ) {
	return ccs_service_list()[ $slug ]['icon'] ?? 'heart';
}

/**
 * The order services appear in, everywhere.
 *
 * @return string[]
 */
function ccs_service_order() {
	return array_keys( ccs_service_list() );
}

/**
 * Which group a service belongs to. The groups are by kind of support and then
 * by condition (client, Nov 2026); the keys are also page anchors and menu
 * classes.
 *
 * @param string $slug Service slug.
 * @return string 'everyday' (types of care) or 'condition' (conditions we support).
 */
function ccs_service_group( $slug ) {
	return ccs_service_list()[ $slug ]['group'] ?? 'everyday';
}

/**
 * The two groups, in menu order: key => name.
 *
 * @return array<string, string>
 */
function ccs_service_groups() {
	return array(
		'everyday'  => __( 'Types of care', 'ccs-wp-theme' ),
		'condition' => __( 'Conditions we support', 'ccs-wp-theme' ),
	);
}

/**
 * Overnight care is charged from the published night rates. The other four
 * new services are not mapped to a rate card: which rates apply to them is
 * the client's to say, so their pages point to the Costs page instead.
 */
add_filter(
	'ccs_fee_groups_for_service',
	static function ( $map ) {
		$map['overnight-care'] = array( 'Nights' );
		return $map;
	}
);

/**
 * Menu labels in sentence case ("Companionship care"), like the three
 * services already in the menu.
 *
 * @param string $title Service title.
 * @return string
 */
function ccs_service_menu_label( $title ) {
	return ucfirst( strtolower( $title ) );
}
