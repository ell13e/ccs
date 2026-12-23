<?php
/**
 * "Finding what fits" as a chat (client, 22 Dec 2026: "a little chatbot that
 * can use the finding what fits checker logic to help people establish care
 * they need"; she approved the sketch and the floating button).
 *
 * A button in the corner of most pages opens a panel that asks the finder's
 * questions one at a time, as a conversation, and ends in the finder's own
 * result. It holds no rules of its own: assets/js/care-chat.js reads the
 * questions, their order and their wording from the finder page, and posts
 * the answers back to it, so a change in inc/care-finder.php changes both.
 *
 * Not AI, on purpose: it can only say what the site already says, and nobody's
 * health details go to another company. It never opens by itself. (It used to
 * say it is not a person; the client had that taken out, 22 Dec 2026.)
 *
 * The answers are kept in the visitor's own tab (sessionStorage) so they
 * survive moving to another page, and go when the tab is closed. Answers can
 * be about health, so the answer buttons carry none of the classes that
 * analytics-events.js reports, and answers are only ever sent by POST.
 *
 * Without the script the button is a plain link to the finder page.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether this page has the chat. Not the finder (the same questions are on
 * it), Contact (people there are already getting in touch), the careers
 * pages (they are after a job, not care) or the unsubscribe page.
 *
 * @return bool
 */
function ccs_care_chat_active() {
	static $on = null;
	if ( null !== $on ) {
		return $on;
	}
	$on = (bool) get_theme_mod( 'ccs_care_chat', true )
		&& ! is_customize_preview()
		&& '' !== ccs_care_finder_url()
		&& ! is_page_template(
			array(
				'page-templates/template-care-finder.php',
				'page-templates/template-contact.php',
				'page-templates/template-careers.php',
				'page-templates/template-current-vacancies.php',
				'page-templates/template-unsubscribe.php',
			)
		);
	/**
	 * Filters whether this page has the Finding what fits chat.
	 *
	 * @param bool $on Whether it's shown.
	 */
	$on = (bool) apply_filters( 'ccs_care_chat_enabled', $on );
	return $on;
}

/**
 * Load the chat's script and styles where it shows.
 */
function ccs_care_chat_enqueue() {
	if ( ! ccs_care_chat_active() ) {
		return;
	}
	foreach ( array( 'css', 'js' ) as $type ) {
		$path    = '/assets/' . $type . '/care-chat.' . $type;
		$file    = get_template_directory() . $path;
		$version = file_exists( $file ) ? (string) filemtime( $file ) : wp_get_theme()->get( 'Version' );
		if ( 'css' === $type ) {
			wp_enqueue_style( 'ccs-care-chat', get_template_directory_uri() . $path, array( 'ccs-design-system', 'ccs-components' ), $version );
		} else {
			wp_enqueue_script( 'ccs-care-chat', get_template_directory_uri() . $path, array(), $version, true );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'ccs_care_chat_enqueue', 20 );

/**
 * Mark the page, so the other corner buttons make room (care-chat.css).
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function ccs_care_chat_body_class( $classes ) {
	if ( ccs_care_chat_active() ) {
		$classes[] = 'has-care-chat';
	}
	return $classes;
}
add_filter( 'body_class', 'ccs_care_chat_body_class' );

/**
 * Print the button and the panel.
 */
function ccs_care_chat_markup() {
	if ( ccs_care_chat_active() ) {
		get_template_part( 'template-parts/care-chat' );
	}
}
add_action( 'wp_footer', 'ccs_care_chat_markup', 5 );

/**
 * A tick-box to switch it off without code, beside its wording.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function ccs_care_chat_customizer( $wp_customize ) {
	$wp_customize->add_setting(
		'ccs_care_chat',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'ccs_care_chat',
		array(
			'section' => 'ccs_copy_closing',
			'label'   => __( 'Show the Finding what fits chat button', 'ccs-wp-theme' ),
			'type'    => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'ccs_care_chat_customizer', 30 );

/**
 * The infinity symbol in the chat's welcome, with the "Switch to us" button's
 * fade travelling round it (client, 22 Dec 2026, asked for exactly this, so
 * it is a deliberate exception to design rules 4 and 6).
 *
 * A gradient can't follow a line that crosses itself, so the line is drawn as
 * short pieces and each one runs through the same colours a moment after the
 * one before (care-chat.css). The shape is the logo's: two circles joined by
 * straight lines, measured from ccs-infinity-mark.png (459 by 213). The line
 * from top left to bottom right is drawn last, so it lies on top as it does
 * in the logo.
 *
 * @return string SVG.
 */
function ccs_care_chat_loop() {
	$r      = 88;
	$mid    = array( 229.5, 106.5 );
	$apart  = 123; // From the middle to the centre of each circle.
	$line   = 2 * sqrt( $apart * $apart - $r * $r ); // A crossing line, circle to circle.
	$tilt   = asin( $r / $apart );
	$arc    = $r * ( M_PI + 2 * $tilt );
	$length = 2 * ( $line + $arc );
	$pieces = 72;

	// The point a given distance along: down the "\\" line, round the right
	// circle, down the "/" line, round the left circle.
	$at = static function ( $d ) use ( $r, $mid, $apart, $line, $tilt, $arc, $length ) {
		$d = fmod( $d + $length, $length );
		if ( $d < $line || ( $d >= $line + $arc && $d < 2 * $line + $arc ) ) {
			$side = $d < $line ? 1 : -1;
			$d    = ( $d < $line ? $d : $d - $line - $arc ) - $line / 2;
			$x    = $side * $d * cos( $tilt );
			$y    = $d * sin( $tilt );
		} else {
			$side  = $d < $line + $arc ? 1 : -1;
			$d    -= 1 === $side ? $line : 2 * $line + $arc;
			$angle = M_PI / 2 + $tilt - $d / $r;
			$x     = $side * ( $apart + $r * cos( $angle ) );
			$y     = $r * sin( $angle );
		}
		return round( $mid[0] + $x, 1 ) . ' ' . round( $mid[1] + $y, 1 );
	};

	$under = '';
	$over  = '';
	$step  = $length / $pieces;
	for ( $i = 0; $i < $pieces; $i++ ) {
		$from = $i * $step;
		// Each reaches a little into the next, so no gap shows between them.
		$path = sprintf(
			'<path d="M%s L%s L%s L%s" style="--at:%s"/>',
			$at( $from ),
			$at( $from + $step / 2 ),
			$at( $from + $step ),
			$at( $from + $step * 1.3 ),
			round( $i / $pieces, 4 )
		);
		if ( $from < $line ) {
			$over .= $path;
		} else {
			$under .= $path;
		}
	}
	return '<svg class="care-chat__mark" viewBox="0 0 459 213" fill="none" stroke-width="37" aria-hidden="true" focusable="false">' . $under . $over . '</svg>';
}
