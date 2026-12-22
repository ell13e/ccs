<?php
/**
 * Care guide booklets: printable PDF versions of the care guides
 * (client, 22 Dec 2026: "the care guides printable pdfs"; chose fuller
 * booklets, free to download with no email asked).
 *
 * Each guide on the Care guides page has a short version on the page and,
 * here, a fuller booklet: a cover, numbered sections with questions or
 * points, a tip for families in each, pages to write on, and how we can
 * help. Design follows the client's references (light pages, numbered
 * panels with icons, write-in lines, calm form-like layout) in the CCS
 * palette and type, with doodles from her packs.
 *
 * How it works:
 * - The booklet is an HTML page built from the data below, at
 *   /?ccs_booklet=<guide-slug> (noindex). It's the source for the PDF and a
 *   preview for the client.
 * - bin/build-booklets.sh prints each one to assets/guides/<slug>.pdf with
 *   headless Chrome. Rebuild after changing the wording.
 * - The guide's page links to the PDF when the file exists
 *   (ccs_booklet_pdf_url()).
 *
 * Copy rules: no em dashes, sentence case, British English, nothing claimed
 * about CCS that the site doesn't already say, and outside facts only from
 * primary sources (gov.uk, nhs.uk, legislation.gov.uk, cqc.org.uk), with
 * the date they were checked.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The booklets, keyed by the guide's slug (sanitize_title() of its heading
 * on the Care guides page).
 *
 * Each section: icon (ccs_icon name), doodle, title, why (one line on why
 * it matters), then any of: questions (each gets lines to write the answer
 * on), checks (short tick-box items in two columns), points (a list; an
 * item can be array( lead, text ) for a bold lead-in), write (a prompt with
 * lines for notes), and an optional tip.
 *
 * Booklet keys besides sections: how_title and how (the numbered box on the
 * first page, optional), compare (a table to fill in, with optional cols),
 * ours (how CCS works, only what the site already says), sources (where
 * the outside facts come from, printed small on the last page).
 *
 * @return array<string, array<string, mixed>>
 */
function ccs_booklets() {
	return array_merge( ccs_booklets_first(), ccs_booklets_more() );
}

/**
 * The first booklet, the sample the design was settled on.
 *
 * @return array<string, array<string, mixed>>
 */
function ccs_booklets_first() {
	return array(
		'questions-worth-asking-any-provider' => array(
			'title'    => __( 'Questions worth asking any care provider', 'ccs-wp-theme' ),
			'subtitle' => __( 'A checklist to take into every conversation, so you can compare providers fairly and feel sure of your choice.', 'ccs-wp-theme' ),
			'doodle'   => 'checklist',
			'photo'    => 'site-photos/team-talking-through-care-notes.webp',
			// 'photo' (plum, a site photo across the top) or 'drawn' (lilac,
			// a big plum title and a doodle; after the Uppa guide the
			// client shared, 22 Dec 2026).
			'cover'    => 'drawn',
			// A row of the client's doodles across the top of the first page
			// (after the Big Issue spread she shared, 22 Dec 2026).
			'strip'    => array( 'armchair', 'tea-cup', 'plant-pot', 'notebook', 'teapot' ),
			'checked'  => __( 'December 2026', 'ccs-wp-theme' ),
			'intro'    => array(
				__( 'Choosing a care company is a big decision, and it is often made in a hurry, at a hard time. Most providers sound much the same on the phone. The difference is in the detail: who will actually come, for how long, and what happens when something changes.', 'ccs-wp-theme' ),
				__( 'These are the questions we would ask if we were in your place. None of them are trick questions, and a good provider will be glad you asked.', 'ccs-wp-theme' ),
			),
			'how'      => array(
				__( 'Ask every provider the same questions, so you are comparing like with like.', 'ccs-wp-theme' ),
				__( 'Write the answers down as you go, with the name of the person you spoke to and the date.', 'ccs-wp-theme' ),
				__( 'Ask for anything important in writing before you agree to start.', 'ccs-wp-theme' ),
			),
			'how_tip'  => __( 'If you can, have the person who needs care in the conversation too. It’s their home and their routine.', 'ccs-wp-theme' ),
			'sections' => array(
				array(
					'icon'      => 'people',
					'doodle'    => 'two-mugs',
					'title'     => __( 'Who will come', 'ccs-wp-theme' ),
					'why'       => __( 'Seeing the same faces matters, especially for someone living with dementia or who finds change hard.', 'ccs-wp-theme' ),
					'questions' => array(
						__( 'How many different carers will visit in a usual week?', 'ccs-wp-theme' ),
						__( 'Will we meet the carers before care starts?', 'ccs-wp-theme' ),
						__( 'How do you match carers to the person?', 'ccs-wp-theme' ),
						__( 'Who covers when the regular carer is on holiday or off sick?', 'ccs-wp-theme' ),
					),
					'tip'       => __( 'Listen for a number and a name. “A small team” on its own doesn’t tell you much.', 'ccs-wp-theme' ),
				),
				array(
					'icon'      => 'clock',
					'doodle'    => 'alarm-clock',
					'title'     => __( 'Time and timing', 'ccs-wp-theme' ),
					'why'       => __( 'Rushed visits and times set by a rota were among the problems described in the Casey Commission’s 2026 report on adult social care.', 'ccs-wp-theme' ),
					'questions' => array(
						__( 'How long is each visit, and is all of that time spent with the person?', 'ccs-wp-theme' ),
						__( 'Are visits ever cut short, and how would we know?', 'ccs-wp-theme' ),
						__( 'Who decides the visit times, and will they fit the person’s routine, including bedtime?', 'ccs-wp-theme' ),
						__( 'Are your carers paid for the time they spend travelling between visits?', 'ccs-wp-theme' ),
					),
					'tip'       => __( 'Ask what time the last visit of the day would be. A bedtime visit at seven in the evening is a bedtime set by a rota.', 'ccs-wp-theme' ),
				),
				array(
					'icon'      => 'heart',
					'doodle'    => 'clipboard',
					'title'     => __( 'Skills and the care plan', 'ccs-wp-theme' ),
					'why'       => __( 'The care plan is how every carer knows what to do, and what “normal” looks like for the person.', 'ccs-wp-theme' ),
					'questions' => array(
						__( 'What training do carers have before they start, and for the person’s particular needs?', 'ccs-wp-theme' ),
						__( 'Who writes the care plan, and will the person and the family be part of it?', 'ccs-wp-theme' ),
						__( 'How often is the care plan reviewed?', 'ccs-wp-theme' ),
						__( 'Will there be a copy in the home that we can easily understand?', 'ccs-wp-theme' ),
					),
					'tip'       => __( 'Ask to see an example care plan with the personal details taken out.', 'ccs-wp-theme' ),
				),
				array(
					'icon'      => 'phone',
					'doodle'    => 'speech-bubble',
					'title'     => __( 'When things change or go wrong', 'ccs-wp-theme' ),
					'why'       => __( 'Needs change and carers fall ill. Ask what the provider does when that happens.', 'ccs-wp-theme' ),
					'questions' => array(
						__( 'Who do we ring in the evening or at the weekend, and can they see the care plan?', 'ccs-wp-theme' ),
						__( 'How will you tell us if a carer is running late or a visit is missed?', 'ccs-wp-theme' ),
						__( 'What happens if the person’s needs change?', 'ccs-wp-theme' ),
						__( 'Can we have a copy of your complaints procedure?', 'ccs-wp-theme' ),
					),
					'tip'       => __( 'Every registered provider must have a way of receiving and acting on complaints. If you’re worried about someone’s safety, you can contact Kent County Council directly. You don’t have to go through the provider first.', 'ccs-wp-theme' ),
				),
				array(
					'icon'      => 'shield',
					'doodle'    => 'checklist',
					'title'     => __( 'Quality and inspection', 'ccs-wp-theme' ),
					'why'       => __( 'Care at home in England is regulated and inspected by the Care Quality Commission (CQC).', 'ccs-wp-theme' ),
					'questions' => array(
						__( 'Are you registered with the CQC to provide personal care?', 'ccs-wp-theme' ),
						__( 'What is your current rating, and when were you last inspected?', 'ccs-wp-theme' ),
						__( 'What did the inspectors say you could do better, and what have you changed?', 'ccs-wp-theme' ),
					),
					'tip'       => __( 'You can look up any provider’s rating and read its full inspection report for free at cqc.org.uk.', 'ccs-wp-theme' ),
				),
				array(
					'icon'      => 'badge',
					'doodle'    => 'calendar',
					'title'     => __( 'What it costs', 'ccs-wp-theme' ),
					'why'       => __( 'Hourly rates are hard to compare on their own. Extra charges and minimum visit lengths change the real cost.', 'ccs-wp-theme' ),
					'questions' => array(
						__( 'What is the hourly rate, and is it different in the evening, at weekends or on bank holidays?', 'ccs-wp-theme' ),
						__( 'Is anything charged on top, such as mileage or a minimum visit length?', 'ccs-wp-theme' ),
						__( 'How often will we be invoiced, and how do we pay?', 'ccs-wp-theme' ),
						__( 'What happens to the cost if the care needs change?', 'ccs-wp-theme' ),
					),
					'tip'       => __( 'Ask each provider to price the same week of care. It’s the fairest way to compare.', 'ccs-wp-theme' ),
				),
			),
			'compare'  => array(
				'title' => __( 'Side by side', 'ccs-wp-theme' ),
				'lede'  => __( 'Jot the main answers here so you can see the providers together.', 'ccs-wp-theme' ),
				'rows'  => array(
					__( 'Provider', 'ccs-wp-theme' ),
					__( 'Who we spoke to, and when', 'ccs-wp-theme' ),
					__( 'Carers in a usual week', 'ccs-wp-theme' ),
					__( 'Meet carers first?', 'ccs-wp-theme' ),
					__( 'Visit length', 'ccs-wp-theme' ),
					__( 'Carers paid for travel?', 'ccs-wp-theme' ),
					__( 'CQC rating and date', 'ccs-wp-theme' ),
					__( 'Weekday hourly rate', 'ccs-wp-theme' ),
					__( 'Extra charges', 'ccs-wp-theme' ),
					__( 'Cost of the same week', 'ccs-wp-theme' ),
					__( 'How we felt after talking', 'ccs-wp-theme' ),
				),
			),
			// How we work: only what the site already says about CCS
			// (the Casey section on Care guides, and the costs page).
			'ours'     => array(
				'title'  => __( 'How we’d answer', 'ccs-wp-theme' ),
				'lede'   => __( 'You should ask us these questions too. Here is how we work.', 'ccs-wp-theme' ),
				'points' => array(
					__( 'You have the same small team of carers, matched to you, who know you and your care plan.', 'ccs-wp-theme' ),
					__( 'Visits are at least an hour, so there’s time to do things properly and to talk.', 'ccs-wp-theme' ),
					__( 'Visit times are planned around you: your routine, your mornings and your bedtime.', 'ccs-wp-theme' ),
					__( 'Our carers are paid for their travel time and mileage, so they aren’t rushing between visits.', 'ccs-wp-theme' ),
					__( 'Our rates are the same whoever pays, and what you see on our costs page is what you pay.', 'ccs-wp-theme' ),
				),
			),
		),
	);
}

/**
 * Where a guide's PDF is served from, or '' if it hasn't been built.
 *
 * @param string $slug Guide slug.
 * @return string
 */
function ccs_booklet_pdf_url( $slug ) {
	$slug = sanitize_title( $slug );
	$file = get_template_directory() . '/assets/guides/' . $slug . '.pdf';
	if ( '' === $slug || ! file_exists( $file ) ) {
		return '';
	}
	return get_template_directory_uri() . '/assets/guides/' . $slug . '.pdf?v=' . filemtime( $file );
}

/**
 * An address as it's printed in a booklet: no scheme or www, and the live
 * domain when the PDF is built on a local copy of the site (the PDFs are
 * built on the Local site, then shipped to the live one).
 *
 * @param string $url Address on this site.
 * @return string
 */
function ccs_booklet_display_url( $url ) {
	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );
	if ( preg_match( '/(\.local|\.test|\.localhost)$|^(localhost|127\.0\.0\.1)$/', $host ) ) {
		/**
		 * The live domain printed in booklets built on a local site.
		 *
		 * @param string $domain Default continuitycareservices.co.uk.
		 */
		$host = (string) apply_filters( 'ccs_booklet_live_domain', 'continuitycareservices.co.uk' );
	}
	return preg_replace( '/^www\./', '', $host ) . untrailingslashit( $path );
}

/**
 * The inside pages of an explainer guide.
 *
 * For guides that explain something rather than list things to check
 * (client, 22 Dec 2026: "not all care guides are checklists?"). One page
 * compares everything and gives page numbers, so it is the contents too.
 * Each kind of care then gets a layout that suits what it has to say, with
 * a photo chosen for it, and all the questions sit together on one notes
 * page instead of ruled lines under every topic.
 *
 * @param array $b Booklet data.
 * @param array $h Helpers from ccs_booklet_html().
 * @return void
 */
function ccs_booklet_explainer_pages( $b, $h ) {
	// Which page each section is on, for the page numbers in the table.
	$page = array();
	foreach ( $b['inside'] as $key => $ks ) {
		foreach ( $ks as $k ) {
			$page[ $k ] = $key;
		}
	}
	foreach ( $b['inside'] as $key => $ks ) {
		if ( 'glance' === $key ) {
			ccs_booklet_explainer_glance( $b, $h, $page );
		} elseif ( 'notes' === $key ) {
			ccs_booklet_explainer_notes( $b, $h );
		} elseif ( 'compare' === $key ) {
			ccs_booklet_explainer_track( $b, $h );
		} elseif ( 1 === count( $ks ) ) {
			ccs_booklet_explainer_lead( $b['sections'][ $ks[0] ], $h, $key );
		} else {
			ccs_booklet_explainer_halves( array_intersect_key( $b['sections'], array_flip( $ks ) ), $h, $key );
		}
	}
}

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the helpers in $h and the two functions below escape their own output.

/**
 * A section's points, as headings with a sentence each.
 *
 * @param array $s Section data.
 * @return string
 */
function ccs_booklet_explainer_points( $s ) {
	$out = '';
	foreach ( $s['points'] as $pt ) {
		$out .= '<div class="bx-point"><h3>' . esc_html( rtrim( $pt[0], '.' ) ) . '</h3><p>' . esc_html( $pt[1] ) . '</p></div>';
	}
	return '<div class="bx-points">' . $out . '</div>';
}

/**
 * Who to contact: name, phone number, hours and web or email address.
 *
 * @param array $s Section data.
 * @return string
 */
function ccs_booklet_explainer_contact( $s ) {
	if ( empty( $s['contact'] ) ) {
		return '';
	}
	$c = $s['contact'];
	return '<div class="bx-contact"><h3>' . esc_html( $c['name'] ) . '</h3><p class="bx-contact__phone">' . esc_html( $c['phone'] ) . '</p><p>' . esc_html( $c['hours'] ) . '</p>' . ( '' === $c['web'] ? '' : '<p class="bx-contact__web">' . esc_html( $c['web'] ) . '</p>' ) . '</div>';
}

/**
 * The comparison page, which is also the contents.
 *
 * @param array $b    Booklet data.
 * @param array $h    Helpers.
 * @param array $page Section number => page key.
 * @return void
 */
function ccs_booklet_explainer_glance( $b, $h, $page ) {
	$start = ! isset( $b['inside']['notes'] ); // Guides with a notes page don't need the steps.
	?>
<section class="bk-sheet bx-glance" data-page="glance">
	<header class="bx-band"><h2><?php esc_html_e( 'At a glance', 'ccs-wp-theme' ); ?></h2></header>
	<div class="bk-body">
		<p class="bk-lede"><?php echo esc_html( $b['intro'][0] ); ?></p>
		<table class="bx-table">
			<thead><tr><td></td><?php foreach ( $b['glance_cols'] as $col ) : ?><th scope="col"><?php echo esc_html( $col ); ?></th><?php endforeach; ?><th scope="col"><?php esc_html_e( 'Page', 'ccs-wp-theme' ); ?></th></tr></thead>
			<tbody>
			<?php foreach ( $b['sections'] as $k => $s ) : ?>
				<tr>
					<td class="bx-table__art"><?php echo $h['img']( $h['doodle']( $s['doodle'] ), 'bx-doodle' ); ?></td>
					<th scope="row"><?php echo esc_html( $s['title'] ); ?></th>
					<td><?php echo esc_html( $s['glance'][0] ); ?></td>
					<td><?php echo esc_html( $s['glance'][1] ); ?></td>
					<td class="bx-table__page"><?php echo (int) $h['page_of'][ $page[ $k ] ] + 1; ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<?php if ( $start ) : ?>
			<div class="bx-start">
				<h3><?php echo esc_html( $b['how_title'] ); ?></h3>
				<ol><?php foreach ( $b['how'] as $step ) : ?><li><?php echo esc_html( $step ); ?></li><?php endforeach; ?></ol>
			</div>
		<?php endif; ?>
		<?php echo $h['tip']( $b['how_tip'] ); ?>
	</div>
	<?php echo $h['foot']( 'glance' ); ?>
</section>
	<?php
}

/**
 * One section on a full page: photo, text, and a side panel.
 *
 * @param array  $s   Section data.
 * @param array  $h   Helpers.
 * @param string $key Page key.
 * @return void
 */
function ccs_booklet_explainer_lead( $s, $h, $key ) {
	?>
<section class="bk-sheet bx-lead" data-page="<?php echo esc_attr( $key ); ?>">
	<?php if ( empty( $s['photo'] ) ) : ?>
	<div class="bx-lead__figure"><div><p class="bx-figure__big"><?php echo esc_html( $s['figure'][0] ); ?></p><p><?php echo esc_html( $s['figure'][1] ); ?></p></div><?php echo $h['img']( $h['doodle']( $s['doodle'] ), 'bx-lead__jar' ); ?></div>
	<?php else : ?>
		<?php echo $h['photo']( 'bx-lead__photo', $s['photo'] ); ?>
	<?php endif; ?>
	<div class="bk-body">
		<div class="bx-lead__main">
			<h2 class="bx-title"><?php echo esc_html( $s['title'] ); ?></h2>
			<p class="bk-lede"><?php echo esc_html( $s['why'] ); ?></p>
			<?php echo ccs_booklet_explainer_points( $s ) . $h['tip']( $s['tip'] ?? '' ); ?>
		</div>
		<aside class="bx-lead__side">
			<?php if ( ! empty( $s['helps'] ) ) : ?>
			<h3><?php esc_html_e( 'What it helps with', 'ccs-wp-theme' ); ?></h3>
			<ul>
				<?php foreach ( $s['helps'] as $item ) : ?>
				<li><?php echo $h['img']( $h['doodle']( $item['doodle'] ), 'bx-doodle' ); ?><span><?php echo esc_html( $item['text'] ); ?></span></li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
			<?php if ( ! empty( $s['figure'] ) && ! empty( $s['photo'] ) ) : ?>
			<div class="bx-figure"><p class="bx-figure__big"><?php echo esc_html( $s['figure'][0] ); ?></p><p><?php echo esc_html( $s['figure'][1] ); ?></p></div>
			<?php endif; ?>
			<?php if ( empty( $s['figure'] ) && empty( $s['helps'] ) ) : ?>
			<div class="bx-lead__art"><?php echo $h['img']( $h['doodle']( $s['doodle'] ), 'bx-doodle' ); ?></div>
			<?php endif; ?>
			<?php echo ccs_booklet_explainer_contact( $s ); ?>
		</aside>
	</div>
	<?php echo $h['foot']( $key ); ?>
</section>
	<?php
}

/**
 * Two sections on one page, with the picture swapping sides.
 *
 * @param array  $secs Sections.
 * @param array  $h    Helpers.
 * @param string $key  Page key.
 * @return void
 */
function ccs_booklet_explainer_halves( $secs, $h, $key ) {
	?>
<section class="bk-sheet bx-halves" data-page="<?php echo esc_attr( $key ); ?>">
	<div class="bk-body">
		<?php foreach ( $secs as $s ) : ?>
		<article class="bx-half<?php echo empty( $s['photo'] ) ? ' bx-half--text' : ''; ?>">
			<?php if ( ! empty( $s['photo'] ) ) : ?>
				<?php echo $h['photo']( 'bx-half__photo', $s['photo'] ); ?>
			<?php endif; ?>
			<div class="bx-half__text">
				<h2 class="bx-title"><?php echo esc_html( $s['title'] ); ?></h2>
				<p class="bk-lede"><?php echo esc_html( $s['why'] ); ?></p>
				<?php echo ccs_booklet_explainer_points( $s ) . $h['tip']( $s['tip'] ?? '' ) . ccs_booklet_explainer_contact( $s ); ?>
			</div>
		</article>
		<?php endforeach; ?>
	</div>
	<?php echo $h['foot']( $key ); ?>
</section>
	<?php
}

/**
 * Every section's question, on one page with room to write.
 *
 * @param array $b Booklet data.
 * @param array $h Helpers.
 * @return void
 */
function ccs_booklet_explainer_notes( $b, $h ) {
	?>
<section class="bk-sheet bx-notes" data-page="notes">
	<header class="bx-band"><h2><?php esc_html_e( 'Your notes', 'ccs-wp-theme' ); ?></h2></header>
	<div class="bk-body">
		<p class="bk-lede"><?php echo esc_html( $b['how'][2] ); ?></p>
		<?php foreach ( $b['sections'] as $s ) : ?>
			<div class="bx-note"><p><?php echo esc_html( $s['write'][0] ); ?></p><?php echo $h['rules']( 3 ); ?></div>
		<?php endforeach; ?>
	</div>
	<?php echo $h['foot']( 'notes' ); ?>
</section>
	<?php
}

/**
 * A table to fill in, from the booklet's 'compare' data.
 *
 * @param array $b Booklet data.
 * @param array $h Helpers.
 * @return void
 */
function ccs_booklet_explainer_track( $b, $h ) {
	$c = $b['compare'];
	?>
<section class="bk-sheet bx-track" data-page="compare">
	<header class="bx-band"><h2><?php echo esc_html( $c['title'] ); ?></h2></header>
	<div class="bk-body">
		<p class="bk-lede"><?php echo esc_html( $c['lede'] ); ?></p>
		<table class="bk-table">
			<thead><tr><th scope="col"></th><?php foreach ( $c['cols'] as $col ) : ?><th scope="col"><?php echo esc_html( $col ); ?></th><?php endforeach; ?></tr></thead>
			<tbody>
				<?php foreach ( $c['rows'] as $row ) : ?>
				<tr><th scope="row"><?php echo esc_html( $row ); ?></th><?php echo str_repeat( '<td></td>', count( $c['cols'] ) ); ?></tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php echo $h['foot']( 'compare' ); ?>
</section>
	<?php
}
// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped

/**
 * The booklet as a whole HTML document, ready to print to A4.
 *
 * Every page is built as its own A4 sheet (210 x 297mm, no printer
 * margins), so the band at the top, the footer and the page numbers in the
 * contents always land in the same place. Each sheet's content is written
 * to fit one page; bin/build-booklets.sh warns if the PDF has more pages
 * than sheets.
 *
 * @param string $slug Guide slug.
 * @return string '' if there's no booklet for that guide.
 */
function ccs_booklet_html( $slug ) {
	$all = ccs_booklets();
	if ( ! isset( $all[ $slug ] ) ) {
		return '';
	}
	/*
	 * Rebuilt 22 Dec 2026 on the ebook template the client loved ("USE THIS
	 * AS DESIGN INSPO"; an earlier pass that kept only its frame and bands
	 * looked "NOTHING like" it). Its page types, in CCS colours: a cover of a
	 * colour block over a photo, contents beside a tall photo, a welcome page
	 * with a round photo and tags, section pages that open on a photo with
	 * the title on a colour tab, and a closing panel. Structure only; the
	 * template's own files are not used (CLAUDE.md).
	 */
	$b       = $all[ $slug ];
	$dir     = get_template_directory_uri();
	$contact = function_exists( 'ccs_get_contact_info' ) ? ccs_get_contact_info() : array( 'phone' => '', 'email' => '' );
	$phone   = trim( (string) $contact['phone'] );
	$hours   = trim( (string) get_theme_mod( 'ccs_office_hours', 'Mon–Fri 9am–5pm' ) );
	$site    = ccs_booklet_display_url( home_url() );
	$lines   = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) get_theme_mod( 'ccs_contact_address', "The Maidstone Studios, New Cut Road\nMaidstone, Kent ME14 5NZ" ) ) ) ) );
	$address = implode( ', ', $lines );
	$rating  = trim( (string) get_theme_mod( 'ccs_cqc_rating', '' ) );
	$book    = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'contact-us' ) : home_url( '/contact-us/' );
	$brand   = __( 'Continuity of Care Services', 'ccs-wp-theme' );
	$img     = static function ( $rel, $class ) use ( $dir ) {
		$rel = ltrim( (string) $rel, '/' );
		return ( '' !== $rel && file_exists( get_template_directory() . '/assets/images/' . $rel ) ) ? '<img class="' . esc_attr( $class ) . '" src="' . esc_url( $dir . '/assets/images/' . $rel ) . '" alt="">' : '';
	};
	// Doodles for print come from the client's packs at their drawn line
	// weight (doodles/print/), not the web set, whose lines were thickened
	// to match the arrows (client, 22 Dec 2026: "the doodles are too thick").
	$doodle  = static function ( $name ) {
		if ( '' === (string) $name ) {
			return '';
		}
		return file_exists( get_template_directory() . '/assets/images/doodles/print/' . $name . '.png' ) ? 'doodles/print/' . $name . '.png' : 'doodles/' . $name . '.webp';
	};
	// Plenty of ruled lines: the space they sit in grows to fill the page
	// and cuts off the ones that don't fit (spacing pass, 22 Dec 2026).
	$rules   = static function ( $count ) {
		return '<span class="bk-rules" aria-hidden="true">' . str_repeat( '<span></span>', max( 1, (int) $count ) ) . '</span>';
	};

	// The pages in order, so the contents can give page numbers.
	$pages = array( 'cover', 'contents', 'start' );
	foreach ( array_keys( $b['sections'] ) as $k ) {
		$pages[] = 'section-' . $k;
	}
	if ( ! empty( $b['compare'] ) ) {
		$pages[] = 'compare';
	}
	$pages[] = 'end';
	$explainer = 'explainer' === ( $b['layout'] ?? '' );
	$bold      = 'bold' === ( $b['layout'] ?? '' );
	$guide     = 'guide' === ( $b['layout'] ?? '' );
	$sheet     = 'sheet' === ( $b['layout'] ?? '' );
	if ( $explainer || $bold ) {
		$pages = array_merge( array( 'cover' ), array_keys( $b['inside'] ), array( 'end' ) );
	}
	if ( $sheet ) {
		$pages = array( 'cover', 'contents', 'start' );
		foreach ( array_keys( $b['sections'] ) as $k ) {
			$pages[] = 'section-' . $k;
		}
		if ( ! empty( $b['knowing'] ) ) {
			$pages[] = 'knowing';
		}
		$pages[] = 'ours';
		$pages[] = 'end';
	}
	if ( $guide ) {
		$pages = array( 'cover', 'glance' );
		foreach ( array_keys( $b['sections'] ) as $k ) {
			$pages[] = 'section-' . $k;
		}
		$pages[] = 'notes';
		$pages[] = 'end';
	}
	$page_of = array_flip( $pages );
	$total   = count( $pages );
	$count   = count( $b['sections'] );

	$contents = array( array( '', __( 'Before you start', 'ccs-wp-theme' ), 'start' ) );
	foreach ( $b['sections'] as $k => $s ) {
		$contents[] = array( (string) ( $k + 1 ), $s['title'], 'section-' . $k );
	}
	if ( ! empty( $b['compare'] ) ) {
		$contents[] = array( '', $b['compare']['title'], 'compare' );
	}
	$contents[] = array( '', ! empty( $b['ours'] ) ? $b['ours']['title'] : __( 'Talk it through with us', 'ccs-wp-theme' ), 'end' );

	$tip = static function ( $text ) {
		return '' === (string) $text ? '' : '<div class="bk-tip"><p><strong>' . esc_html__( 'Tip:', 'ccs-wp-theme' ) . '</strong> ' . esc_html( $text ) . '</p></div>';
	};

	// Photos: one per page, from the licensed stock set the site already
	// uses, never twice in one booklet. Cover photos are chosen per guide;
	// the rest follow on from a pool, starting at a different place for
	// each guide. Crop only (object-fit), no colour changes (CLAUDE.md 15).
	$cover_photos = array(
		'questions-worth-asking-any-provider'         => 'tea-outside',
		'how-do-you-know-when-help-is-needed'         => 'mother-and-daughter-walk',
		'the-kinds-of-care-available'                 => 'unpacking-the-shopping',
		'paying-for-care-in-kent'                     => 'stroll-in-the-park',
		'what-a-care-plan-should-contain'             => 'at-the-dressing-table',
		'coming-out-of-hospital'                      => 'bedside-visit',
		'if-something-goes-wrong'                     => 'spare-tea-on-the-sofa',
		'what-the-casey-report-found-and-how-we-work' => 'settling-in-for-the-night',
	);
	$pool  = array( 'laughing-on-the-patio', 'stroll-in-the-park', 'guitar-at-home', 'watering-the-plants', 'woman-with-her-dog', 'laughing-in-the-park', 'help-with-tablets', 'walking-frame-in-the-park', 'baking-together', 'wheelchair-and-chess', 'tea-outside', 'mother-and-daughter-walk', 'unpacking-the-shopping', 'baking-at-the-table', 'at-the-dressing-table', 'bedside-visit', 'spare-tea-on-the-sofa', 'settling-in-for-the-night' );
	$first = isset( $cover_photos[ $slug ] ) ? $cover_photos[ $slug ] : $pool[0];
	$pool  = array_values( array_diff( $pool, array( $first ) ) );
	$shift = abs( crc32( $slug ) ) % count( $pool );
	$pool  = array_merge( array_slice( $pool, $shift ), array_slice( $pool, 0, $shift ) );
	// Portrait photos go only in the round frame on Before you start. In a wide header only a thin
	// band of them shows, which cut off heads (client review, 22 Dec 2026).
	// settling-in-for-the-night is kept for the Casey cover only: its mood
	// is quieter than the rest of the set.
	$portraits = array_values( array_diff( array( 'baking-together', 'help-with-tablets', 'wheelchair-and-chess' ), array( $first ) ) );
	$pick      = abs( crc32( $slug ) ) % count( $portraits );
	$round     = $portraits[ $pick ];
	$pool      = array_values( array_diff( $pool, array( 'baking-together', 'help-with-tablets', 'wheelchair-and-chess', 'settling-in-for-the-night' ) ) );
	$used  = 0;
	$photo = static function ( $class, $name = '' ) use ( &$used, $pool, $img ) {
		if ( '' === $name ) {
			$name = $pool[ $used % count( $pool ) ];
			++$used;
		}
		// JPEG copies for print (stock/print/): Chrome embeds JPEG as it is,
		// so the PDFs stay a sensible size. Resized only, no colour changes.
		return $img( file_exists( get_template_directory() . '/assets/images/stock/print/' . $name . '.jpg' ) ? 'stock/print/' . $name . '.jpg' : 'stock/' . $name . '.webp', $class );
	};
	$foot = static function ( $key ) use ( $page_of, $brand ) {
		return '<footer class="bk-foot"><span>' . esc_html( $brand ) . '</span><span>' . ( (int) $page_of[ $key ] + 1 ) . '</span></footer>';
	};

	ob_start();
	?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
<meta charset="UTF-8">
<meta name="robots" content="noindex">
<title><?php echo esc_html( $b['title'] . ' | ' . $brand ); ?></title>
<link rel="stylesheet" href="<?php echo esc_url( $dir . '/assets/css/booklet.css?v=' . filemtime( get_template_directory() . '/assets/css/booklet.css' ) ); ?>">
<?php if ( $explainer ) : ?>
<link rel="stylesheet" href="<?php echo esc_url( $dir . '/assets/css/booklet-explainer.css?v=' . filemtime( get_template_directory() . '/assets/css/booklet-explainer.css' ) ); ?>">
<?php endif; ?>
<?php if ( $sheet ) : ?>
<link rel="stylesheet" href="<?php echo esc_url( $dir . '/assets/css/booklet-sheet.css?v=' . filemtime( get_template_directory() . '/assets/css/booklet-sheet.css' ) ); ?>">
<?php endif; ?>
<?php if ( $guide ) : ?>
<link rel="stylesheet" href="<?php echo esc_url( $dir . '/assets/css/booklet-guide.css?v=' . filemtime( get_template_directory() . '/assets/css/booklet-guide.css' ) ); ?>">
<?php endif; ?>
<?php if ( $bold ) : ?>
<link rel="stylesheet" href="<?php echo esc_url( $dir . '/assets/css/booklet-bold.css?v=' . filemtime( get_template_directory() . '/assets/css/booklet-bold.css' ) ); ?>">
<?php endif; ?>
</head>
<body class="bk<?php echo $explainer ? ' bk-explainer' : ''; ?>" data-sheets="<?php echo (int) $total; ?>">

<?php if ( $bold ) : ?>
<?php ccs_booklet_bold_pages( $b, array_merge( compact( 'img', 'photo', 'page_of', 'brand', 'phone', 'hours', 'address', 'rating' ), array( 'book' => ccs_booklet_display_url( $book ) ) ) ); ?>
<?php elseif ( $sheet ) : ?>
<?php ccs_booklet_sheet_pages( $b, array_merge( compact( 'img', 'photo', 'page_of', 'brand', 'phone', 'hours', 'address', 'rating' ), array( 'book' => ccs_booklet_display_url( $book ) ) ) ); ?>
<?php elseif ( $guide ) : ?>
<?php ccs_booklet_guide_pages( $b, array_merge( compact( 'img', 'photo', 'page_of', 'brand', 'phone', 'hours', 'address', 'rating' ), array( 'book' => ccs_booklet_display_url( $book ) ) ) ); ?>
<?php else : ?>
<section class="bk-sheet bk-cover" data-page="cover">
	<?php echo $photo( 'bk-cover__photo', $first ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $img. ?>
	<div class="bk-cover__block">
		<img class="bk-cover__logo" src="<?php echo esc_url( $dir . '/assets/images/brand/ccs-logo-long-white.png' ); ?>" alt="<?php echo esc_attr( $brand ); ?>">
		<p class="bk-hand bk-cover__hand"><?php esc_html_e( 'A care guide for families', 'ccs-wp-theme' ); ?></p>
		<h1 class="bk-cover__title"><?php echo esc_html( $b['title'] ); ?></h1>
		<p class="bk-cover__sub"><?php echo esc_html( $b['subtitle'] ); ?></p>
	</div>
	<p class="bk-cover__badge"><?php esc_html_e( 'Free to print and keep', 'ccs-wp-theme' ); ?></p>
	<footer class="bk-cover__bar"><span><?php echo esc_html( $phone ); ?></span><span><?php echo esc_html( $site ); ?></span></footer>
</section>

<?php if ( $explainer ) : ?>
<?php ccs_booklet_explainer_pages( $b, compact( 'img', 'doodle', 'photo', 'foot', 'tip', 'rules', 'page_of' ) ); ?>
<?php else : ?>
<section class="bk-sheet bk-toc-page" data-page="contents">
	<?php // No photo strip: the width goes to the entries (client review, 22 Dec 2026). ?>
	<div class="bk-body bk-toc-page__body">
		<h2 class="bk-display"><?php esc_html_e( 'Contents', 'ccs-wp-theme' ); ?></h2>
		<ol class="bk-toc" style="--rows: <?php echo (int) count( $contents ); ?>">
			<?php foreach ( $contents as $row ) : ?>
				<?php
				$sec_n = 0 === strpos( $row[2], 'section-' ) ? (int) substr( $row[2], 8 ) : -1;
				// Every entry gets one line, taken from the opening line of its
				// own page, so the column keeps one rhythm (client review,
				// 22 Dec 2026). No new wording.
				$about = '';
				if ( $sec_n >= 0 && ! empty( $b['sections'][ $sec_n ]['why'] ) ) {
					$about = $b['sections'][ $sec_n ]['why'];
				} elseif ( 'start' === $row[2] && ! empty( $b['intro'][0] ) ) {
					$about = preg_match( '/^.+?[.?!](?=\s|$)/u', $b['intro'][0], $m ) ? $m[0] : $b['intro'][0];
				} elseif ( 'compare' === $row[2] && ! empty( $b['compare']['lede'] ) ) {
					$about = $b['compare']['lede'];
				} elseif ( 'end' === $row[2] ) {
					$about = ! empty( $b['ours']['lede'] ) ? $b['ours']['lede'] : __( 'A first conversation is free, takes about twenty minutes, and there’s nothing to sign.', 'ccs-wp-theme' );
				}
				?>
				<li><span class="bk-toc__num"><?php echo (int) $page_of[ $row[2] ] + 1; ?></span><span class="bk-toc__text"><span class="bk-toc__title"><?php echo esc_html( $row[1] ); ?></span><?php if ( '' !== $about ) : ?><span class="bk-toc__about"><?php echo esc_html( $about ); ?></span><?php endif; ?></span></li>
			<?php endforeach; ?>
		</ol>
	</div>
	<?php echo $foot( 'contents' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped. ?>
</section>

<?php
// Before you start, rebuilt on the client's review (22 Dec 2026): the page
// heading at the top, a short introduction, then the steps as the main
// feature, because they explain how to use the whole guide. The photo and
// the team's sign-off sit together at the foot as a small personal touch.
?>
<?php $long_start = count( $b['how'] ?? array() ) > 3 || strlen( implode( ' ', $b['intro'] ) ) > 420; ?>
<section class="bk-sheet bk-welcome<?php echo $long_start ? ' bk-welcome--long' : ''; ?>" data-page="start">
	<div class="bk-body">
		<h2 class="bk-display"><?php esc_html_e( 'Before you start', 'ccs-wp-theme' ); ?></h2>
		<?php foreach ( $b['intro'] as $n => $para ) : ?>
			<p class="<?php echo 0 === $n ? 'bk-lede' : 'bk-p'; ?>"><?php echo esc_html( $para ); ?></p>
		<?php endforeach; ?>
		<?php if ( ! empty( $b['how'] ) ) : ?>
			<h3 class="bk-welcome__how"><?php echo esc_html( ! empty( $b['how_title'] ) ? $b['how_title'] : __( 'How to use this checklist', 'ccs-wp-theme' ) ); ?></h3>
			<ol class="bk-steps bk-steps--main">
				<?php foreach ( $b['how'] as $step ) : ?>
					<li><?php echo esc_html( $step ); ?></li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
		<?php echo $tip( isset( $b['how_tip'] ) ? $b['how_tip'] : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $tip. ?>
		<div class="bk-welcome__sign">
			<div class="bk-round"><?php echo $photo( 'bk-fill', $round ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $img. ?></div>
			<p class="bk-hand bk-sign"><?php esc_html_e( 'The team at Continuity of Care Services', 'ccs-wp-theme' ); ?></p>
		</div>
	</div>
	<?php echo $foot( 'start' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped. ?>
</section>

<?php foreach ( $b['sections'] as $k => $s ) : ?>
<?php // Every other section page is mirrored, so pages don't repeat one rhythm. ?>
<section class="bk-sheet bk-sec<?php echo 1 === $k % 2 ? ' bk-sec--alt' : ''; ?>" data-page="<?php echo esc_attr( 'section-' . $k ); ?>">
	<div class="bk-hero">
		<?php echo $photo( 'bk-hero__photo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $img. ?>
		<div class="bk-hero__tab">
			<h2 class="bk-hero__title"><?php echo esc_html( $s['title'] ); ?></h2>
		</div>
		<?php if ( '' !== $doodle( $s['doodle'] ?? '' ) ) : ?><div class="bk-hero__art"><?php echo $img( $doodle( $s['doodle'] ?? '' ), 'bk-fill-contain' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $img. ?></div><?php endif; ?>
	</div>
	<div class="bk-body">
		<?php if ( ! empty( $s['why'] ) ) : ?><p class="bk-lede bk-why"><?php echo esc_html( $s['why'] ); ?></p><?php endif; ?>
		<?php if ( ! empty( $s['checks'] ) ) : ?>
			<ul class="bk-checks">
				<?php foreach ( $s['checks'] as $c ) : ?>
					<li><span class="bk-box" aria-hidden="true"></span><?php echo esc_html( $c ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( ! empty( $s['date'] ) ) : ?>
			<?php // A date gets a box to write it in, not a ruled line (client review, 22 Dec 2026). ?>
			<div class="bk-date">
				<p class="bk-write__prompt"><?php echo esc_html( $s['date'] ); ?></p>
				<p class="bk-date__box" aria-hidden="true"><span><?php esc_html_e( 'Day', 'ccs-wp-theme' ); ?></span><span><?php esc_html_e( 'Month', 'ccs-wp-theme' ); ?></span><span><?php esc_html_e( 'Year', 'ccs-wp-theme' ); ?></span></p>
			</div>
		<?php endif; ?>
		<?php if ( ! empty( $s['points'] ) ) : ?>
			<div class="bk-points">
				<?php foreach ( $s['points'] as $pt ) : ?>
					<p><?php if ( is_array( $pt ) ) : ?><strong><?php echo esc_html( $pt[0] ); ?></strong> <?php echo esc_html( $pt[1] ); ?><?php else : ?><?php echo esc_html( $pt ); ?><?php endif; ?></p>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php // The tip sits just above the writing space, where it helps someone think of an answer (client review, 22 Dec 2026). ?>
		<?php echo $tip( isset( $s['tip'] ) ? $s['tip'] : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $tip. ?>
		<?php if ( ! empty( $s['questions'] ) ) : ?>
			<ol class="bk-qs">
				<?php foreach ( $s['questions'] as $q ) : ?>
					<li><p class="bk-q"><span class="bk-box" aria-hidden="true"></span><?php echo esc_html( $q ); ?></p><?php echo $rules( 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
		<?php if ( ! empty( $s['write'] ) ) : ?>
			<div class="bk-write">
				<p class="bk-write__prompt"><?php echo esc_html( $s['write'][0] ); ?></p>
				<?php echo $rules( 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?>
			</div>
		<?php endif; ?>
	</div>
	<?php echo $foot( 'section-' . $k ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped. ?>
</section>
<?php endforeach; ?>

<?php if ( ! empty( $b['compare'] ) ) : ?>
<?php $cols = ! empty( $b['compare']['cols'] ) ? $b['compare']['cols'] : array( __( 'Provider 1', 'ccs-wp-theme' ), __( 'Provider 2', 'ccs-wp-theme' ), __( 'Provider 3', 'ccs-wp-theme' ) ); ?>
<section class="bk-sheet bk-plain" data-page="compare">
	<header class="bk-band">
		<h2 class="bk-band__title"><?php echo esc_html( $b['compare']['title'] ); ?></h2>
	</header>
	<div class="bk-body">
		<p class="bk-lede"><?php echo esc_html( $b['compare']['lede'] ); ?></p>
		<table class="bk-table">
			<thead><tr><th scope="col"></th><?php foreach ( $cols as $col ) : ?><th scope="col"><?php echo esc_html( $col ); ?></th><?php endforeach; ?></tr></thead>
			<tbody>
				<?php foreach ( $b['compare']['rows'] as $row ) : ?>
					<tr><th scope="row"><?php echo esc_html( $row ); ?></th><?php echo str_repeat( '<td></td>', count( $cols ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php echo $foot( 'compare' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped. ?>
</section>
<?php endif; ?>

<?php endif; ?>

<section class="bk-sheet bk-end" data-page="end">
	<div class="bk-hero bk-hero--short">
		<?php echo $photo( 'bk-hero__photo', (string) ( $b['end_photo'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $img. ?>
		<div class="bk-hero__tab">
			<h2 class="bk-hero__title"><?php echo esc_html( ! empty( $b['ours'] ) ? $b['ours']['title'] : __( 'Talk it through with us', 'ccs-wp-theme' ) ); ?></h2>
		</div>
		<div class="bk-hero__art"><?php echo $img( $doodle( 'two-mugs' ), 'bk-fill-contain' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $img. ?></div>
	</div>
	<div class="bk-body">
		<?php if ( ! empty( $b['ours'] ) ) : ?>
			<p class="bk-lede bk-why"><?php echo esc_html( $b['ours']['lede'] ); ?></p>
			<ul class="bk-list">
				<?php foreach ( $b['ours']['points'] as $pt ) : ?>
					<li><?php echo esc_html( $pt ); ?></li>
				<?php endforeach; ?>
				<?php if ( '' !== $rating && empty( $b['ours']['no_rating'] ) ) : ?>
					<li><?php /* translators: %s: CQC rating, e.g. Good. */ echo esc_html( sprintf( __( 'We are rated %s by the Care Quality Commission.', 'ccs-wp-theme' ), $rating ) ); ?></li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>
		<div class="bk-cta">
			<?php // A QR code, for a page read on paper (client, 22 Dec 2026). Made by bin/make-booklet-qr.py. ?>
			<figure class="bk-cta__qr"><?php echo $img( 'qr/book-a-consultation.png', 'bk-cta__qr-img' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $img. ?><figcaption><?php esc_html_e( 'Scan to book', 'ccs-wp-theme' ); ?></figcaption></figure>
			<p class="bk-hand bk-cta__hand"><?php esc_html_e( 'Whenever you’re ready', 'ccs-wp-theme' ); ?></p>
			<h2 class="bk-cta__title"><?php esc_html_e( 'Talk it through with us', 'ccs-wp-theme' ); ?></h2>
			<p><?php esc_html_e( 'A first conversation is free, and there’s nothing to sign.', 'ccs-wp-theme' ); ?></p>
			<p class="bk-cta__row">
				<?php if ( '' !== $phone ) : ?><span class="bk-cta__phone"><?php echo esc_html( $phone ); ?><small><?php echo esc_html( $hours ); ?></small></span><?php endif; ?>
			</p>
			<p class="bk-cta__web"><?php esc_html_e( 'Or book a free consultation at', 'ccs-wp-theme' ); ?> <strong><?php echo esc_html( ccs_booklet_display_url( $book ) ); ?></strong></p>
		</div>
		<div class="bk-small">
			<?php if ( ! empty( $b['sources'] ) ) : ?>
				<p><?php esc_html_e( 'Where the facts in this guide come from:', 'ccs-wp-theme' ); ?> <?php echo esc_html( implode( '; ', $b['sources'] ) . '.' ); ?></p>
			<?php endif; ?>
			<p><?php echo esc_html( $brand . ', ' . $address . '.' ); ?> <?php /* translators: %s: month and year. */ echo esc_html( sprintf( __( 'Information checked %s. This guide is general information, not advice about a particular person’s care.', 'ccs-wp-theme' ), $b['checked'] ) ); ?></p>
		</div>
	</div>
	<?php echo $foot( 'end' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped. ?>
</section>
<?php endif; ?>

<script>
/* Marks any page whose content runs past its space, for the build script.
   Waits for the fonts: text measured in a fallback font gives wrong sizes. */
document.fonts.ready.then( function () {
document.body.dataset.overflow = [].map.call( document.querySelectorAll( '.bk-body, .bx-half__text, .bx-lead__main, .bx-lead__side, .bg-fit, .bs-fit' ), function ( el ) {
	return el.scrollHeight > el.clientHeight + 2 ? el.closest( '.bk-sheet' ).dataset.page : '';
} ).filter( Boolean ).join( ' ' );
/* Bold layout: its blocks are placed by hand, so check that no text leaves
   the page and no two text blocks touch. */
document.querySelectorAll( '.bb' ).forEach( function ( page ) {
	var p = page.getBoundingClientRect(), bad = false;
	var blocks = [].filter.call( page.children, function ( el ) { return el.textContent.trim(); } ).map( function ( el ) {
		var r = document.createRange();
		r.selectNodeContents( el );
		return r.getBoundingClientRect();
	} );
	blocks.forEach( function ( a, i ) {
		if ( a.left < p.left + 20 || a.right > p.right - 20 || a.top < p.top + 20 || a.bottom > p.bottom - 20 ) { bad = true; }
		blocks.slice( i + 1 ).forEach( function ( b ) {
			if ( a.left < b.right && b.left < a.right && a.top < b.bottom && b.top < a.bottom ) { bad = true; }
		} );
	} );
	if ( bad ) { document.body.dataset.overflow = ( document.body.dataset.overflow + ' ' + page.dataset.page ).trim(); }
} );
} );
</script>
</body>
</html>
	<?php
	return (string) ob_get_clean();
}

/**
 * Serve /?ccs_booklet=<slug>: the booklet page that the PDF is printed from.
 *
 * @return void
 */
function ccs_booklet_route() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only.
	if ( ! empty( $_GET['ccs_booklet_list'] ) ) {
		header( 'Content-Type: text/plain; charset=UTF-8' );
		header( 'X-Robots-Tag: noindex' );
		echo esc_html( implode( ' ', array_keys( ccs_booklets() ) ) );
		exit;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only page choice.
	if ( empty( $_GET['ccs_booklet'] ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only page choice.
	$html = ccs_booklet_html( sanitize_title( wp_unslash( $_GET['ccs_booklet'] ) ) );
	if ( '' === $html ) {
		return;
	}
	status_header( 200 );
	header( 'Content-Type: text/html; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex' );
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built and escaped in ccs_booklet_html().
	exit;
}
add_action( 'template_redirect', 'ccs_booklet_route', 1 );

/**
 * The other seven booklets (drafted 22 Dec 2026 for the client's approval).
 * Outside facts checked in the browser on 22 Dec 2026 against kent.gov.uk,
 * nhs.uk, gov.uk, lgo.org.uk, cqc.org.uk and legislation.gov.uk; anything
 * about CCS is taken only from copy already on the site. Left out on
 * purpose: live-in care (CCS doesn't offer it), the web guide's unsourced
 * six-to-seven-hours crossover, Attendance Allowance amounts (they change
 * each April), and anything about notice to stop care.
 *
 * Generated from a data file; edit the wording here.
 *
 * @return array<string, array<string, mixed>>
 */
function ccs_booklets_more() {
	return array(
		'how-do-you-know-when-help-is-needed' => array(
			'title'    => __( 'How do you know when help is needed?', 'ccs-wp-theme' ),
			'subtitle' => __( 'The small signs worth noticing, and how to start the conversation once you’ve seen them.', 'ccs-wp-theme' ),
			'doodle'   => 'lightbulb',
			'cover'    => 'drawn',
			'strip'    => array( 'envelopes', 'kettle', 'armchair-plain', 'calendar', 'sunrise' ),
			'checked'  => __( 'December 2026', 'ccs-wp-theme' ),
			'intro'    => array(
				__( 'It is rarely one moment. More often it’s a slow build of small things: post piling up, meals getting simpler, a world that is quietly getting smaller.', 'ccs-wp-theme' ),
				__( 'None of these on its own means someone needs care. Several together usually means it’s worth a conversation. This guide helps you note what you see and talk about it kindly.', 'ccs-wp-theme' ),
			),
			'how_title' => __( 'How to use this guide', 'ccs-wp-theme' ),
			'how'      => array(
				__( 'Tick what you’ve noticed on the next pages, and leave the rest.', 'ccs-wp-theme' ),
				__( 'Note when you saw it. A change over weeks tells you more than one bad day.', 'ccs-wp-theme' ),
				__( 'Take your notes to any conversation with the person, their GP or a care provider.', 'ccs-wp-theme' ),
			),
			'how_tip'  => __( 'Try to notice over a few visits, at different times of day. Mornings and evenings can look different.', 'ccs-wp-theme' ),
			'sections' => array(
				array(
					'icon' => 'home',
					'doodle' => 'kettle',
					'title' => __( 'Around the home', 'ccs-wp-theme' ),
					'why' => __( 'You often see changes around the home before the person mentions them.', 'ccs-wp-theme' ),
					'checks' => array(
						__( 'Post piling up unopened', 'ccs-wp-theme' ),
						__( 'Little food in the fridge, or food out of date', 'ccs-wp-theme' ),
						__( 'Meals getting simpler, or missed', 'ccs-wp-theme' ),
						__( 'Bills and letters not dealt with', 'ccs-wp-theme' ),
						__( 'The house less tidy than usual', 'ccs-wp-theme' ),
						__( 'Washing not done', 'ccs-wp-theme' ),
						__( 'Heating too low, or left on high', 'ccs-wp-theme' ),
						__( 'Medicines missed, or taken twice', 'ccs-wp-theme' ),
					),
					'write' => array( __( 'What else have you noticed, and when?', 'ccs-wp-theme' ), 5 ),
					'tip' => __( 'Look gently. Opening cupboards can feel like checking up on someone, so it helps to do it while making a cup of tea together.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'shirt',
					'doodle' => 'toothbrush',
					'title' => __( 'Looking after themselves', 'ccs-wp-theme' ),
					'why' => __( 'Washing, dressing and eating are often the first things to become hard work.', 'ccs-wp-theme' ),
					'checks' => array(
						__( 'Clothes staying on longer than usual', 'ccs-wp-theme' ),
						__( 'Avoiding the bath or shower', 'ccs-wp-theme' ),
						__( 'Clothes looser, or weight lost', 'ccs-wp-theme' ),
						__( 'Unexplained bruises or small injuries', 'ccs-wp-theme' ),
						__( 'Struggling with stairs or getting up from a chair', 'ccs-wp-theme' ),
						__( 'Not getting dressed for the day', 'ccs-wp-theme' ),
					),
					'write' => array( __( 'What seems to have become harder?', 'ccs-wp-theme' ), 5 ),
					'tip' => __( 'Unexplained bruising can mean falls that haven’t been mentioned. It’s worth asking about, and telling their GP.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'people',
					'doodle' => 'two-mugs',
					'title' => __( 'A smaller world', 'ccs-wp-theme' ),
					'why' => __( 'Losing touch with people and places can matter as much as anything physical.', 'ccs-wp-theme' ),
					'checks' => array(
						__( 'Clubs or groups dropped', 'ccs-wp-theme' ),
						__( 'Friends not rung, or calls not returned', 'ccs-wp-theme' ),
						__( 'The car used less, or not at all', 'ccs-wp-theme' ),
						__( 'Going out less often', 'ccs-wp-theme' ),
						__( 'Less interest in things they used to enjoy', 'ccs-wp-theme' ),
						__( 'Seeming low, worried or withdrawn', 'ccs-wp-theme' ),
					),
					'write' => array( __( 'What did a good week used to look like for them?', 'ccs-wp-theme' ), 5 ),
					'tip' => __( 'Ask friends and neighbours what they’ve noticed. They may see a different side.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'question',
					'doodle' => 'bubble-thought',
					'title' => __( 'Memory and confidence', 'ccs-wp-theme' ),
					'why' => __( 'Forgetting the odd thing is normal. Forgetting that keeps happening is worth writing down.', 'ccs-wp-theme' ),
					'checks' => array(
						__( 'The same story told twice in one visit', 'ccs-wp-theme' ),
						__( 'Missed appointments', 'ccs-wp-theme' ),
						__( 'Getting lost somewhere familiar', 'ccs-wp-theme' ),
						__( 'Muddled about the day or time', 'ccs-wp-theme' ),
						__( 'Losing confidence with everyday tasks', 'ccs-wp-theme' ),
						__( 'Upset or worried about forgetting', 'ccs-wp-theme' ),
					),
					'write' => array( __( 'Has anything worried you about their safety?', 'ccs-wp-theme' ), 5 ),
					'tip' => __( 'Memory changes have many possible causes, so it’s worth a visit to their GP.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'heart',
					'doodle' => 'armchair',
					'title' => __( 'Starting the conversation', 'ccs-wp-theme' ),
					'why' => __( 'How you bring it up affects how it’s heard.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'Pick a calm moment.', 'ccs-wp-theme' ), __( 'Not straight after a fall or a disagreement, and not in front of a crowd.', 'ccs-wp-theme' ) ),
						array( __( 'Start with what they want.', 'ccs-wp-theme' ), __( 'Staying at home, keeping the garden going, seeing friends. Talk about help as a way to keep doing those things.', 'ccs-wp-theme' ) ),
						array( __( 'Talk about what you’ve noticed.', 'ccs-wp-theme' ), __( '“I noticed the post was piling up” lands better than “you’re not coping”.', 'ccs-wp-theme' ) ),
						array( __( 'Listen more than you speak.', 'ccs-wp-theme' ), __( 'They may have been worrying about it too.', 'ccs-wp-theme' ) ),
						array( __( 'Don’t try to settle it all at once.', 'ccs-wp-theme' ), __( 'It can take a few conversations, and that’s normal.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'What matters most to them?', 'ccs-wp-theme' ), 3 ),
					'tip' => __( 'If they’d rather talk to someone outside the family, their GP or a care provider can have that first conversation.', 'ccs-wp-theme' ),
				),
			),
			'ours'     => array(
				'title' => __( 'Where to go next', 'ccs-wp-theme' ),
				'lede' => __( 'When you’re ready, there are three good places to start, and you can use more than one.', 'ccs-wp-theme' ),
				'points' => array(
					__( 'Kent County Council: anyone who may need care can ask for a free care needs assessment. Call 03000 41 61 61, Monday to Friday, 9am to 5pm.', 'ccs-wp-theme' ),
					__( 'Their GP, especially for memory changes, falls or weight loss.', 'ccs-wp-theme' ),
					__( 'A care provider. We’re happy to talk it through, even if you’re not yet sure care is needed.', 'ccs-wp-theme' ),
				),
				'no_rating' => true,
			),
			'sources'  => array(
				__( 'Kent County Council, care needs assessments and adult safeguarding (kent.gov.uk)', 'ccs-wp-theme' ),
			),
		),
		'the-kinds-of-care-available' => array(
			'end_photo' => 'walking-frame-in-the-park',
			'title'    => __( 'The kinds of care available', 'ccs-wp-theme' ),
			'subtitle' => __( 'The main kinds of care and support, in plain words, so you know what to ask for.', 'ccs-wp-theme' ),
			'layout'   => 'guide', // One page design throughout: see care-guide-pages.php.
			'inside'   => array( // Page => its sections: one gets a full page, two share.
				'glance'  => array(),
				'kinds-0' => array( 0 ),
				'kinds-1' => array( 1, 2 ),
				'kinds-3' => array( 3, 4 ),
				'notes'   => array(),
			),
			'glance_cols' => array( __( 'Kind of care', 'ccs-wp-theme' ), __( 'What it is', 'ccs-wp-theme' ), __( 'It might fit if', 'ccs-wp-theme' ) ),
			'doodle'   => 'armchair',
			'cover'    => 'drawn',
			'strip'    => array( 'armchair', 'teapot', 'blanket', 'stethoscope', 'window' ),
			'checked'  => __( 'December 2026', 'ccs-wp-theme' ),
			'intro'    => array(
				__( 'Care words can be confusing. The same help can go by three different names, and one provider’s idea of “complex” may not match yours.', 'ccs-wp-theme' ),
				__( 'This guide explains the main kinds of care and support, what each is for, and questions to help you work out which might fit.', 'ccs-wp-theme' ),
			),
			'how_title' => __( 'How to use this guide', 'ccs-wp-theme' ),
			'how'      => array(
				__( 'Read the kinds of care that sound closest to your situation.', 'ccs-wp-theme' ),
				__( 'Note your answers to the question on each page.', 'ccs-wp-theme' ),
				__( 'Take your notes to any assessment, or to a first conversation with a provider.', 'ccs-wp-theme' ),
			),
			'how_tip'  => __( 'Needs change. The right care now may not be the right care in a year, and that’s fine.', 'ccs-wp-theme' ),
			'sections' => array(
				array(
					'icon' => 'home',
					'doodle' => 'kettle',
					'title' => __( 'Care at home', 'ccs-wp-theme' ),
					'glance' => array( __( 'Carers visit you at home, from one visit a day to several.', 'ccs-wp-theme' ), __( 'You want to stay at home and need help with parts of the day.', 'ccs-wp-theme' ) ),
					'photo' => 'at-the-dressing-table',
					'why' => __( 'Also called home care or domiciliary care: trained carers visit you in your own home.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'What it is.', 'ccs-wp-theme' ), __( 'Visits planned around your routine, from one visit a day to several.', 'ccs-wp-theme' ) ),
						array( __( 'What it helps with.', 'ccs-wp-theme' ), __( 'Washing and dressing, meals, medicines, getting out and about, and company.', 'ccs-wp-theme' ) ),
						array( __( 'Who it suits.', 'ccs-wp-theme' ), __( 'People who want to stay at home and need help with parts of the day.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'Which parts of the day are hardest right now?', 'ccs-wp-theme' ), 6 ),
					'tip' => __( 'Ask how long visits are. A short visit leaves little time for anything but the task.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'moon',
					'doodle' => 'blanket',
					'title' => __( 'Nights and longer care', 'ccs-wp-theme' ),
					'glance' => array( __( 'A carer awake through the night, or carers in shifts day and night.', 'ccs-wp-theme' ), __( 'Someone needs help more than twice a night, or someone with them all the time.', 'ccs-wp-theme' ) ),
					'photo' => 'bedside-visit',
					'why' => __( 'Some people need help overnight, or someone with them for much of the day.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'Waking nights.', 'ccs-wp-theme' ), __( 'A carer stays awake through the night, for someone who needs help more than twice a night, or needs someone awake with them.', 'ccs-wp-theme' ) ),
						array( __( '24-hour care.', 'ccs-wp-theme' ), __( 'Carers work in shifts, so someone is there day and night. It’s different from live-in care, where one carer lives in the home.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'How are the nights at the moment?', 'ccs-wp-theme' ), 6 ),
					'tip' => __( 'Keep a note of how often help is needed at night for a week or two. It makes the right answer clearer.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'cup',
					'doodle' => 'sun-hat',
					'title' => __( 'Respite care', 'ccs-wp-theme' ),
					'glance' => array( __( 'Someone else provides the care for a while, from a few hours to a few weeks.', 'ccs-wp-theme' ), __( 'A family carer needs to rest, go away or catch up.', 'ccs-wp-theme' ) ),
					'photo' => 'wheelchair-and-chess',
					'why' => __( 'A break for a family carer, so they can rest, go away or catch up.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'What it is.', 'ccs-wp-theme' ), __( 'Someone else provides the care for a while, from a few hours to a few weeks.', 'ccs-wp-theme' ) ),
						array( __( 'A carer’s assessment.', 'ccs-wp-theme' ), __( 'If you look after someone, you can ask the council for a carer’s assessment of what might help you.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'When would a break help most?', 'ccs-wp-theme' ), 6 ),
					'tip' => __( 'Plan a break before you’re exhausted. It’s easier to arrange calmly.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'pulse',
					'doodle' => 'stethoscope',
					'title' => __( 'Complex and clinical care', 'ccs-wp-theme' ),
					'glance' => array( __( 'Carers with specific training, working alongside nurses and therapists.', 'ccs-wp-theme' ), __( 'Someone has needs like PEG feeding, ventilation, epilepsy, or a brain or spinal injury.', 'ccs-wp-theme' ) ),
					'photo' => 'help-with-tablets',
					'why' => __( 'Some needs call for carers with specific training, working alongside nurses and therapists.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'What it covers.', 'ccs-wp-theme' ), __( 'Needs like PEG feeding, ventilation, epilepsy, and brain and spinal injuries.', 'ccs-wp-theme' ) ),
						array( __( 'Who leads.', 'ccs-wp-theme' ), __( 'The clinical team plans treatment and medicines. Carers are trained to follow that plan at home.', 'ccs-wp-theme' ) ),
						array( __( 'Paying for it.', 'ccs-wp-theme' ), __( 'When someone’s needs are mainly health needs, the NHS may pay through NHS Continuing Healthcare.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'Which professionals are already involved?', 'ccs-wp-theme' ), 5 ),
					'tip' => __( 'Ask a provider how carers are trained for the person’s particular needs.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'shield',
					'doodle' => 'window',
					'title' => __( 'Care homes', 'ccs-wp-theme' ),
					'glance' => array( __( 'Moving to a home where staff help with everyday tasks. Nursing homes provide nursing care too.', 'ccs-wp-theme' ), __( 'Care at home is no longer safe or right.', 'ccs-wp-theme' ) ),
					'why' => __( 'When care at home is no longer safe or right, a care home may be.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'Residential homes.', 'ccs-wp-theme' ), __( 'Staff help with everyday tasks and provide all meals.', 'ccs-wp-theme' ) ),
						array( __( 'Nursing homes.', 'ccs-wp-theme' ), __( 'These also provide nursing care, 24 hours a day.', 'ccs-wp-theme' ) ),
						array( __( 'Paying.', 'ccs-wp-theme' ), __( 'For a care home, your home may be counted when working out what you pay, unless a partner still lives there. For care in your own home, it isn’t.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'What would make a care home the better choice?', 'ccs-wp-theme' ), 4 ),
					'tip' => __( 'Visit more than once, at different times of day, before deciding.', 'ccs-wp-theme' ),
				),
			),
			'ours'     => array(
				'title' => __( 'How we can help', 'ccs-wp-theme' ),
				'lede' => __( 'We provide care at home across Maidstone and Kent.', 'ccs-wp-theme' ),
				'points' => array(
					__( 'Home care, waking nights, 24-hour care, respite and complex care, including brain and spinal injury care.', 'ccs-wp-theme' ),
					__( 'You have the same small team of carers, matched to you, who know you and your care plan.', 'ccs-wp-theme' ),
					__( 'Visits are at least an hour, and times are planned around your routine.', 'ccs-wp-theme' ),
					__( 'For health needs, we follow the care and medication the clinical team prescribes.', 'ccs-wp-theme' ),
				),
			),
			'sources'  => array(
				__( 'NHS, paying for your own care and planning to leave hospital (nhs.uk)', 'ccs-wp-theme' ),
			),
		),
		'paying-for-care-in-kent' => array(
			'title'    => __( 'Paying for care in Kent', 'ccs-wp-theme' ),
			'subtitle' => __( 'How care at home is paid for, what you’re entitled to ask for, and what’s often missed.', 'ccs-wp-theme' ),
			'layout'   => 'bold', // See care-guide-bold.php.
			'inside'   => array(
				'glance'  => array(),
				'pay-0'   => array( 0 ),
				'pay-1'   => array( 1 ),
				'pay-2'   => array( 2 ),
				'pay-3'   => array( 3 ),
				'compare' => array(),
			),
			'glance_cols' => array( __( 'Where to look', 'ccs-wp-theme' ), __( 'What it is', 'ccs-wp-theme' ), __( 'Who to contact', 'ccs-wp-theme' ) ),
			'end_photo' => 'walking-frame-in-the-park',
			'doodle'   => 'folder',
			'cover'    => 'drawn',
			'strip'    => array( 'folder', 'calendar', 'envelope', 'pen-and-ink', 'teapot' ),
			'checked'  => __( 'December 2026', 'ccs-wp-theme' ),
			'intro'    => array(
				__( 'Most people pay for some or all of their own care, and many use more than one route at once. The rules look complicated, but a few facts will get you started.', 'ccs-wp-theme' ),
				__( 'This guide covers help from the council, a benefit that is often missed, and NHS funding for health needs. Figures are for England, checked in December 2026.', 'ccs-wp-theme' ),
			),
			'how_title' => __( 'Where to start', 'ccs-wp-theme' ),
			'how'      => array(
				__( 'Ask Kent County Council for a free care needs assessment.', 'ccs-wp-theme' ),
				__( 'Check Attendance Allowance. It isn’t means-tested.', 'ccs-wp-theme' ),
				__( 'If health needs are the main need, ask about NHS Continuing Healthcare.', 'ccs-wp-theme' ),
			),
			'how_tip'  => __( 'Keep one folder for letters, assessments and decisions. You’ll be asked for them more than once.', 'ccs-wp-theme' ),
			'sections' => array(
				array(
					'icon' => 'home',
					'doodle' => 'handshake',
					'title' => __( 'Help from the council', 'ccs-wp-theme' ),
					'glance' => array( __( 'A free assessment of the care you may need.', 'ccs-wp-theme' ), __( 'Kent County Council, 03000 41 61 61', 'ccs-wp-theme' ) ),
					'photo' => 'spare-tea-on-the-sofa',
					'figure' => array( __( '6 weeks', 'ccs-wp-theme' ), __( 'Kent says it will contact you within 6 weeks of a referral.', 'ccs-wp-theme' ) ),
					'contact' => array( 'name' => __( 'Kent County Council', 'ccs-wp-theme' ), 'phone' => '03000 41 61 61', 'hours' => __( 'Monday to Friday, 9am to 5pm', 'ccs-wp-theme' ), 'web' => 'social.services@kent.gov.uk' ),
					'why' => __( 'Anyone who may need care can ask Kent County Council for a free assessment of their needs.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'Who can ask.', 'ccs-wp-theme' ), __( 'You can refer yourself, a friend or a family member, or a professional such as a GP can refer you. The person must be over 18 and live in Kent, or be moving there.', 'ccs-wp-theme' ) ),
						array( __( 'Your choices.', 'ccs-wp-theme' ), __( 'If you’re eligible, you can have a say in who provides your care, including taking a direct payment to arrange it yourself.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'Our reference number, and the date we referred:', 'ccs-wp-theme' ), 2 ),
				),
				array(
					'icon' => 'badge',
					'doodle' => 'jar-of-hearts',
					'title' => __( 'Savings and your home', 'ccs-wp-theme' ),
					'glance' => array( __( 'What you pay towards care depends on your money.', 'ccs-wp-theme' ), __( 'Kent County Council, for a financial assessment', 'ccs-wp-theme' ) ),
					'contact' => array( 'name' => __( 'Kent County Council', 'ccs-wp-theme' ), 'phone' => '03000 41 61 61', 'hours' => __( 'Monday to Friday, 9am to 5pm', 'ccs-wp-theme' ), 'web' => 'social.services@kent.gov.uk' ),
					'figure' => array( __( '£23,250', 'ccs-wp-theme' ), __( 'If you have savings over £23,250, you’ll usually pay for your own care.', 'ccs-wp-theme' ) ),
					'why' => __( 'What you pay towards care depends on a financial assessment of your money.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'Your home.', 'ccs-wp-theme' ), __( 'You won’t have to sell your home to pay for care in your own home.', 'ccs-wp-theme' ) ),
						array( __( 'It’s your choice.', 'ccs-wp-theme' ), __( 'You can ask the council for a financial assessment, or choose to pay for care yourself without one.', 'ccs-wp-theme' ) ),
						array( __( 'When savings run down.', 'ccs-wp-theme' ), __( 'Contact the council about 3 months before you think your savings will drop below £23,250.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'Notes on our savings and income:', 'ccs-wp-theme' ), 3 ),
					'tip' => __( 'Don’t wait. Councils fund care from the date you contact them, and can’t pay back costs from before that.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'mail',
					'doodle' => 'envelope',
					'title' => __( 'Attendance Allowance', 'ccs-wp-theme' ),
					'glance' => array( __( 'A weekly benefit if you’re over State Pension age. It isn’t means-tested.', 'ccs-wp-theme' ), __( 'The helpline, 0800 731 0122', 'ccs-wp-theme' ) ),
					'photo' => 'tea-outside',
					'contact' => array( 'name' => __( 'Attendance Allowance helpline', 'ccs-wp-theme' ), 'phone' => '0800 731 0122', 'hours' => __( 'Monday to Friday, 8am to 6pm', 'ccs-wp-theme' ), 'web' => 'gov.uk/attendance-allowance' ),
					'why' => __( 'A weekly benefit for people over State Pension age who need help because of an illness or disability.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'It isn’t means-tested.', 'ccs-wp-theme' ), __( 'Your income and savings don’t affect it.', 'ccs-wp-theme' ) ),
						array( __( 'Two rates.', 'ccs-wp-theme' ), __( 'A lower rate for help during the day or at night, and a higher rate for help day and night, or for someone nearing the end of life.', 'ccs-wp-theme' ) ),
						array( __( 'It can lead to more.', 'ccs-wp-theme' ), __( 'It may mean extra Pension Credit, Housing Benefit or Council Tax Reduction.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'The date we claimed, and the decision:', 'ccs-wp-theme' ), 2 ),
					'tip' => __( 'Apply online, or ring the helpline for a form.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'pulse',
					'doodle' => 'stethoscope',
					'title' => __( 'NHS Continuing Healthcare', 'ccs-wp-theme' ),
					'glance' => array( __( 'The NHS can pay for all care when needs are mainly health needs.', 'ccs-wp-theme' ), __( 'Beacon, for free advice, 0345 548 0300', 'ccs-wp-theme' ) ),
					'photo' => 'woman-with-her-dog',
					'contact' => array( 'name' => __( 'Beacon', 'ccs-wp-theme' ), 'phone' => '0345 548 0300', 'hours' => __( 'Free, independent advice', 'ccs-wp-theme' ), 'web' => '' ),
					'why' => __( 'When someone’s needs are mainly health needs, the NHS can pay for all of their care.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'Who decides.', 'ccs-wp-theme' ), __( 'Your local Integrated Care Board (ICB) must assess you if it seems you may need it.', 'ccs-wp-theme' ) ),
						array( __( 'The checklist.', 'ccs-wp-theme' ), __( 'A short checklist comes first. If it suggests you may be eligible, a full assessment follows.', 'ccs-wp-theme' ) ),
						array( __( 'The full assessment.', 'ccs-wp-theme' ), __( 'At least two professionals from different health professions look at all your needs, and your views and your family’s should be taken into account.', 'ccs-wp-theme' ) ),
						array( __( 'Reviews.', 'ccs-wp-theme' ), __( 'If care is funded, it’s usually reviewed within 3 months, then at least once a year.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'Who is co-ordinating the assessment:', 'ccs-wp-theme' ), 2 ),
					'tip' => __( 'You should get a copy of the checklist and the reasons for any decision.', 'ccs-wp-theme' ),
				),
			),
			'compare'  => array(
				'title' => __( 'Keeping track', 'ccs-wp-theme' ),
				'lede' => __( 'Note each application here, so nothing gets lost between phone calls.', 'ccs-wp-theme' ),
				'cols' => array(
					__( 'Date and reference', 'ccs-wp-theme' ),
					__( 'Who we spoke to', 'ccs-wp-theme' ),
					__( 'What happens next', 'ccs-wp-theme' ),
				),
				'rows' => array(
					__( 'Care needs assessment', 'ccs-wp-theme' ),
					__( 'Financial assessment', 'ccs-wp-theme' ),
					__( 'Carer’s assessment', 'ccs-wp-theme' ),
					__( 'Attendance Allowance', 'ccs-wp-theme' ),
					__( 'NHS Continuing Healthcare checklist', 'ccs-wp-theme' ),
					__( 'Full assessment', 'ccs-wp-theme' ),
					__( 'Review date', 'ccs-wp-theme' ),
				),
			),
			'ours'     => array(
				'title' => __( 'How we can help', 'ccs-wp-theme' ),
				'lede' => __( 'Our rates are the same whoever pays.', 'ccs-wp-theme' ),
				'points' => array(
					__( 'What you see on our costs page is what you pay.', 'ccs-wp-theme' ),
					__( 'For people with complex or end of life needs, we can help you look into NHS Continuing Healthcare funding.', 'ccs-wp-theme' ),
				),
			),
			'sources'  => array(
				__( 'Kent County Council, care needs assessments and adult safeguarding (kent.gov.uk)', 'ccs-wp-theme' ),
				__( 'NHS, paying for your own care and NHS continuing healthcare (nhs.uk)', 'ccs-wp-theme' ),
				__( 'GOV.UK, Attendance Allowance (gov.uk)', 'ccs-wp-theme' ),
			),
		),
		'what-a-care-plan-should-contain' => array(
			'layout'   => 'sheet', // The plain design the client liked: see care-guide-sheets.php.
			// Copy researched 22 Dec 2026 (docs/care-guide-copy/what-a-care-plan-should-contain.md), then cut to seven
			// checks a page after the design review; the notes moved to 'knowing'. Not yet approved by the client.
			'title'    => __( 'What a care plan should contain', 'ccs-wp-theme' ),
			'accent'   => __( 'care plan', 'ccs-wp-theme' ),
			'subtitle' => __( 'What a good care plan includes, so every carer knows the person, and you can check it’s right.', 'ccs-wp-theme' ),
			'cover_image' => 'guides/care-plan-cover.jpg',
			'back_image'  => 'guides/care-plan-back.jpg',
			'doodle'   => 'clipboard',
			'checked'  => __( 'December 2026', 'ccs-wp-theme' ),
			'start_about' => __( 'How to use this guide to check a care plan.', 'ccs-wp-theme' ),
			'start_lede'  => __( 'A care plan tells every carer what to do, in what order, and what “normal” looks like for the person they’re helping.', 'ccs-wp-theme' ),
			'steps'    => array(
				array( __( 'Find the care plan', 'ccs-wp-theme' ), __( 'The person should be given a copy they can read. If it’s kept on a phone or tablet, ask how you can see it.', 'ccs-wp-theme' ) ),
				array( __( 'Check it together', 'ccs-wp-theme' ), __( 'The person should help write their plan, and agree to it. Tick what’s there, and note anything missing or wrong.', 'ccs-wp-theme' ) ),
				array( __( 'Raise the gaps', 'ccs-wp-theme' ), __( 'Bring your notes to the next review, or sooner if they matter.', 'ccs-wp-theme' ) ),
			),
			'start_note' => array( __( 'Two plans?', 'ccs-wp-theme' ), __( 'If the council arranges the care, it writes a care and support plan, and the care company writes its own. This guide is about the care company’s.', 'ccs-wp-theme' ) ),
			'sections' => array(
				array(
					'title' => __( 'The person', 'ccs-wp-theme' ),
					'about' => __( 'Who they are, and what matters to them.', 'ccs-wp-theme' ),
					'why' => __( 'A good plan describes the person first, then the help they need.', 'ccs-wp-theme' ),
					'checks' => array(
						__( 'What they like to be called', 'ccs-wp-theme' ),
						__( 'Their routine, and what matters to them', 'ccs-wp-theme' ),
						__( 'Likes and dislikes, including food and drink', 'ccs-wp-theme' ),
						__( 'Religion, culture and anything they don’t eat', 'ccs-wp-theme' ),
						__( 'How they communicate', 'ccs-wp-theme' ),
						__( 'Family, history and interests', 'ccs-wp-theme' ),
						__( 'What they can still do for themselves', 'ccs-wp-theme' ),
					),
					'ask' => __( 'What’s important that isn’t there?', 'ccs-wp-theme' ),
					'tip' => __( 'Check it has the small things: how they take their tea, which side of the bed, the radio station they like.', 'ccs-wp-theme' ),
				),
				array(
					'title' => __( 'Each visit', 'ccs-wp-theme' ),
					'about' => __( 'What happens, in what order, and how to do it safely.', 'ccs-wp-theme' ),
					'why' => __( 'Carers need to know what happens at each visit, and in what order.', 'ccs-wp-theme' ),
					'checks' => array(
						__( 'Visit times, and how long each lasts', 'ccs-wp-theme' ),
						__( 'What happens at each visit, step by step', 'ccs-wp-theme' ),
						__( 'Help with washing, dressing and eating', 'ccs-wp-theme' ),
						__( 'Moving safely: the equipment, and how many carers it takes', 'ccs-wp-theme' ),
						__( 'How needs differ between day and night', 'ccs-wp-theme' ),
						__( 'What “normal” looks like, so changes get noticed', 'ccs-wp-theme' ),
						__( 'What to write down after each visit', 'ccs-wp-theme' ),
					),
					'ask' => __( 'Does anything not match what really happens?', 'ccs-wp-theme' ),
					'tip' => __( 'Ask to see the visit notes. They show whether the plan is being followed.', 'ccs-wp-theme' ),
				),
				array(
					'title' => __( 'Medicines and health', 'ccs-wp-theme' ),
					'about' => __( 'What, when, and who does what.', 'ccs-wp-theme' ),
					'why' => __( 'Medicines need to be clear: what, when, and who does what.', 'ccs-wp-theme' ),
					'checks' => array(
						__( 'Each medicine, its dose and time', 'ccs-wp-theme' ),
						__( 'Who gives each medicine: carer, family or the person', 'ccs-wp-theme' ),
						__( 'Who orders and collects prescriptions', 'ccs-wp-theme' ),
						__( 'Allergies', 'ccs-wp-theme' ),
						__( 'Health conditions, and what to watch for', 'ccs-wp-theme' ),
						__( 'Other professionals involved', 'ccs-wp-theme' ),
						__( 'Who to tell about a change', 'ccs-wp-theme' ),
					),
					'ask' => __( 'What questions do you have about medicines?', 'ccs-wp-theme' ),
					'tip' => __( 'Check whether the plan says carers give medicines or only remind. It’s an important difference.', 'ccs-wp-theme' ),
				),
				array(
					'title' => __( 'When things change', 'ccs-wp-theme' ),
					'about' => __( 'Who to ring, and what to do if a visit is missed.', 'ccs-wp-theme' ),
					'why' => __( 'The plan should say what to do when things don’t go as planned.', 'ccs-wp-theme' ),
					'checks' => array(
						__( 'Who to contact, and when, including evenings and weekends', 'ccs-wp-theme' ),
						__( 'What to do in an emergency', 'ccs-wp-theme' ),
						__( 'What happens if a visit is late or missed', 'ccs-wp-theme' ),
						__( 'Risks, and how they’re reduced', 'ccs-wp-theme' ),
						__( 'The date of the first review, and the next', 'ccs-wp-theme' ),
						__( 'How to ask for a change', 'ccs-wp-theme' ),
					),
					'date' => __( 'Date of next review', 'ccs-wp-theme' ),
					'ask' => __( 'What needs to change?', 'ccs-wp-theme' ),
					'tip' => __( 'A care plan should change as needs change. You don’t have to wait for the next review to ask.', 'ccs-wp-theme' ),
				),
				array(
					'title' => __( 'Decisions and wishes', 'ccs-wp-theme' ),
					'about' => __( 'Who decides, and what the person has already decided.', 'ccs-wp-theme' ),
					'why' => __( 'The plan should record who decides, and what’s been decided.', 'ccs-wp-theme' ),
					'checks' => array(
						__( 'The person’s consent to their care', 'ccs-wp-theme' ),
						__( 'Any lasting power of attorney for health and welfare', 'ccs-wp-theme' ),
						__( 'Any advance decision to refuse treatment', 'ccs-wp-theme' ),
						__( 'Any DNACPR or ReSPECT form', 'ccs-wp-theme' ),
						__( 'Where those forms are kept', 'ccs-wp-theme' ),
						__( 'Wishes for the future, if they want to record them', 'ccs-wp-theme' ),
						__( 'Who is allowed to see the plan', 'ccs-wp-theme' ),
					),
					'ask' => __( 'What has the person said about the future?', 'ccs-wp-theme' ),
					'tip' => __( 'Note anything they’ve told you about the care they would, or wouldn’t, want.', 'ccs-wp-theme' ),
				),
			),
			'knowing'  => array(
				'title' => __( 'Worth knowing', 'ccs-wp-theme' ),
				'about' => __( 'Six things that help when you’re reading a care plan.', 'ccs-wp-theme' ),
				'items' => array(
					array( __( '“This is me”', 'ccs-wp-theme' ), __( 'For someone living with dementia, the Alzheimer’s Society’s free “This is me” leaflet is a simple way to set down who they are.', 'ccs-wp-theme' ) ),
					array( __( 'Records', 'ccs-wp-theme' ), __( 'A record of each visit should be kept, and the person offered a copy. They can also ask for a copy of all their care records, and should normally get it within a month.', 'ccs-wp-theme' ) ),
					array( __( 'Help with medicines', 'ccs-wp-theme' ), __( 'Carers should only give the help with medicines that is written into the plan, and should record it every time.', 'ccs-wp-theme' ) ),
					array( __( 'Reviews', 'ccs-wp-theme' ), __( 'National guidance says a plan should be reviewed within six weeks of care starting, then at least once a year.', 'ccs-wp-theme' ) ),
					array( __( 'If someone might go missing', 'ccs-wp-theme' ), __( 'Kent Police run the Herbert Protocol for people with dementia. You fill in a profile online, on the Safe and Found website.', 'ccs-wp-theme' ) ),
					array( __( 'Who decides', 'ccs-wp-theme' ), __( 'The law assumes a person can make their own decisions unless it’s shown that they can’t. A health and welfare attorney can only decide when the person can’t. Registering one costs £92 and takes 8 to 10 weeks.', 'ccs-wp-theme' ) ),
				),
			),
			'ours'     => array(
				'title' => __( 'How we work', 'ccs-wp-theme' ),
				'lede' => __( 'Every person we support has their own care plan.', 'ccs-wp-theme' ),
				'points' => array(
					array( __( 'A plan that changes with you', 'ccs-wp-theme' ), __( 'Your care plan is a live document, updated with you as things change.', 'ccs-wp-theme' ) ),
					array( __( 'The same small team', 'ccs-wp-theme' ), __( 'You have the same small team of carers, matched to you, who know you and your care plan.', 'ccs-wp-theme' ) ),
					array( __( 'Times that suit your day', 'ccs-wp-theme' ), __( 'Visit times are planned around you: your routine, your mornings and your bedtime.', 'ccs-wp-theme' ) ),
					array( __( 'Working with your clinical team', 'ccs-wp-theme' ), __( 'For health needs, we follow the care and medication the clinical team prescribes.', 'ccs-wp-theme' ) ),
				),
			),
			'sources'  => array(
				__( 'NICE guidelines NG21 and NG67', 'ccs-wp-theme' ),
				__( 'Care Quality Commission', 'ccs-wp-theme' ),
				__( 'Mental Capacity Act 2005', 'ccs-wp-theme' ),
				__( 'GOV.UK', 'ccs-wp-theme' ),
				__( 'Information Commissioner’s Office', 'ccs-wp-theme' ),
				__( 'Kent Police', 'ccs-wp-theme' ),
			),
		),
		'coming-out-of-hospital' => array(
			'title'    => __( 'Coming out of hospital', 'ccs-wp-theme' ),
			'subtitle' => __( 'What to ask before someone leaves hospital, what’s free afterwards, and how to get home ready.', 'ccs-wp-theme' ),
			'doodle'   => 'stethoscope',
			'cover'    => 'drawn',
			'strip'    => array( 'folded-blanket', 'soup', 'armchair', 'tea', 'sunrise' ),
			'checked'  => __( 'December 2026', 'ccs-wp-theme' ),
			'intro'    => array(
				__( 'Leaving hospital can move faster than families expect. A date is set, and suddenly there’s a lot to arrange.', 'ccs-wp-theme' ),
				__( 'Hospital staff should plan the discharge with the person, and family can be part of those conversations if the person wants. This guide helps you know what to ask, and what to check before the day.', 'ccs-wp-theme' ),
			),
			'how_title' => __( 'Before the day', 'ccs-wp-theme' ),
			'how'      => array(
				__( 'Ask who is planning the discharge, and how to reach them.', 'ccs-wp-theme' ),
				__( 'Ask what care and support will be in place, and who is arranging it.', 'ccs-wp-theme' ),
				__( 'Check the home is ready, using the list in this guide.', 'ccs-wp-theme' ),
			),
			'how_tip'  => __( 'If you feel it isn’t safe for them to leave hospital, say so to the staff arranging the discharge.', 'ccs-wp-theme' ),
			'sections' => array(
				array(
					'icon' => 'question',
					'doodle' => 'speech-bubble',
					'title' => __( 'Questions for the ward', 'ccs-wp-theme' ),
					'why' => __( 'Staff should talk the plan through with the person and, if they want, their family.', 'ccs-wp-theme' ),
					'questions' => array(
						__( 'When do you think they’ll be ready to leave, and how will you decide?', 'ccs-wp-theme' ),
						__( 'Will they go home, or somewhere else first?', 'ccs-wp-theme' ),
						__( 'What care and support will they need, and who is arranging it?', 'ccs-wp-theme' ),
						__( 'What medicines and equipment will they need, and who will show us how to use them?', 'ccs-wp-theme' ),
					),
					'tip' => __( 'Write down the name of the person you speak to on the ward, and the date.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'heart',
					'doodle' => 'sunrise',
					'title' => __( 'Short-term care to recover', 'ccs-wp-theme' ),
					'why' => __( 'Many people are offered free short-term care after hospital, to help them get back on their feet.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'What it is.', 'ccs-wp-theme' ), __( 'It’s called intermediate care, or reablement, and helps people recover and regain their independence.', 'ccs-wp-theme' ) ),
						array( __( 'It’s free.', 'ccs-wp-theme' ), __( 'It lasts as long as it’s needed, usually for up to 6 weeks.', 'ccs-wp-theme' ) ),
						array( __( 'An assessment first.', 'ccs-wp-theme' ), __( 'A needs assessment decides whether it’s right for the person.', 'ccs-wp-theme' ) ),
						array( __( 'Afterwards.', 'ccs-wp-theme' ), __( 'If longer-term care is needed, the council can carry out a care needs assessment, and a financial assessment.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'Start date, and expected end date:', 'ccs-wp-theme' ), 2 ),
					'tip' => __( 'Ask early what happens when the short-term care ends, so there isn’t a gap.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'home',
					'doodle' => 'armchair',
					'title' => __( 'Getting home ready', 'ccs-wp-theme' ),
					'why' => __( 'A few checks before the day make the first night home easier.', 'ccs-wp-theme' ),
					'checks' => array(
						__( 'A lift home, or transport booked', 'ccs-wp-theme' ),
						__( 'House keys, and who has them', 'ccs-wp-theme' ),
						__( 'Heating on, and food in', 'ccs-wp-theme' ),
						__( 'Medicines collected', 'ccs-wp-theme' ),
						__( 'Equipment delivered, and shown how to use', 'ccs-wp-theme' ),
						__( 'Carers and family know the date', 'ccs-wp-theme' ),
						__( 'The GP has the hospital’s information', 'ccs-wp-theme' ),
						__( 'Numbers to ring if worried', 'ccs-wp-theme' ),
					),
					'write' => array( __( 'Who’s doing what:', 'ccs-wp-theme' ), 6 ),
					'tip' => __( 'Check you know the next steps in their care, and how to get help from the hospital if you need it.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'phone',
					'doodle' => 'handshake',
					'title' => __( 'If it doesn’t go well', 'ccs-wp-theme' ),
					'why' => __( 'You can raise concerns if something about leaving hospital wasn’t right.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'Speak to the hospital first.', 'ccs-wp-theme' ), __( 'Talk to the staff who arranged the discharge.', 'ccs-wp-theme' ) ),
						array( __( 'Get advice.', 'ccs-wp-theme' ), __( 'The hospital’s Patient Advice and Liaison Service (PALS) can help, or the charity POhWER, which helps with NHS complaints.', 'ccs-wp-theme' ) ),
						array( __( 'Ask for a review.', 'ccs-wp-theme' ), __( 'If care at home isn’t right, contact the council and ask for a review.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'Who we spoke to, and what they said:', 'ccs-wp-theme' ), 5 ),
				),
			),
			'ours'     => array(
				'title' => __( 'How we can help', 'ccs-wp-theme' ),
				'lede' => __( 'If care at home is needed after hospital, talk to us.', 'ccs-wp-theme' ),
				'points' => array(
					__( 'We match carers to the person, and that takes a little time, so it helps to talk to us before the discharge date if you can.', 'ccs-wp-theme' ),
					__( 'You have the same small team of carers, who know you and your care plan.', 'ccs-wp-theme' ),
					__( 'For health needs, we follow the care and medication the clinical team prescribes.', 'ccs-wp-theme' ),
				),
			),
			'sources'  => array(
				__( 'NHS, planning to leave hospital (nhs.uk, reviewed April 2026)', 'ccs-wp-theme' ),
			),
		),
		'if-something-goes-wrong' => array(
			'title'    => __( 'If something goes wrong', 'ccs-wp-theme' ),
			'subtitle' => __( 'How to raise a concern about care, who to go to, and what to do if someone isn’t safe.', 'ccs-wp-theme' ),
			'doodle'   => 'umbrella',
			'cover'    => 'drawn',
			'strip'    => array( 'umbrella', 'envelope', 'pen-and-ink', 'tea-cup', 'sun-and-clouds' ),
			'checked'  => __( 'December 2026', 'ccs-wp-theme' ),
			'intro'    => array(
				__( 'Most problems with care are small and can be put right by talking. Some need a formal complaint, and occasionally someone isn’t safe.', 'ccs-wp-theme' ),
				__( 'This guide sets out the steps, from a quiet word to a formal complaint, and who to contact if you’re worried about someone’s safety.', 'ccs-wp-theme' ),
			),
			'how_title' => __( 'The usual steps', 'ccs-wp-theme' ),
			'how'      => array(
				__( 'Talk to the care provider’s manager.', 'ccs-wp-theme' ),
				__( 'If that doesn’t put it right, make a formal complaint in writing.', 'ccs-wp-theme' ),
				__( 'If you’re still not happy, take it to the Ombudsman.', 'ccs-wp-theme' ),
			),
			'how_tip'  => __( 'If you’re worried about someone’s safety, don’t wait for these steps. See the last section of this guide.', 'ccs-wp-theme' ),
			'sections' => array(
				array(
					'icon' => 'phone',
					'doodle' => 'two-mugs',
					'title' => __( 'Talk to the provider', 'ccs-wp-theme' ),
					'why' => __( 'Many worries are best sorted early, by talking to the manager.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'Say what happened.', 'ccs-wp-theme' ), __( 'When, who was involved, and what you’d like to happen now.', 'ccs-wp-theme' ) ),
						array( __( 'Ask for their complaints procedure.', 'ccs-wp-theme' ), __( 'By law, every registered provider must have a way of receiving, recording and responding to complaints.', 'ccs-wp-theme' ) ),
						array( __( 'Keep notes.', 'ccs-wp-theme' ), __( 'Dates, names and what was said.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'What happened, and when:', 'ccs-wp-theme' ), 7 ),
				),
				array(
					'icon' => 'mail',
					'doodle' => 'letter-and-quill',
					'title' => __( 'A formal complaint', 'ccs-wp-theme' ),
					'why' => __( 'If talking doesn’t put it right, put it in writing.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'Write to the manager.', 'ccs-wp-theme' ), __( 'Say what went wrong, and what you’d like them to do.', 'ccs-wp-theme' ) ),
						array( __( 'Keep a copy.', 'ccs-wp-theme' ), __( 'Of your letter or email, and of any reply.', 'ccs-wp-theme' ) ),
						array( __( 'Ask when you’ll hear back.', 'ccs-wp-theme' ), __( 'Their complaints procedure should say.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'Our complaint, in short:', 'ccs-wp-theme' ), 7 ),
					'tip' => __( 'Stick to facts and dates. They make it easier for the provider to look into it.', 'ccs-wp-theme' ),
				),
				array(
					'icon' => 'badge',
					'doodle' => 'folder',
					'title' => __( 'If you’re still not happy', 'ccs-wp-theme' ),
					'why' => __( 'You can take a complaint further.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'The Ombudsman.', 'ccs-wp-theme' ), __( 'The Local Government and Social Care Ombudsman looks at all adult social care complaints, including care paid for privately: lgo.org.uk.', 'ccs-wp-theme' ) ),
						array( __( 'NHS care.', 'ccs-wp-theme' ), __( 'For care arranged by the NHS, PALS can advise, and the charity POhWER helps with NHS complaints.', 'ccs-wp-theme' ) ),
						array( __( 'Tell the regulator.', 'ccs-wp-theme' ), __( 'The Care Quality Commission can’t take complaints forward for you, but wants to hear about poor care, because it helps protect others: cqc.org.uk.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'Our reference numbers:', 'ccs-wp-theme' ), 3 ),
				),
				array(
					'icon' => 'shield',
					'doodle' => 'heart-hand',
					'title' => __( 'If someone isn’t safe', 'ccs-wp-theme' ),
					'why' => __( 'Safety comes before any complaints process. You don’t have to go through the provider first.', 'ccs-wp-theme' ),
					'points' => array(
						array( __( 'In immediate danger?', 'ccs-wp-theme' ), __( 'Call 999.', 'ccs-wp-theme' ) ),
						array( __( 'Kent County Council.', 'ccs-wp-theme' ), __( '03000 41 61 61, Monday to Friday, 9am to 5pm, or 03000 41 91 91 out of hours. Email social.services@kent.gov.uk. Text relay: 18001 03000 41 61 61.', 'ccs-wp-theme' ) ),
						array( __( 'What to tell them.', 'ccs-wp-theme' ), __( 'What is happening and where, whether the police or NHS are involved, and the person’s name and address if you know them.', 'ccs-wp-theme' ) ),
					),
					'write' => array( __( 'Who we contacted, when, and what they said:', 'ccs-wp-theme' ), 6 ),
					'tip' => __( 'Don’t worry if you don’t have all the details. Tell them what you know.', 'ccs-wp-theme' ),
				),
			),
			'sources'  => array(
				__( 'The Health and Social Care Act 2008 (Regulated Activities) Regulations 2014, regulation 16 (legislation.gov.uk)', 'ccs-wp-theme' ),
				__( 'Kent County Council, care needs assessments and adult safeguarding (kent.gov.uk)', 'ccs-wp-theme' ),
				__( 'Local Government and Social Care Ombudsman (lgo.org.uk)', 'ccs-wp-theme' ),
				__( 'Care Quality Commission, complain about a service or provider (cqc.org.uk)', 'ccs-wp-theme' ),
				__( 'NHS, planning to leave hospital (nhs.uk)', 'ccs-wp-theme' ),
			),
		),
		'what-the-casey-report-found-and-how-we-work' => array(
			'title'    => __( 'What the Casey report found', 'ccs-wp-theme' ),
			'subtitle' => __( 'What the first report of the national commission on adult social care says, and what to ask when you choose care.', 'ccs-wp-theme' ),
			'doodle'   => 'newspaper',
			'cover'    => 'drawn',
			'strip'    => array( 'newspaper', 'tea-cup', 'alarm-clock', 'two-mugs', 'armchair' ),
			'checked'  => __( 'December 2026', 'ccs-wp-theme' ),
			'intro'    => array(
				__( 'In December 2026, Baroness Casey’s independent commission on adult social care published its first report. It looked at what care is like for people across England, and much of it is hard reading.', 'ccs-wp-theme' ),
				__( 'The report puts much of this down to how care is funded and organised, not to any one provider. But it’s a fair list of things to ask any care company about.', 'ccs-wp-theme' ),
			),
			'how_title' => __( 'What the report describes', 'ccs-wp-theme' ),
			'how'      => array(
				__( 'Care workers who couldn’t finish someone’s care because it wouldn’t fit into a 15-minute visit.', 'ccs-wp-theme' ),
				__( 'Bedtimes set by a carer’s rota rather than by the person.', 'ccs-wp-theme' ),
				__( 'Carers who aren’t paid for travelling between visits.', 'ccs-wp-theme' ),
				__( 'Families who have to explain everything again to a different carer each time.', 'ccs-wp-theme' ),
			),
			'how_tip'  => __( 'The commission’s final report is due in summer 2027. You can read the interim report, or an Easy Read version, on the commission’s website.', 'ccs-wp-theme' ),
			'sections' => array(
				array(
					'icon' => 'clock',
					'doodle' => 'alarm-clock',
					'title' => __( 'Rushed visits', 'ccs-wp-theme' ),
					'why' => __( 'The report describes care that couldn’t be finished in a 15-minute visit.', 'ccs-wp-theme' ),
					'questions' => array(
						__( 'How long is each visit?', 'ccs-wp-theme' ),
						__( 'Is all of that time spent with the person?', 'ccs-wp-theme' ),
						__( 'What happens if a visit needs longer?', 'ccs-wp-theme' ),
					),
					'write' => array( __( 'Anything else they told us:', 'ccs-wp-theme' ), 4 ),
				),
				array(
					'icon' => 'moon',
					'doodle' => 'blanket',
					'title' => __( 'Bedtimes set by a rota', 'ccs-wp-theme' ),
					'why' => __( 'The report describes bedtimes set by a carer’s rota, rather than by the person.', 'ccs-wp-theme' ),
					'questions' => array(
						__( 'Who decides the visit times?', 'ccs-wp-theme' ),
						__( 'What time would the last visit of the day be?', 'ccs-wp-theme' ),
						__( 'Can times change if the person’s routine changes?', 'ccs-wp-theme' ),
					),
					'write' => array( __( 'Anything else they told us:', 'ccs-wp-theme' ), 4 ),
				),
				array(
					'icon' => 'pin',
					'doodle' => 'wellies',
					'title' => __( 'Unpaid travel', 'ccs-wp-theme' ),
					'why' => __( 'The report describes carers who aren’t paid for travelling between visits.', 'ccs-wp-theme' ),
					'questions' => array(
						__( 'Are carers paid for their travel time between visits?', 'ccs-wp-theme' ),
						__( 'Are they paid for mileage?', 'ccs-wp-theme' ),
						__( 'How much time is planned between visits?', 'ccs-wp-theme' ),
					),
					'write' => array( __( 'Anything else they told us:', 'ccs-wp-theme' ), 4 ),
				),
				array(
					'icon' => 'people',
					'doodle' => 'two-mugs',
					'title' => __( 'A different carer each time', 'ccs-wp-theme' ),
					'why' => __( 'The report describes families explaining everything again to a different carer each time.', 'ccs-wp-theme' ),
					'questions' => array(
						__( 'How many different carers will visit in a usual week?', 'ccs-wp-theme' ),
						__( 'Will we meet them before care starts?', 'ccs-wp-theme' ),
						__( 'How does a new carer learn about the person?', 'ccs-wp-theme' ),
					),
					'write' => array( __( 'Anything else they told us:', 'ccs-wp-theme' ), 4 ),
				),
			),
			'ours'     => array(
				'title' => __( 'How we work', 'ccs-wp-theme' ),
				'lede' => __( 'Here is how we answer those questions.', 'ccs-wp-theme' ),
				'points' => array(
					__( 'Visits are at least an hour, so there’s time to do things properly and to talk.', 'ccs-wp-theme' ),
					__( 'Visit times are planned around you: your routine, your mornings and your bedtime.', 'ccs-wp-theme' ),
					__( 'Our carers are paid for their travel time and mileage, so they aren’t rushing between calls.', 'ccs-wp-theme' ),
					__( 'You have the same small team of carers, matched to you, who know you and your care plan.', 'ccs-wp-theme' ),
				),
			),
			'sources'  => array(
				__( 'Casey Commission on adult social care, interim report, December 2026', 'ccs-wp-theme' ),
			),
		),
	);
}
