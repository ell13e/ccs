<?php
/**
 * The services dropdown: its feature panel, help row, notes and the
 * conditions list.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * A published post of a type by slug, searching every level (pages here sit
 * under parents such as Resources).
 *
 * @param string $slug      Post name.
 * @param string $post_type Post type.
 * @return WP_Post|null
 */
function ccs_menu_find( $slug, $post_type = 'page' ) {
	$found = get_posts(
		array(
			'name'           => $slug,
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
		)
	);
	return $found ? $found[0] : null;
}

/**
 * The services dropdown's feature panel and help row (Nov 2026; structure
 * after mega menus on Dribbble the client asked to be looked at: a feature
 * panel on the left, grouped lists, and a row at the foot offering help; the
 * client chose the photo version and asked for it less messy, so the
 * heading icons, row rules and arrows of the first build were dropped).
 * Added to the menu's markup here because they are not links in the menu
 * itself; hidden in the phone menu.
 *
 * @param string   $html Menu markup.
 * @param stdClass $args Menu arguments.
 * @return string
 */
function ccs_services_menu_extras( $html, $args ) {
	if ( false === strpos( $html, 'nav-mega--services' ) || ! function_exists( 'ccs_copy' ) ) {
		return $html;
	}
	$hub     = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'home-care-services-kent' ) : home_url( '/home-care-services-kent/' );
	$contact = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'contact-us' ) : home_url( '/contact-us/' );
	/*
	 * The photo panel invites people to Finding what fits, the care finder
	 * (client, 10 Dec 2026: the small "Not sure which care you need?" link
	 * at the foot deserved the big block). The foot row now carries "See all
	 * our services", which the panel used to. Without the finder page the
	 * panel keeps its old wording and goes to the services hub.
	 */
	$finder = function_exists( 'ccs_care_finder_url' ) ? ccs_care_finder_url() : '';
	if ( $finder ) {
		$feature = '<li class="nav-feature nav-feature--finder"><a class="nav-feature__link" href="' . esc_url( $finder ) . '"><span class="nav-feature__title">' . esc_html__( 'Which care', 'ccs-wp-theme' ) . ' <em>' . esc_html__( 'fits you?', 'ccs-wp-theme' ) . '</em></span><span class="nav-feature__text">' . esc_html__( 'You don’t need to know any care terms. We’ll suggest where to start.', 'ccs-wp-theme' ) . '</span><span class="nav-feature__cue">' . esc_html__( 'Answer a few short questions', 'ccs-wp-theme' ) . ' <span aria-hidden="true">&rarr;</span></span></a></li>';
		$help    = '<li class="nav-help"><a class="nav-help__link" href="' . esc_url( $hub ) . '">' . esc_html__( 'See all our services', 'ccs-wp-theme' ) . '</a></li>';
	} else {
		$feature = '<li class="nav-feature"><a class="nav-feature__link" href="' . esc_url( $hub ) . '"><span class="nav-feature__title">' . esc_html__( 'Your team. Your time.', 'ccs-wp-theme' ) . ' <em>' . esc_html__( 'Your life.', 'ccs-wp-theme' ) . '</em></span><span class="nav-feature__text">' . esc_html__( 'From everyday help at home to complex and specialist care, across Maidstone and Kent.', 'ccs-wp-theme' ) . '</span><span class="nav-feature__cue">' . esc_html__( 'See all our services', 'ccs-wp-theme' ) . ' <span aria-hidden="true">&rarr;</span></span></a></li>';
		$line    = preg_split( '/(?<=\?)\s+/', ccs_copy( 'services_cta_line' ), 2 );
		$help    = '<li class="nav-help"><a class="nav-help__link" href="' . esc_url( $contact ) . '">' . esc_html( $line[0] ) . '</a></li>';
	}

	$html = preg_replace( '#(nav-mega--services[^>]*>\s*<a[^>]*>.*?</a>.*?<ul class="sub-menu">)#s', '$1' . $feature, $html, 1 );
	$html = preg_replace( '#(<li[^>]*class="[^"]*nav-secondary)#', $help . '$1', $html, 1 );
	return $html;
}
add_filter( 'wp_nav_menu', 'ccs_services_menu_extras', 10, 2 );

/**
 * The "Conditions we support" list in the services menu (client, 18 Dec 2026).
 *
 * - Names without "care" on the end: "Brain injury", "Stroke".
 * - Three more conditions, each pointing to the page that covers it:
 *   learning disabilities (Disability care), motor neurone disease (Complex
 *   care) and autonomic dysreflexia (Spinal injury care, which describes it).
 * - A last line saying the list is not the limit: care is planned around
 *   the person.
 *
 * Done as the menu is printed, not saved into the menu, so it reaches every
 * site and a menu the client has rearranged keeps its order otherwise. The
 * list is alphabetical and split evenly over the two columns.
 *
 * @param array    $items Menu items.
 * @param stdClass $args  Menu arguments.
 * @return array
 */
function ccs_conditions_menu_2026_12( $items, $args ) {
	$cond = array();
	foreach ( $items as $i => $item ) {
		if ( 'service' === $item->object && array_intersect( array( 'nav-col-3', 'nav-col-4' ), (array) $item->classes ) ) {
			$cond[ $i ] = $item;
		}
	}
	if ( count( $cond ) < 2 ) {
		return $items;
	}
	$extra = array(
		'disability-care'    => __( 'Learning disabilities', 'ccs-wp-theme' ),
		'complex-care'       => __( 'Motor neurone disease', 'ccs-wp-theme' ),
		'spinal-injury-care' => __( 'Autonomic dysreflexia', 'ccs-wp-theme' ),
	);
	$model = reset( $cond );
	$list  = array();
	foreach ( $cond as $item ) {
		$item->title = preg_replace( '/\s+care$/iu', '', (string) $item->title );
		$list[]      = $item;
	}
	$fake = -1000;
	foreach ( $extra as $slug => $label ) {
		$page = function_exists( 'ccs_menu_find' ) ? ccs_menu_find( $slug, 'service' ) : null;
		if ( ! $page ) {
			continue;
		}
		$add          = clone $model;
		$add->ID      = $fake;
		$add->db_id   = $fake--;
		$add->title   = $label;
		$add->url     = get_permalink( $page );
		$add->object_id = $page->ID;
		$add->current = false;
		$add->current_item_ancestor = false;
		$add->current_item_parent   = false;
		$list[]       = $add;
	}
	usort( $list, static function ( $a, $b ) { return strcasecmp( $a->title, $b->title ); } );
	$half = (int) ceil( count( $list ) / 2 );
	foreach ( $list as $n => $item ) {
		$classes       = array_values( array_filter( (array) $item->classes, static function ( $c ) { return 0 !== strpos( (string) $c, 'nav-col-' ); } ) );
		$classes[]     = 'nav-col-' . ( $n >= $half ? 4 : 3 );
		$item->classes = $classes;
	}
	$hub          = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'home-care-services-kent' ) : home_url( '/home-care-services-kent/' );
	$note         = clone $model;
	$note->ID     = $fake;
	$note->db_id  = $fake;
	// Plain words here; the line itself, with its one link, is drawn by ccs_services_menu_note().
	$note->title  = __( 'Don’t see what you’re looking for? We plan care around each person, so feel free to get in touch.', 'ccs-wp-theme' );
	$note->url    = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'contact-us' ) : home_url( '/contact-us/' );
	$note->object = 'custom';
	$note->type   = 'custom';
	$note->current = false;
	$note->classes = array( 'nav-col-span', 'nav-note' ); // Across both condition columns, under the list (client, 18 Dec 2026: "poor layout").
	$list[]       = $note;

	// Put the new list where the old condition entries were.
	$out   = array();
	$first = true;
	foreach ( $items as $i => $item ) {
		if ( isset( $cond[ $i ] ) ) {
			if ( $first ) {
				$out   = array_merge( $out, $list );
				$first = false;
			}
			continue;
		}
		$out[] = $item;
	}
	foreach ( $out as $n => $item ) {
		$item->menu_order = $n + 1;
	}
	return $out;
}
add_filter( 'wp_nav_menu_objects', 'ccs_conditions_menu_2026_12', 20, 2 );

/**
 * The note under the conditions is a sentence, not a link (client, 22 Dec
 * 2026: "not the whole bar linked"). Only "get in touch" is linked, to the
 * Contact page. In the desktop dropdown and the phone menu alike.
 *
 * @param string   $output The item's HTML.
 * @param WP_Post  $item   Menu item.
 * @return string
 */
function ccs_services_menu_note( $output, $item ) {
	if ( empty( $item->classes ) || ! in_array( 'nav-note', (array) $item->classes, true ) ) {
		return $output;
	}
	$contact = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'contact-us' ) : home_url( '/contact-us/' );
	return '<p class="nav-note__text">' . sprintf(
		/* translators: %s: the linked words "get in touch". */
		esc_html__( 'Don’t see what you’re looking for? We plan care around each person, so feel free to %s.', 'ccs-wp-theme' ),
		'<a href="' . esc_url( $contact ) . '">' . esc_html__( 'get in touch', 'ccs-wp-theme' ) . '</a>'
	) . '</p>';
}
add_filter( 'walker_nav_menu_start_el', 'ccs_services_menu_note', 20, 2 );
