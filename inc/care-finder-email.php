<?php
/**
 * Finding what fits: email me my results (client, 10 Dec 2026).
 *
 * From her Finding what fits campaign: the result comes first, then one
 * ask for an email address. The email carries their matched care, the
 * weekly estimate and how it was worked out, and a two-speed close (book a
 * free consultation now, or take your time). Consent is not bundled: one
 * box to send the email, one to let the office follow up. Only the second
 * keeps anything, as an enquiry in the admin, with the office told by
 * email like every other enquiry.
 *
 * The answers are sent back with the request and the result is worked out
 * again here, so the email says exactly what the page said and nothing the
 * visitor could have typed in.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_ajax_ccs_finder_email', 'ccs_finder_email_handle' );
add_action( 'wp_ajax_nopriv_ccs_finder_email', 'ccs_finder_email_handle' );

/**
 * Who signs the email: "Name | Role" from Customize > Page wording.
 *
 * @return array{0:string,1:string}
 */
function ccs_finder_email_signoff() {
	$parts = array_map( 'trim', explode( '|', (string) ccs_copy( 'finder_email_from' ), 2 ) );
	return array( $parts[0], isset( $parts[1] ) ? $parts[1] : '' );
}

/**
 * Handle the request: check it, rebuild the result, send, and keep the
 * details only with consent.
 *
 * @return void
 */
function ccs_finder_email_handle() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- checked just below.
	$post = wp_unslash( $_POST );
	// phpcs:enable
	$fail = static function ( $message ) {
		wp_send_json_error( array( 'message' => $message ) );
	};

	if ( ! empty( $post['_company'] ) ) {
		wp_send_json_success( array( 'message' => __( 'Sent. Check your inbox in a minute or two.', 'ccs-wp-theme' ) ) );
	}
	if ( ! isset( $post['nonce'] ) || ! wp_verify_nonce( (string) $post['nonce'], 'ccs_finder_email' ) ) {
		$fail( ccs_form_message( 'expired' ) );
	}

	$first = isset( $post['first_name'] ) ? sanitize_text_field( (string) $post['first_name'] ) : '';
	$last  = isset( $post['last_name'] ) ? sanitize_text_field( (string) $post['last_name'] ) : '';
	$email = isset( $post['email'] ) ? sanitize_email( (string) $post['email'] ) : '';
	$phone = isset( $post['phone'] ) ? sanitize_text_field( (string) $post['phone'] ) : '';
	$send  = ! empty( $post['send_consent'] ) && '0' !== $post['send_consent'];
	$keep  = ! empty( $post['followup_consent'] ) && '0' !== $post['followup_consent'];

	$errors = array();
	if ( '' === $first ) {
		$errors[] = __( 'Please add your first name.', 'ccs-wp-theme' );
	}
	if ( '' === $last ) {
		$errors[] = __( 'Please add your last name.', 'ccs-wp-theme' );
	}
	if ( ! is_email( $email ) ) {
		$errors[] = __( 'Please check your email address.', 'ccs-wp-theme' );
	}
	if ( ! $send ) {
		$errors[] = __( 'Please tick “Yes, email me my results” so we can send them.', 'ccs-wp-theme' );
	}
	if ( $errors ) {
		$fail( implode( ' ', $errors ) );
	}

	// Three a hour from one address is plenty for a family sharing results.
	$ip_raw = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key    = 'ccs_finder_mail_' . md5( $ip_raw );
	$count  = (int) get_transient( $key );
	if ( $count >= 3 ) {
		$fail( ccs_form_message( 'limit' ) );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	// The answers, rebuilt exactly as the page reads them.
	$answers_raw = isset( $post['answers'] ) ? json_decode( (string) $post['answers'], true ) : null;
	if ( ! is_array( $answers_raw ) ) {
		$fail( ccs_form_message( 'failed' ) );
	}
	$saved_post = $_POST;
	$_POST      = wp_slash( $answers_raw );
	$answers    = ccs_care_finder_answers();
	$conds      = ccs_care_finder_condition_items();
	$_POST      = $saved_post;
	$match      = ccs_care_finder_match_items( $conds );
	$services   = ccs_care_finder_services( $answers, $match['services'] );
	if ( ! $services || '' !== ccs_care_finder_exit( $answers ) ) {
		$fail( ccs_form_message( 'failed' ) );
	}
	$estimate = ccs_care_finder_estimate( $answers );
	$notes    = ccs_care_finder_notes( $answers );

	$mailer = class_exists( 'CCS_Email_Notifications' ) ? CCS_Email_Notifications::$instance : null;
	if ( ! $mailer ) {
		$fail( ccs_form_message( 'failed' ) );
	}

	$days  = isset( $answers['soon'] ) && 'days' === $answers['soon'];
	$built = ccs_finder_email_build( $first, $services, $estimate, $notes, $keep, '', $days );
	$unsub = '';
	// With consent the enquiry is kept first, so the email can carry its
	// own unsubscribe link (client, 22 Dec 2026).
	if ( $keep ) {
		$kept = ccs_finder_email_keep( $first . ' ' . $last, $email, $phone, $built['summary'], $mailer, ccs_finder_followup_plan( $first, $answers, $services ) );
		if ( $kept ) {
			$unsub = ccs_finder_unsubscribe_url( $kept, $email );
			$built = ccs_finder_email_build( $first, $services, $estimate, $notes, $keep, $unsub, $days );
		}
	}
	// Replies go to the office inbox, as the follow-ups' do.
	$reply = function_exists( 'ccs_contact_email' ) ? ccs_contact_email() : '';
	if ( ! $mailer->send_document( array( $email ), $built['subject'], $built['html'], $built['plain'], $reply, $unsub ) ) {
		$fail( ccs_form_message( 'failed' ) );
	}

	wp_send_json_success(
		array(
			/* translators: %s: email address. */
			'message' => sprintf( __( 'Sent to %s. It usually arrives within a minute or two.', 'ccs-wp-theme' ), $email ),
		)
	);
}

/**
 * Blank characters after the hidden preview line, so inboxes don't fill the
 * space left over with the start of the email ("Hi Sam, Here are...").
 *
 * @return string
 */
function ccs_finder_email_preview_pad() {
	return str_repeat( '&#847;&zwnj;&nbsp;', 60 );
}

/**
 * The email itself, laid out like the result page (client, 10 Dec 2026:
 * "make the email itself look as good as the page"): the logo on the lilac
 * ground, a white card that opens with the answer (the care and the weekly
 * figure in one heading, the figure in plum over a mint line), the care as
 * rows that link to their pages, the estimate on a tint panel with its
 * working, the notes, a mint panel with Book a free consultation and the
 * slower way, then the sign-off and a PS. Built from tables with inline
 * styles, because that is what email programs read; Lora from our own
 * site where the email program loads fonts (never from Google, which would
 * see each opening), Georgia otherwise. No icons: SVG is stripped by most inboxes.
 *
 * @param string                   $first    First name.
 * @param WP_Post[]                $services Matched services.
 * @param array<string,mixed>|null $estimate From ccs_care_finder_estimate().
 * @param string[]                 $notes    From ccs_care_finder_notes().
 * @param bool                     $keep     Whether they agreed to be contacted.
 * @param string                   $unsubscribe Unsubscribe address, when they agreed to be contacted.
 * @param bool                     $days     Whether care is needed within days.
 * @return array{subject:string, html:string, plain:string, summary:string}
 */
function ccs_finder_email_build( $first, array $services, $estimate, array $notes, $keep = false, $unsubscribe = '', $days = false ) {
	$c = array(
		'plum'  => '#564298',
		'ink'   => '#2B2347',
		'soft'  => '#5B5670',
		'line'  => '#E4E0EE',
		'tint'  => '#F1EFF7',
		'mint'  => '#E3F4F1',
		'mintd' => '#A8DDD4',
	);
	$serif   = "'Lora',Georgia,'Times New Roman',serif";
	$sans    = "'Open Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif";
	$contact = ccs_get_contact_info();
	$phone   = trim( (string) $contact['phone'] );
	$tel     = (string) $contact['phone_link'];
	$book    = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'contact-us' ) : home_url( '/contact-us/' );
	$finder  = function_exists( 'ccs_care_finder_url' ) ? ccs_care_finder_url() : home_url( '/' );
	$costs   = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'costs-and-funding' ) : home_url( '/' );
	$sign    = ccs_finder_email_signoff();
	$site    = get_bloginfo( 'name' );
	$logo    = get_template_directory_uri() . '/assets/images/brand/ccs-logo-long.png';
	$rough   = __( 'This is a rough guide. We’ll work out the real figure with you after a free consultation.', 'ccs-wp-theme' );
	$health  = __( 'Care for health needs is worked out with you, so there’s no figure here. Continuing Healthcare (CHC) may pay for it, and we can help you check.', 'ccs-wp-theme' );

	// The answer, as on the page: the first care and the weekly figure.
	$first_care = get_the_title( $services[0] );
	$rest       = array_map( 'get_the_title', array_slice( $services, 1 ) );
	$also       = '';
	if ( $rest ) {
		$last = array_pop( $rest );
		/* translators: %s: other kinds of care, as a list. */
		$also = sprintf( __( 'With %s alongside.', 'ccs-wp-theme' ), ( $rest ? implode( ', ', $rest ) . ' ' . __( 'and', 'ccs-wp-theme' ) . ' ' : '' ) . $last );
	}
	$total = ( $estimate && ! $estimate['health'] && ! empty( $estimate['total'] ) ) ? $estimate['total'] : '';
	if ( '' !== $total ) {
		/* translators: 1: care type, 2: weekly estimate. */
		$subject   = sprintf( __( 'Your results: %1$s, around %2$s a week', 'ccs-wp-theme' ), $first_care, $total );
		/* translators: 1: care type, 2: weekly range. */
		$head_html = sprintf( esc_html__( '%1$s, around %2$s', 'ccs-wp-theme' ), esc_html( $first_care ), '<span style="white-space:nowrap;"><span style="color:' . $c['plum'] . ';border-bottom:3px solid ' . $c['mintd'] . ';">' . esc_html( $total ) . '</span> ' . esc_html__( 'a week', 'ccs-wp-theme' ) . '</span>' );
		/* translators: 1: care type, 2: weekly range. */
		$head_text = sprintf( __( '%1$s, around %2$s a week', 'ccs-wp-theme' ), $first_care, $total );
		$lede      = trim( $also . ' ' . $rough );
	} else {
		/* translators: %s: care type. */
		$subject   = sprintf( __( 'Your results: %s may fit', 'ccs-wp-theme' ), $first_care );
		/* translators: %s: care type. */
		$head_text = sprintf( __( '%s may fit', 'ccs-wp-theme' ), $first_care );
		$head_html = esc_html( $head_text );
		$lede      = trim( $also . ' ' . ( $estimate && $estimate['health'] ? $health : __( 'This is somewhere to start. A free consultation is where we work out the mix.', 'ccs-wp-theme' ) ) );
	}

	// Care needed within days: say what the page says first, that we can't
	// start that soon and who can help, instead of leading with a price and
	// a booking button (review, 22 Dec 2026).
	if ( $days ) {
		$subject   = __( 'Your results from Finding what fits', 'ccs-wp-theme' );
		$head_text = __( 'Care that may fit', 'ccs-wp-theme' );
		$head_html = esc_html( $head_text );
		$lede      = __( 'We match each person with carers they’ll get on with. That takes time, so we can’t start care within days. If help is needed that soon, ask your council’s adult social care team. For someone in hospital, ask the ward about the discharge team. If someone is at risk of harm, call 999. If care can wait a little longer, this is what may fit.', 'ccs-wp-theme' );
	}

	$p  = static function ( $text, $extra = '' ) use ( $c, $sans ) {
		return '<p style="margin:0 0 16px;font-family:' . $sans . ';font-size:16px;line-height:1.65;color:' . $c['soft'] . ';' . $extra . '">' . $text . '</p>';
	};
	$h2 = static function ( $text ) use ( $c, $serif ) {
		return '<h2 style="margin:0 0 12px;font-family:' . $serif . ';font-size:20px;line-height:1.3;font-weight:500;color:' . $c['ink'] . ';">' . esc_html( $text ) . '</h2>';
	};

	$body  = $p( esc_html( sprintf( /* translators: %s: first name. */ __( 'Hi %s,', 'ccs-wp-theme' ), $first ) ), 'color:' . $c['ink'] . ';' );
	$body .= $p( esc_html__( 'Here are your results from Finding what fits, kept for you to come back to or share with family.', 'ccs-wp-theme' ), 'margin-bottom:28px;' );
	$body .= '<h1 style="margin:0 0 14px;font-family:' . $serif . ';font-size:28px;line-height:1.3;font-weight:500;color:' . $c['ink'] . ';">' . $head_html . '</h1>';
	$body .= $p( esc_html( $lede ), 'margin-bottom:24px;' );
	// The one action, straight under the answer (client, 22 Dec 2026, after
	// email layout references: the call to action near the top). The mint
	// panel at the end keeps it for anyone who reads to the bottom.
	$body .= $days ? '' : '<table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 28px;"><tr><td style="border-radius:999px;background:' . $c['plum'] . ';mso-padding-alt:14px 26px;">'
		. '<a href="' . esc_url( $book ) . '" style="display:inline-block;padding:14px 26px;font-family:' . $sans . ';font-size:16px;font-weight:700;color:#ffffff;text-decoration:none;border-radius:999px;">' . esc_html__( 'Book a free consultation', 'ccs-wp-theme' ) . '</a></td></tr></table>';

	// The care: one bordered row each, the name a link to its page.
	$summary = array();
	foreach ( $services as $service ) {
		$name      = get_the_title( $service );
		$line      = has_excerpt( $service ) ? wp_strip_all_tags( get_the_excerpt( $service ) ) : '';
		$url       = get_permalink( $service );
		$summary[] = $name;
		$body     .= '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 10px;border:1px solid ' . $c['line'] . ';border-radius:12px;border-collapse:separate;">'
			. '<tr><td style="padding:16px 18px;">'
			. '<a href="' . esc_url( $url ) . '" style="font-family:' . $serif . ';font-size:19px;line-height:1.3;color:' . $c['plum'] . ';text-decoration:none;">' . esc_html( $name ) . '</a>'
			. ( '' !== $line ? '<p style="margin:6px 0 8px;font-family:' . $sans . ';font-size:16px;line-height:1.55;color:' . $c['soft'] . ';">' . esc_html( $line ) . '</p>' : '' )
			. '<a href="' . esc_url( $url ) . '" style="font-family:' . $sans . ';font-size:16px;font-weight:600;color:' . $c['plum'] . ';">' . esc_html( sprintf( /* translators: %s: care type. */ __( 'About %s', 'ccs-wp-theme' ), strtolower( $name ) ) ) . '</a>'
			. '</td></tr></table>';
	}

	// The estimate, on a tint panel with its working.
	if ( $estimate && ! $estimate['health'] && $estimate['lines'] ) {
		$body .= '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:22px 0 0;background:' . $c['tint'] . ';border-radius:12px;border-collapse:separate;"><tr><td style="padding:20px 22px;">';
		$body .= $h2( __( 'What it may cost each week', 'ccs-wp-theme' ) );
		$body .= '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 14px;">';
		// On a phone the figure drops under its label (.ccs-row): side by side, a long label was squeezed to a word a line.
		foreach ( $estimate['lines'] as $k => $row ) {
			$top       = $k ? 'border-top:1px solid ' . $c['line'] . ';' : '';
			$body     .= '<tr><td class="ccs-row" style="padding:10px 12px 10px 0;' . $top . 'font-family:' . $sans . ';font-size:16px;line-height:1.4;color:' . $c['ink'] . ';">' . esc_html( $row[0] ) . '</td>'
				. '<td class="ccs-row ccs-row--fig" align="right" style="padding:10px 0;' . $top . 'font-family:' . $serif . ';font-size:18px;color:' . $c['plum'] . ';white-space:nowrap;">' . esc_html( $row[1] ) . '</td></tr>';
			$summary[] = $row[0] . ': ' . $row[1];
		}
		$body .= '</table>';
		$body .= '<p style="margin:0 0 10px;font-family:' . $sans . ';font-size:16px;line-height:1.6;color:' . $c['soft'] . ';"><strong style="color:' . $c['ink'] . ';">' . esc_html__( 'How we worked it out:', 'ccs-wp-theme' ) . '</strong> ' . esc_html( implode( ' ', $estimate['working'] ) ) . '</p>';
		$body .= '<p style="margin:0;font-family:' . $sans . ';font-size:16px;line-height:1.6;color:' . $c['soft'] . ';">' . ( $days ? esc_html( $rough ) . ' ' : '' ) . '<a href="' . esc_url( $costs ) . '" style="color:' . $c['plum'] . ';">' . esc_html__( 'See all our rates', 'ccs-wp-theme' ) . '</a></p>';
		$body .= '</td></tr></table>';
	}

	if ( $notes ) {
		$body .= '<div style="margin:28px 0 0;">' . $h2( __( 'Worth knowing', 'ccs-wp-theme' ) );
		foreach ( $notes as $note ) {
			$body .= $p( esc_html( $note ), 'font-size:16px;' );
		}
		$body .= '</div>';
	}

	// The two-speed close, on mint: book now, or take your time.
	$body .= '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:24px 0 0;background:' . $c['mint'] . ';border-radius:12px;border-collapse:separate;"><tr><td style="padding:22px 22px 24px;">';
	$body .= $h2( __( 'When you’re ready', 'ccs-wp-theme' ) );
	$body .= $p( esc_html__( 'A first conversation is free, takes about twenty minutes, and there’s nothing to sign.', 'ccs-wp-theme' ), 'color:' . $c['ink'] . ';' );
	$body .= '<table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 16px;"><tr><td style="border-radius:999px;background:' . $c['plum'] . ';mso-padding-alt:14px 26px;">'
		. '<a href="' . esc_url( $book ) . '" style="display:inline-block;padding:14px 26px;font-family:' . $sans . ';font-size:16px;font-weight:700;color:#ffffff;text-decoration:none;border-radius:999px;">' . esc_html__( 'Book a free consultation', 'ccs-wp-theme' ) . '</a></td></tr></table>';
	$body .= '<p style="margin:0;font-family:' . $sans . ';font-size:16px;line-height:1.6;color:' . $c['soft'] . ';">' . esc_html__( 'Rather take your time? That’s fine. Your results are here whenever you need them, and you can', 'ccs-wp-theme' ) . ' <a href="' . esc_url( $finder ) . '" style="color:' . $c['plum'] . ';">' . esc_html__( 'run Finding what fits again', 'ccs-wp-theme' ) . '</a> ' . esc_html__( 'if things change.', 'ccs-wp-theme' ) . '</p>';
	$body .= '</td></tr></table>';

	// Sign-off and PS.
	$body .= '<p style="margin:28px 0 0;font-family:' . $sans . ';font-size:16px;line-height:1.6;color:' . $c['ink'] . ';">' . esc_html__( 'Best wishes,', 'ccs-wp-theme' ) . '</p>';
	$body .= '<p style="margin:6px 0 0;font-family:' . $serif . ';font-size:19px;color:' . $c['ink'] . ';">' . esc_html( $sign[0] ) . '</p>';
	$body .= '<p style="margin:2px 0 0;font-family:' . $sans . ';font-size:16px;line-height:1.5;color:' . $c['soft'] . ';">' . esc_html( trim( $sign[1] . ( '' !== $sign[1] ? ', ' : '' ) . $site ) ) . '</p>';
	$ps = '';
	if ( '' !== $phone ) {
		/* translators: %s: phone number. */
		$ps    = sprintf( __( 'P.S. If it’s easier to talk it through, call us on %s.', 'ccs-wp-theme' ), $phone );
		$body .= '<p style="margin:22px 0 0;padding-top:18px;border-top:1px solid ' . $c['line'] . ';font-family:' . $sans . ';font-size:16px;line-height:1.6;color:' . $c['soft'] . ';">' . esc_html__( 'P.S. If it’s easier to talk it through, call us on', 'ccs-wp-theme' ) . ' <a href="' . esc_url( $tel ) . '" style="color:' . $c['plum'] . ';font-weight:600;white-space:nowrap;">' . esc_html( $phone ) . '</a>.</p>';
	}

	$why = $keep
		? __( 'You asked for your results on our website and said we could get in touch about home care.', 'ccs-wp-theme' )
		: __( 'You asked for your results on our website. We haven’t kept your details or added you to any list.', 'ccs-wp-theme' );

	// The footer (client, 22 Dec 2026): the office address, the social
	// links set in the Customizer (text, not icons: inboxes strip SVG), and
	// an unsubscribe link for anyone who agreed to be contacted.
	$address = implode( ', ', array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) get_theme_mod( 'ccs_contact_address', "The Maidstone Studios, New Cut Road\nMaidstone, Kent ME14 5NZ" ) ) ) ) ) );
	$social  = array_filter(
		array(
			'Facebook' => (string) get_theme_mod( 'ccs_facebook_url', '' ),
			'LinkedIn' => (string) get_theme_mod( 'ccs_linkedin_url', '' ),
		)
	);
	$foot_a  = 'color:' . $c['soft'] . ';';
	$foot    = esc_html( $site ) . ( '' !== $phone ? ' · <a href="' . esc_url( $tel ) . '" style="' . $foot_a . '">' . esc_html( $phone ) . '</a>' : '' ) . ' · <a href="' . esc_url( home_url( '/' ) ) . '" style="' . $foot_a . '">' . esc_html( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) . '</a>';
	if ( '' !== $address ) {
		$foot .= '<br>' . esc_html( $address );
	}
	if ( $social ) {
		$links = array();
		foreach ( $social as $net => $href ) {
			$links[] = '<a href="' . esc_url( $href ) . '" style="' . $foot_a . '">' . esc_html( $net ) . '</a>';
		}
		$foot .= '<br>' . implode( ' · ', $links );
	}
	$foot .= '<br><br>' . esc_html( $why );
	if ( $keep && '' !== $unsubscribe ) {
		$foot .= ' <a href="' . esc_url( $unsubscribe ) . '" style="' . $foot_a . '">' . esc_html__( 'Don’t want any more emails? Unsubscribe', 'ccs-wp-theme' ) . '</a>';
	}

	// Adds to the subject beside it in the inbox, rather than repeating it.
	$preview = '' !== $total && ! $days
		? __( 'How we worked it out, and what to do next.', 'ccs-wp-theme' )
		: __( 'What it covers, and what to do next.', 'ccs-wp-theme' );

	$html = '<!DOCTYPE html><html lang="en-GB"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light"><title>' . esc_html( $subject ) . '</title>'
		. '<style>@font-face{font-family:Lora;font-weight:400 700;src:url(' . esc_url( get_template_directory_uri() . '/assets/fonts/lora-latin.woff2' ) . ') format("woff2")}@media (max-width:620px){.ccs-card{padding:26px 20px !important}.ccs-h1{font-size:24px !important}.ccs-row{display:block !important;padding:10px 0 0 !important}.ccs-row--fig{text-align:left !important;border-top:0 !important;padding:2px 0 10px !important}}</style></head>'
		. '<body style="margin:0;padding:0;background:' . $c['tint'] . ';">'
		// The preview line inboxes show beside the subject.
		. '<div style="display:none;max-height:0;overflow:hidden;">' . esc_html( $preview ) . ccs_finder_email_preview_pad() . '</div>'
		. '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:' . $c['tint'] . ';"><tr><td align="center" style="padding:28px 12px 36px;">'
		. '<!--[if mso]><table width="600" cellpadding="0" cellspacing="0"><tr><td><![endif]-->'
		. '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;">'
		. '<tr><td style="padding:0 4px 20px;"><a href="' . esc_url( home_url( '/' ) ) . '"><img src="' . esc_url( $logo ) . '" width="190" height="32" alt="' . esc_attr( $site ) . '" style="display:block;width:190px;height:auto;border:0;"></a></td></tr>'
		. '<tr><td class="ccs-card" style="padding:36px 36px 32px;background:#ffffff;border-radius:16px;">' . str_replace( '<h1 style=', '<h1 class="ccs-h1" style=', $body ) . '</td></tr>'
		. '<tr><td style="padding:22px 8px 0;font-family:' . $sans . ';font-size:16px;line-height:1.6;color:' . $c['soft'] . ';text-align:center;">'
		. $foot
		. '</td></tr></table>'
		. '<!--[if mso]></td></tr></table><![endif]-->'
		. '</td></tr></table></body></html>';

	// Plain text, in the same order.
	$plain  = sprintf( /* translators: %s: first name. */ __( 'Hi %s,', 'ccs-wp-theme' ), $first ) . "\n\n";
	$plain .= __( 'Here are your results from Finding what fits, kept for you to come back to or share with family.', 'ccs-wp-theme' ) . "\n\n";
	$plain .= $head_text . "\n" . $lede . "\n\n";
	foreach ( $services as $service ) {
		$plain .= '- ' . get_the_title( $service ) . ( has_excerpt( $service ) ? ': ' . wp_strip_all_tags( get_the_excerpt( $service ) ) : '' ) . "\n  " . get_permalink( $service ) . "\n";
	}
	if ( $estimate && ! $estimate['health'] && $estimate['lines'] ) {
		$plain .= "\n" . strtoupper( __( 'What it may cost each week', 'ccs-wp-theme' ) ) . "\n";
		foreach ( $estimate['lines'] as $row ) {
			$plain .= $row[0] . ': ' . $row[1] . "\n";
		}
		$plain .= __( 'How we worked it out:', 'ccs-wp-theme' ) . ' ' . implode( ' ', $estimate['working'] ) . "\n" . ( $days ? $rough . "\n" : '' ) . __( 'See all our rates:', 'ccs-wp-theme' ) . ' ' . $costs . "\n";
	}
	if ( $notes ) {
		$plain .= "\n" . strtoupper( __( 'Worth knowing', 'ccs-wp-theme' ) ) . "\n" . implode( "\n", $notes ) . "\n";
	}
	$plain .= "\n" . strtoupper( __( 'When you’re ready', 'ccs-wp-theme' ) ) . "\n" . __( 'A first conversation is free, takes about twenty minutes, and there’s nothing to sign.', 'ccs-wp-theme' ) . "\n" . __( 'Book a free consultation:', 'ccs-wp-theme' ) . ' ' . $book . "\n";
	$plain .= __( 'Rather take your time? That’s fine. You can run Finding what fits again if things change:', 'ccs-wp-theme' ) . ' ' . $finder . "\n\n";
	$plain .= __( 'Best wishes,', 'ccs-wp-theme' ) . "\n" . $sign[0] . "\n" . trim( $sign[1] . ( '' !== $sign[1] ? ', ' : '' ) . $site ) . "\n";
	if ( '' !== $ps ) {
		$plain .= "\n" . $ps . "\n";
	}
	$plain .= "\n--\n" . $site . ( '' !== $phone ? ' · ' . $phone : '' ) . "\n" . ( '' !== $address ? $address . "\n" : '' );
	foreach ( $social as $net => $href ) {
		$plain .= $net . ': ' . $href . "\n";
	}
	$plain .= "\n" . $why . "\n";
	if ( $keep && '' !== $unsubscribe ) {
		$plain .= __( 'Unsubscribe:', 'ccs-wp-theme' ) . ' ' . $unsubscribe . "\n";
	}

	return array(
		'subject' => $subject,
		'html'    => $html,
		'plain'   => $plain,
		'summary' => implode( "\n", $summary ),
	);
}

/**
 * Keep the details as an enquiry, only when the visitor agreed to be
 * contacted, and tell the office.
 *
 * @param string                  $name    Full name.
 * @param string                  $email   Email.
 * @param string                  $phone   Phone, may be empty.
 * @param string                  $summary The result, one item a line.
 * @param CCS_Email_Notifications $mailer  The mailer.
 * @param array<string,string>    $plan    What the follow-ups need (ccs_finder_followup_plan()).
 * @return int The enquiry's ID, or 0 if it could not be kept.
 */
function ccs_finder_email_keep( $name, $email, $phone, $summary, $mailer, array $plan = array() ) {
	$post_id = wp_insert_post(
		array(
			'post_type'   => 'enquiry',
			/* translators: 1: name, 2: date. */
			'post_title'  => sprintf( __( 'Finding what fits: %1$s – %2$s', 'ccs-wp-theme' ), $name, gmdate( 'Y-m-d H:i' ) ),
			'post_status' => 'private',
			'post_author' => 1,
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		return 0;
	}
	update_post_meta( $post_id, 'enquiry_name', $name );
	update_post_meta( $post_id, 'enquiry_email', $email );
	update_post_meta( $post_id, 'enquiry_phone', $phone );
	update_post_meta( $post_id, 'enquiry_source', 'finding_what_fits' );
	update_post_meta( $post_id, 'enquiry_message', __( 'Used Finding what fits, was emailed the results and agreed to be contacted about home care.', 'ccs-wp-theme' ) . "\n\n" . $summary );
	update_post_meta( $post_id, 'enquiry_status', 'new' );
	update_post_meta( $post_id, 'enquiry_followup_consent', gmdate( 'c' ) );
	foreach ( $plan as $key => $value ) {
		update_post_meta( $post_id, 'ccs_followup_' . $key, $value );
	}
	$mailer->notify_office( $post_id );
	return (int) $post_id;
}

/**
 * The secret that proves an unsubscribe link came from our email.
 *
 * @param int    $id    Enquiry ID.
 * @param string $email The address it was sent to.
 * @return string
 */
function ccs_finder_unsubscribe_token( $id, $email ) {
	return substr( hash_hmac( 'sha256', (int) $id . '|' . strtolower( (string) $email ), wp_salt( 'auth' ) ), 0, 24 );
}

/**
 * The unsubscribe address for one enquiry.
 *
 * @param int    $id    Enquiry ID.
 * @param string $email The address it was sent to.
 * @return string
 */
function ccs_finder_unsubscribe_url( $id, $email ) {
	return add_query_arg(
		array(
			'ccs_unsubscribe' => (int) $id,
			't'               => ccs_finder_unsubscribe_token( $id, $email ),
		),
		home_url( '/' )
	);
}

/**
 * Following an unsubscribe link: withdraw the consent to be contacted, note
 * when, and say so plainly. The enquiry itself stays, so the office still
 * sees what was asked. A link that doesn't check out changes nothing and
 * says the same thing, so it can't be used to learn who has enquired.
 *
 * @return void
 */
function ccs_finder_unsubscribe_handle() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- the token is the check.
	if ( ! isset( $_GET['ccs_unsubscribe'], $_GET['t'] ) ) {
		return;
	}
	$id    = absint( $_GET['ccs_unsubscribe'] );
	$token = sanitize_text_field( wp_unslash( (string) $_GET['t'] ) );
	// phpcs:enable
	$email = $id && 'enquiry' === get_post_type( $id ) ? (string) get_post_meta( $id, 'enquiry_email', true ) : '';
	if ( '' !== $email && hash_equals( ccs_finder_unsubscribe_token( $id, $email ), $token ) ) {
		if ( ! get_post_meta( $id, 'enquiry_unsubscribed', true ) ) {
			delete_post_meta( $id, 'enquiry_followup_consent' );
			update_post_meta( $id, 'enquiry_unsubscribed', gmdate( 'c' ) );
			// In the notes, so the office sees it on the enquiry.
			$notes = trim( (string) get_post_meta( $id, 'enquiry_notes', true ) );
			/* translators: %s: date. */
			$line  = sprintf( __( 'Unsubscribed from emails on %s. Please don’t send them anything more by email.', 'ccs-wp-theme' ), wp_date( 'j F Y' ) );
			update_post_meta( $id, 'enquiry_notes', '' !== $notes ? $notes . "\n\n" . $line : $line );
		}
	}
	nocache_headers();
	wp_die(
		'<h1>' . esc_html__( 'You’re unsubscribed', 'ccs-wp-theme' ) . '</h1><p>' . esc_html__( 'We won’t email you again about your Finding what fits results. The email you already have is yours to keep.', 'ccs-wp-theme' ) . '</p><p><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Back to our website', 'ccs-wp-theme' ) . '</a></p>',
		esc_html__( 'You’re unsubscribed', 'ccs-wp-theme' ),
		array( 'response' => 200 )
	);
}
add_action( 'template_redirect', 'ccs_finder_unsubscribe_handle', 1 );
