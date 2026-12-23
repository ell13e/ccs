<?php
/**
 * One-time page text updates shipped with the theme.
 *
 * Page text lives in the WordPress database, so copy changes the client has
 * approved would otherwise only exist on the site where they were made. Each
 * update file holds, per page, the old text and the new. An update is applied
 * only where the page still holds exactly the old text: anything the client
 * has edited since is left alone. WordPress keeps a revision of every page it
 * changes, so each can be undone from the editor.
 *
 * Nov 2026: the approved copy rewrites (docs/COPY-REWRITES-FOR-APPROVAL.md)
 * and the em-dash clean-up (copy-update-2026-11); then a pass removing the
 * AI-writing tells left after it (copy-update-2026-11b, client: "scan the
 * entire website for ai copy and rewrite"): filler "actually", "properly",
 * and the "X, not Y" contrasts and "that is the whole point" lines. Each b
 * row's old text is the page as the first update leaves it, so on a fresh
 * site the two run in order.
 *
 * Links in the files are written with the address of the site they were
 * made on, or as {home}; both are compared as the current site's address,
 * so a page with links still matches on the live site.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Apply each update file once.
 */
function ccs_apply_content_updates() {
	// 11c (Nov 2026, user: "why is this not backlinked"): the About page's
	// closing "Learn more about the home care services…" line becomes a link
	// to the services page. It was bold text that read as a link and was not one.
	// 11d (Nov 2026, client): the FAQ's "How quickly can care start?" answer now
	// says "often starts within a month", matching the homepage steps intro.
	// 11e: the same sentence, shortened after the client's copy review.
	// 11f (Nov 2026, client): the FAQ page's seven questions replaced by the
	// client's fourteen "Questions about care at home", each with its NHS,
	// council or CQC link.
	// 11g (Nov 2026, client: "why is getting started signposted in resources"):
	// the Resources page no longer lists Getting started, which is a step in
	// arranging care and sits under About, and its line about the common
	// questions names what the new questions cover.
	// 11i (Nov 2026, the client's review of Getting started, "a light edit, not a
	// rewrite"): four passages replaced with her wording (no "sales call", no
	// "being processed", no suggestion that the plan starts out wrong); the first
	// call and the assessment visit are each said to be free; the on-call number
	// is said not to be an emergency service.
	// 11j (Nov 2026, client's text): the Getting started lead paragraph.
	// 11k (Nov 2026, client: "dont promise a team of two to four carers, or that
	// we will working to the hospital discharge date, but that we wil try"):
	// Getting started no longer gives a team size, and says we will do our best
	// to have care ready for the day someone comes home.
	// 11h (Nov 2026, client's notes on the services wording): seven service
	// descriptions say what the carer does. Overnight and continuous care are told
	// apart; "pain relief", "rest peacefully" and "medication on time" are gone.
	$updates = array( 'copy-update-2026-11', 'copy-update-2026-11b', 'copy-update-2026-11c', 'copy-update-2026-11d', 'copy-update-2026-11e', 'copy-update-2026-11f', 'copy-update-2026-11g', 'copy-update-2026-11h', 'copy-update-2026-11i', 'copy-update-2026-11j', 'copy-update-2026-11k' );
	$home    = untrailingslashit( home_url() );
	// The site the first file was made on; its links carry this address.
	$tok   = static function ( $s ) use ( $home ) {
		return str_replace( array( $home, 'http://127.0.0.1:9401' ), '{home}', (string) $s );
	};
	$untok = static function ( $s ) use ( $home ) {
		return str_replace( '{home}', $home, (string) $s );
	};
	$done    = (array) get_option( 'ccs_content_updates_done', array() );

	foreach ( $updates as $key ) {
		if ( in_array( $key, $done, true ) ) {
			continue;
		}
		$file = get_template_directory() . '/inc/data/' . $key . '.json';
		$rows = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null;
		if ( ! is_array( $rows ) ) {
			continue;
		}

		foreach ( $rows as $row ) {
			// By slug at any level: get_page_by_path() needs the full path, which
			// misses child pages such as Resources > FAQs.
			$found = get_posts( array( 'name' => $row['slug'], 'post_type' => $row['type'], 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
			$post  = $found ? $found[0] : null;
			if ( ! $post instanceof WP_Post ) {
				continue;
			}
			$change = array( 'ID' => $post->ID );
			// Compare on trimmed text with normalised line endings, so a save
			// through the editor that only touched whitespace still matches.
			$norm = static function ( $s ) {
				return trim( str_replace( "\r\n", "\n", (string) $s ) );
			};
			if ( $tok( $norm( $post->post_content ) ) === $tok( $norm( $row['old_content'] ) ) && $row['old_content'] !== $row['new_content'] ) {
				$change['post_content'] = $untok( $tok( $row['new_content'] ) );
			}
			if ( $tok( $norm( $post->post_excerpt ) ) === $tok( $norm( $row['old_excerpt'] ) ) && $row['old_excerpt'] !== $row['new_excerpt'] ) {
				$change['post_excerpt'] = $untok( $tok( $row['new_excerpt'] ) );
			}
			if ( isset( $row['old_title'], $row['new_title'] ) && $post->post_title === $row['old_title'] ) {
				$change['post_title'] = $row['new_title'];
			}
			if ( count( $change ) > 1 ) {
				wp_update_post( wp_slash( $change ) );
			}
		}

		$done[] = $key;
		update_option( 'ccs_content_updates_done', $done, false );
	}
}

/**
 * One-time featured-image swaps (Nov 2026). Each applies only while the post
 * still uses the old image, so a photo the client has chosen is never replaced.
 *
 * - "Paying for home care in Kent": the autumn-leaves strip (1350x400) cropped
 *   badly into blog cards; it now uses the Easter activity photo, which is
 *   already in the media library.
 */
function ccs_apply_thumbnail_updates() {
	if ( get_option( 'ccs_thumbnail_updates_2026_11' ) ) {
		return;
	}
	$swaps = array(
		array( 'post' => 'paying-for-home-care-in-kent', 'from' => 'client-creative-activity-autumn-leaves', 'to' => 'client-easter-activity' ),
	);
	foreach ( $swaps as $swap ) {
		$found = get_posts( array( 'name' => $swap['post'], 'post_type' => 'post', 'numberposts' => 1, 'suppress_filters' => true ) );
		if ( ! $found ) {
			continue;
		}
		$current = (int) get_post_thumbnail_id( $found[0]->ID );
		if ( ! $current || false === strpos( basename( (string) get_attached_file( $current ) ), $swap['from'] ) ) {
			continue;
		}
		$target = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => -1, 'fields' => 'ids' ) );
		foreach ( $target as $att ) {
			if ( 0 === strpos( basename( (string) get_attached_file( $att ) ), $swap['to'] ) ) {
				set_post_thumbnail( $found[0]->ID, $att );
				break;
			}
		}
	}
	update_option( 'ccs_thumbnail_updates_2026_11', 1, false );
}

/**
 * Current Vacancies hero (Nov 2026). It showed the same summer-party photo as
 * the About hero; it now shows a team member at an apprenticeships fair, which
 * suits a jobs page. Imported once into the Media Library (found again by its
 * theme path, never duplicated) and set only while the page still uses the old
 * image, so a photo the client has chosen is left alone.
 */
function ccs_apply_vacancies_hero_update() {
	if ( get_option( 'ccs_vacancies_hero_2026_11' ) ) {
		return;
	}
	update_option( 'ccs_vacancies_hero_2026_11', 1, false );

	$page = get_page_by_path( 'careers/current-vacancies' );
	if ( ! $page instanceof WP_Post ) {
		return;
	}
	$current = (int) get_post_thumbnail_id( $page->ID );
	if ( $current && false === strpos( basename( (string) get_attached_file( $current ) ), 'home-hero-desktop' ) ) {
		return;
	}

	$rel      = 'assets/images/site-photos/careers-apprenticeships-fair.webp';
	$existing = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'meta_key' => '_ccs_source_theme_path', 'meta_value' => $rel, 'fields' => 'ids' ) );
	$att      = $existing ? (int) $existing[0] : 0;

	if ( ! $att ) {
		$source = get_template_directory() . '/' . $rel;
		$upload = wp_upload_dir();
		if ( ! file_exists( $source ) || ! empty( $upload['error'] ) ) {
			return;
		}
		$name = wp_unique_filename( $upload['path'], wp_basename( $source ) );
		$dest = trailingslashit( $upload['path'] ) . $name;
		if ( ! copy( $source, $dest ) ) {
			return;
		}
		$att = wp_insert_attachment(
			array(
				'post_mime_type' => 'image/webp',
				'post_title'     => __( 'Careers: apprenticeships fair', 'ccs-wp-theme' ),
				'post_status'    => 'inherit',
			),
			$dest
		);
		if ( is_wp_error( $att ) || ! $att ) {
			return;
		}
		require_once ABSPATH . 'wp-admin/includes/image.php';
		wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $dest ) );
		update_post_meta( $att, '_ccs_source_theme_path', $rel );
	}

	set_post_thumbnail( $page->ID, $att );
}

/**
 * Costs extras as "charge | price" rows (Nov 2026, costs section redesign).
 *
 * A site that saved the extras list in the Customizer while it still held the
 * old sentence-per-line default would keep showing sentences in the new table.
 * Where the saved value is exactly that old default, drop it so the new
 * default rows apply. Anything the client wrote themselves is left alone.
 */
function ccs_apply_cost_extras_update() {
	if ( get_option( 'ccs_cost_extras_rows_done' ) ) {
		return;
	}

	$old_default = implode( "\n", array(
		'A one-off £30 fee when we set up your care package',
		'Evenings, weekends and complex care are charged at higher rates',
		'Bank holidays are charged at double, and Christmas Day, Boxing Day and New Year’s Day at treble',
		'Escort visits add mileage at 50p per mile, plus any parking',
	) );

	$saved = get_theme_mod( 'ccs_cost_extras', null );
	if ( is_string( $saved ) && trim( str_replace( "\r", '', $saved ) ) === $old_default ) {
		remove_theme_mod( 'ccs_cost_extras' );
	}

	update_option( 'ccs_cost_extras_rows_done', 1, false );
}

/**
 * "Working for Us" becomes "Working with us" (Nov 2026, user). The page title
 * and its careers-menu label are renamed once, and only while they still read
 * exactly the old way, so a title the client has since changed is left alone.
 * The address stayed /careers/working-for-us/ until 24 Nov 2026, when it was
 * changed to match the title (see ccs_working_with_us_address() below).
 */
function ccs_apply_working_with_us_rename() {
	if ( get_option( 'ccs_working_with_us_renamed' ) ) {
		return;
	}
	$targets = get_posts(
		array(
			'post_type'        => array( 'page', 'nav_menu_item' ),
			'post_status'      => 'any',
			'title'            => 'Working for Us',
			'numberposts'      => 20,
			'suppress_filters' => true,
		)
	);
	foreach ( $targets as $target ) {
		if ( 'Working for Us' === $target->post_title ) {
			wp_update_post( array( 'ID' => $target->ID, 'post_title' => 'Working with us' ) );
		}
	}
	update_option( 'ccs_working_with_us_renamed', 1, false );
}

/**
 * Shorter careers-menu labels (Nov 2026, user: "nav bar is still cramped").
 * The careers bar held four long labels and two buttons in 1184px, so the
 * logo touched the first link. "Professional Development" and "Current
 * Vacancies" become "Development" and "Vacancies" in the menu only: the page
 * titles are unchanged. Applied once, and only to labels that still read
 * exactly the old way.
 */
function ccs_apply_short_careers_menu_labels() {
	if ( get_option( 'ccs_short_careers_menu_labels_v2' ) ) {
		return;
	}
	// A menu item for a page has no label of its own until one is typed: it
	// shows the page's title. So find the items by the page they point to,
	// and label only those still unlabelled or still carrying the page title.
	$labels = array(
		'professional-development' => 'Development',
		'current-vacancies'        => 'Vacancies',
	);
	foreach ( $labels as $slug => $new ) {
		$pages = get_posts( array( 'name' => $slug, 'post_type' => 'page', 'post_status' => 'publish', 'numberposts' => 1, 'suppress_filters' => true ) );
		if ( empty( $pages ) ) {
			continue;
		}
		$items = get_posts(
			array(
				'post_type'        => 'nav_menu_item',
				'post_status'      => 'any',
				'numberposts'      => 20,
				'meta_key'         => '_menu_item_object_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- one-time update.
				'meta_value'       => (string) $pages[0]->ID, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- one-time update.
				'suppress_filters' => true,
			)
		);
		foreach ( $items as $item ) {
			if ( '' === $item->post_title || $pages[0]->post_title === $item->post_title ) {
				wp_update_post( array( 'ID' => $item->ID, 'post_title' => $new ) );
			}
		}
	}
	update_option( 'ccs_short_careers_menu_labels_v2', 1, false );
}

/**
 * Friendlier opening on "Working with us" (Nov 2026, user: "the para could be
 * reworded more friendly"). Replaces the page's first paragraph once, and
 * only while it still reads exactly as shipped, so wording the client has
 * since changed is left alone. WordPress keeps a revision.
 */
function ccs_apply_working_intro_reword() {
	if ( get_option( 'ccs_working_intro_reworded' ) ) {
		return;
	}
	$old   = 'We are a small, family-run provider based in Maidstone. That shapes the job more than anything else on this page: you work with a handful of regular clients rather than a different address every hour, and you are known by name in the office.';
	$new   = 'We’re a small, family-run team in Maidstone, and you’ll feel that from your first day. You’ll look after a handful of regular clients and get to know them well, and everyone in the office will know your name.';
	$pages = get_posts( array( 'name' => 'working-with-us', 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! empty( $pages ) && false !== strpos( $pages[0]->post_content, $old ) ) {
		wp_update_post( wp_slash( array( 'ID' => $pages[0]->ID, 'post_content' => str_replace( $old, $new, $pages[0]->post_content ) ) ) );
	}
	update_option( 'ccs_working_intro_reworded', 1, false );
}

/**
 * The services hub no longer says "three kinds of home care" (Nov 2026, user
 * approved the reword: the site now has eight services). No count is given,
 * so the sentence holds if services are added. Replaces the first two sentences
 * and drops the third, once, each only while it still reads exactly as shipped. WordPress keeps a
 * revision.
 */
function ccs_apply_services_intro_reword() {
	if ( get_option( 'ccs_services_intro_reword_2026_11' ) ) {
		return;
	}
	// Each sentence is swapped on its own, so one the client has edited is left alone.
	$swaps = array(
		'We provide three kinds of home care across Maidstone and the surrounding Kent towns.' => 'We provide home care across Maidstone and the surrounding Kent towns.',
		'Most people start with one and move between them as things change' => 'Most people start with one kind of care and move between them as things change',
		// The closing sentence went (user: "i hate this wording"), in either form the page may hold.
		' That is the point of arranging care with one provider rather than several.' => '',
		' — which is the point of arranging care with one provider rather than several.' => '.',
	);
	$pages = get_posts( array( 'name' => 'home-care-services-kent', 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! empty( $pages ) ) {
		$content = strtr( $pages[0]->post_content, $swaps );
		if ( $content !== $pages[0]->post_content ) {
			wp_update_post( wp_slash( array( 'ID' => $pages[0]->ID, 'post_content' => $content ) ) );
		}
	}
	update_option( 'ccs_services_intro_reword_2026_11', 1, false );
}

/**
 * The client's notes on the services wording (Nov 2026). Once, and each
 * sentence only while it still reads as shipped, so anything edited since is
 * left alone. WordPress keeps a revision.
 *   - "Most people start with one kind of care and move between them as
 *     things change" goes from the services page intro (it read as if moving
 *     between services were the norm).
 *   - "Choosing between them" keeps its reassurance and drops the guess at
 *     how much support people end up needing.
 *   - Two sentences on that page lose their dashes (house style).
 *   - The services page says we will do our best to have care ready for a
 *     hospital discharge, in place of "we work to the discharge date".
 *   - Overnight care no longer promises that anyone will "rest peacefully".
 */
function ccs_apply_services_wording_2026_11h() {
	if ( get_option( 'ccs_services_wording_2026_11m' ) ) {
		return;
	}
	$edit = static function ( $slug, $type, $swaps ) {
		$found = get_posts( array( 'name' => $slug, 'post_type' => $type, 'post_status' => 'any', 'numberposts' => 1, 'suppress_filters' => true ) );
		if ( $found ) {
			$content = strtr( $found[0]->post_content, $swaps );
			if ( $content !== $found[0]->post_content ) {
				wp_update_post( wp_slash( array( 'ID' => $found[0]->ID, 'post_content' => $content ) ) );
			}
		}
	};
	$edit(
		'home-care-services-kent',
		'page',
		array(
			' Most people start with one kind of care and move between them as things change.' => '',
			'If you are not sure which service fits, you do not need to decide before calling. The assessment visit exists to work that out with you.' => 'If you already know what kind of care you need, that’s great. If you don’t, please don’t worry. Tell us what’s been feeling hard lately, and we’ll work out the rest together.',
			'Not sure which kind of care is right? That’s fine. You don’t need to know before you call. We’ll come and see you, and work it out together.' => 'If you already know what kind of care you need, that’s great. If you don’t, please don’t worry. Tell us what’s been feeling hard lately, and we’ll work out the rest together.',
			'You don’t have to know what kind of care you need. Tell us what’s been feeling hard lately, and when we come to see you we’ll work out the rest together.' => 'If you already know what kind of care you need, that’s great. If you don’t, please don’t worry. Tell us what’s been feeling hard lately, and we’ll work out the rest together.',
			// A promise softened to what can be kept (client: say that we will try).
			'If you are coming out of hospital, we work to the discharge date and take a handover from the ward.' => 'If you are coming out of hospital, we will do our best to have care ready for the day you come home, and we take a handover from the ward.',
			// The reassurance stays; the guess at how much support people end up needing goes (client's review), and the wording is softer (client: "friendlier, softer").
			'If you are not sure which service fits, you do not need to decide before calling. The assessment visit exists to work that out, and it is common to start with less support than you expected to need — or more, for a short while, and then step down.' => 'If you already know what kind of care you need, that’s great. If you don’t, please don’t worry. Tell us what’s been feeling hard lately, and we’ll work out the rest together.',
			'If you are not sure which service fits, you do not need to decide before calling. The assessment visit exists to work that out, and it is common to start with less support than you expected to need, or with more for a short while and then step down.' => 'If you already know what kind of care you need, that’s great. If you don’t, please don’t worry. Tell us what’s been feeling hard lately, and we’ll work out the rest together.',
			'the change in breathing — the early signs that keep people out of hospital.' => 'the change in breathing: the early signs that keep people out of hospital.',
			'ring and ask — the honest answer depends' => 'ring and ask. The honest answer depends',
		)
	);
	$edit(
		'overnight-care',
		'service',
		array(
			'providing discreet and compassionate support so you and your loved ones can rest peacefully.' => 'there to help when you need it, so family at home can sleep too.',
		)
	);
	update_option( 'ccs_services_wording_2026_11m', 1, false );
}

/**
 * The About page's closing link, shortened to fit one line (Nov 2026, client:
 * its last two words sat alone on a second line, and split evenly over two
 * lines it "looks worse"). Once, and only while it still reads as shipped.
 */
function ccs_apply_about_link_shorten_2026_11() {
	if ( get_option( 'ccs_about_link_shortened_2026_11' ) ) {
		return;
	}
	$found = get_posts( array( 'name' => 'about-home-care-maidstone', 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( $found ) {
		$content = strtr(
			$found[0]->post_content,
			array(
				'Learn more about the home care services we offer in Maidstone &amp; Kent.' => 'Learn more about our home care services',
				'Learn more about the home care services we offer in Maidstone & Kent.' => 'Learn more about our home care services',
			)
		);
		if ( $content !== $found[0]->post_content ) {
			wp_update_post( wp_slash( array( 'ID' => $found[0]->ID, 'post_content' => $content ) ) );
		}
	}
	update_option( 'ccs_about_link_shortened_2026_11', 1, false );
}

/**
 * Shorter heading on the careers hub (Nov 2026, user: "too long"). The
 * heading is the page's own first h2, so it is changed once in the page,
 * and only while it still reads exactly as shipped.
 */
function ccs_apply_careers_heading_shorten() {
	if ( get_option( 'ccs_careers_heading_shortened' ) ) {
		return;
	}
	$old   = 'Why choose a career with Continuity?';
	$pages = get_posts( array( 'name' => 'careers', 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! empty( $pages ) && false !== strpos( $pages[0]->post_content, $old ) ) {
		wp_update_post( wp_slash( array( 'ID' => $pages[0]->ID, 'post_content' => str_replace( $old, 'Why work with us?', $pages[0]->post_content ) ) ) );
	}
	update_option( 'ccs_careers_heading_shortened', 1, false );
}

/**
 * No named qualifications (Nov 2026, user: "we don't know the specific
 * qualifications we fund"). Two careers pages named Level 2, 3 and 5
 * diplomas. They now say what the company's job adverts say: there are
 * opportunities to take health and social care qualifications. Applied once,
 * and only to text that still reads as shipped.
 */
function ccs_apply_unnamed_qualifications() {
	if ( get_option( 'ccs_unnamed_qualifications' ) ) {
		return;
	}
	$get = static function ( $slug ) {
		$found = get_posts( array( 'name' => $slug, 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => 1, 'suppress_filters' => true ) );
		return $found ? $found[0] : null;
	};

	$page = $get( 'working-with-us' );
	$old  = 'Beyond that we fund the Level 2 and Level 3 Diploma in Adult Care and specialist training in areas like';
	if ( $page && false !== strpos( $page->post_content, $old ) ) {
		wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => str_replace( $old, 'Beyond that there are opportunities to take health and social care qualifications, and specialist training in areas like', $page->post_content ) ) ) );
	}

	$page = $get( 'professional-development' );
	if ( $page && false !== strpos( $page->post_content, 'Level 5 Diploma in Leadership and Management' ) ) {
		$new     = "\n<p>There are opportunities to take health and social care qualifications while you work with us. Tell us where you want to get to and we will talk through which one fits.</p>\n";
		$content = preg_replace( '#(<h2[^>]*>\s*Qualifications we fund\s*</h2>).*?(?=<h2|\z)#s', '$1' . $new, $page->post_content, 1 );
		if ( is_string( $content ) && $content !== $page->post_content ) {
			$content = str_replace( '>Qualifications we fund<', '>Qualifications<', $content );
			wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $content ) ) );
		}
	}
	update_option( 'ccs_unnamed_qualifications', 1, false );
}


/**
 * The page's address matches its title (Nov 2026, client: "that page URL
 * should be working with us"): /careers/working-with-us/, not
 * /careers/working-for-us/. The theme's own code now uses the new slug
 * throughout, so on a site that already has the page it is renamed before
 * anything else looks for it, and the old address is sent on to the new one
 * for good, so no link or bookmark breaks.
 */
function ccs_working_with_us_address() {
	if ( get_option( 'ccs_working_with_us_address' ) ) {
		return;
	}
	$old   = 'working-' . 'for-us';
	$pages = get_posts(
		array(
			'name'             => $old,
			'post_type'        => 'page',
			'post_status'      => 'any',
			'numberposts'      => 1,
			'suppress_filters' => true,
		)
	);
	if ( $pages && ! get_posts( array( 'name' => 'working-with-us', 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => 1, 'suppress_filters' => true ) ) ) {
		wp_update_post(
			array(
				'ID'        => $pages[0]->ID,
				'post_name' => 'working-with-us',
			)
		);
	}
	update_option( 'ccs_working_with_us_address', 1, false );
}
add_action( 'init', 'ccs_working_with_us_address', 5 );

// The old address is sent to the new one in inc/old-site-redirects.php, with the old website's addresses.

/**
 * The About page's closing line is a link (Nov 2026, client, pasting the
 * sentence: it read as a prompt to click and went nowhere). An earlier
 * update was meant to link it, but it looked for the line's older, longer
 * wording, which new sites never had, so the line stayed bold text. It is
 * linked once here, and only where it is still the plain bold line.
 */
function ccs_link_about_services_line_2026_11() {
	if ( get_option( 'ccs_about_services_line_2026_11' ) ) {
		return;
	}
	$found = get_posts( array( 'name' => 'about-home-care-maidstone', 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	update_option( 'ccs_about_services_line_2026_11', 1, false );
	$old = '<strong>Learn more about our home care services</strong>';
	if ( false !== strpos( $found[0]->post_content, $old ) ) {
		$new = '<a href="' . esc_url( home_url( '/home-care-services-kent/' ) ) . '">Learn more about our home care services</a>';
		wp_update_post( wp_slash( array( 'ID' => $found[0]->ID, 'post_content' => str_replace( $old, $new, $found[0]->post_content ) ) ) );
	}
}
add_action( 'init', 'ccs_link_about_services_line_2026_11', 50 );

/**
 * The Respite Care page no longer offers "Emergency respite care" (client,
 * 7 Dec 2026: "we don't do 'fast' care... we work on the basis of matching
 * care staff with clients"). New sites never get the line (it is gone from
 * the starting content); here it is taken off a page that already has it,
 * once, and only that one list item.
 */
function ccs_remove_emergency_respite_2026_12() {
	if ( get_option( 'ccs_remove_emergency_respite_2026_12' ) ) {
		return;
	}
	$found = get_posts( array( 'name' => 'respite-care', 'post_type' => 'service', 'post_status' => 'any', 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	update_option( 'ccs_remove_emergency_respite_2026_12', 1, false );
	$new = preg_replace( '#\s*<li>\s*Emergency respite care\s*</li>#i', '', $found[0]->post_content );
	if ( is_string( $new ) && $new !== $found[0]->post_content ) {
		wp_update_post( wp_slash( array( 'ID' => $found[0]->ID, 'post_content' => $new ) ) );
	}
}
add_action( 'init', 'ccs_remove_emergency_respite_2026_12', 50 );

/**
 * The news article about the summer party at Lainey's Care Farm is not
 * wanted (client, 24 Nov 2026: "I don't need the Lainey's article"). New
 * sites no longer get it; on a site that already has it, it goes to the bin
 * once, where it can be restored.
 */
function ccs_remove_laineys_article_2026_11() {
	if ( get_option( 'ccs_laineys_article_removed_2026_11' ) ) {
		return;
	}
	update_option( 'ccs_laineys_article_removed_2026_11', 1, false );
	$found = get_posts( array( 'name' => 'summer-at-laineys-care-farm', 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( $found ) {
		wp_trash_post( $found[0]->ID );
	}
}
add_action( 'init', 'ccs_remove_laineys_article_2026_11', 60 );

/**
 * The shopping article's text (25 Nov 2026, client: "expand articles not
 * fully written"). The old site's article stopped after promising "a list
 * of essential tips". The first paragraph is the author's, unchanged; the
 * tips follow the NCSC's "Shopping and paying safely online" (reviewed 24
 * Nov 2026), Citizens Advice on card refunds, and Report Fraud, which
 * replaced Action Fraud for England, Wales and Northern Ireland.
 *
 * @param bool $expanded False for the old site's single paragraph.
 * @return string HTML.
 */
function ccs_shopping_article_content( $expanded = true ) {
	$first = '<p>As Black Friday and the holiday shopping season approach, online scams are on the rise. In 2023 alone, £85.9 million was lost to online purchase scams, with 92% of these frauds originating on the internet. To help you stay safe while shopping online, we’ve compiled a list of essential tips. Protect your finances, personal information, and peace of mind with these guidelines.</p>';
	if ( ! $expanded ) {
		return $first;
	}
	$link = static function ( $url, $text ) {
		return '<a href="' . esc_url( $url ) . '">' . $text . '</a>';
	};
	return $first . '
<h2>Check the shop is real</h2>
<p>If you haven’t bought from a shop before, look it up and read what people say about it on websites you trust. Go to the shop by typing its address or searching for it yourself, rather than following a link in an email, text or advert. If a deal looks too good to be true, take a moment before you buy.</p>
<h2>Be wary of links in emails and texts</h2>
<p>If a message doesn’t feel right, don’t click the link. You can forward suspicious emails to report@phishing.gov.uk and suspicious texts to 7726.</p>
<h2>Keep your accounts secure</h2>
<p>Use a strong password that you don’t use anywhere else for your shopping, email and bank accounts, and turn on two-step verification where it’s offered. Some websites now let you sign in with a passkey, which is safer still.</p>
<h2>Only give the details they need</h2>
<p>Fill in only what’s needed to complete the order, and check out as a guest if you don’t need an account. Rather than saving your card with every shop, you can keep it in your phone, browser or password manager.</p>
<h2>Pay in a way that protects you</h2>
<p>A credit card gives you the most protection. If a single item costs more than £100 and no more than £30,000, the card company can be responsible along with the seller if something goes wrong. Debit card payments can often be reversed through chargeback. Never pay a shop you don’t know by bank transfer. ' . $link( 'https://www.citizensadvice.org.uk/consumer/somethings-gone-wrong-with-a-purchase/getting-your-money-back-if-you-paid-by-card-or-paypal/', 'Citizens Advice explains how to get your money back' ) . '.</p>
<h2>If something goes wrong</h2>
<p>Contact your bank straight away, using the number on the back of your card or its official app. Then report it to ' . $link( 'https://www.reportfraud.police.uk/', 'Report Fraud' ) . ' if you live in England, Wales or Northern Ireland, or to Police Scotland on 101 if you live in Scotland.</p>
<p>If you help an older relative or someone you care for with their shopping, these are worth going through together.</p>
<p>This advice is based on guidance from the ' . $link( 'https://www.ncsc.gov.uk/guidance/shopping-online-securely', 'National Cyber Security Centre' ) . '.</p>';
}

/**
 * Give an existing site the expanded shopping article, once, only where the
 * article still holds the old site's single paragraph.
 *
 * @return void
 */
function ccs_expand_shopping_article_2026_11() {
	if ( get_option( 'ccs_expand_shopping_article_2026_11' ) ) {
		return;
	}
	$found = get_posts( array( 'name' => 'stay-safe-online-shopping-tips', 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1 ) );
	if ( ! $found ) {
		return;
	}
	if ( trim( $found[0]->post_content ) === ccs_shopping_article_content( false ) ) {
		wp_update_post( wp_slash( array( 'ID' => $found[0]->ID, 'post_content' => ccs_shopping_article_content() ) ) );
	}
	update_option( 'ccs_expand_shopping_article_2026_11', '1', false );
}

/**
 * The old website's articles instead of the ones written for this build
 * (client, 25 Nov 2026: "copy over these articles instead of the ones we've
 * made up"). Moves the seven written articles to the bin (restorable from
 * Posts > Bin) and adds the old site's shopping article if it is missing,
 * word for word, with its old date and image. The other three old articles
 * and Keelie's are untouched.
 *
 * @return void
 */
function ccs_retire_written_articles_2026_11() {
	if ( get_option( 'ccs_retire_written_articles_2026_11' ) ) {
		return;
	}
	$written = array(
		'signs-a-relative-needs-help-at-home',
		'what-happens-at-a-care-assessment',
		'paying-for-home-care-in-kent',
		'home-care-or-a-care-home',
		'nhs-continuing-healthcare-explained',
		'coming-home-from-hospital-kent',
		'what-home-care-costs-kent-examples',
	);
	foreach ( $written as $slug ) {
		$found = get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => array( 'publish', 'draft', 'private', 'future' ), 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( $found ) {
			wp_trash_post( (int) $found[0] );
		}
	}

	$slug = 'stay-safe-online-shopping-tips';
	if ( ! get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
		$id     = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_author'   => $admins ? (int) $admins[0]->ID : 1,
				'post_title'    => 'Stay Safe While Shopping Online',
				'post_name'     => $slug,
				'post_date'     => '2024-11-27 12:43:42',
				'post_excerpt'  => 'As Black Friday and the holiday shopping season approach, online scams are on the rise.',
				'post_content'  => ccs_shopping_article_content(),
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			$term = get_term_by( 'name', 'News', 'category' );
			if ( ! $term instanceof WP_Term ) {
				$made = wp_insert_term( 'News', 'category' );
				$term = is_wp_error( $made ) ? null : get_term( (int) $made['term_id'], 'category' );
			}
			if ( $term instanceof WP_Term ) {
				wp_set_post_categories( $id, array( (int) $term->term_id ), false );
			}
			if ( function_exists( 'ccs_articles_import_photo' ) ) {
				$photo = ccs_articles_import_photo( 'assets/images/site-photos-extra/cyber-safe-with-ccs.webp', 'Cyber safe with CCS' );
				if ( $photo ) {
					set_post_thumbnail( $id, $photo );
				}
			}
		}
	}
	update_option( 'ccs_retire_written_articles_2026_11', '1', false );
}

/**
 * Sharper photos for the domiciliary and respite services (client's photos,
 * 25 Nov 2026, all with consent). The old ones were 550px files shown on
 * about 34 pages. Swapped once, only where the service still has the old
 * photo (or none), so a photo picked in WordPress is kept.
 *
 * @return void
 */
function ccs_swap_service_photos_2026_11() {
	if ( get_option( 'ccs_swap_service_photos_2026_11' ) || ! function_exists( 'ccs_articles_import_photo' ) ) {
		return;
	}
	$swaps = array(
		'domiciliary-care' => array( 'assets/images/site-photos/ccs-domiciliary-care.webp', 'assets/images/site-photos-extra/domiciliary-care-birthday-at-home.webp', 'Domiciliary care: a birthday at home' ),
		'respite-care'     => array( 'assets/images/site-photos/ccs-respite-care-guitar-1.webp', 'assets/images/site-photos-extra/respite-care-day-out-at-the-castle.webp', 'Respite care: a day out at the castle' ),
	);
	foreach ( $swaps as $slug => $swap ) {
		$found = get_posts( array( 'name' => $slug, 'post_type' => 'service', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( ! $found ) {
			continue;
		}
		$current = (int) get_post_thumbnail_id( $found[0] );
		if ( $current && get_post_meta( $current, '_ccs_source_theme_path', true ) !== $swap[0] ) {
			continue;
		}
		$photo = ccs_articles_import_photo( $swap[1], $swap[2] );
		if ( $photo ) {
			set_post_thumbnail( (int) $found[0], $photo );
		}
	}
	update_option( 'ccs_swap_service_photos_2026_11', '1', false );
}

/**
 * Photos for the three old-site articles that had none (client's photos, 25
 * Nov 2026, all with consent; the old site's own two were an apprenticeship
 * fair and an awards night, unrelated to the articles). Set once, only on an
 * article with no photo, so one picked in WordPress is kept.
 *
 * @return void
 */
function ccs_article_photos_2026_11() {
	if ( get_option( 'ccs_article_photos_2026_11' ) || ! function_exists( 'ccs_articles_import_photo' ) ) {
		return;
	}
	$photos = array(
		'proud-to-be-a-nurse-maidstone'         => array( 'assets/images/site-photos-extra/article-nurse-training-session.webp', 'Team training around a care bed' ),
		'the-right-person-makes-the-difference' => array( 'assets/images/site-photos-extra/article-friends-on-the-sofa.webp', 'Two friends on the sofa' ),
		'end-of-life-care-experience'           => array( 'assets/images/site-photos-extra/caregiver-supporting-patient.webp', 'Hands held in support' ),
	);
	foreach ( $photos as $slug => $photo ) {
		$found = get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( ! $found || has_post_thumbnail( $found[0] ) ) {
			continue;
		}
		$id = ccs_articles_import_photo( $photo[0], $photo[1] );
		if ( $id ) {
			set_post_thumbnail( (int) $found[0], $id );
		}
	}
	update_option( 'ccs_article_photos_2026_11', '1', false );
}

/**
 * Use one business name everywhere: "Continuity of Care Services" (client,
 * 25 Nov 2026). Replaces "Continuity Care Services" in saved content once:
 * page and post titles, text and excerpts, image alt text and captions, the
 * theme's own fields (ccs_ meta), the site title and the Customizer copy.
 * Web and email addresses contain no spaces, so they never match.
 *
 * @return void
 */
function ccs_business_name_2026_11() {
	if ( get_option( 'ccs_business_name_2026_11' ) ) {
		return;
	}
	global $wpdb;
	$old = 'Continuity Care Services';
	$new = 'Continuity of Care Services';
	$like = '%' . $wpdb->esc_like( $old ) . '%';

	foreach ( array( 'post_title', 'post_content', 'post_excerpt' ) as $col ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->posts} SET {$col} = REPLACE({$col}, %s, %s) WHERE {$col} LIKE %s", $old, $new, $like ) );
	}

	// Meta may be serialised, so go through the API rather than REPLACE().
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, post_id, meta_key FROM {$wpdb->postmeta} WHERE meta_value LIKE %s AND ( meta_key LIKE %s OR meta_key = '_wp_attachment_image_alt' )", $like, $wpdb->esc_like( 'ccs_' ) . '%' ) );
	$swap = static function ( $value ) use ( &$swap, $old, $new ) {
		if ( is_string( $value ) ) {
			return str_replace( $old, $new, $value );
		}
		if ( is_array( $value ) ) {
			return array_map( $swap, $value );
		}
		return $value;
	};
	foreach ( (array) $rows as $row ) {
		$value = get_metadata_by_mid( 'post', (int) $row->meta_id );
		if ( $value ) {
			update_metadata_by_mid( 'post', (int) $row->meta_id, $swap( $value->meta_value ) );
		}
	}

	foreach ( array( 'blogname', 'blogdescription' ) as $option ) {
		$value = get_option( $option );
		if ( is_string( $value ) && false !== strpos( $value, $old ) ) {
			update_option( $option, str_replace( $old, $new, $value ) );
		}
	}
	$mods = get_theme_mods();
	if ( is_array( $mods ) ) {
		$changed = $swap( $mods );
		if ( $changed !== $mods ) {
			update_option( 'theme_mods_' . get_option( 'stylesheet' ), $changed );
		}
	}

	clean_post_cache( 0 );
	wp_cache_flush();
	update_option( 'ccs_business_name_2026_11', '1', false );
}

/**
 * The same name change for user names, which articles show as their author
 * (and in their schema): display name, nickname, first and last name.
 *
 * @return void
 */
function ccs_business_name_users_2026_11() {
	if ( get_option( 'ccs_business_name_users_2026_11' ) ) {
		return;
	}
	$old = 'Continuity Care Services';
	$new = 'Continuity of Care Services';
	foreach ( get_users( array( 'search' => '*Continuity*', 'search_columns' => array( 'display_name', 'user_nicename', 'user_login' ) ) ) as $user ) {
		if ( false !== strpos( $user->display_name, $old ) ) {
			wp_update_user( array( 'ID' => $user->ID, 'display_name' => str_replace( $old, $new, $user->display_name ) ) );
		}
	}
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT user_id, meta_key, meta_value FROM {$wpdb->usermeta} WHERE meta_key IN ('nickname','first_name','last_name') AND meta_value LIKE %s", '%' . $wpdb->esc_like( $old ) . '%' ) );
	foreach ( (array) $rows as $row ) {
		update_user_meta( (int) $row->user_id, $row->meta_key, str_replace( $old, $new, $row->meta_value ) );
	}
	update_option( 'ccs_business_name_users_2026_11', '1', false );
}

/**
 * One list of enquiries (Nov 2026): move anything the old consultation form
 * saved ("Consultation Enquiries", post type ccs_enquiry) into Enquiries,
 * where every form on the site saves. The two use the same field names, so
 * each entry keeps its details; it is marked as coming from the old form.
 * Also clears the old form's shortcode from the Contact page.
 *
 * @return void
 */
function ccs_merge_consultation_enquiries_2026_11() {
	if ( get_option( 'ccs_merge_consultation_enquiries_2026_11' ) ) {
		return;
	}
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s", 'ccs_enquiry' ) );
	foreach ( (array) $ids as $id ) {
		$id = (int) $id;
		set_post_type( $id, 'enquiry' );
		if ( '' === (string) get_post_meta( $id, 'enquiry_source', true ) ) {
			update_post_meta( $id, 'enquiry_source', 'Old consultation form' );
		}
	}
	$contact = get_page_by_path( 'contact-us' );
	if ( $contact && '[ccs_consultation_form]' === trim( $contact->post_content ) ) {
		wp_update_post(
			array(
				'ID'           => $contact->ID,
				'post_content' => '',
			)
		);
	}
	delete_transient( 'ccs_dashboard_stats' ); // The dashboard widget's counts (CCS_Dashboard_Widget::TRANSIENT).
	update_option( 'ccs_merge_consultation_enquiries_2026_11', '1', false );
}

/**
 * Sharing images (Nov 2026): five pages shared a picture below LinkedIn's
 * 1200 x 627 minimum (Care guides, Careers, Current vacancies, Domiciliary
 * care, Respite care). Each now has its own 1200 x 630 sharing image, cropped
 * from a real CCS photo (crop only, no colour changes), set in the SEO box's
 * "Sharing image", so the pages' banner photos stay as they are. Only where
 * the page has no sharing image yet.
 *
 * @return void
 */
function ccs_share_images_2026_11() {
	if ( get_option( 'ccs_share_images_2026_11' ) || ! function_exists( 'ccs_articles_import_photo' ) ) {
		return;
	}
	$pages = array(
		array( 'resources/care-guides', 'page', 'share-care-guides.webp', __( 'A hand writing notes on a large sheet of paper with a marker pen', 'ccs-wp-theme' ) ),
		array( 'careers', 'page', 'share-careers.webp', __( 'Members of the team chatting and laughing together on the sofas', 'ccs-wp-theme' ) ),
		array( 'careers/current-vacancies', 'page', 'share-current-vacancies.webp', __( 'Members of the team gathered round a care bed during a training session', 'ccs-wp-theme' ) ),
		array( 'domiciliary-care', 'service', 'share-domiciliary-care.webp', __( 'A smiling carer taking a selfie with an older gentleman in a cardigan and tie', 'ccs-wp-theme' ) ),
		array( 'respite-care', 'service', 'share-respite-care.webp', __( 'Two women in red life jackets hugging and smiling on a boat', 'ccs-wp-theme' ) ),
	);
	foreach ( $pages as $page ) {
		$post = get_page_by_path( $page[0], OBJECT, $page[1] );
		if ( ! $post instanceof WP_Post || get_post_meta( $post->ID, '_ccs_seo_share_image', true ) ) {
			continue;
		}
		$photo = ccs_articles_import_photo( 'assets/images/share/' . $page[2], $page[3] );
		if ( $photo ) {
			update_post_meta( $photo, '_wp_attachment_image_alt', $page[3] );
			update_post_meta( $post->ID, '_ccs_seo_share_image', $photo );
		}
	}
	update_option( 'ccs_share_images_2026_11', '1', false );
}

/**
 * Every one-time update in this file, in the order they were written.
 *
 * Each checks the site before it changes anything and records that it ran,
 * so running the list again changes nothing. Add new updates to the end.
 *
 * @return string[] Function names.
 */
function ccs_content_update_steps() {
	return array(
		'ccs_apply_content_updates',
		'ccs_apply_thumbnail_updates',
		'ccs_apply_vacancies_hero_update',
		'ccs_apply_cost_extras_update',
		'ccs_apply_working_with_us_rename',
		'ccs_apply_short_careers_menu_labels',
		'ccs_apply_working_intro_reword',
		'ccs_apply_services_intro_reword',
		'ccs_apply_services_wording_2026_11h',
		'ccs_apply_about_link_shorten_2026_11',
		'ccs_apply_careers_heading_shorten',
		'ccs_apply_unnamed_qualifications',
		'ccs_retire_written_articles_2026_11',
		'ccs_expand_shopping_article_2026_11',
		'ccs_swap_service_photos_2026_11',
		'ccs_article_photos_2026_11',
		'ccs_business_name_2026_11',
		'ccs_business_name_users_2026_11',
		'ccs_activate_seo_plugin_2026_11',
		'ccs_merge_consultation_enquiries_2026_11',
		'ccs_care_guides_coming_soon_2026_11',
		'ccs_keelie_article_photo_2026_11',
		'ccs_keelie_article_photo_2026_11b',
		'ccs_share_images_2026_11',
		'ccs_news_heading_2026_11',
		'ccs_seo_phrases_2026_11',
		'ccs_seo_titles_2026_11',
		'ccs_page_headings_2026_11',
		'ccs_signs_article_2026_12',
		'ccs_care_home_article_2027_01',
		'ccs_careers_seo_2026_11',
		'ccs_hsc_jobs_article_2027_01',
		'ccs_careers_corrections_2026_11',
		'ccs_cost_article_2027_02',
		'ccs_minimum_visit_2026_11',
		'ccs_carer_article_2027_03',
		'ccs_respite_article_2027_04',
		'ccs_dementia_article_2027_05',
		'ccs_heat_article_2027_06',
		'ccs_article_sources_2026_12',
		'ccs_carer_complaints_2026_12',
		'ccs_heat_seo_2026_12',
		'ccs_about_and_switch_links_2026_12',
		'ccs_hsc_jobs_students_2026_12',
		'ccs_hsc_jobs_limits_2026_12',
		'ccs_working_with_us_students_2026_12',
		'ccs_carer_article_answers_2026_12',
		'ccs_getting_started_notice_2026_12',
		'ccs_finding_what_fits_2026_12',
		'ccs_finding_what_fits_menu_2026_12',
		'ccs_careers_notes_2026_12c',
		'ccs_vacancies_hero_midkent_2026_12',
		'ccs_referral_work_with_2026_12',
		'ccs_faq_private_rates_2026_12',
		'ccs_casey_guide_2026_12',
		'ccs_faq_same_rates_2026_12',
		'ccs_faq_same_rates_2026_12b',
		'ccs_faq_same_rates_2026_12c',
		'ccs_referral_brain_injury_link_2026_12',
		'ccs_finder_signoff_not_zoe_2026_12',
		'ccs_referral_any_professional_2026_12b',
		'ccs_palliative_not_end_of_life_2026_12',
		'ccs_faq_chc_2026_12',
		'ccs_cost_article_chc_2026_12',
		'ccs_working_with_us_itrust_2026_12b',
		'ccs_no_conversation_length_2026_12',
		'ccs_care_guides_off_refresh_2026_12',
		'ccs_casey_article_2026_12',
		'ccs_casey_article_2026_12b',
		'ccs_casey_article_2026_12c',
		'ccs_casey_article_2026_12d',
		'ccs_casey_article_photo_2026_12',
		'ccs_casey_article_photo_2026_12b',
		'ccs_casey_article_2026_12e',
		'ccs_team_descriptions_2026_12',
		'ccs_softer_wording_2026_12',
		'ccs_cross_check_2026_12',
		'ccs_known_carers_2026_12',
		'ccs_dbs_wording_2026_12',
		'ccs_care_guides_softer_2026_12',
	);
}

/**
 * Homepage news heading (client, 27 Nov 2026): "Advice from our team" became
 * "Latest news and updates", and "See all articles" became "See all news and
 * updates", to match the News & Updates page they link to. The new wording is
 * the default in ccs_copy_fields(); this clears a saved copy of the old
 * wording only if it's exactly the old text, so anything the client has
 * written themselves stays.
 *
 * @return void
 */
function ccs_news_heading_2026_11() {
	if ( get_option( 'ccs_news_heading_2026_11' ) ) {
		return;
	}
	$old = array(
		'news_title'  => 'Advice from *our team*',
		'news_button' => 'See all articles',
	);
	foreach ( $old as $key => $text ) {
		if ( trim( (string) get_theme_mod( 'ccs_copy_' . $key, '' ) ) === $text ) {
			remove_theme_mod( 'ccs_copy_' . $key );
		}
	}
	update_option( 'ccs_news_heading_2026_11', '1', false );
}

/**
 * Search phrases from the SEO map (docs/SEO-MAP.md, 30 Nov 2026): one main
 * phrase per page, from Google UK autocomplete, Keyword Planner and the
 * client's own keyword exports, so no two pages chase the same search. Goes
 * into the CCS SEO plugin's "Search phrase" field, which turns on each page's
 * checklist and gives Link ideas the names families use.
 *
 * Only fills an empty field: a phrase the client has typed is never replaced.
 * Services have no phrase field (their SEO box is smaller); their phrases are
 * listed in the map. Contact, team profiles and legal pages are left without
 * one on purpose.
 *
 * @return void
 */
function ccs_seo_phrases_2026_11() {
	if ( get_option( 'ccs_seo_phrases_2026_11' ) ) {
		return;
	}
	$meta = '_ccs_seo_phrase';
	// Pages, by their address.
	$pages = array(
		'about-home-care-maidstone'        => 'Continuity of Care Services',
		'getting-started'                  => 'how to arrange home care',
		'home-care-services-kent'          => 'home care in Kent',
		'costs-and-funding'                => 'home care costs per hour',
		'resources/which-care'             => 'which type of home care do I need',
		'switch-to-us'                     => 'switching home care providers',
		'resources/faqs'                   => 'home care questions',
		'resources'                        => 'home care guides',
		'resources/referral-information'   => 'home care referrals Kent',
		'cqc-and-our-care'                 => 'CQC rated home care Maidstone',
		'who-youll-meet'                   => 'Continuity of Care Services team',
		'careers'                          => 'care jobs Maidstone',
		'careers/current-vacancies'        => 'carer vacancies Maidstone',
		'careers/professional-development' => 'paid carer training Kent',
		'careers/working-with-us'          => 'working as a carer in Kent',
	);
	// Area pages and articles, by slug.
	$by_slug = array(
		'location' => array(
			'maidstone'       => 'home help Maidstone',
			'medway'          => 'home care Medway',
			'tonbridge'       => 'care at home Tonbridge',
			'tunbridge-wells' => 'home care Tunbridge Wells',
			'ashford'         => 'home care Ashford Kent',
			'whitstable'      => 'home care Whitstable',
			'herne-bay'       => 'home care Herne Bay',
			'thanet'          => 'home care Thanet',
			'west-malling'    => 'care at home West Malling',
			'aylesford'       => 'care at home Aylesford',
			'snodland'        => 'care at home Snodland',
			'paddock-wood'    => 'care at home Paddock Wood',
		),
		'post'     => array(
			'end-of-life-care-experience'           => 'end of life care experience',
			'proud-to-be-a-nurse-maidstone'         => 'nurse in home care',
			'why-care-keelies-story'                => 'why work in care',
			'the-right-person-makes-the-difference' => 'loneliness in older people',
			'stay-safe-online-shopping-tips'        => 'online scams older people',
		),
	);
	$set = static function ( $id, $phrase ) use ( $meta ) {
		if ( $id && '' === trim( (string) get_post_meta( $id, $meta, true ) ) ) {
			update_post_meta( $id, $meta, $phrase );
		}
	};
	$set( (int) get_option( 'page_on_front' ), 'home care Maidstone' );
	foreach ( $pages as $path => $phrase ) {
		$page = get_page_by_path( $path );
		if ( $page ) {
			$set( $page->ID, $phrase );
		}
	}
	foreach ( $by_slug as $type => $list ) {
		foreach ( $list as $slug => $phrase ) {
			$found = get_posts(
				array(
					'post_type'      => $type,
					'name'           => $slug,
					'post_status'    => 'any',
					'posts_per_page' => 1,
					'fields'         => 'ids',
				)
			);
			if ( $found ) {
				$set( (int) $found[0], $phrase );
			}
		}
	}
	update_option( 'ccs_seo_phrases_2026_11', '1', false );
}

/**
 * SEO titles and descriptions approved by the client on 30 Nov 2026
 * (docs/SEO-DRAFTS.md): written from each page's own wording and the SEO
 * map's search phrases, replacing short titles ("About Us") and descriptions
 * that were cut off mid-sentence.
 *
 * A field only changes if it's empty or still holds the wording it had when
 * the drafts were written, so anything the client has edited since stays.
 * Pages and area pages use the CCS SEO box's fields; services keep theirs in
 * the Service details box.
 *
 * @return void
 */
function ccs_seo_titles_2026_11() {
	if ( get_option( 'ccs_seo_titles_2026_11' ) ) {
		return;
	}
	$same = static function ( $a, $b ) {
		$n = static function ( $s ) {
			return trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $s ), ENT_QUOTES, 'UTF-8' ) ) );
		};
		return $n( $a ) === $n( $b );
	};
	$put = static function ( $id, $key, $new, $old = '' ) use ( $same ) {
		$now = (string) get_post_meta( $id, $key, true );
		if ( '' === trim( $now ) || ( '' !== $old && $same( $now, $old ) ) ) {
			update_post_meta( $id, $key, $new );
		}
	};
	$changes = array(
		array( 'page', 'about-home-care-maidstone', 'About us: family-run home care in Maidstone', 'Continuity of Care Services: family-run home care in Maidstone, rated Good by the CQC, with a small, matched team for adults and children across Kent.', 'Meet Continuity of Care Services — a CQC-regulated, family-run home care provider in Maidstone and Kent. Real carers, matched to you, not a rota.' , 'About Us' ),
		array( 'page', 'getting-started', 'How to arrange home care in Maidstone and Kent', 'How to arrange home care: a free call to our Maidstone office, a free visit at home, a care plan written with you, and your carers introduced first.', '' , 'Getting Started' ),
		array( 'page', 'home-care-services-kent', 'Home care services in Kent', 'Home care in Kent from a small, matched team: everyday help, respite, overnight, nursing and complex care across Maidstone and Kent. Rated Good by the CQC.', 'Domiciliary, respite and complex care at home across Maidstone and Kent. CQC regulated, matched carers, transparent pricing. Book a free consultation.' , 'Our Care Services' ),
		array( 'page', 'costs-and-funding', 'Home care costs per hour in Kent', 'Home care from £36.38 an hour, sleep-in nights from £242.49 and waking nights from £323. What affects the price, and the ways care can be paid for.', 'Our published rates, what affects them, and the ways care can be paid for.' , 'Costs and funding' ),
		array( 'page', 'switch-to-us', 'Switching home care providers in Kent', 'Changing home care provider? Talk to our Maidstone office first, before giving notice. We plan the start date around your current care, so care carries on.', '' , 'Switching your home care' ),
		array( 'page', 'cqc-and-our-care', 'CQC rated Good: home care in Maidstone', 'Continuity of Care Services is rated Good by the CQC (report published 6 December 2023). See our rating for each of the five questions and the full report.', '' , 'CQC and Our Care' ),
		array( 'location', 'maidstone', 'Home help and care at home in Maidstone', 'Home help and care at home in Maidstone, Bearsted, Loose, Barming, Coxheath and Detling, from a team based in the town, with the same carers every visit.', '' , 'Home Care in Maidstone, Kent' ),
		array( 'service', 'palliative-care', 'Palliative and end of life care at home, Kent', 'End of life and palliative care at home in Kent: help with washing, moving and staying comfortable, alongside your nurses, and support for the family.', '' , 'Palliative Care in Kent' ),
		array( 'service', 'respite-care', '', 'Respite care at home in Maidstone and Kent, for a few hours or a few days. A carer steps in so you can rest, and meets the person you care for first.', '' , 'Respite Care in Kent' ),
	);
	foreach ( $changes as $c ) {
		list( $type, $slug, $title, $desc, $old_desc, $old_title ) = $c;
		$post = 'page' === $type ? get_page_by_path( $slug ) : null;
		if ( 'page' !== $type ) {
			$found = get_posts(
				array(
					'post_type'      => $type,
					'name'           => $slug,
					'post_status'    => 'any',
					'posts_per_page' => 1,
				)
			);
			$post  = $found ? $found[0] : null;
		}
		if ( ! $post ) {
			continue;
		}
		$service = 'service' === $type;
		if ( '' !== $title ) {
			$put( $post->ID, $service ? 'service_seo_title' : 'ccs_seo_title', $title, $old_title );
		}
		$put( $post->ID, $service ? 'service_meta_description' : 'ccs_meta_description', $desc, $old_desc );
	}
	update_option( 'ccs_seo_titles_2026_11', '1', false );
}

/**
 * Main headings approved by the client on 30 Nov 2026 (docs/SEO-DRAFTS.md):
 * "What care costs" becomes "What home care costs" and "Our care services"
 * becomes "Home care services in Kent", so each heading carries the page's
 * search phrase. Only changes a heading that still holds the old wording.
 *
 * @return void
 */
function ccs_page_headings_2026_11() {
	if ( get_option( 'ccs_page_headings_2026_11' ) ) {
		return;
	}
	$changes = array(
		'costs-and-funding'       => array( 'What care costs', 'What home care costs' ),
		'home-care-services-kent' => array( 'Our care services', 'Home care services in Kent' ),
	);
	foreach ( $changes as $path => $pair ) {
		$page = get_page_by_path( $path );
		if ( $page && trim( (string) get_post_meta( $page->ID, 'ccs_page_heading', true ) ) === $pair[0] ) {
			update_post_meta( $page->ID, 'ccs_page_heading', $pair[1] );
		}
	}
	update_option( 'ccs_page_headings_2026_11', '1', false );
}

/**
 * The December guide (client approved 30 Nov 2026; docs/drafts/
 * 2026-12-signs-parent-needs-help.md): for families who notice changes in a
 * parent over Christmas, ready for January, the busiest month for home care
 * searches. The signs and first steps follow three NHS pages (read 30 Nov
 * 2026, linked in the article); what CCS does comes from the Getting started
 * page. No live-in care (CCS doesn't offer it) and no national price range.
 *
 * @return string HTML.
 */
function ccs_signs_article_content() {
	$a = static function ( $url, $text ) {
		return '<a href="' . esc_url( $url ) . '">' . $text . '</a>';
	};
	return '<p>For many families, Christmas is the longest stretch of time spent together all year. A few days under the same roof can show things a short visit or a phone call doesn’t: a fridge that’s emptier than it should be, a story told twice, a parent who seems more tired, or quieter, than last year.</p>
<p>Noticing a change doesn’t mean something is wrong, or that anyone needs care straight away. But if something has stayed with you since, it’s worth looking at calmly, and earlier rather than later. Here are the signs worth paying attention to, and what you can do next.</p>
<h2>Everyday routines</h2>
<p>The NHS suggests thinking about help at home when someone is finding it difficult to cope with daily routines. You might notice that your parent:</p>
<ul>
<li>is finding washing, dressing or getting in and out of the bath harder</li>
<li>isn’t eating proper meals, or there’s little fresh food in the house</li>
<li>has missed medicines, or isn’t sure which tablets they’ve taken</li>
<li>has stopped going out as much, for shopping, appointments or to see friends</li>
<li>is struggling with stairs, or moving more slowly around the house</li>
</ul>
<h2>Around the home</h2>
<p>Sometimes the house tells you more than the conversation does. Things to look out for:</p>
<ul>
<li>unopened post or bills piling up</li>
<li>washing, cleaning or the garden that used to be done and isn’t now</li>
<li>the heating off, or set much lower than usual, in cold weather</li>
<li>new bumps, bruises or marks they can’t explain</li>
</ul>
<h2>Memory and mood</h2>
<p>Everyone forgets things. The NHS lists some early signs of memory problems that are worth talking to a GP about:</p>
<ul>
<li>memory loss, such as forgetting recent events, names and faces</li>
<li>asking the same questions again and again</li>
<li>finding familiar tasks harder, like handling money in a shop</li>
<li>being confused about the time or where they are</li>
<li>struggling to follow a conversation or find the right word</li>
<li>changes in mood, or becoming more withdrawn or anxious</li>
</ul>
<p>The NHS says dementia is not a natural part of ageing, and that it’s important to talk to a GP sooner rather than later if you’re worried about memory problems.</p>
<h2>Talking about it</h2>
<p>Raising it can feel harder than noticing it. A few things that help:</p>
<ul>
<li><strong>Choose a quiet moment</strong>, not the middle of a busy family day.</li>
<li><strong>Ask, rather than tell.</strong> “Is anything getting harder than it used to be?” often opens up more than a list of what you’ve noticed.</li>
<li><strong>Start with what they want to keep doing.</strong> For most people, the aim is to stay at home and independent. Help at home is one way of making that possible.</li>
<li><strong>Keep it going.</strong> It rarely gets settled in one conversation.</li>
</ul>
<h2>What to do next</h2>
<p><strong>1. See the GP</strong> if you’re worried about memory, mood or health. They can check for things that are treatable and refer on if needed.</p>
<p><strong>2. Ask the council for a needs assessment.</strong> It’s free, and anyone can ask for one. Someone from the council asks how your parent is managing everyday tasks and what would help. The NHS says it’s worth having one even if you plan to arrange and pay for care yourself, because it helps you explain what kind of help is needed. In Kent, you can ' . $a( 'https://www.kent.gov.uk/social-care-and-health/adult-social-care/care-and-support/how-to-get-adult-social-care-support/care-needs-assessments', 'ask Kent County Council for a care needs assessment' ) . '.</p>
<p><strong>3. Talk to a home care provider.</strong> Help at home can be a short visit a few times a week or more regular support, and it can change as needs change. If you’re not sure what kind of care would fit, our ' . $a( home_url( '/resources/which-care/' ), 'Finding what fits' ) . ' questions take a couple of minutes.</p>
<h2>How we can help</h2>
<p>If your parent lives in Maidstone or elsewhere in Kent, you can call our Maidstone office for a free first conversation. It takes about twenty minutes, there’s nothing to sign, and no visit is booked unless you want one. You don’t need to have all the answers; tell us what you’ve noticed and we’ll work it out with you.</p>
<p>If it would help, a senior member of our team will visit at home, usually within a few days, also free. Family are welcome to be there. You can read more about ' . $a( home_url( '/getting-started/' ), 'how getting started works' ) . ' and ' . $a( home_url( '/costs-and-funding/' ), 'what care costs' ) . '.</p>
<p>If you live further away, you don’t have to be there for every visit to know how things are going. Every visit is logged, and family members your parent agrees to can see the notes.</p>
<p>' . $a( home_url( '/contact-us/' ), 'Book a free consultation' ) . ' or call ' . $a( 'tel:01622809881', '01622 809 881' ) . '.</p>
<h2>Other places to get advice</h2>
<ul>
<li>' . $a( 'https://www.nhs.uk/social-care-and-support/care-services-equipment-and-care-homes/homecare/', 'NHS: Help at home from a paid carer' ) . '</li>
<li>' . $a( 'https://www.nhs.uk/social-care-and-support/help-from-social-services-and-charities/getting-a-needs-assessment/', 'NHS: Getting a care needs assessment' ) . '</li>
<li>' . $a( 'https://www.nhs.uk/conditions/dementia/symptoms-and-diagnosis/symptoms/', 'NHS: Symptoms of dementia' ) . '</li>
<li>Age UK’s free advice line: ' . $a( 'tel:08006781602', '0800 678 1602' ) . '</li>
</ul>';
}

/**
 * Publish the December guide once, with its SEO title, description and
 * search phrase, in "From the team". Skipped if an article at this address
 * already exists (in any state), so a copy edited or removed by the client
 * is never recreated.
 *
 * @return void
 */
function ccs_signs_article_2026_12() {
	if ( get_option( 'ccs_signs_article_2026_12' ) ) {
		return;
	}
	$slug = 'signs-elderly-parent-needs-help';
	if ( ! get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
		$id     = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish',
					'post_author'  => $admins ? (int) $admins[0]->ID : 1,
					'post_title'   => 'Noticed changes in a parent over Christmas? Signs they may need help at home',
					'post_name'    => $slug,
					'post_excerpt' => 'Spent Christmas with a parent and noticed things have changed? The signs they may need help at home, and what to do next.',
					'post_content' => ccs_signs_article_content(),
				)
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'ccs_seo_title', 'Signs an elderly parent needs help at home' );
			update_post_meta( $id, 'ccs_meta_description', 'Spent Christmas with a parent and noticed things have changed? The signs they may need help at home, and what to do next, from a free assessment to a chat.' );
			update_post_meta( $id, '_ccs_seo_phrase', 'signs elderly parent needs help' );
			$term = get_term_by( 'slug', 'from-the-team', 'category' );
			if ( ! $term instanceof WP_Term ) {
				$made = wp_insert_term( 'From the team', 'category', array( 'slug' => 'from-the-team' ) );
				$term = is_wp_error( $made ) ? null : get_term( (int) $made['term_id'], 'category' );
			}
			if ( $term instanceof WP_Term ) {
				wp_set_post_categories( $id, array( (int) $term->term_id ), false );
			}
		}
	}
	update_option( 'ccs_signs_article_2026_12', '1', false );
}

/**
 * January article (client approved 30 Nov 2026; docs/drafts/
 * 2027-01-home-care-or-care-home.md): home care or a care home, the most
 * common confusion in care searches (SEO map, section 1). Facts from four
 * NHS pages read 30 Nov 2026 (linked in the article) and the site's own
 * pages. The earlier article at /home-care-or-a-care-home/, retired on
 * 25 Nov 2026, stays in the bin; this one has its own address.
 *
 * @return string HTML.
 */
function ccs_care_home_article_content() {
	$a = static function ( $url, $text ) {
		return '<a href="' . esc_url( $url ) . '">' . $text . '</a>';
	};
	return '<p>When someone needs more help, the question often becomes “should they move into a care home?” before anyone has asked whether care could come to them instead. The two are easily confused, but they’re very different, and knowing the difference makes the decision clearer.</p>
<h2>The difference in a sentence</h2>
<ul>
<li><strong>Home care</strong> means carers come to you. You stay in your own home, with your own routines, and the care fits around your day: a visit or two, help through the night, or someone with you around the clock.</li>
<li><strong>A care home</strong> means moving somewhere new, where staff are on hand day and night. The NHS describes two main types: <strong>residential homes</strong>, which provide accommodation and personal care, and <strong>nursing homes</strong>, which also have one or more qualified nurses on duty at all times.</li>
</ul>
<h2>When home care can work well</h2>
<p>The NHS suggests thinking about help at home when someone:</p>
<ul>
<li>is finding it difficult to cope with daily routines, such as washing, dressing and getting out and about</li>
<li>doesn’t want to move into a care home</li>
<li>can still get about their home, and it’s safe for them to live in, or can be made safe with adaptations</li>
</ul>
<p>Home care isn’t only a short visit. It can be ' . $a( home_url( '/services/overnight-care/' ), 'overnight care' ) . ', with a carer who sleeps in or stays awake all night, or ' . $a( home_url( '/services/continuous-care/' ), 'continuous care' ) . ', where a small team takes it in shifts so someone is with you day and night. For health needs beyond everyday support, ' . $a( home_url( '/services/nursing-care/' ), 'nursing care at home' ) . ' is planned and overseen by nurses, and ' . $a( home_url( '/services/complex-care/' ), 'complex care' ) . ' covers things like PEG feeding and epilepsy care.</p>
<h2>When a care home may be the better choice</h2>
<p>The NHS says a care home may be the best option if someone:</p>
<ul>
<li>is struggling to live alone, even with help from friends, family or paid carers</li>
<li>has had a needs assessment that suggested a care home is the best choice</li>
<li>has a complex medical condition that needs specialist attention during the day and night</li>
<li>is recovering from surgery or a serious illness and needs help with daily activities until they get better</li>
</ul>
<p>A care home can also take away the worry of running a home, which for some people is a relief in itself.</p>
<h2>Other options in between</h2>
<p>The NHS also points to options that can help someone stay independent: adapting the home (stair lifts, hand rails), household equipment that makes cooking, cleaning and dressing easier, supported living, and extra care housing or retirement villages.</p>
<h2>What about cost?</h2>
<p>They’re charged differently. Home care is usually charged by the hour, so the cost depends on how much help is needed. Care homes charge a weekly fee, which the NHS says varies with the type of home and where you live, and nursing homes usually cost more than residential homes.</p>
<p>The NHS notes that other options, like care at home, could be cheaper than a care home. Whether they are for you depends on the hours: a couple of visits a day is very different from someone there day and night. Our own rates are published: from £36.38 an hour for help at home, from £242.49 for a sleep-in night and from £323 for a waking night. See ' . $a( home_url( '/costs-and-funding/' ), 'what care costs' ) . '.</p>
<h2>Your home and the means test</h2>
<p>This is the difference many families don’t expect. According to the NHS:</p>
<ul>
<li>the council may help pay for care if your savings are under £23,250 (the upper capital limit), after a needs assessment and a financial assessment</li>
<li><strong>owning your own home only counts against you if you’re moving into a care home</strong>, not if you’re getting care at home</li>
<li>if your money is tied up in your home, a council deferred payment scheme can pay for a care home now, repaid later when the home is sold</li>
</ul>
<p>Rules can change, so check with the council. In Kent, start with a ' . $a( 'https://www.kent.gov.uk/social-care-and-health/adult-social-care/care-and-support/how-to-get-adult-social-care-support/care-needs-assessments', 'care needs assessment' ) . '.</p>
<h2>Questions that help you decide</h2>
<ul>
<li>What matters most to them: their own home, their routines, their pets, their neighbours?</li>
<li>What’s getting harder, and at what times of day or night?</li>
<li>Is it safe at home, or could it be made safe?</li>
<li>How much help is needed now, and how might that change?</li>
<li>What do they want? Their views come first wherever they can give them.</li>
</ul>
<h2>How we can help</h2>
<p>We provide home care across Maidstone and Kent, so we’ll always talk about care at home. But we’ll also be honest when it isn’t the right fit. If you need a nursing home, or live outside our area, we’ll explain why and point you towards a more suitable service.</p>
<p>A first conversation with our Maidstone office is free, takes about twenty minutes, and there’s nothing to sign. If it helps, our short ' . $a( home_url( '/resources/which-care/' ), 'Finding what fits' ) . ' questions are a good place to start.</p>
<p>' . $a( home_url( '/contact-us/' ), 'Book a free consultation' ) . ' or call ' . $a( 'tel:01622809881', '01622 809 881' ) . '.</p>
<h2>Sources</h2>
<ul>
<li>' . $a( 'https://www.nhs.uk/social-care-and-support/care-services-equipment-and-care-homes/care-homes/', 'NHS: Care homes' ) . '</li>
<li>' . $a( 'https://www.nhs.uk/social-care-and-support/care-services-equipment-and-care-homes/homecare/', 'NHS: Help at home from a paid carer' ) . '</li>
<li>' . $a( 'https://www.nhs.uk/social-care-and-support/money-work-and-benefits/paying-for-your-own-care-self-funding/', 'NHS: Paying for your own care (self-funding)' ) . '</li>
<li>' . $a( 'https://www.nhs.uk/social-care-and-support/money-work-and-benefits/when-the-council-might-pay-for-your-care/', 'NHS: When the council might pay for your care' ) . '</li>
</ul>';
}

/**
 * Add the January article once, scheduled for Monday 4 January 2027, 9am
 * UK time (WordPress publishes it then; on a site set up after that date it
 * is published straight away). Skipped if an article already exists at its
 * address in any state.
 *
 * @return void
 */
function ccs_care_home_article_2027_01() {
	if ( get_option( 'ccs_care_home_article_2027_01' ) ) {
		return;
	}
	$slug = 'home-care-or-care-home';
	if ( ! get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
		$when   = '2027-01-04 09:00:00';
		$future = strtotime( $when . ' UTC' ) > time();
		$id     = wp_insert_post(
			wp_slash(
				array(
					'post_type'     => 'post',
					'post_status'   => $future ? 'future' : 'publish',
					'post_date'     => $future ? $when : current_time( 'mysql' ),
					'post_date_gmt' => $future ? $when : current_time( 'mysql', true ),
					'post_author'   => $admins ? (int) $admins[0]->ID : 1,
					'post_title'    => 'Home care or a care home? How to decide what’s right',
					'post_name'     => $slug,
					'post_excerpt'  => 'What home care and care homes each offer, when each fits, how the costs and the means test differ, and questions that help families decide.',
					'post_content'  => ccs_care_home_article_content(),
				)
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'ccs_seo_title', 'Home care or care home? How to decide' );
			update_post_meta( $id, 'ccs_meta_description', 'Home care or a care home? What each offers, when each fits, how the costs and the means test differ, and the questions that help families decide.' );
			update_post_meta( $id, '_ccs_seo_phrase', 'home care or care home' );
			$term = get_term_by( 'slug', 'from-the-team', 'category' );
			if ( ! $term instanceof WP_Term ) {
				$made = wp_insert_term( 'From the team', 'category', array( 'slug' => 'from-the-team' ) );
				$term = is_wp_error( $made ) ? null : get_term( (int) $made['term_id'], 'category' );
			}
			if ( $term instanceof WP_Term ) {
				wp_set_post_categories( $id, array( (int) $term->term_id ), false );
			}
		}
	}
	update_option( 'ccs_care_home_article_2027_01', '1', false );
}

/**
 * January careers push (client approved 30 Nov 2026; docs/drafts/
 * 2027-01-careers-push.md): titles and descriptions that use the words
 * job-seekers search ("care jobs Maidstone", "carer vacancies"), in place
 * of generic titles and cut-off descriptions, and the Careers heading
 * "Care jobs in Maidstone and Kent". Every fact is already on the page it
 * describes. A field only changes if it's empty or still holds the old
 * wording.
 *
 * @return void
 */
function ccs_careers_seo_2026_11() {
	if ( get_option( 'ccs_careers_seo_2026_11' ) ) {
		return;
	}
	$same = static function ( $a, $b ) {
		$n = static function ( $s ) {
			return trim( (string) preg_replace( '/\\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $s ), ENT_QUOTES, 'UTF-8' ) ) );
		};
		return $n( $a ) === $n( $b );
	};
	$put = static function ( $id, $key, $new, $old ) use ( $same ) {
		$now = (string) get_post_meta( $id, $key, true );
		if ( '' === trim( $now ) || ( '' !== $old && $same( $now, $old ) ) ) {
			update_post_meta( $id, $key, $new );
		}
	};
	$changes = array(
		'careers'                          => array( 'Care jobs in Maidstone and Kent', 'Careers in Care', 'Care jobs in Maidstone and Kent with paid training, paid travel time and a small group of regular clients. No experience needed. See our current vacancies.', 'Join our Kent home care team. Flexible hours, ongoing training and real support — see current vacancies and what it\'s like to work with us.' ),
		'careers/current-vacancies'        => array( 'Carer vacancies in Maidstone and Kent', 'Current Vacancies', 'Carer and care assistant vacancies in Maidstone and across Kent. No experience needed: we pay for your DBS check and your Care Certificate training.', '' ),
		'careers/working-with-us'          => array( 'Working as a carer in Kent: pay and support', 'Working with us', 'What it\'s like to be a carer here: paid travel time, enhanced weekend rates, regular clients, and shadow shifts until you\'re ready to work alone.', '' ),
		'careers/professional-development' => array( 'Paid carer training and career progression', 'Professional Development', 'Fully funded, paid training: the Care Certificate, health and social care qualifications and clinical skills, with our own training academy in Maidstone.', '' ),
	);
	foreach ( $changes as $path => $c ) {
		$page = get_page_by_path( $path );
		if ( ! $page ) {
			continue;
		}
		$put( $page->ID, 'ccs_seo_title', $c[0], $c[1] );
		$put( $page->ID, 'ccs_meta_description', $c[2], $c[3] );
	}
	$careers = get_page_by_path( 'careers' );
	if ( $careers && 'Careers in care' === trim( (string) get_post_meta( $careers->ID, 'ccs_page_heading', true ) ) ) {
		update_post_meta( $careers->ID, 'ccs_page_heading', 'Care jobs in Maidstone and Kent' );
	}
	update_option( 'ccs_careers_seo_2026_11', '1', false );
}

/**
 * January careers article (client approved 30 Nov 2026; docs/drafts/
 * 2027-01-health-and-social-care-jobs.md): what jobs a health and social
 * care level 2 or 3 leads to, for students and job-seekers ("health and
 * social care level 3 jobs", "jobs with health and social care level 2";
 * research notes, round 5). Facts from the National Careers Service, the
 * government's care workforce pathway and Skills for Care (read 30 Nov 2026,
 * linked in the article) and the site's own careers pages. Students, the age
 * limit, no placements, work experience or apprenticeships yet: Mags
 * (recruitment), Dec 2026.
 *
 * @return string HTML.
 */
function ccs_hsc_jobs_article_content() {
	$a = static function ( $url, $text ) {
		return '<a href="' . esc_url( $url ) . '">' . $text . '</a>';
	};
	return '<p>If you’re studying health and social care, or you’ve just finished a course, the most direct use of it is a job in care. It’s also one of the few careers where a qualification is welcome but not essential: many people start with none and are trained at work.</p>
<p>Here’s what each level usually leads to, how far it can take you, and how to get started.</p>
<h2>The levels in plain words</h2>
<ul>
<li><strong>Level 2</strong> is the starting level for care work. It covers the basics of supporting someone safely and well.</li>
<li><strong>Level 3</strong> is for more experienced carers. It’s the usual qualification for senior care roles.</li>
<li><strong>Level 5</strong> is the management level. The government’s care workforce pathway says every registered manager of a care service must have, or be working towards, a Level 5 Diploma in Leadership and Management.</li>
</ul>
<h2>Jobs with a level 2</h2>
<p>The National Careers Service lists these as the same job under different names: <strong>care worker</strong>, <strong>care assistant</strong> and <strong>support worker</strong>. You help people with daily life so they can stay as independent as possible: personal care, meals, medicines, company, and keeping records up to date.</p>
<p>You could do this:</p>
<ul>
<li><strong>in people’s own homes</strong> (home care, also called domiciliary care), where you visit a few people regularly</li>
<li><strong>in a care home</strong>, as part of a team on shifts</li>
<li><strong>in a hospital</strong>, as a healthcare assistant</li>
</ul>
<p>The National Careers Service gives an average salary of £20,000 for a new care worker and £25,000 with experience.</p>
<h2>Jobs with a level 3</h2>
<p>With a level 3 and some experience, you can apply for <strong>senior care worker</strong> (or senior care assistant) roles. According to the National Careers Service, seniors develop and review care plans, keep medication records, talk with families about how their relative is doing, and train and mentor new starters. It gives an average of £24,000 to £29,000.</p>
<p>From there, the routes include:</p>
<ul>
<li><strong>specialist care</strong>, such as dementia, end of life or complex care</li>
<li><strong>supervisor or team leader</strong>, managing a small team</li>
<li><strong>deputy manager</strong> and <strong>registered manager</strong>, with a Level 5</li>
<li><strong>nursing</strong>: the National Careers Service says senior care workers may go on to train as a nurse</li>
</ul>
<p>The government’s care workforce pathway sets these out as a career structure for the whole sector, from someone new to care up to registered manager.</p>
<h2>No qualification yet?</h2>
<p>You don’t need one to start. The National Careers Service says you can apply for care worker jobs directly and be trained by your employer, and that kindness and a respectful attitude matter most. Other ways in:</p>
<ul>
<li><strong>An apprenticeship.</strong> Options include the Level 2 Adult Care Worker and Level 3 Lead Adult Care Worker apprenticeships, and a Level 2 foundation apprenticeship for people aged 16 to 21.</li>
<li><strong>Volunteering</strong> with a care home, charity, hospice or the NHS, for experience before you apply.</li>
<li><strong>Caring for someone you know.</strong> The National Careers Service says it counts as experience in a caring role, so put it on your application.</li>
</ul>
<p>If you’re new to care, your induction may be based on the <strong>Care Certificate</strong>. It’s a set of standards for health and social care workers, updated in March 2025 to 16 standards, including a new one on learning disability and autism.</p>
<h2>Starting in home care with us</h2>
<p>We’re a small, family-run home care provider in Maidstone. Several of our team came from retail, hospitality and warehouse work, and some of our best carers started with no qualifications at all. If you join us:</p>
<ul>
<li><strong>No experience is needed.</strong> We look for kindness and reliability first.</li>
<li><strong>Your training is paid.</strong> You complete the Care Certificate before you work alone, and shadow an experienced carer for as long as it takes, not a fixed number of shifts.</li>
<li><strong>You can work towards qualifications.</strong> There are opportunities to take health and social care qualifications while you work with us. Tell us where you want to get to and we’ll talk through which one fits.</li>
<li><strong>We pay for your DBS check</strong>, your travel time between visits and mileage.</li>
<li><strong>You keep a small group of regular clients</strong>, so you get to know the people you care for.</li>
<li><strong>You can progress.</strong> Carer, senior carer, field supervisor, care coordinator, deputy manager, registered manager. Almost everyone in our office started on the rounds, and we recruit from our own team first.</li>
<li><strong>If you want to move into nursing</strong>, we’ll support an access route and work around your study.</li>
<li><strong>Students are welcome.</strong> We’re happy to recruit and train students looking for part-time work or flexible hours. Nursing students on our team already balance shifts around university and placements.</li>
<li><strong>You need to be 18 or over.</strong> We don’t offer placements or work experience at the moment, because of our clients’ complex needs and the supervision a placement needs on site. We don’t offer apprenticeships yet, but may in future.</li>
</ul>
<p>If you already have a level 2 or 3, tell us when you apply. If you don’t, you can still start with us.</p>
<p>' . $a( home_url( '/careers/current-vacancies/' ), 'See our current vacancies' ) . ', or read more about ' . $a( home_url( '/careers/working-with-us/' ), 'working with us' ) . ' and our ' . $a( home_url( '/careers/professional-development/' ), 'training and progression' ) . '.</p>
<h2>Sources</h2>
<ul>
<li>' . $a( 'https://nationalcareers.service.gov.uk/job-profiles/care-worker', 'National Careers Service: Care worker' ) . '</li>
<li>' . $a( 'https://nationalcareers.service.gov.uk/job-profiles/senior-care-worker', 'National Careers Service: Senior care worker' ) . '</li>
<li>' . $a( 'https://www.gov.uk/government/publications/care-workforce-pathway-for-adult-social-care/care-workforce-pathway-for-adult-social-care-overview', 'GOV.UK: Care workforce pathway for adult social care' ) . '</li>
<li>' . $a( 'https://www.gov.uk/government/publications/care-workforce-pathway-for-adult-social-care/registered-manager-role-category', 'GOV.UK: Care workforce pathway, registered manager' ) . '</li>
<li>' . $a( 'https://www.skillsforcare.org.uk/Developing-your-workforce/Care-Certificate/Care-Certificate-standards.aspx', 'Skills for Care: Care Certificate standards' ) . '</li>
</ul>';
}

/**
 * Add the careers article once, scheduled for Monday 11 January 2027, 9am
 * UK time, a week after the families article, while care job searches are
 * at their January peak. On a site set up after that date it's published
 * straight away. Skipped if an article already exists at its address.
 *
 * @return void
 */
function ccs_hsc_jobs_article_2027_01() {
	if ( get_option( 'ccs_hsc_jobs_article_2027_01' ) ) {
		return;
	}
	$slug = 'health-and-social-care-jobs';
	if ( ! get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private', 'trash' ), 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
		$when   = '2027-01-11 09:00:00';
		$future = strtotime( $when . ' UTC' ) > time();
		$id     = wp_insert_post(
			wp_slash(
				array(
					'post_type'     => 'post',
					'post_status'   => $future ? 'future' : 'publish',
					'post_date'     => $future ? $when : current_time( 'mysql' ),
					'post_date_gmt' => $future ? $when : current_time( 'mysql', true ),
					'post_author'   => $admins ? (int) $admins[0]->ID : 1,
					'post_title'    => 'What jobs can you get with a health and social care qualification?',
					'post_name'     => $slug,
					'post_excerpt'  => 'The jobs a health and social care level 2 or level 3 leads to, how far you can progress, and how to start in care without a qualification.',
					'post_content'  => ccs_hsc_jobs_article_content(),
				)
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'ccs_seo_title', 'Health and social care level 2 and 3 jobs' );
			update_post_meta( $id, 'ccs_meta_description', 'Studying health and social care? The jobs a level 2 or level 3 leads to, how far you can progress, and how to start in care without a qualification.' );
			update_post_meta( $id, '_ccs_seo_phrase', 'health and social care level 3 jobs' );
			$term = get_term_by( 'slug', 'from-the-team', 'category' );
			if ( ! $term instanceof WP_Term ) {
				$made = wp_insert_term( 'From the team', 'category', array( 'slug' => 'from-the-team' ) );
				$term = is_wp_error( $made ) ? null : get_term( (int) $made['term_id'], 'category' );
			}
			if ( $term instanceof WP_Term ) {
				wp_set_post_categories( $id, array( (int) $term->term_id ), false );
			}
		}
	}
	update_option( 'ccs_hsc_jobs_article_2027_01', '1', false );
}

/**
 * Careers facts corrected (client, 30 Nov 2026: "make the changes for things
 * that are wrong"), found while researching the careers article:
 *
 * - Professional development said the Care Certificate has fifteen
 *   standards. There are 16 since March 2025 (Skills for Care, Care
 *   Certificate standards page, read 30 Nov 2026).
 * - It said Level 5 is "required to register as a manager with the Care
 *   Quality Commission". The government's care workforce pathway says every
 *   registered manager "must have or be working towards" it; CQC's own
 *   guidance says it strengthens an application.
 * - The careers article said "most of our team" started with no
 *   qualifications; Working with us says "several" and "some of the best
 *   carers", so the article now says that.
 * - The article said we fund the Level 2 and 3 diplomas with MidKent
 *   College. The client said earlier this month that the specific
 *   qualifications aren't known (ccs_apply_unnamed_qualifications), and the
 *   careers pages now say "there are opportunities to take health and social
 *   care qualifications", so the article says that too.
 *
 * Only those exact phrases are replaced, so anything else the client has
 * written stays as it is.
 *
 * @return void
 */
function ccs_careers_corrections_2026_11() {
	if ( get_option( 'ccs_careers_corrections_2026_11' ) ) {
		return;
	}
	$fix = static function ( $post, $swaps ) {
		if ( ! $post instanceof WP_Post ) {
			return;
		}
		$content = str_replace( array_keys( $swaps ), array_values( $swaps ), $post->post_content );
		if ( $content !== $post->post_content ) {
			wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => $content ) ) );
		}
	};
	$fix(
		get_page_by_path( 'careers/professional-development' ),
		array(
			'the fifteen standards set nationally' => 'the 16 standards set nationally',
			'the qualification required to register as a manager with the Care Quality Commission.' => 'the qualification every registered manager must have, or be working towards.',
		)
	);
	// Listed, not 'any': 'any' leaves out scheduled posts, and this one is
	// scheduled until 11 January.
	$article = get_posts( array( 'name' => 'health-and-social-care-jobs', 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => 1 ) );
	$fix(
		$article ? $article[0] : null,
		array(
			'and most of our team started with no care qualifications at all.' => 'and many of our team started with no care experience: several came from retail, hospitality and warehouse work, and some of our best carers started with no qualifications at all.',
			'<li><strong>We fund your qualifications.</strong> The Level 2 and Level 3 diplomas, with local providers including MidKent College, and we cover the study time.</li>' => '<li><strong>You can work towards qualifications.</strong> There are opportunities to take health and social care qualifications while you work with us. Tell us where you want to get to and we’ll talk through which one fits.</li>',
			'<p>If you already have a level 2 or 3, it counts from day one. If you don’t, we’ll help you get one.</p>' => '<p>If you already have a level 2 or 3, tell us when you apply. If you don’t, you can still start with us.</p>',
		)
	);
	update_option( 'ccs_careers_corrections_2026_11', '1', false );
}

/**
 * February article (client approved 30 Nov 2026; docs/drafts/
 * 2027-02-home-care-cost-kent.md): what home care costs in a real week,
 * worked out from the published rates (fee schedule 1 Sep 2026 to 31 Aug
 * 2027), and the help with paying. Facts from GOV.UK (Attendance Allowance
 * and the proposed 2027 to 2028 rates), Kent County Council's charging pages
 * and the NHS's free care page, all read 30 Nov 2026 and linked in the
 * article. Rates are a list, not a table: articles have no table styling.
 *
 * @return string HTML.
 */
function ccs_cost_article_content() {
	$a = static function ( $url, $text ) {
		return '<a href="' . esc_url( $url ) . '">' . $text . '</a>';
	};
	return '<p>“How much will it cost?” is usually one of the first questions families ask us, and it’s a fair one. Not every care company publishes its prices, which makes it hard to plan. We do publish ours, so here’s what home care costs in real weeks, and the help that can bring the cost down.</p>
<h2>How home care is charged</h2>
<p>Home care is usually charged by the hour. You pay for the time a carer spends with you, so the cost depends on how much help is needed and when. Every visit with us is at least an hour.</p>
<p>Our rates, from 1 September 2026 to 31 August 2027:</p>
<ul>
<li><strong>Help at home, 7am to 10pm:</strong> from £36.38 an hour on weekdays, £43.31 at weekends</li>
<li><strong>Help at home, 10pm to 7am:</strong> from £42.16 an hour on weekdays, £51.54 at weekends</li>
<li><strong>Sleep-in night:</strong> from £242.49</li>
<li><strong>Waking night:</strong> from £323.00</li>
</ul>
<p>There’s also a one-off £30 charge to set up your care. Bank holidays are charged at double the rate, and Christmas Day, Boxing Day, New Year’s Day and New Year’s Eve after 7pm at treble the rate. Complex care has its own rates, on ' . $a( home_url( '/costs-and-funding/' ), 'our costs page' ) . '.</p>
<h2>What a week of care costs</h2>
<p>These are worked out from the rates above, for help at home between 7am and 10pm.</p>
<ul>
<li><strong>An hour every weekday morning</strong>, for help getting up, washed and dressed: 5 hours a week, <strong>from £181.90 a week</strong>.</li>
<li><strong>An hour every day, including weekends:</strong> 5 weekday hours and 2 weekend hours, <strong>from £268.52 a week</strong>.</li>
<li><strong>An hour in the morning and an hour in the evening</strong>, every day: <strong>from £537.04 a week</strong>.</li>
<li><strong>A carer sleeping in every night</strong>, there if needed: <strong>from £1,697.43 a week</strong>.</li>
<li><strong>A carer awake all night</strong>, every night: <strong>from £2,261 a week</strong>.</li>
</ul>
<p>Care can start small and grow as needs change. Every care plan is different, so after a free consultation we’ll give you a quote for the care you actually need.</p>
<h2>Help with paying</h2>
<p>Many families pay for care themselves, but it’s worth checking what help is there first. Some of it isn’t means-tested.</p>
<h3>Attendance Allowance</h3>
<p>Attendance Allowance is a weekly benefit for people over State Pension age who need help looking after themselves because of a disability or health condition, and have needed that help for at least 6 months. According to GOV.UK:</p>
<ul>
<li>it’s <strong>not means-tested</strong>: savings and income don’t affect it</li>
<li>it’s paid at <strong>£76.70 or £114.60 a week</strong>, depending on how much help is needed (from April 2027, the government’s proposed rates are £79.40 and £118.60)</li>
<li>you don’t need to have a carer to claim it</li>
</ul>
<p>It’s paid to the person, not to a care company, but it can help with the cost of care. For example, the lower rate would bring an hour every day (from £268.52 a week) down to about £191.82 a week. MoneySavingExpert says it’s one of the most underclaimed benefits, so check before anything else.</p>
<h3>Help from Kent County Council</h3>
<p>Anyone can ask the council for a free care needs assessment. If you’re eligible for support, Kent County Council works out a personal budget for your care, then a financial assessment decides how much you pay towards it. According to the council:</p>
<ul>
<li><strong>if you have over £23,250</strong> in savings and investments, you pay the full cost of your care</li>
<li><strong>between £14,250 and £23,250</strong>, the council counts £1 a week of income for every £250 over £14,250</li>
<li><strong>the home you live in isn’t counted</strong> when you’re getting care at home</li>
<li>some income is protected for daily living costs, and most people pay something towards their care</li>
</ul>
<p>The council has an online ' . $a( 'https://www.kent.gov.uk/social-care-and-health/adult-social-care/paying-for-care-and-support/how-much-you-will-pay-for-care-and-support/estimate-how-much-you-may-need-to-pay-towards-your-care', 'estimator' ) . ' that gives a rough idea of what you’d pay. If the council funds your care, you can take it as a direct payment and choose your provider, which can be us.</p>
<h3>When the NHS pays</h3>
<p>If someone has a serious disability or illness, they may qualify for <strong>NHS continuing healthcare</strong>. The NHS says it covers the full cost of care, including care at home. A team of health professionals assesses whether you qualify, based on your needs rather than a particular diagnosis.</p>
<p>After a hospital stay, or to avoid one, the NHS says you may also get free care and support at home for <strong>up to 6 weeks</strong>, called intermediate care or reablement. Hospital staff can arrange it before you leave, where it’s available.</p>
<h3>Free equipment and adaptations</h3>
<p>The council must provide equipment or adaptations that cost under £1,000 each free of charge if an assessment finds you need them, says the NHS. Things like grab rails, stair rails and perching stools can make the hours of care you need go further.</p>
<h2>How we can help</h2>
<p>We’re a home care provider in Maidstone, caring for people across Kent. A first conversation with our office is free, takes about twenty minutes, and there’s nothing to sign. We can talk through what care might cost for you, and which kinds of help to look into.</p>
<p>See ' . $a( home_url( '/costs-and-funding/' ), 'our full rates' ) . ' and ' . $a( home_url( '/resources/faqs/' ), 'funding questions' ) . ', or ' . $a( home_url( '/contact-us/' ), 'book a free consultation' ) . ' or call ' . $a( 'tel:01622809881', '01622 809 881' ) . '.</p>
<h2>Sources</h2>
<ul>
<li>' . $a( home_url( '/costs-and-funding/' ), 'Our rates' ) . ' (1 September 2026 to 31 August 2027)</li>
<li>' . $a( 'https://www.gov.uk/attendance-allowance', 'GOV.UK: Attendance Allowance' ) . '</li>
<li>' . $a( 'https://www.moneysavingexpert.com/family/attendance-allowance/', 'MoneySavingExpert: Attendance Allowance' ) . '</li>
<li>' . $a( 'https://www.gov.uk/government/publications/benefit-and-pension-rates-2027-to-2028/proposed-benefit-and-pension-rates-2027-to-2028', 'GOV.UK: Proposed benefit and pension rates 2027 to 2028' ) . '</li>
<li>' . $a( 'https://www.kent.gov.uk/social-care-and-health/adult-social-care/paying-for-care-and-support/how-much-you-will-pay-for-care-and-support', 'Kent County Council: How much you will pay for care and support' ) . '</li>
<li>' . $a( 'https://www.nhs.uk/social-care-and-support/care-services-equipment-and-care-homes/care-and-support-you-can-get-for-free/', 'NHS: Care and support you can get for free' ) . '</li>
</ul>';
}

/**
 * Add the February article once, scheduled for Monday 1 February 2027, 9am
 * UK time. On a site set up after that date it's published straight away.
 * Skipped if an article already exists at its address; the statuses are
 * listed because 'any' leaves out scheduled posts.
 *
 * @return void
 */
function ccs_cost_article_2027_02() {
	if ( get_option( 'ccs_cost_article_2027_02' ) ) {
		return;
	}
	$slug = 'how-much-does-home-care-cost';
	if ( ! get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private', 'trash' ), 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
		$when   = '2027-02-01 09:00:00';
		$future = strtotime( $when . ' UTC' ) > time();
		$id     = wp_insert_post(
			wp_slash(
				array(
					'post_type'     => 'post',
					'post_status'   => $future ? 'future' : 'publish',
					'post_date'     => $future ? $when : current_time( 'mysql' ),
					'post_date_gmt' => $future ? $when : current_time( 'mysql', true ),
					'post_author'   => $admins ? (int) $admins[0]->ID : 1,
					'post_title'    => 'How much does home care cost in Kent? Real examples, and help with paying',
					'post_name'     => $slug,
					'post_excerpt'  => 'What home care costs in a typical week, worked out from our published rates, and the help with paying from Attendance Allowance, the council and the NHS.',
					'post_content'  => ccs_cost_article_content(),
				)
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'ccs_seo_title', 'How much does home care cost in Kent?' );
			update_post_meta( $id, 'ccs_meta_description', 'What home care costs in a typical week, worked out from our published rates, and the help that\'s out there: Attendance Allowance, the council and the NHS.' );
			update_post_meta( $id, '_ccs_seo_phrase', 'how much does home care cost' );
			$term = get_term_by( 'slug', 'from-the-team', 'category' );
			if ( ! $term instanceof WP_Term ) {
				$made = wp_insert_term( 'From the team', 'category', array( 'slug' => 'from-the-team' ) );
				$term = is_wp_error( $made ) ? null : get_term( (int) $made['term_id'], 'category' );
			}
			if ( $term instanceof WP_Term ) {
				wp_set_post_categories( $id, array( (int) $term->term_id ), false );
			}
		}
	}
	update_option( 'ccs_cost_article_2027_02', '1', false );
}

/**
 * Minimum visit of one hour (client, 30 Nov 2026): one sentence in the
 * February cost article, which may already be scheduled. Exact text only,
 * so edits stay. The Costs page shows it under the hourly rate
 * (costs_minimum_visit in inc/home-content.php), not in the "also charged"
 * list: it isn't a charge, and that list shows only four rows, so it would
 * have pushed the escort mileage charge off the card.
 *
 * @return void
 */
function ccs_minimum_visit_2026_11() {
	if ( get_option( 'ccs_minimum_visit_2026_11' ) ) {
		return;
	}
	$article = get_posts( array( 'name' => 'how-much-does-home-care-cost', 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => 1 ) );
	if ( $article ) {
		$old = 'so the cost depends on how much help is needed and when.</p>';
		$new = 'so the cost depends on how much help is needed and when. Every visit with us is at least an hour.</p>';
		$post = $article[0];
		if ( false !== strpos( $post->post_content, $old ) && false === strpos( $post->post_content, 'at least an hour' ) ) {
			wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => str_replace( $old, $new, $post->post_content ) ) ) );
		}
	}
	update_option( 'ccs_minimum_visit_2026_11', '1', false );
}

/**
 * March article (client approved 30 Nov 2026; docs/drafts/
 * 2027-03-finding-a-carer.md): finding a carer and choosing a home care
 * agency, with the questions to ask (SEO map, section 4, gap 4). Sources,
 * read 30 Nov 2026 and linked in the article: the CQC's "What can you expect
 * from a good home-care agency?" (the client's copy of the 2016 leaflet and
 * the current page, which match), the NHS homecare page and the Homecare
 * Association. CCS facts are from the site, plus two the client confirmed
 * that day: two references for every carer, and a one-hour minimum visit.
 *
 * @return string HTML.
 */
function ccs_carer_article_content() {
	$a = static function ( $url, $text ) {
		return '<a href="' . esc_url( $url ) . '">' . $text . '</a>';
	};
	return '<p>Finding a carer for someone you love is a big decision, and it often has to be made quickly. A 2026 survey for Care England found that 97% of people arranging care found it difficult. With home care you can’t walk round a building first, so it helps to know what to check and what to ask.</p>
<h2>Start with the CQC</h2>
<p>Every home care agency in England that provides personal care must be registered with the Care Quality Commission (CQC), the independent regulator. The NHS suggests using the CQC website to find agencies and read their latest inspection report. Every agency must also show its CQC rating on its website.</p>
<p>When you look at a report, check:</p>
<ul>
<li><strong>the date</strong>: a rating describes the service when it was assessed</li>
<li><strong>all five ratings</strong>: the CQC asks whether a service is safe, effective, caring, responsive and well-led, and the overall rating is a summary</li>
<li><strong>what people said</strong>: reports include what people using the service, and their families, told the inspectors</li>
<li><strong>who runs it</strong>: the listing names the registered manager</li>
</ul>
<h2>An agency or a private carer?</h2>
<p>You can use an agency, or employ a carer yourself (sometimes called a private carer or personal assistant). The Homecare Association points out that regulated agencies check the staff they recruit, train them, and are inspected. The NHS says that if you employ a carer yourself, you take on the legal responsibilities of an employer, including arranging cover when they’re ill or on holiday.</p>
<h2>Questions to ask an agency</h2>
<p>Most of these come from the NHS and the Homecare Association. You don’t need to ask them all: the Homecare Association suggests choosing two or three that matter most to you.</p>
<h3>About the carers</h3>
<ul>
<li>Have your carers looked after someone with needs like mine?</li>
<li>How will you choose the right carer for me, and will I meet them first?</li>
<li>Will I see the same carers?</li>
<li>What happens if my regular carer is ill or on holiday?</li>
<li>Do you interview every carer, take references and do a criminal record (DBS) check?</li>
<li>What training do your carers have before they start, and after?</li>
</ul>
<h3>About the visits</h3>
<ul>
<li>Will my carer come in an agreed time slot, and will I be told if they’re running late?</li>
<li>Is there a written care plan, and can I help shape it?</li>
<li>How can I contact you during the day, out of hours and in an emergency?</li>
</ul>
<h3>About the money</h3>
<ul>
<li>What will I pay, and what’s charged as an extra?</li>
<li>Is there a minimum charge if I only need a little care?</li>
<li>Do you have a contract I can read before signing?</li>
</ul>
<h2>What good care looks like</h2>
<p>The CQC sets out what you can expect from a home care agency rated good. Among other things:</p>
<ul>
<li>you’re introduced to the staff who are going to care for you</li>
<li>if your carer needs to change at short notice, you’re told, so you know who to expect</li>
<li>there are enough staff for a reliable service that isn’t rushed</li>
<li>your care is set out in a written plan that you, and your family where appropriate, help to write, and it changes as your needs do</li>
<li>you can have a say in who helps you with personal care, like washing and dressing</li>
<li>concerns and complaints are taken seriously and answered in good time</li>
</ul>
<p>The NHS adds that carers should knock or ring and say who they are before coming in, and carry an identity card.</p>
<h2>If something goes wrong</h2>
<p>If you’re paying for your own care, the NHS says to complain to the agency first; otherwise, complain to your local council. The agency or council should have a formal complaints procedure on its website. If you’re not happy with how it’s handled, the NHS says you can go to the Local Government and Social Care Ombudsman. The Ombudsman says it looks at all adult social care complaints, including about care that’s privately funded. You can also tell the CQC about your experience.</p>
<h2>How we’d answer</h2>
<p>We’re a home care provider in Maidstone, and these are questions we’re happy to be asked. Some of our answers:</p>
<ul>
<li><strong>Our CQC rating is Good</strong>, in all five areas, from the report published on 6 December 2023. It’s on ' . $a( home_url( '/cqc-and-our-care/' ), 'our CQC page' ) . ', with a link to the full report.</li>
<li><strong>Our prices are published</strong> on ' . $a( home_url( '/costs-and-funding/' ), 'our costs page' ) . ', and every visit is at least an hour.</li>
<li><strong>You meet your carers first.</strong> We agree a care plan with you and introduce your carers before your care begins.</li>
<li><strong>You have a small, named team</strong>, chosen for the times you need, so the people who visit get to know you.</li>
<li><strong>Out of hours, there’s always someone on call</strong> who can see your care plan.</li>
<li><strong>Every visit is logged</strong>, and family members you agree to can see the notes.</li>
<li><strong>Every carer is DBS-checked</strong>, we take two references for every carer we recruit, and every carer is trained in safeguarding before their first shift.</li>
<li><strong>If your carer is running 15 minutes or more late, we ring you</strong> to let you know.</li>
<li><strong>If you pay for your own care, you sign a contract with us.</strong> If the council or the NHS pays, our contract is with them, so there’s nothing for you to sign.</li>
</ul>
<p>A first conversation is free, takes about twenty minutes, and there’s nothing to sign. Ask us anything on this list.</p>
<p>' . $a( home_url( '/contact-us/' ), 'Book a free consultation' ) . ' or call ' . $a( 'tel:01622809881', '01622 809 881' ) . '. You can also read ' . $a( home_url( '/getting-started/' ), 'how getting started works' ) . '.</p>
<h2>Sources</h2>
<ul>
<li>' . $a( 'https://www.cqc.org.uk/care-services/what-expect-good-care-service/what-can-you-expect-good-home-care-agency', 'CQC: What can you expect from a good home-care agency?' ) . '</li>
<li>' . $a( 'https://www.nhs.uk/social-care-and-support/care-services-equipment-and-care-homes/homecare/', 'NHS: Help at home from a paid carer' ) . '</li>
<li>' . $a( 'https://www.homecareassociation.org.uk/find-care/choosing-care-at-home.html', 'Homecare Association: Choosing care at home' ) . '</li>
<li>' . $a( 'https://www.lgo.org.uk/adult-social-care/', 'Local Government and Social Care Ombudsman: Adult social care' ) . '</li>
<li>Care England and Log my Care, survey of 1,000 people arranging care (April 2026)</li>
</ul>';
}

/**
 * Add the March article once, scheduled for Monday 1 March 2027, 9am UK
 * time. On a site set up after that date it's published straight away.
 * Skipped if an article already exists at its address.
 *
 * @return void
 */
function ccs_carer_article_2027_03() {
	if ( get_option( 'ccs_carer_article_2027_03' ) ) {
		return;
	}
	$slug = 'finding-a-carer';
	if ( ! get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private', 'trash' ), 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
		$when   = '2027-03-01 09:00:00';
		$future = strtotime( $when . ' UTC' ) > time();
		$id     = wp_insert_post(
			wp_slash(
				array(
					'post_type'     => 'post',
					'post_status'   => $future ? 'future' : 'publish',
					'post_date'     => $future ? $when : current_time( 'mysql' ),
					'post_date_gmt' => $future ? $when : current_time( 'mysql', true ),
					'post_author'   => $admins ? (int) $admins[0]->ID : 1,
					'post_title'    => 'Finding a carer: how to choose a home care agency, and the questions to ask',
					'post_name'     => $slug,
					'post_excerpt'  => 'What to check first, the questions worth asking a home care agency, what good care looks like according to the CQC, and what to do if things go wrong.',
					'post_content'  => ccs_carer_article_content(),
				)
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'ccs_seo_title', 'Finding a carer: how to choose a home care agency' );
			update_post_meta( $id, 'ccs_meta_description', 'How to find a good home care agency: what to check first, the questions worth asking, what good care looks like according to the CQC, and what to do if things go wrong.' );
			update_post_meta( $id, '_ccs_seo_phrase', 'finding a carer' );
			$term = get_term_by( 'slug', 'from-the-team', 'category' );
			if ( ! $term instanceof WP_Term ) {
				$made = wp_insert_term( 'From the team', 'category', array( 'slug' => 'from-the-team' ) );
				$term = is_wp_error( $made ) ? null : get_term( (int) $made['term_id'], 'category' );
			}
			if ( $term instanceof WP_Term ) {
				wp_set_post_categories( $id, array( (int) $term->term_id ), false );
			}
		}
	}
	update_option( 'ccs_carer_article_2027_03', '1', false );
}

/**
 * April article (client approved 30 Nov 2026; docs/drafts/
 * 2027-04-how-to-get-respite-care.md): how a family carer gets a break,
 * ahead of the summer respite peak. Written for the carer, so it supports
 * the Respite care page ("respite care Kent") rather than competing with it.
 * Sources, read 30 Nov 2026 and linked in the article: the NHS pages on
 * carers' breaks and carer's assessments, and Kent County Council's carers
 * pages. Restwell Retreats at the client's suggestion, with the facts the
 * About page gives.
 *
 * @return string HTML.
 */
function ccs_respite_article_content() {
	$a = static function ( $url, $text ) {
		return '<a href="' . esc_url( $url ) . '">' . $text . '</a>';
	};
	$kent = 'https://www.kent.gov.uk/social-care-and-health/adult-social-care/care-and-support/caring-for-other-people/';
	return '<p>If you look after someone, you probably know how hard it is to stop. But time off isn’t a luxury. The NHS describes respite care as a way to take time out to look after yourself, and to stop yourself becoming exhausted and run down.</p>
<p>Here’s how to get a break: the help you can ask for, how to pay for it, and why spring is the time to plan a summer break.</p>
<h2>The kinds of break</h2>
<p>The NHS lists the main kinds of respite care:</p>
<ul>
<li><strong>help at home from a paid carer</strong>, so the person you look after stays in their own home, with their own routine</li>
<li><strong>a day centre</strong>, where they can socialise and take part in activities</li>
<li><strong>a short stay in a care home</strong></li>
<li><strong>friends and family</strong> stepping in for a while</li>
<li><strong>a sitting service</strong>, where a trained volunteer keeps them company for a few hours, often free</li>
<li><strong>a respite holiday</strong>, a break away for you both</li>
</ul>
<p>A break can be regular, like one day a week so you can work or rest, or longer, like a week so you can go on holiday.</p>
<h2>Step one: ask for a carer’s assessment</h2>
<p>If you look after someone regularly, you’re a carer, even if it’s your mum or dad, and even if you don’t think of yourself that way. According to the NHS:</p>
<ul>
<li><strong>a carer’s assessment is free</strong>, and anyone over 18 who cares for someone can ask for one</li>
<li>it looks at how caring affects you: your health, work, free time and relationships</li>
<li>it can recommend things like <strong>someone to take over caring so you can take a break</strong></li>
<li>it’s separate from the needs assessment for the person you look after, but you can ask for both at the same time</li>
<li>it usually lasts at least an hour, and it can help to have someone with you</li>
</ul>
<p>To prepare, the NHS suggests having your NHS number and your GP’s details ready, and giving as much detail as you can about how caring affects your life.</p>
<p>The person you look after should also have a <strong>care needs assessment</strong>. The NHS says it’s useful even if you don’t want council funding, because it says which kind of respite care suits them best.</p>
<p>In Kent, you can ' . $a( $kent . 'request-a-carers-assessment', 'request a carer’s assessment from Kent County Council' ) . ' online. The council also suggests telling your GP that you’re an unpaid carer, so they can note it on your records, and it runs ' . $a( $kent . 'a-break-from-caring', 'short breaks for adults' ) . ' for people who are eligible.</p>
<h2>Paying for respite care</h2>
<p>According to the NHS:</p>
<ul>
<li><strong>the council</strong> will only pay for respite care for people it has assessed as needing it, through a needs assessment and a carer’s assessment, and then a financial assessment decides how much it pays</li>
<li>if the council funds it, you can ask it to arrange the care, or arrange it yourself with a <strong>personal budget or direct payment</strong></li>
<li><strong>charities</strong> can help: Carers Trust and Turn2us list grants for people who need respite care but can’t afford it</li>
<li>if the person you look after pays for their own care, benefits such as <strong>Attendance Allowance</strong> can help</li>
</ul>
<p>Our guide to ' . $a( home_url( '/how-much-does-home-care-cost/' ), 'what home care costs' ) . ' explains Attendance Allowance and the council’s means test in more detail.</p>
<h2>Plan your summer break now</h2>
<p>The NHS warns that respite can be hard to find at short notice, and that some care homes take bookings in advance so you can plan a holiday. Care at home works the same way: a good agency wants time to find the right carers and introduce them before you go. So if you’d like a break in the summer, spring is the time to start.</p>
<h2>Have a plan for emergencies</h2>
<p>The NHS also suggests thinking now about who could step in if you suddenly couldn’t, because of an accident or illness. Make sure they have a key or know the key safe code, and leave written notes about the care needed, including medicines and any dos and don’ts.</p>
<p>In Kent and Medway you can also carry a ' . $a( $kent . 'kent-and-medway-carers-emergency-card', 'Carers’ Emergency Card' ) . '. Kent County Council says that if you become unwell or have an accident, someone close to you can then be contacted, so the person you look after is supported while you’re unavailable.</p>
<h2>A break away together: Restwell Retreats</h2>
<p>Sometimes the best break isn’t time apart, but a holiday together without the hard work. ' . $a( 'https://restwellretreats.co.uk/', 'Restwell Retreats' ) . ' is our accessible holiday home in Whitstable: a private, single-storey bungalow a short walk from the sea, with a level wet room and a ceiling track hoist already fitted. It sleeps five, and it’s step-free throughout.</p>
<p>Guests can add home care from us during their stay, so you can both have a holiday while a carer helps with the things you’d usually do. The people we support get 10% off a booking.</p>
<h2>How we can help</h2>
<p>We provide ' . $a( home_url( '/services/respite-care/' ), 'respite care at home' ) . ' across Maidstone and Kent, for a few hours or a few days. A carer learns your loved one’s routines and preferences before you step away, and meets them beforehand wherever possible. It can be regular weekly breaks, so you can go to appointments, work or simply rest, or cover while you’re on holiday.</p>
<p>A first conversation is free, takes about twenty minutes, and there’s nothing to sign.</p>
<p>' . $a( home_url( '/contact-us/' ), 'Book a free consultation' ) . ' or call ' . $a( 'tel:01622809881', '01622 809 881' ) . '.</p>
<h2>Sources</h2>
<ul>
<li>' . $a( 'https://www.nhs.uk/social-care-and-support/support-and-benefits-for-carers/carer-breaks-and-respite-care/', 'NHS: Carers’ breaks and respite care' ) . '</li>
<li>' . $a( 'https://www.nhs.uk/social-care-and-support/support-and-benefits-for-carers/carer-assessments/', 'NHS: Carer’s assessments' ) . '</li>
<li>' . $a( $kent . 'support-for-carers', 'Kent County Council: Support for carers' ) . '</li>
<li>' . $a( $kent . 'a-break-from-caring', 'Kent County Council: A break from caring' ) . '</li>
</ul>';
}

/**
 * Add the April article once, scheduled for Monday 5 April 2027, 9am UK
 * time. That's British Summer Time, so the GMT date is an hour earlier. On
 * a site set up after that date it's published straight away. Skipped if an
 * article already exists at its address.
 *
 * @return void
 */
function ccs_respite_article_2027_04() {
	if ( get_option( 'ccs_respite_article_2027_04' ) ) {
		return;
	}
	$slug = 'how-to-get-respite-care';
	if ( ! get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private', 'trash' ), 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
		$local  = '2027-04-05 09:00:00';
		$gmt    = '2027-04-05 08:00:00';
		$future = strtotime( $gmt . ' UTC' ) > time();
		$id     = wp_insert_post(
			wp_slash(
				array(
					'post_type'     => 'post',
					'post_status'   => $future ? 'future' : 'publish',
					'post_date'     => $future ? $local : current_time( 'mysql' ),
					'post_date_gmt' => $future ? $gmt : current_time( 'mysql', true ),
					'post_author'   => $admins ? (int) $admins[0]->ID : 1,
					'post_title'    => 'How to get a break from caring: respite care, a carer’s assessment and a break away',
					'post_name'     => $slug,
					'post_excerpt'  => 'If you look after someone, you can ask for help. How a carer’s assessment works, the kinds of respite care, help with the cost, and planning a summer break.',
					'post_content'  => ccs_respite_article_content(),
				)
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'ccs_seo_title', 'How to get respite care: a guide for family carers' );
			update_post_meta( $id, 'ccs_meta_description', 'If you look after someone, you\'re entitled to ask for help. How a carer\'s assessment works, the kinds of respite care, help with the cost, and planning a summer break.' );
			update_post_meta( $id, '_ccs_seo_phrase', 'how to get respite care' );
			$term = get_term_by( 'slug', 'from-the-team', 'category' );
			if ( ! $term instanceof WP_Term ) {
				$made = wp_insert_term( 'From the team', 'category', array( 'slug' => 'from-the-team' ) );
				$term = is_wp_error( $made ) ? null : get_term( (int) $made['term_id'], 'category' );
			}
			if ( $term instanceof WP_Term ) {
				wp_set_post_categories( $id, array( (int) $term->term_id ), false );
			}
		}
	}
	update_option( 'ccs_respite_article_2027_04', '1', false );
}

/**
 * May article (client approved 30 Nov 2026; docs/drafts/
 * 2027-05-after-a-dementia-diagnosis.md): the family's guide to the first
 * weeks after a dementia diagnosis, the week before Dementia Action Week.
 * It supports the Dementia care page ("dementia care at home") rather than
 * competing with it. Sources, read 30 Nov 2026 and linked in the article:
 * the NHS, Kent and Medway Mental Health NHS Trust, the Alzheimer's Society
 * and GOV.UK. The CCS facts are the Dementia care page's.
 *
 * @return string HTML.
 */
function ccs_dementia_article_content() {
	$a = static function ( $url, $text ) {
		return '<a href="' . esc_url( $url ) . '">' . $text . '</a>';
	};
	return '<p>A dementia diagnosis changes things, for the person diagnosed and for everyone around them. It can be a lot to take in. But the NHS says that, with the right support when it’s needed, many people live independently for several years.</p>
<p>There’s no need to sort everything at once. Here are the things worth doing in the first weeks and months, and where to find help in Kent.</p>
<h2>Get support early</h2>
<p>After a diagnosis, the NHS says you should be given information about local support and services. In Kent and Medway, memory assessment is run by Kent and Medway Mental Health NHS Trust, which offers support after a diagnosis too. Its <strong>Admiral Nurses</strong> are registered nurses who support families affected by dementia.</p>
<p>You can also call the Alzheimer’s Society’s <strong>Dementia Support Line</strong> on <strong>' . $a( 'tel:03331503456', '0333 150 3456' ) . '</strong>:</p>
<ul>
<li>Monday to Wednesday, 9am to 8pm</li>
<li>Thursday and Friday, 9am to 5pm</li>
<li>Saturday and Sunday, 10am to 4pm</li>
</ul>
<p>Its website lists local support groups, and the NHS points to online forums as a good way to share experiences.</p>
<h2>Plan ahead while you can</h2>
<p>The NHS suggests making plans while the person with dementia can still make their own decisions, so their wishes can be respected later:</p>
<ul>
<li><strong>a lasting power of attorney (LPA)</strong>: choosing someone they trust to make decisions for them. According to GOV.UK, there are two types: health and welfare, and property and financial affairs. It has to be made while the person still has mental capacity, and registering it takes 8 to 10 weeks</li>
<li><strong>an advance statement</strong>: the care and treatment they’d like in the later stages, including where they’d like to be cared for</li>
<li><strong>a will</strong>, if they haven’t made one</li>
</ul>
<h2>A few practical things</h2>
<p>According to the NHS:</p>
<ul>
<li><strong>Driving.</strong> Someone diagnosed with dementia must tell the DVLA and their car insurer. It doesn’t necessarily mean they have to stop driving straight away.</li>
<li><strong>Work.</strong> If they’re working, employers must make reasonable adjustments under the Equality Act 2010, such as changes to working hours.</li>
</ul>
<h2>Money you may be able to claim</h2>
<ul>
<li><strong>Attendance Allowance.</strong> If the person is over State Pension age and has needed help for at least 6 months, they may get Attendance Allowance. It’s not means-tested. Our guide to ' . $a( home_url( '/how-much-does-home-care-cost/' ), 'what home care costs' ) . ' has the rates.</li>
<li><strong>A Council Tax discount.</strong> GOV.UK says that someone who is severely mentally impaired may get a discount, with a certificate from a medical professional such as their GP and certain benefits. Someone who lives alone and qualifies gets a 100% discount, and if you live with someone who qualifies, there’s a 25% discount when there are no other adults in the home. The Alzheimer’s Society says someone with dementia only qualifies if they meet both conditions, so ask your council.</li>
<li><strong>Help for you, as a carer.</strong> If you look after them, you can ask for a free carer’s assessment. Our guide to ' . $a( home_url( '/how-to-get-respite-care/' ), 'getting a break from caring' ) . ' explains how.</li>
</ul>
<h2>Help at home</h2>
<p>The NHS suggests asking the council for a <strong>care needs assessment</strong>, which shows where help would make a difference, such as with meals or housework. It also points to simple things that help people stay independent:</p>
<ul>
<li>clocks that show the day and date as well as the time</li>
<li>pill dispensers and reminders for medicines and appointments</li>
<li>phones with big buttons and saved numbers</li>
<li>alarms and sensors that alert family if something’s wrong (telecare)</li>
</ul>
<h2>How we can help</h2>
<p>When more help is needed, care at home means staying somewhere familiar, with the routines that help. Our ' . $a( home_url( '/services/dementia-care/' ), 'dementia care' ) . ' comes from a small team of dementia-trained carers, so the faces stay the same. They give gentle prompts with washing, dressing, eating and drinking, and use conversation, music and activities based on your loved one’s life story. We support all types of dementia, and we introduce your carers before your care begins.</p>
<p>A first conversation is free, takes about twenty minutes, and there’s nothing to sign.</p>
<p>' . $a( home_url( '/contact-us/' ), 'Book a free consultation' ) . ' or call ' . $a( 'tel:01622809881', '01622 809 881' ) . '.</p>
<h2>Sources</h2>
<ul>
<li>' . $a( 'https://www.nhs.uk/conditions/dementia/living-with-dementia/staying-independent/', 'NHS: Staying independent with dementia' ) . '</li>
<li>' . $a( 'https://www.kentmedwaymentalhealth.nhs.uk/information-and-advice/dementia-services/', 'Kent and Medway Mental Health NHS Trust: Dementia services' ) . '</li>
<li>' . $a( 'https://www.alzheimers.org.uk/get-support/dementia-support-line', 'Alzheimer’s Society: Dementia Support Line' ) . '</li>
<li>' . $a( 'https://www.gov.uk/power-of-attorney', 'GOV.UK: Make a lasting power of attorney' ) . '</li>
<li>' . $a( 'https://www.gov.uk/council-tax/discounts-for-disabled-people', 'GOV.UK: Council Tax discounts for disabled people' ) . '</li>
<li>' . $a( 'https://www.alzheimers.org.uk/get-support/legal-financial/discounts-disregards-exemptions-council-tax', 'Alzheimer’s Society: Council Tax discounts' ) . '</li>
<li>' . $a( 'https://www.gov.uk/attendance-allowance', 'GOV.UK: Attendance Allowance' ) . '</li>
</ul>';
}

/**
 * Add the May article once, scheduled for Monday 10 May 2027, 9am UK time
 * (British Summer Time, so 8am GMT). On a site set up after that date it's
 * published straight away. Skipped if an article already exists at its
 * address.
 *
 * @return void
 */
function ccs_dementia_article_2027_05() {
	if ( get_option( 'ccs_dementia_article_2027_05' ) ) {
		return;
	}
	$slug = 'after-a-dementia-diagnosis';
	if ( ! get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private', 'trash' ), 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
		$local  = '2027-05-10 09:00:00';
		$gmt    = '2027-05-10 08:00:00';
		$future = strtotime( $gmt . ' UTC' ) > time();
		$id     = wp_insert_post(
			wp_slash(
				array(
					'post_type'     => 'post',
					'post_status'   => $future ? 'future' : 'publish',
					'post_date'     => $future ? $local : current_time( 'mysql' ),
					'post_date_gmt' => $future ? $gmt : current_time( 'mysql', true ),
					'post_author'   => $admins ? (int) $admins[0]->ID : 1,
					'post_title'    => 'After a dementia diagnosis: what to do next, and where to find help in Kent',
					'post_name'     => $slug,
					'post_excerpt'  => 'Support in Kent after a dementia diagnosis, planning ahead with a lasting power of attorney, money you may be able to claim, and help at home.',
					'post_content'  => ccs_dementia_article_content(),
				)
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'ccs_seo_title', 'What to do after a dementia diagnosis: a family guide' );
			update_post_meta( $id, 'ccs_meta_description', 'Just had a dementia diagnosis in the family? Support in Kent, planning ahead with a lasting power of attorney, money help like Attendance Allowance, and care at home.' );
			update_post_meta( $id, '_ccs_seo_phrase', 'what to do after a dementia diagnosis' );
			$term = get_term_by( 'slug', 'from-the-team', 'category' );
			if ( ! $term instanceof WP_Term ) {
				$made = wp_insert_term( 'From the team', 'category', array( 'slug' => 'from-the-team' ) );
				$term = is_wp_error( $made ) ? null : get_term( (int) $made['term_id'], 'category' );
			}
			if ( $term instanceof WP_Term ) {
				wp_set_post_categories( $id, array( (int) $term->term_id ), false );
			}
		}
	}
	update_option( 'ccs_dementia_article_2027_05', '1', false );
}

/**
 * June article (client approved 30 Nov 2026; docs/drafts/
 * 2027-06-hot-weather-older-people.md): keeping an older relative safe in
 * hot weather, as UKHSA's heat-health alert season starts (1 June). Sources,
 * read 30 Nov 2026 and linked in the article: UKHSA's "Beat the heat", the
 * Weather-Health Alerting System page, and the NHS heatwave and heat
 * exhaustion pages. The CCS facts are Getting started's; nothing heat
 * specific is claimed. Search volumes were still to check when approved.
 *
 * @return string HTML.
 */
function ccs_heat_article_content() {
	$a = static function ( $url, $text ) {
		return '<a href="' . esc_url( $url ) . '">' . $text . '</a>';
	};
	return '<p>Most of us look forward to warm weather. But heat is harder on older bodies, and UK summers are getting hotter. The UK Health Security Agency (UKHSA) estimates that 2,803 people aged 65 and over died because of the heat in England in 2022, and says many of the harms are preventable with a few simple steps.</p>
<p>Here’s how to help someone you care about stay cool and well, and the signs that mean they need help.</p>
<h2>Who’s most at risk</h2>
<p>UKHSA now counts everyone <strong>aged 65 and over</strong> as being at higher risk in hot weather; its earlier guidance said 75. Older bodies are less able to control their temperature. The risk is higher still for people:</p>
<ul>
<li>with heart or breathing problems, dementia, diabetes, kidney disease, Parkinson’s disease or mobility problems</li>
<li>on certain medicines</li>
<li>who live alone and may not be able to look after themselves</li>
</ul>
<h2>Before it gets hot</h2>
<ul>
<li><strong>Watch for heat-health alerts.</strong> UKHSA and the Met Office issue heat-health alerts from 1 June to 30 September, and anyone can ' . $a( 'https://www.gov.uk/guidance/weather-health-alerting-system', 'register to get them by email' ) . '.</li>
<li><strong>Plan your check-ins.</strong> UKHSA suggests checking on family, friends and neighbours who may be at higher risk, and asking someone to do the same for you if you’re at risk yourself.</li>
<li><strong>Check the medicines.</strong> UKHSA says to keep taking prescribed medicines unless a medical professional says otherwise. Some need to be stored below 25°C or in the fridge, so check the packaging.</li>
</ul>
<h2>Keep the home cool</h2>
<p>The NHS suggests:</p>
<ul>
<li>closing windows, curtains and blinds during the day, and opening them at night when it’s cooler outside</li>
<li>using an electric fan, which helps if the temperature is below 35°C</li>
<li>checking the temperature of the rooms where they spend time and sleep</li>
<li>turning off lights and electrical equipment that give off heat</li>
</ul>
<h2>Drinks and food</h2>
<ul>
<li><strong>Drink regularly</strong> through the day. UKHSA suggests drinking enough that pee is a pale straw colour. Water, diluted squash and lower-fat milk are good choices.</li>
<li><strong>Cold food</strong> helps, and the NHS suggests avoiding alcohol, caffeine and hot drinks.</li>
<li><strong>A cool shower,</strong> or cool water on the skin or clothes, helps too.</li>
</ul>
<h2>Going out</h2>
<p>The NHS and UKHSA suggest staying in the shade between 11am and 3pm, when it’s hottest, and wearing a hat, sunscreen and light, loose clothes. Plan walks and errands for the early morning or evening.</p>
<h2>Know the signs</h2>
<p>According to the NHS, signs of <strong>heat exhaustion</strong> include tiredness, dizziness, a headache, feeling sick, heavy sweating, cramps, a high temperature and being very thirsty. If you see them:</p>
<ol>
<li>Move them somewhere cool.</li>
<li>Take off unnecessary clothing, like a jacket or socks.</li>
<li>Give them plenty of water, or a sports or rehydration drink.</li>
<li>Cool their skin with cool water, and fan them.</li>
</ol>
<p>They should start to feel better within 30 minutes. Call NHS 111 if you’re worried.</p>
<p><strong>Heatstroke is an emergency.</strong> Call 999 if someone is still unwell after 30 minutes of cooling down, or has a very high temperature, hot skin that isn’t sweating, a fast heartbeat or fast breathing, confusion, a seizure or loses consciousness.</p>
<h2>If you live further away</h2>
<p>When you can’t pop round, a daily phone call during hot spells, a neighbour who’ll knock on the door, and a plan for who to call can make a real difference.</p>
<h2>How we can help</h2>
<p>Regular visits from the same small team mean someone notices when things change. On our ' . $a( home_url( '/getting-started/' ), 'Getting started' ) . ' page we put it this way: a small team means a carer “will notice that you are quieter than usual, or that the fridge is fuller than it should be”. Every visit is logged, and family members your loved one agrees to can see the notes. If a carer has a concern, such as a missed meal or a change in mood, it’s raised the same day.</p>
<p>A first conversation is free, takes about twenty minutes, and there’s nothing to sign.</p>
<p>' . $a( home_url( '/contact-us/' ), 'Book a free consultation' ) . ' or call ' . $a( 'tel:01622809881', '01622 809 881' ) . '.</p>
<h2>Sources</h2>
<ul>
<li>' . $a( 'https://www.gov.uk/government/publications/beat-the-heat-resources-for-hot-weather/beat-the-heat-staying-safe-in-hot-weather', 'UKHSA: Beat the heat, staying safe in hot weather' ) . '</li>
<li>' . $a( 'https://www.gov.uk/guidance/weather-health-alerting-system', 'GOV.UK: Weather-Health Alerting System' ) . '</li>
<li>' . $a( 'https://www.nhs.uk/live-well/seasonal-health/heatwave-how-to-cope-in-hot-weather/', 'NHS: Heatwave, how to cope in hot weather' ) . '</li>
<li>' . $a( 'https://www.nhs.uk/conditions/heat-exhaustion-heatstroke/', 'NHS: Heat exhaustion and heatstroke' ) . '</li>
</ul>';
}

/**
 * Add the June article once, scheduled for Monday 7 June 2027, 9am UK time
 * (British Summer Time, so 8am GMT). On a site set up after that date it's
 * published straight away. Skipped if an article already exists at its
 * address.
 *
 * @return void
 */
function ccs_heat_article_2027_06() {
	if ( get_option( 'ccs_heat_article_2027_06' ) ) {
		return;
	}
	$slug = 'hot-weather-older-people';
	if ( ! get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private', 'trash' ), 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
		$local  = '2027-06-07 09:00:00';
		$gmt    = '2027-06-07 08:00:00';
		$future = strtotime( $gmt . ' UTC' ) > time();
		$id     = wp_insert_post(
			wp_slash(
				array(
					'post_type'     => 'post',
					'post_status'   => $future ? 'future' : 'publish',
					'post_date'     => $future ? $local : current_time( 'mysql' ),
					'post_date_gmt' => $future ? $gmt : current_time( 'mysql', true ),
					'post_author'   => $admins ? (int) $admins[0]->ID : 1,
					'post_title'    => 'Keeping an older relative safe in hot weather',
					'post_name'     => $slug,
					'post_excerpt'  => 'How to keep a home cool, prevent dehydration, spot heat exhaustion and heatstroke, and get heat-health alerts for someone over 65.',
					'post_content'  => ccs_heat_article_content(),
				)
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'ccs_seo_title', 'How to keep elderly people cool in hot weather' );
			update_post_meta( $id, 'ccs_meta_description', 'How to keep elderly relatives cool in hot weather: keeping the home cool, drinks, the signs of heat exhaustion and heatstroke, and heat-health alerts.' );
			update_post_meta( $id, '_ccs_seo_phrase', 'how to keep elderly cool in hot weather' );
			$term = get_term_by( 'slug', 'from-the-team', 'category' );
			if ( ! $term instanceof WP_Term ) {
				$made = wp_insert_term( 'From the team', 'category', array( 'slug' => 'from-the-team' ) );
				$term = is_wp_error( $made ) ? null : get_term( (int) $made['term_id'], 'category' );
			}
			if ( $term instanceof WP_Term ) {
				wp_set_post_categories( $id, array( (int) $term->term_id ), false );
			}
		}
	}
	update_option( 'ccs_heat_article_2027_06', '1', false );
}

/**
 * Article wording brought back to its sources (client, 2 Dec 2026), found on
 * re-reading the approved drafts against them:
 *
 * - Jobs: "many of our team" is now "several", as Working with us says; the
 *   nursing line is the National Careers Service's; not every employer starts
 *   people with the Care Certificate, so it says "may" (Skills for Care).
 * - Cost: "most often missed" is now MoneySavingExpert's "one of the most
 *   underclaimed", credited and linked.
 * - Finding a carer: two of the questions aren't on either list, so "most of
 *   these"; privately funded complaints are credited to the Ombudsman.
 * - Dementia: the Council Tax line is the Alzheimer's Society's, with a link.
 *
 * Only those exact phrases are replaced, so anything the client has written
 * stays. Statuses are listed because 'any' leaves out scheduled posts.
 *
 * @return void
 */
function ccs_article_sources_2026_12() {
	if ( get_option( 'ccs_article_sources_2026_12' ) ) {
		return;
	}
	$articles = array(
		'health-and-social-care-jobs' => array(
			'<li><strong>nursing</strong>: many nurses and nursing associates started as carers</li>' => '<li><strong>nursing</strong>: the National Careers Service says senior care workers may go on to train as a nurse</li>',
			'<p>Whichever way you come in, you’ll start with the <strong>Care Certificate</strong>. It’s the set of standards for anyone new to care, updated in March 2025 to 16 standards, including a new one on learning disability and autism.</p>' => '<p>If you’re new to care, your induction may be based on the <strong>Care Certificate</strong>. It’s a set of standards for health and social care workers, updated in March 2025 to 16 standards, including a new one on learning disability and autism.</p>',
			'provider in Maidstone, and many of our team started with no care experience: several came from retail, hospitality and warehouse work, and some' => 'provider in Maidstone. Several of our team came from retail, hospitality and warehouse work, and some',
		),
		'how-much-does-home-care-cost' => array(
			'It’s one of the benefits most often missed, so check before anything else.</p>' => 'MoneySavingExpert says it’s one of the most underclaimed benefits, so check before anything else.</p>',
			'<li><a href="https://www.gov.uk/attendance-allowance">GOV.UK: Attendance Allowance</a></li>' . "\n" => '<li><a href="https://www.gov.uk/attendance-allowance">GOV.UK: Attendance Allowance</a></li>' . "\n" . '<li><a href="https://www.moneysavingexpert.com/family/attendance-allowance/">MoneySavingExpert: Attendance Allowance</a></li>' . "\n",
		),
		'finding-a-carer' => array(
			'<p>These come from the NHS and the Homecare Association. You' => '<p>Most of these come from the NHS and the Homecare Association. You',
			'Ombudsman, whether you pay for your own care or the council does. You can also' => 'Ombudsman. The Ombudsman says it looks at all adult social care complaints, including about care that’s privately funded. You can also',
			'<li><a href="https://www.homecareassociation.org.uk/find-care/choosing-care-at-home.html">Homecare Association: Choosing care at home</a></li>' . "\n" => '<li><a href="https://www.homecareassociation.org.uk/find-care/choosing-care-at-home.html">Homecare Association: Choosing care at home</a></li>' . "\n" . '<li><a href="https://www.lgo.org.uk/adult-social-care/">Local Government and Social Care Ombudsman: Adult social care</a></li>' . "\n",
		),
		'after-a-dementia-diagnosis' => array(
			'A diagnosis alone doesn’t mean someone qualifies, so ask your council.</li>' => 'The Alzheimer’s Society says someone with dementia only qualifies if they meet both conditions, so ask your council.</li>',
			'<li><a href="https://www.gov.uk/council-tax/discounts-for-disabled-people">GOV.UK: Council Tax discounts for disabled people</a></li>' . "\n" => '<li><a href="https://www.gov.uk/council-tax/discounts-for-disabled-people">GOV.UK: Council Tax discounts for disabled people</a></li>' . "\n" . '<li><a href="https://www.alzheimers.org.uk/get-support/legal-financial/discounts-disregards-exemptions-council-tax">Alzheimer’s Society: Council Tax discounts</a></li>' . "\n",
		),
	);
	foreach ( $articles as $slug => $swaps ) {
		$found = get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => 1 ) );
		if ( ! $found ) {
			continue;
		}
		$content = $found[0]->post_content;
		foreach ( $swaps as $old => $new ) {
			// Skipped when the new wording is there already: a new source line
			// starts with the old one, so it would be added twice.
			if ( false === strpos( $content, $new ) ) {
				$content = str_replace( $old, $new, $content );
			}
		}
		if ( $content !== $found[0]->post_content ) {
			wp_update_post( wp_slash( array( 'ID' => $found[0]->ID, 'post_content' => $content ) ) );
		}
	}
	update_option( 'ccs_article_sources_2026_12', '1', false );
}

/**
 * Finding a carer, complaints (client, 2 Dec 2026): it said to tell the agency
 * first and that every agency "must" have a complaints procedure. The NHS page
 * says to complain to the council, or to the agency if you pay for yourself,
 * and that they "should" have one. Only that exact wording is replaced;
 * statuses are listed because 'any' leaves out scheduled posts.
 *
 * @return void
 */
function ccs_carer_complaints_2026_12() {
	if ( get_option( 'ccs_carer_complaints_2026_12' ) ) {
		return;
	}
	$found = get_posts( array( 'name' => 'finding-a-carer', 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => 1 ) );
	if ( $found ) {
		$content = str_replace(
			'Tell the agency first; every agency must have a complaints procedure. If you’re not happy with how it’s handled, the NHS says you can go to',
			'If you’re paying for your own care, the NHS says to complain to the agency first; otherwise, complain to your local council. The agency or council should have a formal complaints procedure on its website. If you’re not happy with how it’s handled, the NHS says you can go to',
			$found[0]->post_content
		);
		if ( $content !== $found[0]->post_content ) {
			wp_update_post( wp_slash( array( 'ID' => $found[0]->ID, 'post_content' => $content ) ) );
		}
	}
	update_option( 'ccs_carer_complaints_2026_12', '1', false );
}

/**
 * June article's search phrase (client, 2 Dec 2026): Keyword Planner shows no
 * figure for "hot weather older people", so it's now the closest phrase with
 * one that fits the whole article, and the SEO title and description match
 * it. The article itself still says "older people". Each field is changed
 * only if it's still the old wording; statuses are listed because 'any'
 * leaves out scheduled posts.
 *
 * @return void
 */
function ccs_heat_seo_2026_12() {
	if ( get_option( 'ccs_heat_seo_2026_12' ) ) {
		return;
	}
	$swaps = array(
		'_ccs_seo_phrase'      => array( 'hot weather older people', 'how to keep elderly cool in hot weather' ),
		'ccs_seo_title'        => array( 'Hot weather and older people: how to keep them safe', 'How to keep elderly people cool in hot weather' ),
		'ccs_meta_description' => array( 'Hot weather is riskier for anyone over 65. How to keep a home cool, prevent dehydration, spot heat exhaustion and heatstroke, and get heat-health alerts.', 'How to keep elderly relatives cool in hot weather: keeping the home cool, drinks, the signs of heat exhaustion and heatstroke, and heat-health alerts.' ),
	);
	$found = get_posts( array( 'name' => 'hot-weather-older-people', 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => 1 ) );
	if ( $found ) {
		foreach ( $swaps as $key => $swap ) {
			if ( get_post_meta( $found[0]->ID, $key, true ) === $swap[0] ) {
				update_post_meta( $found[0]->ID, $key, $swap[1] );
			}
		}
	}
	update_option( 'ccs_heat_seo_2026_12', '1', false );
}

/**
 * Links to About and Switch to us (client, 2 Dec 2026: "Yes, add all five"),
 * after the SEO research found no page linking to About from its main text
 * and one linking to Switch to us. Careers and Maidstone gain a link on words
 * already there; the FAQ and the March article gain one sentence each. The
 * fifth, on Victoria's profile, is in inc/team.php ('intro_link').
 *
 * Each change is made only where the old text appears exactly once and the new
 * text isn't there yet; statuses are listed because 'any' leaves out scheduled
 * posts. The page is read again just before it's saved: on a fresh site another
 * visit's setup job can be adding to it at the same moment.
 *
 * @return void
 */
function ccs_about_and_switch_links_2026_12() {
	if ( get_option( 'ccs_about_and_switch_links_2026_12' ) ) {
		return;
	}
	$about  = esc_url( ccs_page_url( 'about-home-care-maidstone' ) );
	$switch = esc_url( ccs_page_url( 'switch-to-us' ) );
	$cqc    = '<p><a href="https://www.cqc.org.uk/care-services/find-homecare-agencies">Find home-care agencies and inspection reports on the CQC website</a></p>';
	$swaps  = array(
		array( 'page', 'careers', 'family-run care company in Maidstone, and our values apply', '<a href="' . $about . '">family-run care company in Maidstone</a>, and our values apply' ),
		array( 'location', 'maidstone', 'Continuity of Care Services provides home care in Maidstone from our own base', '<a href="' . $about . '">Continuity of Care Services</a> provides home care in Maidstone from our own base' ),
		array( 'page', 'faqs', $cqc, $cqc . "\n" . '<p>If you already have care and want to change provider, see <a href="' . $switch . '">how switching to us works</a>.</p>' ),
		array( 'post', 'finding-a-carer', 'You can also tell the CQC about your experience.</p>', 'You can also tell the CQC about your experience.</p>' . "\n" . '<p>If you decide to change agency, here’s <a href="' . $switch . '">how switching to us works</a>.</p>' ),
	);
	foreach ( $swaps as $swap ) {
		$found = get_posts( array( 'name' => $swap[1], 'post_type' => $swap[0], 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
		if ( ! $found ) {
			continue;
		}
		clean_post_cache( $found[0]->ID );
		$now = get_post( $found[0]->ID );
		if ( $now && 1 === substr_count( $now->post_content, $swap[2] ) && false === strpos( $now->post_content, $swap[3] ) ) {
			wp_update_post( wp_slash( array( 'ID' => $now->ID, 'post_content' => str_replace( $swap[2], $swap[3], $now->post_content ) ) ) );
		}
	}
	update_option( 'ccs_about_and_switch_links_2026_12', '1', false );
}

/**
 * January's careers article: students are welcome, 18 or over, no placements
 * or work experience (Mags's answers, client 2 Dec 2026: "Yes, add it"). For a
 * site that already has the article; a new one gets it from
 * ccs_hsc_jobs_article_content(). Skipped if the wording is already there or
 * the line it follows has been edited. The article is read again just before it
 * is saved, as in ccs_about_and_switch_links_2026_12().
 *
 * @return void
 */
function ccs_hsc_jobs_students_2026_12() {
	if ( get_option( 'ccs_hsc_jobs_students_2026_12' ) ) {
		return;
	}
	$after = '<li><strong>If you want to move into nursing</strong>, we’ll support an access route and work around your study.</li>';
	$lines = "\n" . '<li><strong>Students are welcome.</strong> We’re happy to recruit and train students looking for part-time work or flexible hours. Nursing students on our team already balance shifts around university and placements.</li>'
		. "\n" . '<li><strong>You need to be 18 or over.</strong> We don’t offer placements or work experience at the moment.</li>';
	$found = get_posts( array( 'name' => 'health-and-social-care-jobs', 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => 1 ) );
	if ( $found ) {
		clean_post_cache( $found[0]->ID );
		$now = get_post( $found[0]->ID );
		if ( $now && 1 === substr_count( $now->post_content, $after ) && false === strpos( $now->post_content, 'Students are welcome.' ) ) {
			wp_update_post( wp_slash( array( 'ID' => $now->ID, 'post_content' => str_replace( $after, $after . $lines, $now->post_content ) ) ) );
		}
	}
	update_option( 'ccs_hsc_jobs_students_2026_12', '1', false );
}

/**
 * January's careers article: why there are no placements or work experience
 * (clients' complex needs, and the supervision needed on site), and no
 * apprenticeships yet (Mags's answers, shared by the client 11 Dec 2026).
 * Swaps the line ccs_hsc_jobs_students_2026_12() added, only while it is
 * still word for word, so the client's own edits stay.
 *
 * @return void
 */
function ccs_hsc_jobs_limits_2026_12() {
	if ( get_option( 'ccs_hsc_jobs_limits_2026_12' ) ) {
		return;
	}
	$old   = '<li><strong>You need to be 18 or over.</strong> We don’t offer placements or work experience at the moment.</li>';
	$new   = '<li><strong>You need to be 18 or over.</strong> We don’t offer placements or work experience at the moment, because of our clients’ complex needs and the supervision a placement needs on site. We don’t offer apprenticeships yet, but may in future.</li>';
	$found = get_posts( array( 'name' => 'health-and-social-care-jobs', 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => 1 ) );
	if ( $found ) {
		clean_post_cache( $found[0]->ID );
		$now = get_post( $found[0]->ID );
		if ( $now && 1 === substr_count( $now->post_content, $old ) ) {
			wp_update_post( wp_slash( array( 'ID' => $now->ID, 'post_content' => str_replace( $old, $new, $now->post_content ) ) ) );
		}
	}
	update_option( 'ccs_hsc_jobs_limits_2026_12', '1', false );
}

/**
 * Working with us: students, the age limit, no placements or work experience
 * and no apprenticeships yet (Mags's answers; client, 11 Dec 2026: "add it to
 * the careers page too"). A section of its own after "What we ask", so it
 * shows as one more question under "Good to know before you apply" rather
 * than a new band on the page. Added before "Support while you are working";
 * skipped if that heading has gone or the section is already there.
 *
 * @return void
 */
function ccs_working_with_us_students_2026_12() {
	if ( get_option( 'ccs_working_with_us_students_2026_12' ) ) {
		return;
	}
	$ids    = (array) get_option( 'ccs_careers_page_ids', array() );
	$page   = ! empty( $ids['working-with-us'] ) ? get_post( $ids['working-with-us'] ) : get_page_by_path( 'careers/working-with-us' );
	$before = '<h2>Support while you are working</h2>';
	$add    = '<h2>Students, age and placements</h2>' . "\n" . '<p>Students are welcome. We’re happy to recruit and train students looking for part-time work or flexible hours, and nursing students on our team already fit their shifts around university and placements.</p>' . "\n" . '<p>You need to be 18 or over to work with us. We don’t offer placements or work experience at the moment, because of our clients’ complex needs and the supervision a placement needs on site. We don’t offer apprenticeships yet, but may in future.</p>' . "\n\n";
	if ( $page instanceof WP_Post ) {
		clean_post_cache( $page->ID );
		$now = get_post( $page->ID );
		if ( $now && 1 === substr_count( $now->post_content, $before ) && false === strpos( $now->post_content, 'Students, age and placements' ) ) {
			wp_update_post( wp_slash( array( 'ID' => $now->ID, 'post_content' => str_replace( $before, $add . $before, $now->post_content ) ) ) );
		}
	}
	update_option( 'ccs_working_with_us_students_2026_12', '1', false );
}

/**
 * March's carer article, "How we'd answer": running late (we ring if a carer
 * will be 15 minutes or more late) and the contract (privately funded clients
 * sign one; for funded care the contract is with the council or NHS). The
 * client's answers, 15 Dec 2026; notice to cancel is left out on purpose,
 * as the site doesn't cover it. Added
 * after the DBS line, only while that line is word for word and the new ones
 * are not there yet.
 *
 * @return void
 */
function ccs_carer_article_answers_2026_12() {
	if ( get_option( 'ccs_carer_article_answers_2026_12' ) ) {
		return;
	}
	$after = '<li><strong>Every carer is DBS-checked</strong>, we take two references for every carer we recruit, and every carer is trained in safeguarding before their first shift.</li>';
	$add   = "\n" . '<li><strong>If your carer is running 15 minutes or more late, we ring you</strong> to let you know.</li>' . "\n" . '<li><strong>If you pay for your own care, you sign a contract with us.</strong> If the council or the NHS pays, our contract is with them, so there’s nothing for you to sign.</li>';
	$found = get_posts( array( 'name' => 'finding-a-carer', 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => 1 ) );
	if ( $found ) {
		clean_post_cache( $found[0]->ID );
		$now = get_post( $found[0]->ID );
		if ( $now && 1 === substr_count( $now->post_content, $after ) && false === strpos( $now->post_content, 'running 15 minutes or more late' ) ) {
			wp_update_post( wp_slash( array( 'ID' => $now->ID, 'post_content' => str_replace( $after, $after . $add, $now->post_content ) ) ) );
		}
	}
	update_option( 'ccs_carer_article_answers_2026_12', '1', false );
}

/**
 * Getting started: "and no notice period to agree in advance" comes off the
 * last section (client, 15 Dec 2026: the site doesn't write about notice to
 * cancel, and private clients do sign a contract). Only the exact phrase is
 * removed, so the rest of the client's wording stays as it is.
 *
 * @return void
 */
function ccs_getting_started_notice_2026_12() {
	if ( get_option( 'ccs_getting_started_notice_2026_12' ) ) {
		return;
	}
	$page = get_page_by_path( 'getting-started' );
	$old  = 'before care starts, and no notice period to agree in advance.';
	if ( $page instanceof WP_Post ) {
		clean_post_cache( $page->ID );
		$now = get_post( $page->ID );
		if ( $now && 1 === substr_count( $now->post_content, $old ) ) {
			wp_update_post( wp_slash( array( 'ID' => $now->ID, 'post_content' => str_replace( $old, 'before care starts.', $now->post_content ) ) ) );
		}
	}
	update_option( 'ccs_getting_started_notice_2026_12', '1', false );
}

/**
 * The care finder is called "Finding what fits" (client, 10 Dec 2026), the
 * name from her campaign. Its address stays /resources/which-care/, which
 * matches its search phrase and the links already out there. Renames the page
 * and the two articles' link text, once, only where they still hold the old
 * wording, so the client's own edits stay.
 *
 * @return void
 */
function ccs_finding_what_fits_2026_12() {
	if ( get_option( 'ccs_finding_what_fits_2026_12' ) ) {
		return;
	}
	$old  = 'Which care is right for us?';
	$page = get_page_by_path( 'resources/which-care' );
	if ( $page instanceof WP_Post && $old === $page->post_title ) {
		wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_title' => 'Finding what fits' ) ) );
	}
	$posts = get_posts( array( 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => -1, 's' => $old, 'suppress_filters' => true ) );
	foreach ( $posts as $post ) {
		clean_post_cache( $post->ID );
		$now = get_post( $post->ID );
		if ( $now && false !== strpos( $now->post_content, $old . '</a> questions' ) ) {
			wp_update_post( wp_slash( array( 'ID' => $now->ID, 'post_content' => str_replace( $old . '</a> questions', 'Finding what fits</a> questions', $now->post_content ) ) ) );
		}
	}
	update_option( 'ccs_finding_what_fits_2026_12', '1', false );
}

/**
 * Finding what fits joins the Resources dropdown, first (client, 10 Dec
 * 2026). New sites get it from ccs_primary_menu_spec(); here it is added to
 * a menu that already exists, once, under the Resources item, unless the
 * client has already linked it there. Waits until the page exists.
 *
 * @return void
 */
function ccs_finding_what_fits_menu_2026_12() {
	if ( get_option( 'ccs_finding_what_fits_menu_2026_12' ) || ! function_exists( 'ccs_menu_find' ) ) {
		return;
	}
	$finder    = ccs_menu_find( 'which-care' );
	$resources = ccs_menu_find( 'resources' );
	$locations = get_nav_menu_locations();
	$menu_id   = isset( $locations['primary'] ) ? (int) $locations['primary'] : 0;
	if ( ! $finder || ! $resources || ! $menu_id ) {
		return;
	}
	$items = wp_get_nav_menu_items( $menu_id );
	if ( ! is_array( $items ) ) {
		return;
	}
	update_option( 'ccs_finding_what_fits_menu_2026_12', '1', false );
	$parent = 0;
	foreach ( $items as $item ) {
		if ( (int) $item->object_id === (int) $finder->ID ) {
			return; // Already in the menu.
		}
		if ( ! $parent && 0 === (int) $item->menu_item_parent && (int) $item->object_id === (int) $resources->ID ) {
			$parent = (int) $item->ID;
		}
	}
	if ( ! $parent ) {
		return; // The client's menu has no Resources item: leave it to them.
	}
	$first = 0;
	foreach ( $items as $item ) {
		if ( (int) $item->menu_item_parent === $parent ) {
			$first = $first ? min( $first, (int) $item->menu_order ) : (int) $item->menu_order;
		}
	}
	if ( ! $first ) {
		return;
	}
	// Make room: everything from the first Resources item on moves down one.
	foreach ( $items as $item ) {
		if ( (int) $item->menu_order >= $first ) {
			wp_update_post( array( 'ID' => (int) $item->ID, 'menu_order' => (int) $item->menu_order + 1 ) );
		}
	}
	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'     => 'Finding what fits',
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $finder->ID,
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => $parent,
			'menu-item-position'  => $first,
		)
	);
}

/**
 * Run every one-time update.
 *
 * @return void
 */
function ccs_run_content_updates() {
	foreach ( ccs_content_update_steps() as $step ) {
		if ( function_exists( $step ) ) {
			$step();
		}
	}
}
add_action( 'admin_init', 'ccs_run_content_updates' );

/**
 * Run the updates once on the first ordinary visit after the theme is set up
 * or updated, as well as when the admin is opened (Nov 2026).
 *
 * They used to run only when someone opened the admin, so a fresh site showed
 * older wording until then: Professional Development kept its em dashes after
 * the clean-up that removes them. This waits until setup has finished (its
 * page list is saved and its lock released), so an update never looks for a
 * page that is still being created, and runs again only when this file
 * changes. One request at a time: the others carry on as normal.
 *
 * @return void
 */
function ccs_run_content_updates_on_visit() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	$signature = (string) filemtime( __FILE__ ) . '-' . (string) filesize( __FILE__ ) . '-' . md5( implode( ',', ccs_content_update_steps() ) );
	if ( get_option( 'ccs_content_updates_signature' ) === $signature ) {
		return;
	}
	if ( ! get_option( 'ccs_theme_activation_page_ids' ) || false !== get_option( 'ccs_theme_activation_lock', false ) ) {
		return;
	}

	global $wpdb;
	$lock = 'ccs_content_updates_lock';
	// One atomic insert, as the activation lock does: only one request wins.
	$won = $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO `{$wpdb->options}` ( `option_name`, `option_value`, `autoload` ) VALUES ( %s, %s, 'no' )", $lock, (string) time() ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	if ( ! $won ) {
		$since = (int) $wpdb->get_var( $wpdb->prepare( "SELECT `option_value` FROM `{$wpdb->options}` WHERE `option_name` = %s", $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( $since > time() - 300 ) {
			return;
		}
		$wpdb->delete( $wpdb->options, array( 'option_name' => $lock ) ); // A lock left by a crashed run.
		return;
	}
	try {
		ccs_run_content_updates();
		update_option( 'ccs_content_updates_signature', $signature, true );
	} finally {
		$wpdb->delete( $wpdb->options, array( 'option_name' => $lock ) );
		wp_cache_delete( $lock, 'options' );
	}
}
add_action( 'wp_loaded', 'ccs_run_content_updates_on_visit' );

/**
 * One request at a time runs the one-time jobs hooked to 'init' (Nov 2026).
 *
 * Many jobs create or change content once and then mark themselves done
 * (ccs_ensure_* creates a page or post; *_2026_11* changes something once).
 * They check their own "done" flag, but two requests at the same moment
 * both see "not done": a fresh-install test that sent six requests at once
 * created a second Ashford area page and a second Costs and funding page.
 * Activating the theme in the admin sends several requests together, so
 * this could happen at launch.
 *
 * So one atomic lock, the same kind as the update runner's, decides which
 * request runs these jobs. Any other request skips them this time, and they
 * run on its next visit. Jobs are found by name, so new ones are covered
 * without being listed here. A lock older than two minutes was left by a
 * crashed request and is cleared.
 */
function ccs_guard_one_time_init_jobs() {
	global $wp_filter, $wpdb;
	if ( empty( $wp_filter['init'] ) || wp_installing() ) {
		return;
	}
	$jobs = array();
	foreach ( $wp_filter['init']->callbacks as $priority => $callbacks ) {
		foreach ( $callbacks as $callback ) {
			if ( is_string( $callback['function'] ) && preg_match( '/^ccs_(ensure_|.+_2026_11[a-z]?$)/', $callback['function'] ) ) {
				$jobs[] = array( $callback['function'], $priority );
			}
		}
	}
	if ( ! $jobs ) {
		return;
	}
	$lock = 'ccs_init_jobs_lock';
	$take = static function () use ( $wpdb, $lock ) {
		return (bool) $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO `{$wpdb->options}` ( `option_name`, `option_value`, `autoload` ) VALUES ( %s, %s, 'no' )", $lock, (string) time() ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	};
	$won = $take();
	if ( ! $won ) {
		$since = (int) $wpdb->get_var( $wpdb->prepare( "SELECT `option_value` FROM `{$wpdb->options}` WHERE `option_name` = %s", $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( $since && time() - $since > 2 * MINUTE_IN_SECONDS ) {
			$wpdb->delete( $wpdb->options, array( 'option_name' => $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$won = $take();
		}
	}
	if ( ! $won ) {
		foreach ( $jobs as $job ) {
			remove_action( 'init', $job[0], $job[1] );
		}
		return;
	}
	// Release once this request's jobs have run (the last runs at priority 80).
	add_action(
		'init',
		static function () use ( $wpdb, $lock ) {
			$wpdb->delete( $wpdb->options, array( 'option_name' => $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			wp_cache_delete( $lock, 'options' );
		},
		PHP_INT_MAX
	);
}
add_action( 'init', 'ccs_guard_one_time_init_jobs', -1000 );

/**
 * Careers notes (client, 18 Dec 2026), on Working with us and Professional
 * development. Sentence by sentence rather than whole pages, because each
 * site holds its own edited version: a sentence is changed only where it is
 * still found, so the client's own rewording is left alone.
 *
 * - "Contact time" becomes time with the people you support.
 * - The rota: we recruit for specific clients.
 * - What we ask: the enhanced DBS is refunded after successful probation, plus
 *   the other documents the law requires; a paragraph on accessible onboarding.
 * - Support while you are working: "the client's care plan" reworded.
 * - The Care Certificate (16 standards, Skills for Care, read 18 Dec 2026)
 *   already covers safeguarding, basic life support and infection prevention,
 *   so the mandatory training list no longer repeats them.
 * - Specialist training adds Peristeen and autonomic dysreflexia; Makaton and
 *   BSL courses run in the past; "a client's needs are unusual" goes.
 * - "Where it leads" rewritten so the route reads as steps.
 * - The Working with us link at the foot of Professional development pointed
 *   at /working-for-us/, which does not exist.
 *
 * @return void
 */
function ccs_careers_notes_2026_12c() {
	if ( get_option( 'ccs_careers_notes_2026_12c' ) ) {
		return;
	}
	$q    = '[\'’]';             // Straight or curly apostrophe.
	$dash = '\s*(?:—|&#8212;|\(|:|,)\s*'; // Em dash, bracket, colon or comma.
	$end  = '\s*(?:—|&#8212;|\),?|,)\s*';
	$pages = array(
		'working-with-us'          => array(
			'~We pay for contact time, travel time between calls and mileage\.~' => 'We pay for your time with the people you support, travel time between calls and mileage.',
			'~We pay for travel time between calls and mileage, not just contact time\.~' => 'We pay for travel time between calls and mileage, as well as your time with the people you support.',
			'~You are assigned a small group of regular clients and you keep them\.~' => 'We recruit for specific clients, so from the start you are matched to a small group of people, and you keep them.',
			'~You will need the right to work in the UK and to pass an enhanced DBS check, which we pay for\.~' => 'You will need the right to work in the UK, an enhanced DBS check (we refund the cost once you pass your probation) and the other documents the law requires.',
			'~(started with no qualifications at all\.</p>)(?![\s\S]*accessible as we can)~' => "$1\n<p>We make onboarding as accessible as we can. Most of the paperwork is on an online platform, so you can go through it in your own time, and it can be provided in accessible formats. If something would make it easier for you, please tell us. Our recruitment team is here to support you throughout, and you can contact them at any point.</p>",
			'~the client' . $q . 's care plan~' => 'the care plan of the person you are supporting',
		),
		'professional-development' => array(
			'~Everyone completes the Care Certificate' . $dash . 'the 1[56] standards set nationally for anyone new to care' . $end . 'alongside mandatory training in safeguarding adults and children, moving and handling, infection prevention, basic life support, food hygiene, medication administration, and the Mental Capacity Act and Deprivation of Liberty Safeguards\.~' => 'Everyone completes the <a href="https://www.skillsforcare.org.uk/Developing-your-workforce/Care-Certificate/Care-Certificate-standards.aspx">Care Certificate</a>, the 16 standards set nationally for anyone new to care. It already covers safeguarding adults and children, basic life support, infection prevention, and health and safety. Alongside it, you complete mandatory training in moving and handling, medication administration, food hygiene, and the Mental Capacity Act and Deprivation of Liberty Safeguards.',
			'~catheter and stoma care, tracheostomy awareness,~' => 'catheter and stoma care, bowel care including Peristeen, autonomic dysreflexia, tracheostomy awareness,',
			'~Where a client' . $q . 's needs are unusual, we arrange training specific to that person before the package starts' . $dash . 'including training delivered by the family, who usually know the routine better than anyone\.</p>~' => "Where someone needs something specific, we arrange training for their care before you start, including training from the family, who usually know the routine better than anyone.</p>\n<p>We have also run courses in Makaton and British Sign Language, so carers can communicate with the people they support in the way that suits them.</p>",
			'~<p>Carer, senior carer, field supervisor, care coordinator, deputy manager, registered manager\. Almost everyone in our office started on the rounds, and we recruit internally first as a matter of policy\. If you want to move towards nursing, we will support an access route and work around your study\.</p>~' => "<p>Most people start as a carer. From there, the next steps are usually senior carer, then field supervisor or care coordinator, and later deputy manager and registered manager.</p>\n<p>Almost everyone in our office started as a carer, and when a role opens we look within the team first. If you would rather move towards nursing, we will support you onto an access course and fit your shifts around your study.</p>",
			'~/careers/working-for-us/">Working for us<~' => '/careers/working-with-us/">Working with us<',
		),
	);
	$ids = (array) get_option( 'ccs_careers_page_ids', array() );
	foreach ( $pages as $slug => $swaps ) {
		$page = ! empty( $ids[ $slug ] ) ? get_post( $ids[ $slug ] ) : null;
		if ( ! $page instanceof WP_Post ) {
			$page = get_page_by_path( 'careers/' . $slug );
		}
		if ( ! $page instanceof WP_Post ) {
			continue;
		}
		clean_post_cache( $page->ID );
		$now = get_post( $page->ID );
		// The first run of this update (12, same day) emptied Professional
		// development on a bad pattern; put back the newest revision with text.
		if ( '' === trim( (string) $now->post_content ) ) {
			foreach ( wp_get_post_revisions( $now->ID ) as $rev ) {
				if ( '' !== trim( (string) $rev->post_content ) ) {
					$now->post_content = $rev->post_content;
					break;
				}
			}
		}
		$text = (string) $now->post_content;
		foreach ( $swaps as $pattern => $with ) {
			$next = preg_replace( $pattern . 'u', $with, $text, 1 );
			if ( is_string( $next ) ) { // Never save the empty result of a failed pattern.
				$text = $next;
			}
		}
		if ( '' !== trim( $text ) && $text !== get_post_field( 'post_content', $now->ID, 'raw' ) ) {
			wp_update_post( wp_slash( array( 'ID' => $now->ID, 'post_content' => $text ) ) );
		}
	}
	update_option( 'ccs_careers_notes_2026_12c', '1', false );
}

/**
 * Current Vacancies hero (client, 18 Dec 2026): the apprenticeships-fair photo
 * suggested apprenticeships, which we do not offer yet. It becomes Magdalena
 * and Keelie at our MidKent College careers stand (the client's photo, crop
 * and resize only). Set only while the page shows the old photo or none, so a
 * photo the client has chosen is left alone; imported once, found again by
 * its theme path.
 *
 * @return void
 */
function ccs_vacancies_hero_midkent_2026_12() {
	if ( get_option( 'ccs_vacancies_hero_midkent_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_vacancies_hero_midkent_2026_12', '1', false );

	$page = get_page_by_path( 'careers/current-vacancies' );
	if ( ! $page instanceof WP_Post ) {
		return;
	}
	$current = (int) get_post_thumbnail_id( $page->ID );
	if ( $current && false === strpos( basename( (string) get_attached_file( $current ) ), 'careers-apprenticeships-fair' ) ) {
		return;
	}

	$rel      = 'assets/images/site-photos/careers-midkent-college-fair.webp';
	$existing = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'meta_key' => '_ccs_source_theme_path', 'meta_value' => $rel, 'fields' => 'ids' ) );
	$att      = $existing ? (int) $existing[0] : 0;
	if ( ! $att ) {
		$source = get_template_directory() . '/' . $rel;
		$upload = wp_upload_dir();
		if ( ! file_exists( $source ) || ! empty( $upload['error'] ) ) {
			return;
		}
		$dest = trailingslashit( $upload['path'] ) . wp_unique_filename( $upload['path'], wp_basename( $source ) );
		if ( ! copy( $source, $dest ) ) {
			return;
		}
		$att = wp_insert_attachment(
			array(
				'post_mime_type' => 'image/webp',
				'post_title'     => __( 'Careers: MidKent College careers stand', 'ccs-wp-theme' ),
				'post_status'    => 'inherit',
			),
			$dest
		);
		if ( is_wp_error( $att ) || ! $att ) {
			return;
		}
		require_once ABSPATH . 'wp-admin/includes/image.php';
		wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $dest ) );
		update_post_meta( $att, '_ccs_source_theme_path', $rel );
		update_post_meta( $att, '_wp_attachment_image_alt', __( 'Magdalena and Keelie from our team at the Continuity of Care Services careers stand at MidKent College', 'ccs-wp-theme' ) );
	}
	set_post_thumbnail( $page->ID, $att );
}

/**
 * Referral information, who we work with (client, 18 Dec 2026): case
 * managers and the Brain Injury Group added. Changed only while the sentence
 * is still word for word, so the client's own rewording is left alone.
 *
 * @return void
 */
function ccs_referral_work_with_2026_12() {
	if ( get_option( 'ccs_referral_work_with_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_referral_work_with_2026_12', '1', false );
	$found = get_posts( array( 'name' => 'referral-information', 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	$old = 'We work with GPs, social workers, nurses, hospital discharge teams and other health and care professionals';
	$new = 'We work with GPs, social workers, nurses, case managers, hospital discharge teams, the Brain Injury Group and other health and care professionals';
	$now = get_post( $found[0]->ID );
	if ( $now && 1 === substr_count( $now->post_content, $old ) ) {
		wp_update_post( wp_slash( array( 'ID' => $now->ID, 'post_content' => str_replace( $old, $new, $now->post_content ) ) ) );
	}
}

/**
 * FAQs: "Do private clients pay more to cover council-funded care?" (client,
 * 18 Dec 2026, from docs/drafts/2026-12-costs-livein-casey.md). Inserted
 * straight after the cost question, before the next question, so it works
 * on any site whatever wording the cost answer has. Skipped if the question
 * is already there or the cost question can't be found.
 */
function ccs_faq_private_rates_2026_12() {
	if ( get_option( 'ccs_faq_private_rates_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_faq_private_rates_2026_12', '1', false );
	$found = get_posts( array( 'name' => 'faqs', 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	$page = get_post( $found[0]->ID );
	$html = (string) $page->post_content;
	if ( '' === trim( $html ) || false !== strpos( $html, 'Do private clients pay more' ) ) {
		return;
	}
	$q = strpos( $html, 'How much does your home care cost?' );
	if ( false === $q ) {
		return;
	}
	$next = strpos( $html, '<h2', $q );
	$add  = '<h2>Do private clients pay more to cover council-funded care?</h2>' . "\n"
		. '<p>Many councils pay less for home care than it costs to provide well, once carers’ travel time, training and supervision are counted. Some providers make up the difference by charging people who pay for themselves more.</p>' . "\n"
		. '<p>We set our rates from what our care costs us to provide: paying carers properly, including for their travel time, training them, and giving you visits of at least an hour. The rates on our costs page are the rates you pay.</p>' . "\n";
	$new  = false === $next ? rtrim( $html ) . "\n" . $add : substr( $html, 0, $next ) . $add . substr( $html, $next );
	if ( '' !== trim( $new ) && $new !== $html ) {
		wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $new ) ) );
	}
}

/**
 * Care guides: the Casey report, and how we work (client, 18 Dec 2026, from
 * docs/drafts/2026-12-costs-livein-casey.md). Every h2 on the care guides
 * page is a guide card, so this is added as one more guide at the end. Only
 * facts already on the site: visits of at least an hour, paid travel time
 * and mileage, the same small matched team. Links checked 18 Dec 2026.
 */
function ccs_casey_guide_2026_12() {
	if ( get_option( 'ccs_casey_guide_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_casey_guide_2026_12', '1', false );
	$found = get_posts( array( 'name' => 'care-guides', 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	$page = get_post( $found[0]->ID );
	$html = (string) $page->post_content;
	if ( '' === trim( $html ) || false !== strpos( $html, 'Casey report' ) ) {
		return;
	}
	$add = "\n" . '<h2>What the Casey report found, and how we work</h2>' . "\n"
		. '<p>In December 2026, Baroness Casey’s independent commission on adult social care published its first report. It looked at what care is like for people across England, and much of it is hard reading. It describes:</p>' . "\n"
		. '<ul>' . "\n"
		. '<li>care workers who couldn’t finish someone’s care because it wouldn’t fit into a 15-minute visit</li>' . "\n"
		. '<li>bedtimes set by a carer’s rota rather than by the person</li>' . "\n"
		. '<li>carers who aren’t paid for travelling between visits</li>' . "\n"
		. '<li>families who have to explain everything again to a different carer each time</li>' . "\n"
		. '</ul>' . "\n"
		. '<p>The report puts much of this down to how care is funded and organised, not to any one provider. But it is a fair list of what to ask any care company about. Here is how we work:</p>' . "\n"
		. '<ul>' . "\n"
		. '<li><strong>Visits are at least an hour,</strong> so there’s time to do things properly and to talk.</li>' . "\n"
		. '<li><strong>Visit times are planned around you:</strong> your routine, your mornings and your bedtime.</li>' . "\n"
		. '<li><strong>Our carers are paid for their travel time and mileage,</strong> so they aren’t rushing between calls.</li>' . "\n"
		. '<li><strong>You have the same small team of carers,</strong> matched to you, who know you and your care plan.</li>' . "\n"
		. '</ul>' . "\n"
		. '<p>The commission’s final report is due in summer 2027. You can <a href="https://caseycommission.co.uk/publication/independent-commission-on-adult-social-care-interim-report/">read the interim report</a> or <a href="https://caseycommission.co.uk/publication/independent-commission-on-adult-social-care-easy-read/">the Easy Read version</a> on the commission’s website.</p>' . "\n";
	$new = rtrim( $html ) . "\n" . $add;
	wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $new ) ) );
}

/**
 * Private rates FAQ: say the rates are the same whoever pays (client, 18 Dec
 * 2026: "our rates would stay the same, they are the same across the
 * board"). One sentence swapped, only if it is there exactly once.
 */
function ccs_faq_same_rates_2026_12() {
	if ( get_option( 'ccs_faq_same_rates_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_faq_same_rates_2026_12', '1', false );
	$found = get_posts( array( 'name' => 'faqs', 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	$old  = 'The rates on our costs page are the rates you pay.';
	$new  = 'Our rates are the same whether you pay for your own care or your council pays, and the rates on our costs page are the rates you pay.';
	$page = get_post( $found[0]->ID );
	if ( $page && 1 === substr_count( $page->post_content, $old ) ) {
		wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => str_replace( $old, $new, $page->post_content ) ) ) );
	}
}

/**
 * The same-rates sentence, reworded (client, 18 Dec 2026: "reword").
 */
function ccs_faq_same_rates_2026_12b() {
	if ( get_option( 'ccs_faq_same_rates_2026_12b' ) ) {
		return;
	}
	update_option( 'ccs_faq_same_rates_2026_12b', '1', false );
	$found = get_posts( array( 'name' => 'faqs', 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	$old  = 'Our rates are the same whether you pay for your own care or your council pays, and the rates on our costs page are the rates you pay.';
	$new  = 'Everyone pays the same rates, whether you pay for your care yourself or the council does. What you see on our costs page is what you pay.';
	$page = get_post( $found[0]->ID );
	if ( $page && 1 === substr_count( $page->post_content, $old ) ) {
		wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => str_replace( $old, $new, $page->post_content ) ) ) );
	}
}

/**
 * Drop "What you see on our costs page is what you pay." (client, 18 Dec
 * 2026). It could read as "nothing else to pay", and the costs page lists
 * what is also charged.
 */
function ccs_faq_same_rates_2026_12c() {
	if ( get_option( 'ccs_faq_same_rates_2026_12c' ) ) {
		return;
	}
	update_option( 'ccs_faq_same_rates_2026_12c', '1', false );
	$found = get_posts( array( 'name' => 'faqs', 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	$old  = ' What you see on our costs page is what you pay.';
	$page = get_post( $found[0]->ID );
	if ( $page && 1 === substr_count( $page->post_content, $old ) ) {
		wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => str_replace( $old, '', $page->post_content ) ) ) );
	}
}

/**
 * Referral information: "the Brain Injury Group" links to the organisation
 * itself (client, 22 Dec 2026, "this is what I meant": braininjurygroup.co.uk,
 * the same address as its logo in the homepage's partners strip). Only while
 * the name is in the page once and not already a link.
 *
 * @return void
 */
function ccs_referral_brain_injury_link_2026_12() {
	if ( get_option( 'ccs_referral_brain_injury_link_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_referral_brain_injury_link_2026_12', '1', false );
	$found = get_posts( array( 'name' => 'referral-information', 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	$page = get_post( $found[0]->ID );
	$html = (string) $page->post_content;
	$old  = 'the Brain Injury Group';
	if ( 1 !== substr_count( $html, $old ) || false !== stripos( $html, 'braininjurygroup.co.uk' ) ) {
		return;
	}
	$new = str_replace( $old, 'the <a href="https://braininjurygroup.co.uk/">Brain Injury Group</a>', $html );
	if ( '' !== trim( $new ) && $new !== $html ) {
		wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $new ) ) );
	}
}

/**
 * The Finding what fits email was signed "Zoe Commons | Domiciliary Care
 * Manager", but Zoe has left CCS (client, 22 Dec 2026). A saved value that
 * still names her is cleared, so the email falls back to the default
 * in inc/home-content.php (the care team, until Keelie agrees to sign). Any
 * other saved name is left alone.
 *
 * @return void
 */
function ccs_finder_signoff_not_zoe_2026_12() {
	if ( get_option( 'ccs_finder_signoff_not_zoe_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_finder_signoff_not_zoe_2026_12', '1', false );
	foreach ( array( 'finder_email_from', 'ccs_copy_finder_email_from' ) as $mod ) {
		$saved = get_theme_mod( $mod, null );
		if ( is_string( $saved ) && false !== stripos( $saved, 'zoe' ) ) {
			remove_theme_mod( $mod );
		}
	}
}

/**
 * Referral information, who we work with: any health or care professional,
 * with the list as examples (Keelie Varney, 22 Dec 2026: "not limited", so
 * that "someone completely different wouldn't think twice about contacting
 * us"). Second wording, chosen by the client the same day; it replaces the
 * first one or the original, only while that is still word for word, with or
 * without the Brain Injury Group's link.
 *
 * @return void
 */
function ccs_referral_any_professional_2026_12b() {
	if ( get_option( 'ccs_referral_any_professional_2026_12b' ) ) {
		return;
	}
	update_option( 'ccs_referral_any_professional_2026_12b', '1', false );
	$found = get_posts( array( 'name' => 'referral-information', 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	$page = get_post( $found[0]->ID );
	$html = (string) $page->post_content;
	foreach ( array( '<a href="https://braininjurygroup.co.uk/">Brain Injury Group</a>', 'Brain Injury Group' ) as $group ) {
		$new = 'We work with anyone involved in a person’s care, from GPs, nurses and social workers to case managers, hospital discharge teams and the ' . $group . '. Whatever your role, please get in touch.';
		$was = array(
			'We work with GPs, social workers, nurses, case managers, hospital discharge teams, the ' . $group . ' and other health and care professionals across Maidstone and Kent.',
			'We work with all kinds of health and care professionals across Maidstone and Kent, including GPs, social workers, nurses, case managers, hospital discharge teams and the ' . $group . '. This isn’t a full list, so please get in touch whatever your role.',
		);
		foreach ( $was as $old ) {
			if ( 1 === substr_count( $html, $old ) ) {
				wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => str_replace( $old, $new, $html ) ) ) );
				return;
			}
		}
	}
}

/**
 * Palliative Care no longer offers end of life care or a "rapid response"
 * (client, 22 Dec 2026: palliative care yes, but not for someone in their
 * last weeks, and never fast care). Each piece changes only while it still
 * holds the old wording.
 *
 * @return void
 */
function ccs_palliative_not_end_of_life_2026_12() {
	if ( get_option( 'ccs_palliative_not_end_of_life_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_palliative_not_end_of_life_2026_12', '1', false );
	$found = get_posts( array( 'name' => 'palliative-care', 'post_type' => 'service', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	$id   = $found[0]->ID;
	$html = (string) $found[0]->post_content;
	$new  = str_replace(
		array( 'our palliative and end-of-life care focuses', '24/7 on-call availability and rapid response' ),
		array( 'our palliative care focuses', '24/7 on-call availability' ),
		$html
	);
	if ( '' !== trim( $new ) && $new !== $html ) {
		wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $new ) ) );
	}
	$meta = array(
		'service_seo_title'        => array( 'Palliative and end of life care at home, Kent', 'Palliative care at home in Kent' ),
		'service_meta_description' => array( 'End of life and palliative care at home in Kent: help with washing, moving and staying comfortable, alongside your nurses, and support for the family.', 'Palliative care at home in Kent for someone with a life-limiting illness: help with washing, moving and staying comfortable, and support for the family.' ),
	);
	foreach ( $meta as $key => $pair ) {
		if ( trim( (string) get_post_meta( $id, $key, true ) ) === $pair[0] ) {
			update_post_meta( $id, $key, $pair[1] );
		}
	}
}

/**
 * FAQs: the funding question names Continuing Healthcare (CHC), not "the
 * NHS" (client's website notes, 18 Dec 2026, asked again 22 Dec). Each piece
 * changes only while it still holds the old wording.
 *
 * @return void
 */
function ccs_faq_chc_2026_12() {
	if ( get_option( 'ccs_faq_chc_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_faq_chc_2026_12', '1', false );
	$found = get_posts( array( 'name' => 'faqs', 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	$page = get_post( $found[0]->ID );
	$html = (string) $page->post_content;
	$new  = $html;
	$swap = array(
		'Could the NHS pay for care at home?' => 'Could Continuing Healthcare (CHC) pay for care at home?',
		'qualify for NHS Continuing Healthcare. This can fund' => 'qualify for Continuing Healthcare (CHC), which is funding from the NHS. It can pay for',
	);
	foreach ( $swap as $from => $to ) {
		if ( 1 === substr_count( $new, $from ) ) {
			$new = str_replace( $from, $to, $new );
		}
	}
	if ( $new !== $html ) {
		wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $new ) ) );
	}
}

/**
 * The February costs article names Continuing Healthcare (CHC), not "the
 * NHS" (client, 22 Dec 2026). The free weeks after hospital aren't CHC, so
 * they get a heading of their own. Each piece changes only while it still
 * holds the old wording; the scheduled date is left as it is.
 *
 * @return void
 */
function ccs_cost_article_chc_2026_12() {
	if ( get_option( 'ccs_cost_article_chc_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_cost_article_chc_2026_12', '1', false );
	$found = get_posts( array( 'name' => 'how-much-does-home-care-cost', 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	$post = $found[0];
	$html = (string) $post->post_content;
	$swap = array(
		'<h3>When the NHS pays</h3>' => '<h3>Continuing Healthcare (CHC)</h3>',
		'they may qualify for <strong>NHS continuing healthcare</strong>. The NHS says it covers the full cost of care, including care at home.' => 'they may qualify for <strong>Continuing Healthcare (CHC)</strong>. It’s funding from the NHS, and it covers the full cost of care, including care at home.',
		'<p>After a hospital stay, or to avoid one, the NHS says' => "<h3>Free care after a hospital stay</h3>\n<p>After a hospital stay, or to avoid one, the NHS says",
	);
	foreach ( $swap as $from => $to ) {
		if ( 1 === substr_count( $html, $from ) ) {
			$html = str_replace( $from, $to, $html );
		}
	}
	$excerpt = str_replace( 'Attendance Allowance, the council and the NHS.', 'Attendance Allowance, the council and Continuing Healthcare (CHC).', (string) $post->post_excerpt );
	if ( $html !== $post->post_content || $excerpt !== $post->post_excerpt ) {
		wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => $html, 'post_excerpt' => $excerpt ) ) );
	}
	if ( 'What home care costs in a typical week, worked out from our published rates, and the help that\'s out there: Attendance Allowance, the council and the NHS.' === get_post_meta( $post->ID, 'ccs_meta_description', true ) ) {
		update_post_meta( $post->ID, 'ccs_meta_description', 'What home care costs in a typical week, from our published rates, and the help with paying: Attendance Allowance, the council and Continuing Healthcare (CHC).' );
	}
}

/**
 * Working with us, "Support while you are working": how carers can speak up
 * through iTrust: good or bad feedback, or flagging something, named or
 * anonymous (client, 22 Dec 2026). A short paragraph after the one about
 * ringing the office; b replaces the first wording where it is still there. The link is to iTrust's
 * own site: our reporting link is for staff and stays off the public page.
 * Skipped if that section has gone or iTrust is already mentioned.
 *
 * @return void
 */
function ccs_working_with_us_itrust_2026_12b() {
	if ( get_option( 'ccs_working_with_us_itrust_2026_12b' ) ) {
		return;
	}
	update_option( 'ccs_working_with_us_itrust_2026_12b', '1', false );
	$ids  = (array) get_option( 'ccs_careers_page_ids', array() );
	$page = ! empty( $ids['working-with-us'] ) ? get_post( $ids['working-with-us'] ) : null;
	if ( ! $page instanceof WP_Post ) {
		$page = get_page_by_path( 'careers/working-with-us' );
	}
	if ( ! $page instanceof WP_Post ) {
		return;
	}
	clean_post_cache( $page->ID );
	$html = (string) get_post_field( 'post_content', $page->ID, 'raw' );
	$old  = "\n" . '<p>If something doesn’t feel right, or you’ve got an idea or some praise to pass on, you can also tell us through <a href="https://theitrustapp.com/">iTrust</a>. It’s a quick online form, there’s no app to download, and you don’t have to give your name.</p>';
	$html = str_replace( $old, '', $html );
	if ( false !== stripos( $html, 'iTrust' ) ) {
		return;
	}
	$add = "\n" . '<p>You can also give us feedback through <a href="https://theitrustapp.com/">iTrust</a>, good or bad. Use it to flag something that doesn’t feel right, suggest an idea or pass on some praise. It’s a quick online form with no app to download, and you can give your name or stay anonymous.</p>';
	$new = preg_replace( '~<h2[^>]*>\s*Support while you are working\s*</h2>(?:(?!<h2)[\s\S])*?talk it through the same day\.</p>~u', '$0' . $add, $html, 1, $count );
	if ( is_string( $new ) && 1 === $count ) {
		wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $new ) ) );
	}
}

/**
 * The site never says how long the first conversation or a care assessment
 * takes (client, 22 Dec 2026: "dont say anything about how long it takes").
 * "About twenty minutes" was in Getting started and at the end of several
 * articles. This step runs last, so it also cleans the text the earlier steps
 * put in on a new site; their own wording is left alone because later steps
 * match against it. Only these exact sentences are changed, in any page,
 * article or service that has them.
 *
 * @return void
 */
function ccs_no_conversation_length_2026_12() {
	if ( get_option( 'ccs_no_conversation_length_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_no_conversation_length_2026_12', '1', false );
	$q     = "(?:’|'|&#8217;|&rsquo;)";
	$rules = array(
		'~, takes about twenty minutes, and there' . $q . 's nothing to sign~u' => ', and there’s nothing to sign',
		'~It takes about twenty minutes, there' . $q . 's nothing to sign~u'    => 'There’s nothing to sign',
		'~This first call is free and takes about twenty minutes\.~u'          => 'This first call is free.',
		'~\s*Expect about twenty minutes\.~u'                                  => '',
	);
	$ids = get_posts(
		array(
			'post_type'        => 'any',
			'post_status'      => 'any',
			's'                => 'twenty minutes',
			'numberposts'      => -1,
			'fields'           => 'ids',
			'suppress_filters' => true,
		)
	);
	foreach ( $ids as $id ) {
		$html = (string) get_post_field( 'post_content', $id, 'raw' );
		$new  = preg_replace( array_keys( $rules ), array_values( $rules ), $html );
		if ( is_string( $new ) && $new !== $html ) {
			wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $new ) ) );
		}
	}
}

/**
 * Care guides came off the site on 22 Dec 2026 (inc/care-guides-off.php).
 * The SEO plugin keeps a plain-text copy of each page for a day; this makes
 * it rebuild them once, so the Resources copy drops its Care guides section
 * straight away.
 *
 * @return void
 */
function ccs_care_guides_off_refresh_2026_12() {
	if ( get_option( 'ccs_care_guides_off_refresh_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_care_guides_off_refresh_2026_12', '1', false );
	update_option( 'ccs_seo_md_gen', (int) get_option( 'ccs_seo_md_gen', 1 ) + 1 );
}

/**
 * The Casey report as a news article (client, 22 Dec 2026: "turn casey thing
 * into an article?"), while the care guides are off the site. Written from
 * the researched guide copy (docs/care-guide-copy/what-the-casey-report-found.md),
 * where every fact was checked against the report's text; the page numbers
 * are the report's own. The "How we work" points are already on the site.
 *
 * @return string
 */
function ccs_casey_article_content() {
	$a = static function ( $url, $text ) {
		return '<a href="' . esc_url( $url ) . '">' . $text . '</a>';
	};
	return '<p>At 7.20 one evening, a carer arrived to put a man with Lewy body dementia to bed. His wife refused.</p>
<p>She is one of thousands of people who told Baroness Casey’s commission what care is like for them. Its first report came out in December 2026, and her story is in it.</p>
<p>What she described has a plain cause. The commission heard that people’s days can end up arranged around the care worker’s schedule, not their own.</p>
<p>The Casey Commission’s report is 122 pages long. It concludes that England has no joined-up system of adult social care, and that the present arrangements are failing the people who depend on them. Much of it is about money, councils and the law.</p>
<p>Four of its findings are closer to home. They are about how a home care company runs its visits. We are a home care company, so those four are questions for us, and this is how we answer them.</p>
<h2>How long should a care visit be?</h2>
<p>The report describes care at home built around short, timed visits and a list of tasks (page 51). In her foreword, Baroness Casey writes about care workers ending a shift knowing they couldn’t do all they wanted for someone, because it wouldn’t fit into a fifteen-minute slot (page 3).</p>
<p>The report is fair about this. It also says: “Short visits may be appropriate for some people and tasks.” The test is whether the time fits what needs doing.</p>
<p>Every ' . $a( home_url( '/services/' ), 'home care' ) . ' visit with us is at least an hour. That leaves time to do things properly, and time to talk.</p>
<h2>Who decides what time the carer comes?</h2>
<p>The woman who refused the 7.20pm bedtime also told the commission about morning visits, to get someone up, that came as late as midday (page 51). Hers is one account, and the report doesn’t say how often this happens.</p>
<p>We plan visit times around you: your routine, your mornings and your bedtime.</p>
<h2>Will it be the same carers each time?</h2>
<p>When staff leave often, the report says, people lose the carers who know them. It is hardest on people with complex or long-term needs (page 78). One woman caring for her husband said new carers don’t read the care plan, so she explains everything again each time (page 115).</p>
<p>With us you have the same small team of carers, matched to you, who know you and your care plan. ' . $a( home_url( '/getting-started/' ), 'Matching takes time' ) . ', which is why we can’t start care within days.</p>
<h2>Are carers paid for travelling between visits?</h2>
<p>Often not, the report says. That brings home care workers’ pay below the national living wage in real terms (page 77). A carer who isn’t paid for the drive has every reason to hurry the visit.</p>
<p>Our carers are paid for their travel time and mileage, so they aren’t rushing between visits.</p>
<h2>What does it cost?</h2>
<p>The report says many council rates don’t cover the full cost of care, once travel, training, supervision and management are counted (page 76).</p>
<p>Our prices are on ' . $a( home_url( '/costs-and-funding/' ), 'our costs page' ) . '. Everyone pays the same rates, whether you pay for your care yourself or the council does.</p>
<h2>Five questions to ask any care company</h2>
<p>This is the Casey Commission’s interim report, and it doesn’t yet say what should change. Its recommendations are due in summer 2027. For now, if you want to know what help you may be able to get, it’s worth asking your local council. In Kent, that starts with ' . $a( 'https://www.kent.gov.uk/social-care-and-health/adult-social-care/care-and-support/how-to-get-adult-social-care-support/care-needs-assessments', 'a care needs assessment from Kent County Council' ) . '.</p>
<p>These are worth asking any care company you’re thinking of using:</p>
<ol>
<li>How long is each visit, and is all of that time spent with the person?</li>
<li>Who chooses the visit times, and can they change?</li>
<li>How many different carers will come in a usual week?</li>
<li>Are your carers paid for travel time and mileage?</li>
<li>What will a usual week cost, in writing, before care starts?</li>
</ol>
<p>Ask us too. You can ' . $a( home_url( '/contact-us/' ), 'book a free consultation' ) . '.</p>
<h2>Sources</h2>
<ul>
<li>' . $a( 'https://caseycommission.co.uk/publication/independent-commission-on-adult-social-care-interim-report/', 'Independent Commission on Adult Social Care: interim report, December 2026' ) . '</li>
<li>' . $a( 'https://caseycommission.co.uk/publications', 'The commission’s publications, including an Easy Read version' ) . '</li>
</ul>';
}

/**
 * Add the Casey article once, as a DRAFT: the wording is new and waits for
 * the client's approval, so it is not published or scheduled. Skipped if an
 * article already exists at its address.
 *
 * @return void
 */
function ccs_casey_article_2026_12() {
	if ( get_option( 'ccs_casey_article_2026_12' ) ) {
		return;
	}
	$slug = 'casey-report-care-at-home';
	if ( ! get_posts( array( 'name' => $slug, 'post_type' => 'post', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private', 'trash' ), 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
		$id     = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish', // Was a draft until the client asked for it on the site (22 Dec 2026).
					'post_author'  => $admins ? (int) $admins[0]->ID : 1,
					'post_title'   => 'Bedtime at 7.20pm: what the Casey Commission found about care at home',
					'post_name'    => $slug,
					'post_excerpt' => 'One family’s story from the Casey Commission’s report, four things it found about care at home, and five questions to ask any care company.',
					'post_content' => ccs_casey_article_content(),
				)
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'ccs_seo_title', 'Casey Commission report: what it found about care at home' );
			update_post_meta( $id, 'ccs_meta_description', 'One family’s story from the Casey Commission’s report, four things it found about home care, and five questions to ask any care company.' );
			update_post_meta( $id, '_ccs_seo_phrase', 'casey commission' );
			$term = get_term_by( 'slug', 'from-the-team', 'category' );
			if ( ! $term instanceof WP_Term ) {
				$made = wp_insert_term( 'From the team', 'category', array( 'slug' => 'from-the-team' ) );
				$term = is_wp_error( $made ) ? null : get_term( (int) $made['term_id'], 'category' );
			}
			if ( $term instanceof WP_Term ) {
				wp_set_post_categories( $id, array( (int) $term->term_id ), false );
			}
		}
	}
	update_option( 'ccs_casey_article_2026_12', '1', false );
}

/**
 * Never certain, always signposted (client, 22 Dec 2026: "we need to not say
 * anything we could be liable for advising wrong on", then "make sure we're
 * not certain on things, like we're making disclaimers or suggestions" and
 * "signposting"). Funding, benefits, legal and health wording in the pages
 * and articles becomes a suggestion that names who to ask; figures that go
 * out of date (benefit rates, savings limits) are left to GOV.UK and the
 * council. 999 and NHS 111 advice is kept as it is. Runs last, over the text
 * the earlier steps leave; each sentence changes only while it still holds
 * the old wording, so the client's own edits are safe. New wording about any
 * of this follows the same rule; the closing note is ccs_check_note().
 *
 * @return void
 */
function ccs_softer_wording_2026_12() {
	if ( get_option( 'ccs_softer_wording_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_softer_wording_2026_12', '1', false );
	$swaps = array(
		'resources' => array(
			' carries care advice, funding explainers and occasional news from the team.' => ' has stories and news from the team, and information about care.',
		),
		'faqs' => array(
			'You can also ask your local council for a care needs assessment, which looks at the support you may need.' => 'It may also be worth asking your local council about a care needs assessment.',
			'A council needs assessment can still be useful, even if you expect to pay for care yourself.' => 'It may still be worth asking the council about a needs assessment, even if you expect to pay for care yourself.',
			'<p>Many councils pay less for home care than it costs to provide well, once carers’ travel time, training and supervision are counted. Some providers make up the difference by charging people who pay for themselves more.</p>' . "\n" => '',
			'Yes. A council care needs assessment is free, including if you expect to pay for care yourself.' => 'The NHS says it is, including if you expect to pay for care yourself. Check with your council how it works where you live.',
			'It looks at what support you need. A separate financial assessment considers whether the council will contribute towards the cost. Having an assessment does not mean you must accept care.' => 'It looks at what support you may need. The council may also look at your finances to see whether it can help with the cost.',
			'You may be eligible for help from your local council. It will assess your care needs and, where appropriate, your finances to work out whether it will contribute.' => 'You may be able to get help from your local council. It can look at your care needs, and sometimes your finances, and tell you whether it can contribute.',
			'Qualifying for support does not necessarily mean all your care will be free.' => 'We can’t say what you’ll qualify for, so please check with the council before you decide.',
			'For an adult receiving care in their own home, the value of the home they live in is not included in the council’s financial assessment.' => 'This depends on your circumstances, and the rules may be different for care at home and for a move into a care home.',
			'Other property, savings and income may be considered. Different rules apply to a permanent move into a care home, so it’s important to look at guidance for your circumstances.' => 'We can’t advise on this. Your council can explain how it works, and an independent financial adviser or Age UK may be able to help too.',
			'Yes, where this is agreed as part of your care and support plan. Direct payments let you arrange eligible support yourself rather than having the council arrange it for you.' => 'They may be, if the council agrees it as part of your care and support plan. Direct payments are a way to arrange support yourself rather than having the council arrange it.',
			'An assessed personal contribution may still apply. Check that your chosen support and its cost fit the agreed arrangements before committing.' => 'You may still have to pay something towards it. Check with the council before you agree to anything.',
			'Some adults with a “primary health need” qualify for Continuing Healthcare (CHC), which is funding from the NHS. It can pay for an assessed package of care at home and is not means-tested.' => 'It may do. Continuing Healthcare (CHC) is funding from the NHS for some adults with complex health needs, and it can include care at home.',
			'Eligibility depends on an assessment of your overall needs, not a diagnosis alone. Ask your GP, nurse or social worker whether an assessment may be appropriate.' => 'The NHS decides who gets it after an assessment, and we can’t say whether you’ll qualify. Your GP, nurse or social worker is the best person to ask.',
			'If you’re an adult caring for another adult without pay, you can ask your council for a free carer’s assessment. This looks at your needs too. Any support or funding offered depends on your circumstances.' => 'If you look after someone without pay, it may be worth asking your council about a carer’s assessment. Any help it offers will depend on your circumstances.',
			'An adult who has the mental capacity to make a particular care decision can refuse support. A decision others disagree with does not, by itself, mean someone lacks capacity. Being a relative does not automatically give you authority to decide for them.' => 'It’s usually their decision to make. If you’re worried about their safety, or whether they can make this decision, speak to their GP or the council. We can’t give legal advice, but the NHS guide below is a good place to start.',
			'Children’s support follows a different assessment route from adult social care. Medway has its own council services, separate from Kent County Council.' => 'The council can tell you how it works. If you live in Medway, contact Medway Council rather than Kent County Council.',
		),
		'getting-started' => array(
			'We will tell you honestly which is likely to apply and what the process involves, including where you may be entitled to an assessment you have not been offered.' => 'The council or the NHS decides who gets funding, so it’s worth asking them, or your GP, what you might qualify for.',
		),
		'continuous-care' => array(
			'you can rest assured that care is never interrupted, and your family always stays in the loop' => 'we plan ahead for cover, and keep your family in the loop',
		),
		'signs-elderly-parent-needs-help' => array(
			'They can check for things that are treatable and refer on if needed.' => 'They may be able to find out what’s behind it, and refer on if needed. If something seems urgent, call NHS 111, or 999 in an emergency.',
			'<strong>2. Ask the council for a needs assessment.</strong> It’s free, and anyone can ask for one. Someone from the council asks' => '<strong>2. Think about asking the council for a needs assessment.</strong> The NHS says it’s free and anyone can ask for one. Someone from the council usually asks',
		),
		'home-care-or-care-home' => array(
			'knowing the difference makes the decision clearer' => 'knowing the difference may help you decide',
			'the council may help pay for care if your savings are under £23,250 (the upper capital limit), after a needs assessment and a financial assessment' => 'the council may help pay for care, depending on your savings, after a needs assessment and a financial assessment',
			'<strong>owning your own home only counts against you if you’re moving into a care home</strong>, not if you’re getting care at home' => '<strong>owning your own home may be treated differently</strong> if you’re moving into a care home than if you’re getting care at home',
			'a council deferred payment scheme can pay for a care home now, repaid later when the home is sold' => 'a council deferred payment scheme may be able to help with care home fees',
			'Rules can change, so check with the council.' => 'Rules can change, and we can’t say how they’d apply to you, so check with the council before you decide.',
		),
		'how-much-does-home-care-cost' => array(
			'the help that can bring the cost down' => 'where to ask about help with the cost',
			'it’s worth checking what help is there first. Some of it isn’t means-tested.' => 'it’s worth checking what help you might get first. We can’t say what you’ll qualify for, so here’s where to look and who to ask.',
			'Attendance Allowance is a weekly benefit for people over State Pension age who need help looking after themselves because of a disability or health condition, and have needed that help for at least 6 months. According to GOV.UK:' => 'Attendance Allowance is a benefit for some people over State Pension age who need help looking after themselves because of a disability or health condition. According to GOV.UK:',
			'<li>it’s paid at <strong>£76.70 or £114.60 a week</strong>, depending on how much help is needed (from April 2027, the government’s proposed rates are £79.40 and £118.60)</li>' => '<li>there are two weekly rates, depending on how much help is needed. They change each year, so see GOV.UK for the current ones</li>',
			'but it can help with the cost of care. For example, the lower rate would bring an hour every day (from £268.52 a week) down to about £191.82 a week. MoneySavingExpert says it’s one of the most underclaimed benefits, so check before anything else.' => 'but it may help with the cost of care. MoneySavingExpert says it’s one of the most underclaimed benefits, so it may be worth checking.',
			'<li><strong>if you have over £23,250</strong> in savings and investments, you pay the full cost of your care</li>' . "\n" . '<li><strong>between £14,250 and £23,250</strong>, the council counts £1 a week of income for every £250 over £14,250</li>' . "\n" . '<li><strong>the home you live in isn’t counted</strong> when you’re getting care at home</li>' . "\n" . '<li>some income is protected for daily living costs, and most people pay something towards their care</li>' => '<li>what you pay may depend on your savings, investments and income</li>' . "\n" . '<li>the home you live in may not be counted when you’re getting care at home</li>' . "\n" . '<li>most people pay something towards their care</li>',
			'If the council funds your care, you can take it as a direct payment and choose your provider, which can be us.' => 'If the council funds your care, you may be able to take it as a direct payment and choose your provider. Ask the council how it works.',
			'and it covers the full cost of care, including care at home. A team of health professionals assesses whether you qualify, based on your needs rather than a particular diagnosis.' => 'and it can include care at home. The NHS decides who qualifies after an assessment, so ask a GP, nurse or social worker.',
			'The council must provide equipment or adaptations that cost under £1,000 each free of charge if an assessment finds you need them, says the NHS. Things like grab rails, stair rails and perching stools can make the hours of care you need go further.' => 'The NHS says councils may provide some smaller equipment and adaptations free if an assessment finds you need them, such as grab rails. Ask your council what’s available.',
			'and which kinds of help to look into' => 'and point you to who can advise on help with paying',
			'<li><a href="https://www.gov.uk/government/publications/benefit-and-pension-rates-2027-to-2028/proposed-benefit-and-pension-rates-2027-to-2028">GOV.UK: Proposed benefit and pension rates 2027 to 2028</a></li>' . "\n" => '',
		),
		'how-to-get-respite-care' => array(
			'benefits such as <strong>Attendance Allowance</strong> can help' => 'benefits such as <strong>Attendance Allowance</strong> may help',
			'explains Attendance Allowance and the council’s means test in more detail.' => 'has more on who to ask. We can’t say what you’ll qualify for, so check with the council and GOV.UK.',
		),
		'after-a-dementia-diagnosis' => array(
			'It has to be made while the person still has mental capacity, and registering it takes 8 to 10 weeks' => 'It has to be made while the person still has mental capacity, and registering it takes time, so it may be worth looking into early',
			'<h2>Money you may be able to claim</h2>' => '<h2>Money that may help</h2>' . "\n" . '<p>We can’t say what you’ll qualify for, so check with GOV.UK or your council.</p>',
			'It’s not means-tested. Our guide to' => 'GOV.UK has the rules and rates. Our guide to',
			'with a certificate from a medical professional such as their GP and certain benefits. Someone who lives alone and qualifies gets a 100% discount, and if you live with someone who qualifies, there’s a 25% discount when there are no other adults in the home. The Alzheimer’s Society says someone with dementia only qualifies if they meet both conditions, so ask your council.' => 'depending on their circumstances. The rules are on GOV.UK, and your council can tell you whether they apply.',
			'you can ask for a free carer’s assessment.' => 'it may be worth asking the council about a carer’s assessment.',
			'what home care costs</a> has the rates.' => 'what home care costs</a> has more on paying for care.',
		),
		'stay-safe-online-shopping-tips' => array(
			'A credit card gives you the most protection. If a single item costs more than £100 and no more than £30,000, the card company can be responsible along with the seller if something goes wrong. Debit card payments can often be reversed through chargeback. Never pay a shop you don’t know by bank transfer.' => 'Paying by card may give you more protection than a bank transfer if something goes wrong. What you’re covered for depends on the card and the purchase, so check with your bank.',
			'This advice is based on guidance from' => 'This is general information, based on guidance from',
		),
		'home-care-services-kent' => array(
			'the change in breathing: the early signs that keep people out of hospital.' => 'or that someone seems quieter than usual, and can pass it on.',
		),
	);
	foreach ( $swaps as $slug => $pairs ) {
		// Statuses listed: 'any' leaves out scheduled articles.
		$found = get_posts( array( 'name' => $slug, 'post_type' => array( 'page', 'post', 'service' ), 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => -1, 'suppress_filters' => true ) );
		foreach ( $found as $post ) {
			$html = str_replace( array_keys( $pairs ), array_values( $pairs ), (string) $post->post_content );
			if ( $html !== $post->post_content ) {
				wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => $html ) ) );
			}
		}
	}
	update_option( 'ccs_seo_md_gen', (int) get_option( 'ccs_seo_md_gen', 1 ) + 1 );
}

/**
 * The Casey article's second wording (client, 22 Dec 2026: she loved the
 * opening on the 7.20pm bedtime). Where the first draft is still an
 * unpublished draft, its title, summary, text and search wording are
 * replaced. A published or edited article is left alone.
 *
 * @return void
 */
function ccs_casey_article_2026_12b() {
	if ( get_option( 'ccs_casey_article_2026_12b' ) ) {
		return;
	}
	update_option( 'ccs_casey_article_2026_12b', '1', false );
	$found = get_posts( array( 'name' => 'casey-report-care-at-home', 'post_type' => 'post', 'post_status' => 'draft', 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found || 'What the Casey report says about care at home' !== $found[0]->post_title ) {
		return;
	}
	$id = (int) $found[0]->ID;
	wp_update_post(
		wp_slash(
			array(
				'ID'           => $id,
				'post_title'   => 'Bedtime at 7.20pm: what the Casey Commission found about care at home',
				'post_name'    => 'casey-report-care-at-home',
				'post_excerpt' => 'One family’s story from the Casey Commission’s report, four things it found about care at home, and five questions to ask any care company.',
				'post_content' => ccs_casey_article_content(),
			)
		)
	);
	update_post_meta( $id, 'ccs_seo_title', 'Casey Commission report: what it found about care at home' );
	update_post_meta( $id, 'ccs_meta_description', 'One family’s story from the Casey Commission’s report, four things it found about home care, and five questions to ask any care company.' );
	update_post_meta( $id, '_ccs_seo_phrase', 'casey commission' );
}

/**
 * The cross-check of the whole site (client, 22 Dec 2026: "cross reference
 * the whole site"). Lines that said something another page contradicts, or
 * promised more than we can hold to: the same carer or team at every visit
 * (the FAQs say a small, regular team, "rather than promising one person for
 * every visit"), care ready for a discharge date or changed the same day
 * (matching takes time), a short visit (the minimum is an hour), the DBS
 * check (refunded after probation), the list of areas, the one-off set-up
 * charge, and firm benefit wording in summaries and search descriptions.
 * Changes text, summaries and search descriptions, only where the old
 * wording is still there.
 *
 * @return void
 */
function ccs_cross_check_2026_12() {
	if ( get_option( 'ccs_cross_check_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_cross_check_2026_12', '1', false );
	$home  = untrailingslashit( home_url() );
	$swaps = array(
		'maidstone' => array(
			'with the same small team at every visit.' => 'with a small, regular team who get to know you.',
			'with the same carers every visit.' => 'with a small, regular team of carers.',
			'everything from a short <a' => 'everything from an hour’s <a',
		),
		'herne-bay' => array(
			'The same carers at every visit, in Herne Bay' => 'A small, regular team of carers, in Herne Bay',
			'You get to know a small team, because it is the same people who come each time.' => 'We plan for the same small team to visit, so you get to know them.',
		),
		'ashford' => array(
			'A small team matched to you and kept the same, for' => 'A small, regular team matched to you, for',
		),
		'aylesford' => array(
			'with carers who stay the same visit to visit.' => 'with carers you get to know.',
			'Care here means the same familiar faces at the door each week.' => 'We plan your care around a small team, so the faces at the door become familiar.',
		),
		'paddock-wood' => array(
			'and delivered by the same small team each time.' => 'and planned around a small, regular team.',
		),
		'west-malling' => array(
			'Carers are matched to you and kept consistent, so the person who knows your routine is the one who keeps coming.' => 'Carers are matched to you, and we plan for the same small team to visit, so they get to know your routine.',
		),
		'tonbridge' => array(
			'We cover the town and those villages with the same promise: the carer who starts with you is the one who stays.' => 'We cover the town and those villages, and plan your care around a small team who get to know you.',
		),
		'home-care-services-kent' => array(
			'If you are coming out of hospital, we will do our best to have care ready for the day you come home, and we take a handover from the ward.' => 'If you are coming out of hospital, tell us as early as you can, because finding the right carers takes time. We take a handover from the ward.',
			'West Malling, Tonbridge and Tunbridge Wells. If you are just outside' => 'West Malling, Tonbridge, Tunbridge Wells, Paddock Wood, Medway, Ashford, Herne Bay, Whitstable and Thanet. If you are just outside',
			'There are no assessment fees and no minimum contract. See <a href="' . $home . '/resources/faqs/">common questions</a> for the detail' => 'There are no assessment fees and no minimum contract, and there is a one-off £30 charge to set up your care. See <a href="' . $home . '/costs-and-funding/">costs and funding</a> for the detail',
		),
		'getting-started' => array(
			'we will work to the discharge date rather than our own diary.' => 'tell us the discharge date as early as you can, because finding the right carers takes time.',
			'call the office and we will look at it that day.' => 'call the office and we will talk through what we can change and when.',
			'are set out in the <a href="' . $home . '/resources/faqs/">common questions</a>.' => 'are set out in <a href="' . $home . '/costs-and-funding/">costs and funding</a>.',
		),
		'signs-elderly-parent-needs-help' => array(
			'Help at home can be a short visit a few times a week or' => 'Help at home can be a visit a few times a week or',
		),
		'respite-care' => array(
			'meets the person you care for first.' => 'meets the person you care for beforehand wherever possible.',
		),
		'parkinsons-care' => array(
			'with help to take medication at the times prescribed and' => 'with visits planned around the times medication is prescribed and',
		),
		'current-vacancies' => array(
			'we pay for your DBS check and your Care Certificate training.' => 'we pay for your Care Certificate training, and refund your DBS check after probation.',
		),
		'health-and-social-care-jobs' => array(
			'<li><strong>We pay for your DBS check</strong>, your travel time between visits and mileage.</li>' => '<li><strong>We pay for your travel time</strong> between visits and your mileage, and refund your DBS check after your probation.</li>',
		),
		'switch-to-us' => array(
			'We plan the start date around your current care, so care carries on.' => 'We plan the start date around the care you have now.',
		),
		'how-to-get-respite-care' => array(
			'you\'re entitled to ask for help.' => 'you can ask for help.',
		),
		'after-a-dementia-diagnosis' => array(
			'money you may be able to claim' => 'money that may help',
			'money help like Attendance Allowance' => 'where to ask about money',
		),
		'how-much-does-home-care-cost' => array(
			'and the help with paying from Attendance Allowance, the council and Continuing Healthcare (CHC).' => 'and who to ask about help with paying.',
			'and the help with paying: Attendance Allowance, the council and Continuing Healthcare (CHC).' => 'and who to ask about help with paying: the council, the NHS and GOV.UK.',
			'<li>it’s <strong>not means-tested</strong>: savings and income don’t affect it</li>' => '<li>it isn’t based on your savings or income</li>',
		),
		'home-care-or-care-home' => array(
			'how the costs and the means test differ' => 'how the costs may differ',
			'<h2>Your home and the means test</h2>' => '<h2>Your home and paying for care</h2>',
		),
	);
	foreach ( $swaps as $slug => $pairs ) {
		// Statuses listed: 'any' leaves out scheduled articles.
		$found = get_posts( array( 'name' => $slug, 'post_type' => array( 'page', 'post', 'service', 'location' ), 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => -1, 'suppress_filters' => true ) );
		foreach ( $found as $post ) {
			$html    = str_replace( array_keys( $pairs ), array_values( $pairs ), (string) $post->post_content );
			$excerpt = str_replace( array_keys( $pairs ), array_values( $pairs ), (string) $post->post_excerpt );
			if ( $html !== $post->post_content || $excerpt !== $post->post_excerpt ) {
				wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => $html, 'post_excerpt' => $excerpt ) ) );
			}
			foreach ( array( 'ccs_meta_description', 'service_meta_description' ) as $key ) {
				$desc = (string) get_post_meta( $post->ID, $key, true );
				$new  = str_replace( array_keys( $pairs ), array_values( $pairs ), $desc );
				if ( $new !== $desc ) {
					update_post_meta( $post->ID, $key, wp_slash( $new ) );
				}
			}
		}
	}
	update_option( 'ccs_seo_md_gen', (int) get_option( 'ccs_seo_md_gen', 1 ) + 1 );
}

/**
 * Always carers they know (client, 22 Dec 2026: "we try our best to stick to
 * the small team and use care staff they know", then "it IS always carers
 * they know, across all"). True of every service, so no service or area says
 * less than another, and nothing hints that some carers are liked more than
 * others. Runs after ccs_cross_check_2026_12(), over its wording.
 *
 * @return void
 */
function ccs_known_carers_2026_12() {
	if ( get_option( 'ccs_known_carers_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_known_carers_2026_12', '1', false );
	$swaps = array(
		'faqs' => array(
			'We plan your care around a small, regular team, rather than promising one person for every visit. This gives carers time to get to know you, your preferences and your routine.' => 'It’s always carers you know. We do our best to keep to the same small team, so they get to know you, your preferences and your routine. You meet your carers before they start.',
		),
		'domiciliary-care' => array(
			'<h2>The same faces each visit</h2>' => '<h2>Carers you know</h2>',
			'You see the same small team, who take the time' => 'It’s always carers you know. We do our best to keep to the same small team, who take the time',
		),
		'maidstone' => array(
			'with a small, regular team who get to know you.' => 'and always with carers you know.',
			'with a small, regular team of carers.' => 'always with carers you know.',
			'Whatever the need, you\'re matched with the same small team.' => 'Whatever the need, it’s always carers you know.',
		),
		'herne-bay' => array(
			'A small, regular team of carers, in Herne Bay' => 'Always carers you know, in Herne Bay',
			'We plan for the same small team to visit, so you get to know them.' => 'We do our best to keep to the same small team, and it’s always carers you know.',
		),
		'west-malling' => array(
			'and we plan for the same small team to visit, so they get to know your routine.' => 'and we do our best to keep to the same small team, so it’s always someone you know.',
		),
		'aylesford' => array(
			'We plan your care around a small team, so the faces at the door become familiar.' => 'We do our best to keep to the same small team, so it’s always a face you know at the door.',
		),
		'tonbridge' => array(
			'and plan your care around a small team who get to know you.' => 'and it’s always carers you know who visit.',
		),
		'paddock-wood' => array(
			'and planned around a small, regular team.' => 'and it’s always carers you know.',
		),
		'respite-care' => array(
			'meets the person you care for beforehand wherever possible.' => 'meets the person you care for beforehand.',
		),
		'how-to-get-respite-care' => array(
			'and meets them beforehand wherever possible.' => 'and meets them beforehand.',
		),
		'casey-report-care-at-home' => array(
			'With us you have the same small team of carers, matched to you, who know you and your care plan.' => 'With us it’s always carers you know. We do our best to keep to the same small team, matched to you, who know your care plan.',
		),
	);
	foreach ( $swaps as $slug => $pairs ) {
		// Statuses listed: 'any' leaves out scheduled articles.
		$found = get_posts( array( 'name' => $slug, 'post_type' => array( 'page', 'post', 'service', 'location' ), 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => -1, 'suppress_filters' => true ) );
		foreach ( $found as $post ) {
			$html    = str_replace( array_keys( $pairs ), array_values( $pairs ), (string) $post->post_content );
			$excerpt = str_replace( array_keys( $pairs ), array_values( $pairs ), (string) $post->post_excerpt );
			if ( $html !== $post->post_content || $excerpt !== $post->post_excerpt ) {
				wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => $html, 'post_excerpt' => $excerpt ) ) );
			}
			foreach ( array( 'ccs_meta_description', 'service_meta_description' ) as $key ) {
				$desc = (string) get_post_meta( $post->ID, $key, true );
				$new  = str_replace( array_keys( $pairs ), array_values( $pairs ), $desc );
				if ( $new !== $desc ) {
					update_post_meta( $post->ID, $key, wp_slash( $new ) );
				}
			}
		}
	}
	update_option( 'ccs_seo_md_gen', (int) get_option( 'ccs_seo_md_gen', 1 ) + 1 );
}

/**
 * The DBS check is refunded after successful probation, not just after
 * probation (client, 22 Dec 2026).
 *
 * @return void
 */
function ccs_dbs_wording_2026_12() {
	if ( get_option( 'ccs_dbs_wording_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_dbs_wording_2026_12', '1', false );
	$swaps = array(
		'current-vacancies' => array(
			'refund your DBS check after probation.' => 'refund your DBS check after successful probation.',
		),
		'health-and-social-care-jobs' => array(
			'refund your DBS check after your probation.' => 'refund your DBS check after successful probation.',
		),
	);
	foreach ( $swaps as $slug => $pairs ) {
		// Statuses listed: 'any' leaves out scheduled articles.
		$found = get_posts( array( 'name' => $slug, 'post_type' => array( 'page', 'post', 'service', 'location' ), 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => -1, 'suppress_filters' => true ) );
		foreach ( $found as $post ) {
			$html    = str_replace( array_keys( $pairs ), array_values( $pairs ), (string) $post->post_content );
			$excerpt = str_replace( array_keys( $pairs ), array_values( $pairs ), (string) $post->post_excerpt );
			if ( $html !== $post->post_content || $excerpt !== $post->post_excerpt ) {
				wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => $html, 'post_excerpt' => $excerpt ) ) );
			}
			foreach ( array( 'ccs_meta_description', 'service_meta_description' ) as $key ) {
				$desc = (string) get_post_meta( $post->ID, $key, true );
				$new  = str_replace( array_keys( $pairs ), array_values( $pairs ), $desc );
				if ( $new !== $desc ) {
					update_post_meta( $post->ID, $key, wp_slash( $new ) );
				}
			}
		}
	}
	update_option( 'ccs_seo_md_gen', (int) get_option( 'ccs_seo_md_gen', 1 ) + 1 );
}

/**
 * Publish the Casey article where it is still the unpublished draft (client,
 * 22 Dec 2026: "now the article", after approving the wording). An article
 * someone has renamed, binned or already published is left alone.
 *
 * @return void
 */
function ccs_casey_article_2026_12c() {
	if ( get_option( 'ccs_casey_article_2026_12c' ) ) {
		return;
	}
	update_option( 'ccs_casey_article_2026_12c', '1', false );
	$found = get_posts( array( 'name' => 'casey-report-care-at-home', 'post_type' => 'post', 'post_status' => 'draft', 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( $found && 0 === strpos( $found[0]->post_title, 'Bedtime at 7.20pm' ) ) {
		wp_update_post(
			array(
				'ID'            => (int) $found[0]->ID,
				'post_status'   => 'publish',
				'post_date'     => current_time( 'mysql' ),
				'post_date_gmt' => current_time( 'mysql', true ),
			)
		);
	}
}

/**
 * The Casey article names who to ask (client rule, 22 Dec 2026: never certain,
 * always signposted): the council sentence links to Kent's care needs
 * assessment page, which also brings in the standard "check with" note at the
 * foot. Applied where the article still has the sentence without the link.
 *
 * @return void
 */
function ccs_casey_article_2026_12d() {
	if ( get_option( 'ccs_casey_article_2026_12d' ) ) {
		return;
	}
	update_option( 'ccs_casey_article_2026_12d', '1', false );
	$found = get_posts( array( 'name' => 'casey-report-care-at-home', 'post_type' => 'post', 'post_status' => array( 'publish', 'draft' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	$old   = 'it’s worth asking your local council.</p>';
	if ( $found && 1 === substr_count( $found[0]->post_content, $old ) && false === strpos( $found[0]->post_content, 'kent.gov.uk' ) ) {
		$new = str_replace( $old, 'it’s worth asking your local council. In Kent, that starts with <a href="https://www.kent.gov.uk/social-care-and-health/adult-social-care/care-and-support/how-to-get-adult-social-care-support/care-needs-assessments">a care needs assessment from Kent County Council</a>.</p>', $found[0]->post_content );
		wp_update_post( wp_slash( array( 'ID' => (int) $found[0]->ID, 'post_content' => $new ) ) );
	}
}

/**
 * A photo for the Casey article (client, 22 Dec 2026: "you pick one"): the
 * client's choice, a carer and an older gentleman (the same picture is on
 * Getting started). Set once, only if the article has no photo, so one
 * picked in WordPress is kept.
 *
 * @return void
 */
function ccs_casey_article_photo_2026_12() {
	if ( get_option( 'ccs_casey_article_photo_2026_12' ) || ! function_exists( 'ccs_articles_import_photo' ) ) {
		return;
	}
	$found = get_posts( array( 'name' => 'casey-report-care-at-home', 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( ! $found ) {
		return;
	}
	update_option( 'ccs_casey_article_photo_2026_12', '1', false );
	if ( has_post_thumbnail( $found[0] ) ) {
		return;
	}
	$id = ccs_articles_import_photo( 'assets/images/site-photos/carer-with-older-gentleman-selfie.webp', 'A carer and an older gentleman' );
	if ( $id ) {
		update_post_meta( $id, '_wp_attachment_image_alt', 'A carer and an older gentleman smiling together at the camera' );
		set_post_thumbnail( (int) $found[0], $id );
	}
}

/**
 * The client chose the photo of a carer with an older gentleman (23 Dec
 * 2026: "not the right photo", then "use photo A"). Where the article still
 * has my first pick, the kitchen photo, it is swapped. A photo someone has
 * chosen in WordPress is left alone.
 *
 * @return void
 */
function ccs_casey_article_photo_2026_12b() {
	if ( get_option( 'ccs_casey_article_photo_2026_12b' ) || ! function_exists( 'ccs_articles_import_photo' ) ) {
		return;
	}
	update_option( 'ccs_casey_article_photo_2026_12b', '1', false );
	$found = get_posts( array( 'name' => 'casey-report-care-at-home', 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( ! $found ) {
		return;
	}
	$now = (int) get_post_thumbnail_id( $found[0] );
	if ( $now && 'assets/images/site-photos/client-cooking-prep.webp' !== get_post_meta( $now, '_ccs_source_theme_path', true ) ) {
		return;
	}
	$id = ccs_articles_import_photo( 'assets/images/site-photos/carer-with-older-gentleman-selfie.webp', 'A carer and an older gentleman' );
	if ( $id ) {
		update_post_meta( $id, '_wp_attachment_image_alt', 'A carer and an older gentleman smiling together at the camera' );
		set_post_thumbnail( (int) $found[0], $id );
	}
}

/**
 * Search wording for the Casey article (client's SEO checklists, 23 Dec
 * 2026). The phrase people search, "Casey Commission", was in the title but
 * nowhere in the text; "home care" and "interim report" barely appeared; and
 * the text linked to only two of our own pages. Five small changes to
 * sentences already there, each applied only where the old sentence is found.
 *
 * @return void
 */
function ccs_casey_article_2026_12e() {
	if ( get_option( 'ccs_casey_article_2026_12e' ) ) {
		return;
	}
	update_option( 'ccs_casey_article_2026_12e', '1', false );
	$found = get_posts( array( 'name' => 'casey-report-care-at-home', 'post_type' => 'post', 'post_status' => array( 'publish', 'draft' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	$a = static function ( $url, $text ) {
		return '<a href="' . esc_url( $url ) . '">' . $text . '</a>';
	};
	$swaps = array(
		'<p>The report is 122 pages long.' => '<p>The Casey Commission’s report is 122 pages long.',
		'They are about how a care company runs its visits. We are a care company,' => 'They are about how a home care company runs its visits. We are a home care company,',
		'<p>The report doesn’t yet say what should change. Its recommendations are due in summer 2027.' => '<p>This is the Casey Commission’s interim report, and it doesn’t yet say what should change. Its recommendations are due in summer 2027.',
		'<p>Every visit with us is at least an hour.' => '<p>Every ' . $a( home_url( '/services/' ), 'home care' ) . ' visit with us is at least an hour.',
		'Matching takes time, which is why we can’t start care within days.</p>' => $a( home_url( '/getting-started/' ), 'Matching takes time' ) . ', which is why we can’t start care within days.</p>',
	);
	$html = (string) $found[0]->post_content;
	$new  = $html;
	foreach ( $swaps as $old => $to ) {
		if ( 1 === substr_count( $new, $old ) ) {
			$new = str_replace( $old, $to, $new );
		}
	}
	if ( $new !== $html ) {
		wp_update_post( wp_slash( array( 'ID' => (int) $found[0]->ID, 'post_content' => $new ) ) );
	}
}

/**
 * The Care guides page, softened and signposted like the rest of the site
 * (client, 22 and 23 Dec 2026: never certain, always say who to ask; always
 * carers they know). Also takes out live-in care, half-hour visits, the
 * savings limit and notice to stop, none of which the site says any more.
 * The page is hidden for now (inc/care-guides-off.php); this readies it. Each
 * swap applies only where the old wording is still there.
 *
 * @return void
 */
function ccs_care_guides_softer_2026_12() {
	if ( get_option( 'ccs_care_guides_softer_2026_12' ) ) {
		return;
	}
	update_option( 'ccs_care_guides_softer_2026_12', '1', false );
	$found = get_posts( array( 'name' => 'care-guides', 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1, 'suppress_filters' => true ) );
	if ( ! $found ) {
		return;
	}
	$swaps = array(
		'Several together usually means it is worth a conversation.</p>' => 'Several together may mean it is worth a conversation, and a visit to their GP. If confusion comes on suddenly, call 999.</p>',
		'is visiting support in someone\'s own home, from half an hour a day to several visits daily. <strong>Live-in care</strong> places a carer in the home full time. <strong>Respite care</strong>' => 'is visiting support in someone\'s own home, from a visit now and then to several a day. <strong>24-hour care</strong> means carers work in shifts, so someone is there day and night. <strong>Respite care</strong>',
		'are the alternative when care at home is no longer safe or affordable.' => 'may be worth looking at if care at home is no longer the right fit.',
		'<p>Home care is usually cheaper than a residential placement for lower levels of need, and usually more expensive above roughly six to seven hours a day. That crossover is worth doing the arithmetic on honestly.</p>' => '<p>If you are weighing up care at home against a care home, ask for the full weekly cost of each. The council can explain what help you may get with either.</p>',
		'<p>There are three routes, and many people use more than one:</p>' => '<p>There are three main routes, and some people use more than one. We can’t say what you will qualify for, but these are the people to ask:</p>',
		'If capital is above the upper threshold (£23,250 in England at the time of writing), care is usually paid for privately. Attendance Allowance is not means-tested and is frequently missed. It is worth checking.' => 'If your savings are above the council’s limit, you may need to pay for your own care. The council can tell you the current limit. It is also worth asking about Attendance Allowance, which is often missed: see <a href="https://www.gov.uk/attendance-allowance">GOV.UK</a>.',
		'<strong>Local authority funded.</strong> Kent County Council must carry out a needs assessment for anyone who appears to need care, regardless of means, and you are entitled to ask for one.' => '<strong>Help from the council.</strong> You can ask Kent County Council for a free care needs assessment, whatever your savings. Call 03000 41 61 61.',
		'Fully NHS-funded care for people whose needs are primarily health rather than social. The assessment is notoriously difficult, and being turned down at the checklist stage is not the end of the process.' => 'The NHS may pay for care when someone’s needs are mainly health needs. The NHS decides, after an assessment. Ask a nurse, doctor or social worker how to start, and if the answer is no, ask how to have it looked at again.',
		'You should have a copy in the house, and you should be able to understand it without a care background.' => 'Ask for a copy you can read, and for anything unclear to be explained. For questions about medicines, ask the pharmacist or GP.',
		'You can ask for a needs assessment before discharge, and you do not have to accept the first placement or package offered if it is not suitable. A provider should be willing to take a handover directly from the ward rather than relying on a summary letter.' => 'Ask the ward who is planning the discharge, what care will be in place, and who pays for it. If you are worried it is not safe, or the care offered does not seem right, tell the staff arranging it. Once home, ring the GP or NHS 111 if you are worried about someone’s health, or 999 in an emergency.',
		'<li>What is charged on top of the hourly rate, and what notice is needed to stop?</li>' => '<li>Is anything charged on top of the hourly rate?</li>',
		'<p>You are entitled to straight answers to all of these before agreeing to anything.</p>' => '<p>It is worth having the answers in writing before you agree to anything.</p>',
		'<p>Every provider must have a complaints procedure and must give it to you on request. Concerns about someone\'s safety can be raised directly with Kent County Council\'s safeguarding team or with the Care Quality Commission, and you do not have to go through the provider first.</p>' => '<p>If someone is in immediate danger, call 999. If you are worried about someone’s safety, ring Kent County Council on 03000 41 61 61, or 03000 41 91 91 out of hours. You do not have to go through the provider first.</p>' . "\n" . '<p>For other worries, start with the provider’s manager and ask for their complaints procedure. If that does not put it right, the <a href="https://www.lgo.org.uk/">Local Government and Social Care Ombudsman</a> can tell you whether it can help.</p>',
		'covers our own rates, timescales and staffing,' => 'covers our rates and our team,',
		'<li>care workers who couldn’t finish someone’s care because it wouldn’t fit into a 15-minute visit</li>' => '<li>care workers who couldn’t do all they wanted for someone, because it wouldn’t fit into a 15-minute visit</li>',
		'<li>bedtimes set by a carer’s rota rather than by the person</li>' => '<li>one family’s account of a carer coming at 7.20pm to put someone to bed</li>',
		'<li>carers who aren’t paid for travelling between visits</li>' => '<li>carers who often aren’t paid for travelling between visits</li>',
		'<li>families who have to explain everything again to a different carer each time</li>' => '<li>families who have to explain everything again when new carers come</li>',
		'<p>The report puts much of this down to how care is funded and organised, not to any one provider. But it is a fair list of what to ask any care company about. Here is how we work:</p>' => '<p>The report looks at care across England and names no care company. What it describes is worth asking any care company about. Here is how we work:</p>',
		'<li><strong>You have the same small team of carers,</strong> matched to you, who know you and your care plan.</li>' => '<li><strong>It’s always carers you know.</strong> We do our best to keep to the same small team, matched to you, who know your care plan.</li>',
		'The commission’s final report is due in summer 2027.' => 'The commission’s final report is expected in summer 2027.',
	);
	$html = str_replace( array_keys( $swaps ), array_values( $swaps ), (string) $found[0]->post_content );
	if ( $html !== $found[0]->post_content ) {
		wp_update_post( wp_slash( array( 'ID' => (int) $found[0]->ID, 'post_content' => $html ) ) );
	}
}


/**
 * Search descriptions for the two team profiles that had none (23 Dec 2026).
 * Their pages hold one line each, so there was nothing to make a description
 * from. Only what the page says: the name, the role and who we are. Set once,
 * and only where the description is still empty.
 *
 * @return void
 */
function ccs_team_descriptions_2026_12() {
	if ( get_option( 'ccs_team_descriptions_2026_12' ) ) {
		return;
	}
	$people = array(
		'shayna-rae-fuller' => 'Shayna-Rae Fuller is a Field Care Supervisor at Continuity of Care Services, a home care provider in Maidstone, Kent.',
		'jacqueline-ellis'  => 'Jacqueline Ellis is a Field Care Supervisor at Continuity of Care Services, a home care provider in Maidstone, Kent.',
	);
	$missing = false;
	foreach ( $people as $slug => $text ) {
		$found = get_posts( array( 'name' => $slug, 'post_type' => 'page', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids', 'suppress_filters' => true ) );
		if ( ! $found ) {
			$missing = true;
			continue;
		}
		if ( '' === trim( (string) get_post_meta( $found[0], 'ccs_meta_description', true ) ) ) {
			update_post_meta( $found[0], 'ccs_meta_description', $text );
		}
	}
	if ( ! $missing ) {
		update_option( 'ccs_team_descriptions_2026_12', '1', false );
	}
}
