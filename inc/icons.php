<?php
/**
 * One icon set for the whole theme.
 *
 * Drawn on a 24px grid, 1.7px stroke, round caps and joins, currentColor, so an
 * icon inherits whatever colour its badge or link sets. Filled in where the
 * shape allows (client, Nov 2026: "fill in the icons where poss"): each
 * icon's main shape is solid in its own colour, with inner details cut
 * out in --ccs-icon-cut (white unless a context sets it). Line-only icons
 * (check, switch) stay as lines. All are decorative:
 * every use sits next to text that says the same thing, so the SVG is
 * aria-hidden and needs no title.
 *
 * Usage: echo ccs_icon( 'home' );  // already-safe markup
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inline SVG markup for a named icon.
 *
 * @param string $name  Icon key (see $paths below).
 * @param string $class Extra class(es) for the <svg>.
 * @return string SVG markup, or '' for an unknown name.
 */
function ccs_icon( $name, $class = '' ) {
	/*
	 * Solid icons (client, Nov 2026: "fill in the icons where poss", then "i
	 * want fill to be same as outline"). Each main shape is filled in the
	 * icon's own colour; details inside it (the tick in the shield, the
	 * clock's hands, the envelope flap) are cut out in --ccs-icon-cut,
	 * white by default. Line-only icons (check, switch) stay as lines.
	 */
	static $paths = array(
		// Services.
		'home'     => '<path d="M3.5 10.5 12 3.5l8.5 7" fill="none"/><path d="M5.5 9.3 12 4l6.5 5.3V20h-13Z" fill="currentColor"/><path d="M12 17.2s-3-1.8-3-3.8a1.6 1.6 0 0 1 3-.8 1.6 1.6 0 0 1 3 .8c0 2-3 3.8-3 3.8Z" style="fill:var(--ccs-icon-cut,#fff);stroke:none"/>',
		// Personal care: washing and dressing (10 Dec 2026). It had the house, the same as domiciliary care, and the two often show side by side.
		'shirt'    => '<path d="M8.6 3.6 3.2 6.4 2 10.6l3.4 1.3V20.5h13.2v-8.6l3.4-1.3-1.2-4.2-5.4-2.8a3.4 3.4 0 0 1-6.8 0Z" fill="currentColor"/><path d="M12 17.6s-3-1.8-3-3.8a1.6 1.6 0 0 1 3-.8 1.6 1.6 0 0 1 3 .8c0 2-3 3.8-3 3.8Z" style="fill:var(--ccs-icon-cut,#fff);stroke:none"/>',
		'cup'      => '<path d="M4.5 9.5h11v4.5a5 5 0 0 1-5 5h-1a5 5 0 0 1-5-5V9.5Z" fill="currentColor"/><path d="M15.5 11h1.5a2.5 2.5 0 0 1 0 5h-1.7"/><path d="M8 3.5c0 1 1 1.4 1 2.4S8 7.3 8 7.3"/><path d="M11.5 3.5c0 1 1 1.4 1 2.4s-1 1.4-1 1.4"/>',
		'pulse'    => '<path d="M19.4 12.9 12 20.2l-7.4-7.3a4.6 4.6 0 0 1 7.4-5.4 4.6 4.6 0 0 1 7.4 5.4Z" fill="currentColor"/><path d="M6.2 12.5h2l1.4-2.4 2.3 4.6 1.5-2.2h4.4" style="stroke:var(--ccs-icon-cut,#fff)"/>',
		// Proof points.
		'shield'   => '<path d="M12 3.2 4.8 6v5.6c0 4.4 3 8 7.2 9.2 4.2-1.2 7.2-4.8 7.2-9.2V6L12 3.2Z" fill="currentColor"/><path d="m8.8 12.1 2.2 2.2 4.3-4.4" style="stroke:var(--ccs-icon-cut,#fff)"/>',
		'clock'    => '<circle cx="12" cy="12" r="8.5" fill="currentColor"/><path d="M12 7.5V12l3 2" style="stroke:var(--ccs-icon-cut,#fff)"/>',
		'people'   => '<circle cx="9" cy="8.5" r="3.2" fill="currentColor"/><path d="M3.5 20c0-3.2 2.5-5.5 5.5-5.5s5.5 2.3 5.5 5.5Z" fill="currentColor"/><circle cx="17.2" cy="10" r="2.4" fill="currentColor"/><path d="M16 15.2c2.6.2 4.5 2.3 4.5 4.8"/>',
		'moon'     => '<path d="M19.5 14.6A8 8 0 1 1 9.4 4.5a6.4 6.4 0 0 0 10.1 10.1Z" fill="currentColor"/>',
		// Next steps / internal links.
		'question' => '<path d="M20.5 12.2c0 4-3.8 7.2-8.5 7.2a10 10 0 0 1-2.7-.36L4.5 20.5l1.2-3.5A6.7 6.7 0 0 1 3.5 12.2c0-4 3.8-7.2 8.5-7.2s8.5 3.2 8.5 7.2Z" fill="currentColor"/><path d="M10.1 10.1a2 2 0 1 1 2.6 1.9c-.5.2-.8.6-.8 1.1v.4" style="stroke:var(--ccs-icon-cut,#fff)"/><path d="M12 15.6h.01" style="stroke:var(--ccs-icon-cut,#fff)"/>',
		'badge'    => '<path d="M9 4.5h6v3H9z" fill="currentColor"/><rect x="4" y="7.5" width="16" height="12" rx="2" fill="currentColor"/><path d="M8.5 12.5h7" style="stroke:var(--ccs-icon-cut,#fff)"/><path d="M8.5 15.5h4" style="stroke:var(--ccs-icon-cut,#fff)"/>',
		'heart'    => '<path d="M19.4 12.9 12 20.2l-7.4-7.3a4.6 4.6 0 0 1 7.4-5.4 4.6 4.6 0 0 1 7.4 5.4Z" fill="currentColor"/>',
		// Contact.
		'phone'    => '<path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24c1.1.37 2.3.57 3.6.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.6 21 3 13.4 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.3.2 2.5.57 3.6a1 1 0 0 1-.25 1l-2.2 2.2Z" fill="currentColor"/>',
		'mail'     => '<rect x="3.5" y="5.5" width="17" height="13" rx="2" fill="currentColor"/><path d="m6.5 8.5 5.5 4.2 5.5-4.2" style="stroke:var(--ccs-icon-cut,#fff)"/>',
		'pin'      => '<path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11Z" fill="currentColor"/><circle cx="12" cy="10" r="2.4" style="fill:var(--ccs-icon-cut,#fff);stroke:none"/>',
		'check'    => '<path d="m5 12.5 4.2 4.2L19 7"/>',
		'close'    => '<path d="m6.5 6.5 11 11"/><path d="m17.5 6.5-11 11"/>',
		'plus'     => '<path d="M12 5.5v13"/><path d="M5.5 12h13"/>',
		'print'    => '<path d="M7 8.5v-5h10v5" fill="none"/><rect x="3.5" y="8.5" width="17" height="8.5" rx="2" fill="currentColor"/><path d="M7 14h10v6.5H7Z" style="fill:var(--ccs-icon-cut,#fff)"/>',
		// Search field: a lens, line-only like the tick.
		'search'   => '<circle cx="10.5" cy="10.5" r="6"/><path d="m15 15 5 5"/>',
		// Switching provider: two arrows passing each other.
		'switch'   => '<path d="M4 8h14"/><path d="m14.5 4.5 3.5 3.5-3.5 3.5"/><path d="M20 16H6"/><path d="m9.5 12.5-3.5 3.5 3.5 3.5"/>',
		// Scrolling a row (an area page's services): back to the start, back
		// one, forward one, forward to the end. Line-only, like the tick.
		'chevron-left'  => '<path d="m14.5 6-6 6 6 6"/>',
		'chevron-right' => '<path d="m9.5 6 6 6-6 6"/>',
		'chevron-first' => '<path d="M6.5 6v12"/><path d="m16.5 6-6 6 6 6"/>',
		'chevron-last'  => '<path d="M17.5 6v12"/><path d="m7.5 6 6 6-6 6"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	$classes = trim( 'ccs-icon ' . $class );

	return '<svg class="' . esc_attr( $classes ) . '" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * A hand-drawn doodle (Nov 2026). The client sent reference sites where a few
 * loose pen drawings beside clean type "just makes it look more friendly",
 * and supplied licensed doodle packs. Each one here is a single drawing from
 * those packs, recoloured to the brand plum and saved in assets/images/doodles.
 *
 * Use sparingly: at most one on a page, beside a heading or on the corner of
 * a card, never in a row and never on the homepage hero. They are decoration,
 * so they carry no alt text and are hidden from assistive technology.
 *
 * @param string $name  File name without extension, e.g. 'teapot'.
 * @param string $class Extra classes for placement.
 * @return string An <img>, or '' if the file is missing.
 */
function ccs_doodle( $name, $class = '' ) {
	static $sizes = array();
	$name = sanitize_key( $name );
	if ( ! isset( $sizes[ $name ] ) ) {
		// The whole library is in assets/images/doodles (see its README.md for
		// what each drawing is and which pack it came from).
		$file           = get_template_directory() . '/assets/images/doodles/' . $name . '.webp';
		$size           = file_exists( $file ) ? getimagesize( $file ) : false;
		$sizes[ $name ] = $size ? array( (int) $size[0], (int) $size[1] ) : false;
	}
	if ( ! $sizes[ $name ] ) {
		return '';
	}
	return sprintf(
		'<img class="%1$s" src="%2$s" width="%3$d" height="%4$d" alt="" aria-hidden="true" loading="lazy" decoding="async">',
		esc_attr( trim( 'doodle ' . $class ) ),
		esc_url( get_template_directory_uri() . '/assets/images/doodles/' . $name . '.webp' ),
		$sizes[ $name ][0],
		$sizes[ $name ][1]
	);
}

/**
 * A jotted note (Nov 2026): a few words in the handwriting face, tilted a
 * little, with one loose pen underline in mint. For a single fact worth
 * pointing at ("within a few days", "our rating"), never for a sentence.
 * The underline runs behind the words, whose letters carry an edge in the
 * ground's colour so the line breaks cleanly round a descender.
 *
 * @param string $text  The note, a few words.
 * @param string $class Extra classes.
 * @return string HTML.
 */
function ccs_hand_note( $text, $class = '' ) {
	$line = '<svg class="hand-note__line" viewBox="0 0 100 12" preserveAspectRatio="none" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true" focusable="false"><path vector-effect="non-scaling-stroke" d="M3 7.5C18 3.5 33 9 50 5.5S82 4 97 6.5"/></svg>';
	$rows = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $text ) ), 'strlen' ) );
	// One line: the note with its pen line. Several (a line break in the text): each line is its own note with its own pen line, stacked (client, Nov 2026: "underline each line").
	if ( count( $rows ) < 2 ) {
		return '<span class="' . esc_attr( trim( 'hand-note ' . $class ) ) . '">' . esc_html( $rows ? $rows[0] : '' ) . $line . '</span>';
	}
	$html = '<span class="' . esc_attr( trim( 'hand-note-stack ' . $class ) ) . '">';
	foreach ( $rows as $row ) {
		$html .= '<span class="hand-note">' . esc_html( $row ) . $line . '</span>';
	}
	return $html . '</span>';
}

/**
 * A drawing with its jotted note: the pair the client settled on (Nov 2026).
 * A drawing or a note on its own read as "added on" wherever it was put;
 * together, under the text they belong to, they were liked. The note should
 * repeat a fact from the text beside it, never add a claim.
 *
 * @param string $doodle Drawing name (assets/images/doodles).
 * @param string $text   A few words.
 * @param string $class  Extra class for the wrapper.
 * @return string HTML.
 */
function ccs_doodle_note( $doodle, $text, $class = '' ) {
	return '<p class="' . esc_attr( trim( 'doodle-note ' . $class ) ) . '">' . ccs_doodle( $doodle, 'doodle-note__doodle' ) . ccs_hand_note( $text ) . '</p>';
}
