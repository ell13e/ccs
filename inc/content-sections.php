<?php
/**
 * Content helpers for inner templates: split page content into an intro and
 * headed sections, and list services in reading order.
 *
 * Inner templates lay a page's own editor copy into designed components (an
 * accordion on the FAQs page, a lede over the service cards on the services
 * hub) without asking editors to use anything but ordinary paragraphs and
 * headings. Everything before the first heading is the intro; each h2 (or h3,
 * when the page has no h2) starts a section that runs to the next one.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Split filtered content (the_content output) at its top-level headings.
 *
 * @param string $html Filtered post content.
 * @return array{intro: string, sections: array<int, array{heading: string, body: string}>}
 */
function ccs_content_sections( $html ) {
	$out = array(
		'intro'    => $html,
		'sections' => array(),
	);

	$level = preg_match( '#<h2[\s>]#i', $html ) ? '2' : '3';

	if ( ! preg_match_all( '#<h' . $level . '[^>]*>(.*?)</h' . $level . '>#is', $html, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
		return $out;
	}

	$out['intro'] = trim( substr( $html, 0, $m[0][0][1] ) );
	$count        = count( $m );

	for ( $i = 0; $i < $count; $i++ ) {
		$from              = $m[ $i ][0][1] + strlen( $m[ $i ][0][0] );
		$to                = isset( $m[ $i + 1 ] ) ? $m[ $i + 1 ][0][1] : strlen( $html );
		$out['sections'][] = array(
			'heading' => trim( wp_strip_all_tags( $m[ $i ][1][0] ) ),
			'body'    => trim( substr( $html, $from, $to - $from ) ),
		);
	}

	return $out;
}

/**
 * "Check with" (client, 22 Dec 2026: never certain about anything we could be
 * liable for, and always signpost). One note, used wherever the site mentions
 * funding, benefits, assessments, health or the law, so the wording and links
 * are changed in one place. Links checked: GOV.UK and nhs.uk only.
 *
 * @param string $style Link style attribute, for emails.
 * @return string Escaped HTML, without a wrapper.
 */
function ccs_check_note( $style = '' ) {
	$a = static function ( $url, $text ) use ( $style ) {
		return '<a href="' . esc_url( $url ) . '"' . ( '' !== $style ? ' style="' . esc_attr( $style ) . '"' : '' ) . '>' . esc_html( $text ) . '</a>';
	};
	return sprintf(
		/* translators: 1: council link, 2: NHS link, 3: benefits link. */
		esc_html__( 'This is general information, not advice, and rules can change. To check what applies to you, ask %1$s, your GP or %2$s. For benefits, see %3$s.', 'ccs-wp-theme' ),
		$a( 'https://www.gov.uk/find-local-council', __( 'your local council', 'ccs-wp-theme' ) ),
		$a( 'https://www.nhs.uk/social-care-and-support/', __( 'the NHS', 'ccs-wp-theme' ) ),
		$a( 'https://www.gov.uk/browse/benefits', __( 'GOV.UK', 'ccs-wp-theme' ) )
	);
}

/**
 * The second set of questions on the FAQs page (Nov 2026): a hundred
 * questions the client wrote, in topics that match the services, each topic
 * with its further reading. Kept as data (inc/data/more-faqs.json) because
 * they are shown in two places: in full on the FAQs page, and as a link from
 * each service page to its own topic. To change a question, edit that file.
 *
 * @return array { title, intro, groups: [ heading, id, service, items: [ n, q, a ], links: [ label, url ] ] }
 */
function ccs_more_faqs() {
	static $data = null;
	if ( null === $data ) {
		$file = get_template_directory() . '/inc/data/more-faqs.json';
		$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array();
		if ( ! is_array( $data ) || empty( $data['groups'] ) ) {
			$data = array( 'title' => '', 'intro' => '', 'groups' => array() );
		}
	}
	return $data;
}

/**
 * The topic of extra questions that belongs to one service, if there is one.
 *
 * @param string $slug Service slug.
 * @return array|null
 */
function ccs_more_faqs_for_service( $slug ) {
	foreach ( ccs_more_faqs()['groups'] as $group ) {
		if ( '' !== $group['service'] && $group['service'] === $slug ) {
			return $group;
		}
	}
	return null;
}

/**
 * Mark a paragraph that is nothing but a link ("Read the NHS guide to home
 * care") so it can be styled as a line of its own with a full-size touch
 * target, rather than as a 22px inline link (rule 14). The page's own text
 * is not changed; only a class is added on the way out.
 *
 * @param string $html Answer HTML.
 * @return string
 */
function ccs_mark_link_lines( $html ) {
	return (string) preg_replace( '#<p>\s*(<a\s[^>]*>(?:(?!</a>).)*</a>)\s*</p>#is', '<p class="link-line">$1</p>', (string) $html );
}

/**
 * Published services in the site's reading order: everyday care first, the
 * most specialist last (the homepage order). menu_order is 0 on every seeded
 * service, so ordering by it alone fell back to alphabetical and opened on
 * Complex Care. Services not in the list follow in menu_order, then title.
 *
 * @param int $limit Maximum number of services.
 * @return WP_Post[]
 */
function ccs_ordered_services( $limit = 40 ) {
	$services = get_posts(
		array(
			'post_type'      => 'service',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
		)
	);

	$rank = array_flip( function_exists( 'ccs_service_order' ) ? ccs_service_order() : array( 'domiciliary-care', 'respite-care', 'complex-care' ) );
	usort(
		$services,
		static function ( $a, $b ) use ( $rank ) {
			return ( $rank[ $a->post_name ] ?? PHP_INT_MAX ) <=> ( $rank[ $b->post_name ] ?? PHP_INT_MAX );
		}
	);

	return $services;
}

/**
 * Give every h2 in filtered content an id and return them as a contents list.
 *
 * Existing ids are kept, so a heading an editor has already linked to keeps
 * its anchor. Duplicate headings get -2, -3 suffixes.
 *
 * @param string $html Filtered post content.
 * @return array{html: string, toc: array<string, string>} Content with ids, and id => heading text.
 */
function ccs_content_anchors( $html ) {
	$toc  = array();
	$used = array();

	$html = preg_replace_callback(
		'#<h2(\s[^>]*)?>(.*?)</h2>#is',
		static function ( $m ) use ( &$toc, &$used ) {
			$attrs = isset( $m[1] ) ? $m[1] : '';
			$label = trim( wp_strip_all_tags( $m[2] ) );

			if ( '' === $label ) {
				return $m[0];
			}

			if ( preg_match( '#\sid=(["\'])(.*?)\1#i', $attrs, $idm ) ) {
				$id = $idm[2];
			} else {
				$base = sanitize_title( $label );
				$base = '' !== $base ? $base : 'section';
				$id   = $base;
				$n    = 2;
				while ( isset( $used[ $id ] ) ) {
					$id = $base . '-' . $n++;
				}
				$attrs .= ' id="' . esc_attr( $id ) . '"';
			}

			$used[ $id ] = true;
			$toc[ $id ]  = $label;

			return '<h2' . $attrs . '>' . $m[2] . '</h2>';
		},
		$html
	);

	return array(
		'html' => $html,
		'toc'  => $toc,
	);
}

/**
 * The published fee schedule, grouped into cards (Customizer > Care Costs >
 * Fee schedule; one line per rate: group | rate | Mon–Fri | Sat–Sun).
 *
 * @return array<string, array<int, array{label:string,weekday:string,weekend:string,night:bool}>>
 */
function ccs_fee_schedule() {
	$raw = (string) get_theme_mod(
		'ccs_fee_schedule',
		class_exists( 'CCS_Theme_Customizer' ) ? CCS_Theme_Customizer::default_fee_schedule() : ''
	);
	$cards = array();
	foreach ( preg_split( '/\R/', $raw ) ?: array() as $line ) {
		$cols = array_map( 'trim', explode( '|', $line ) );
		if ( count( $cols ) < 3 || '' === $cols[0] ) {
			continue;
		}
		$cards[ $cols[0] ][] = array(
			'label'   => $cols[1],
			'weekday' => $cols[2],
			'weekend' => isset( $cols[3] ) ? $cols[3] : '',
			'night'   => (bool) preg_match( '/\bnight\b/i', $cols[1] ),
		);
	}
	return $cards;
}

/**
 * The lowest hourly rate in a group of the fee schedule ("Help at home",
 * "Complex care"), as printed ("£36.38"), or '' if the group is missing.
 *
 * @param string $group Group name from the schedule.
 * @return string
 */
function ccs_fee_from( $group ) {
	$rows = ccs_fee_schedule();
	$low  = null;
	foreach ( isset( $rows[ $group ] ) ? $rows[ $group ] : array() as $row ) {
		foreach ( array( $row['weekday'], $row['weekend'] ) as $price ) {
			$n = (float) preg_replace( '/[^0-9.]/', '', (string) $price );
			if ( $n > 0 && ( null === $low || $n < $low ) ) {
				$low = $n;
			}
		}
	}
	return null === $low ? '' : '£' . number_format( $low, 2 );
}

/**
 * Keep "from £X an hour" in the FAQs in step with the rates (client, Dec
 * 2026: "can be automatically updated dependent on fees"). The FAQ page's
 * answer names two figures; each is swapped for the lowest current rate of
 * its group in Customizer > Care Costs, so changing the fees changes the
 * answer and its FAQ schema. Any other wording the client writes is left as
 * it is.
 *
 * @param string $html Content.
 * @return string
 */
function ccs_live_fees_in_text( $html ) {
	if ( false === strpos( (string) $html, 'start from £' ) && false === strpos( (string) $html, 'starts from £' ) ) {
		return $html;
	}
	$help    = ccs_fee_from( 'Help at home' );
	$complex = ccs_fee_from( 'Complex care' );
	if ( $help ) {
		$html = preg_replace( '/(domiciliary and respite care start from )£[0-9]+(?:\.[0-9]{2})?/u', '${1}' . $help, $html );
	}
	if ( $complex ) {
		$html = preg_replace( '/(Complex care starts from )£[0-9]+(?:\.[0-9]{2})?/u', '${1}' . $complex, $html );
	}
	return $html;
}
add_filter( 'the_content', 'ccs_live_fees_in_text', 9 );

/**
 * Charges that apply on top of every rate (Customizer > Care Costs >
 * Additional charges; one per line: what it is | the price).
 *
 * @return array<int, array{label:string,price:string}>
 */
function ccs_fee_extras() {
	$raw  = (string) get_theme_mod(
		'ccs_cost_extras',
		class_exists( 'CCS_Theme_Customizer' ) ? CCS_Theme_Customizer::default_cost_extras() : ''
	);
	$rows = array();
	foreach ( preg_split( '/\R/', $raw ) ?: array() as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts  = array_map( 'trim', explode( '|', $line, 2 ) );
		$rows[] = array(
			'label' => $parts[0],
			'price' => isset( $parts[1] ) ? $parts[1] : '',
		);
	}
	return $rows;
}

/**
 * Which rate cards apply to each service page. Services not listed show all.
 *
 * @param string $slug Service slug.
 * @return string[] Card group names.
 */
function ccs_fee_groups_for_service( $slug ) {
	$map = apply_filters(
		'ccs_fee_groups_for_service',
		array(
			'domiciliary-care' => array( 'Help at home' ),
			'respite-care'     => array( 'Help at home', 'Nights' ),
			'complex-care'     => array( 'Complex care', 'Nights' ),
		)
	);
	return isset( $map[ $slug ] ) ? $map[ $slug ] : array();
}

/**
 * A service's starting price as a tag on its card photo (Nov 2026, client:
 * the price "not inside the card"). A solid white pill, so it stays legible
 * on any photo without a scrim (rule 15).
 *
 * @param string $slug Service slug.
 * @return string Markup, or '' when there is no published price.
 */
function ccs_service_price_tag( $slug ) {
	$groups = ccs_fee_groups_for_service( $slug );
	$fees   = ccs_fee_schedule();
	if ( ! $groups || ! isset( $fees[ $groups[0] ][0] ) ) {
		return '';
	}
	$first = $fees[ $groups[0] ][0];
	return '<p class="svc-card__tag">' . esc_html__( 'From', 'ccs-wp-theme' ) . ' <strong>' . esc_html( $first['weekday'] ) . '</strong> '
		. esc_html( $first['night'] ? __( 'a night', 'ccs-wp-theme' ) : __( 'an hour', 'ccs-wp-theme' ) ) . '</p>';
}

/**
 * Bank holidays in the current fee year (Customizer > Care Costs; one per
 * line: date | name). Christmas Day, Boxing Day and New Year's Day are
 * charged at treble and the rest at double, as the fee schedule says; a
 * substitute day is treated as an ordinary bank holiday.
 *
 * @return array<int, array{date:string,day:string,name:string,rate:string}>
 */
function ccs_bank_holidays() {
	$raw  = (string) get_theme_mod(
		'ccs_bank_holidays',
		class_exists( 'CCS_Theme_Customizer' ) ? CCS_Theme_Customizer::default_bank_holidays() : ''
	);
	$days = array();
	foreach ( preg_split( '/\R/', $raw ) ?: array() as $line ) {
		$cols = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( count( $cols ) < 2 || '' === $cols[0] ) {
			continue;
		}
		$time   = strtotime( $cols[0] );
		$treble = preg_match( '/christmas day|boxing day|new year/i', $cols[1] ) && ! preg_match( '/substitute/i', $cols[1] );
		$days[] = array(
			'date' => $cols[0],
			'day'  => $time ? wp_date( 'l', $time, new DateTimeZone( 'UTC' ) ) : '',
			'name' => $cols[1],
			'rate' => $treble ? __( 'Treble', 'ccs-wp-theme' ) : __( 'Double', 'ccs-wp-theme' ),
		);
	}
	return $days;
}

/**
 * The daytime hourly rates as numbers, for the cost estimator: the first row
 * of each hourly group in the fee schedule.
 *
 * @return array<int, array{name:string,weekday:float,weekend:float}>
 */
function ccs_estimator_rates() {
	$out = array();
	foreach ( ccs_fee_schedule() as $group => $rows ) {
		if ( empty( $rows[0] ) || $rows[0]['night'] ) {
			continue;
		}
		$wd = (float) preg_replace( '/[^0-9.]/', '', $rows[0]['weekday'] );
		$we = (float) preg_replace( '/[^0-9.]/', '', $rows[0]['weekend'] );
		if ( $wd > 0 ) {
			$out[] = array(
				'name'    => $group,
				'weekday' => $wd,
				'weekend' => $we > 0 ? $we : $wd,
			);
		}
	}
	return $out;
}
