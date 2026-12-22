<?php
/**
 * Finding what fits: follow-up emails (client, 22 Dec 2026).
 *
 * ON HOLD (client, 22 Dec 2026): nothing here sends. To start them, set
 * CCS_FOLLOWUPS_ON to true. The results email people ask for is separate
 * and still goes.
 *
 * Three short, plain emails after the results email, only for people who
 * ticked "It's OK for Continuity of Care Services to get in touch about home
 * care". Copy approved from docs/drafts/2026-12-finder-followups.md.
 *
 * - Email 1, "any questions?", a note from a named person.
 * - Email 2, one guide that fits their answers: CHC funding for health
 *   needs, after a hospital stay, a break for a family carer, or what
 *   happens at a free consultation.
 * - Email 3, the last one, saying so.
 *
 * Days 3, 10 and 21 after they asked; 7, 30 and 60 when they're planning
 * ahead. Never when care is needed within days (we can't take that on) or someone
 * has a life-limiting illness (an automatic email could land at a terrible time).
 *
 * The series stops for good, with a line in the enquiry's notes, when they
 * unsubscribe, when the office moves the enquiry on from "new" (contacted,
 * won, lost), or when they get in touch another way (another enquiry from
 * the same address). Replies go to the office inbox. Nothing is tracked:
 * no open pixels, no link tracking.
 *
 * Sent by an hourly check, between 9am and 6pm UK time, one email per
 * person per check and never two within two days of each other, so a site
 * that was down for a while doesn't send a burst.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const CCS_FOLLOWUP_HOOK = 'ccs_finder_followups_run';
const CCS_FOLLOWUPS_ON  = false;

/**
 * Whether the follow-up emails are switched on.
 *
 * @return bool
 */
function ccs_finder_followups_enabled() {
	/**
	 * Turn the follow-up emails on or off without touching this file.
	 *
	 * @param bool $enabled Default CCS_FOLLOWUPS_ON.
	 */
	return (bool) apply_filters( 'ccs_finder_followups_enabled', CCS_FOLLOWUPS_ON );
}

/**
 * What the follow-ups need, worked out once from the result when someone
 * agrees to be contacted. Saved on the enquiry as ccs_followup_* meta.
 *
 * @param string                         $first    Their first name.
 * @param array<string, string|string[]> $answers  From ccs_care_finder_answers().
 * @param WP_Post[]                      $services The care that fits.
 * @return array<string, string>
 */
function ccs_finder_followup_plan( $first, array $answers, array $services ) {
	$why   = isset( $answers['why'] ) ? (string) $answers['why'] : '';
	$who   = isset( $answers['who'] ) ? (string) $answers['who'] : '';
	$extra = isset( $answers['extra'] ) ? (array) $answers['extra'] : array();
	$soon  = isset( $answers['soon'] ) ? (string) $answers['soon'] : '';

	// Within days or a life-limiting illness: no automatic emails. Nor for
	// anyone who asks while they're on hold: switching them on later must not
	// send "you recently used" to someone from weeks ago.
	$skip = ! ccs_finder_followups_enabled() || 'days' === $soon || in_array( 'end', $extra, true ) || 'end' === $why;

	if ( 'child' !== $who && array_intersect( $extra, array( 'equip', 'nurse' ) ) ) {
		$guide = 'health';
	} elseif ( 'hospital' === $why ) {
		$guide = 'hospital';
	} elseif ( 'carer' === $why && 'me' !== $who ) {
		// "Me" with a carer who needs a break is the person being looked after,
		// and this guide is written to the one doing the looking after.
		$guide = 'carer';
	} else {
		$guide = 'start';
	}

	return array(
		'first' => (string) $first,
		'care'  => $services ? get_the_title( $services[0] ) : '',
		'guide' => $guide,
		'pace'  => 'planning' === $why ? 'slow' : 'normal',
		'skip'  => $skip ? '1' : '0',
		'sent'  => '0',
	);
}

/**
 * Days after the enquiry for each email.
 *
 * @param string $pace 'normal' or 'slow'.
 * @return int[]
 */
function ccs_finder_followup_days( $pace ) {
	return 'slow' === $pace ? array( 7, 30, 60 ) : array( 3, 10, 21 );
}

/**
 * Add a dated line to the enquiry's notes, where the office reads it.
 *
 * @param int    $id   Enquiry ID.
 * @param string $line What happened.
 * @return void
 */
function ccs_finder_followup_note( $id, $line ) {
	$notes = trim( (string) get_post_meta( $id, 'enquiry_notes', true ) );
	$line  = wp_date( 'j F Y' ) . ': ' . $line;
	update_post_meta( $id, 'enquiry_notes', '' !== $notes ? $notes . "\n\n" . $line : $line );
}

/**
 * Stop the series for good.
 *
 * @param int    $id     Enquiry ID.
 * @param string $reason For the notes.
 * @return void
 */
function ccs_finder_followup_stop( $id, $reason ) {
	update_post_meta( $id, 'ccs_followup_done', gmdate( 'c' ) );
	/* translators: %s: why the follow-up emails stopped. */
	ccs_finder_followup_note( $id, sprintf( __( 'Finding what fits follow-up emails stopped: %s', 'ccs-wp-theme' ), $reason ) );
}

/**
 * Why this enquiry's emails should stop, or '' to carry on.
 *
 * @param WP_Post $enquiry The Finding what fits enquiry.
 * @return string
 */
function ccs_finder_followup_stop_reason( WP_Post $enquiry ) {
	$id = $enquiry->ID;
	if ( ! get_post_meta( $id, 'enquiry_followup_consent', true ) || get_post_meta( $id, 'enquiry_unsubscribed', true ) ) {
		return __( 'they unsubscribed.', 'ccs-wp-theme' );
	}
	$status = (string) get_post_meta( $id, 'enquiry_status', true );
	if ( '' !== $status && 'new' !== $status ) {
		/* translators: %s: enquiry status. */
		return sprintf( __( 'the enquiry was marked "%s".', 'ccs-wp-theme' ), $status );
	}
	$email = (string) get_post_meta( $id, 'enquiry_email', true );
	if ( '' !== $email ) {
		$later = get_posts(
			array(
				'post_type'        => 'enquiry',
				'post_status'      => 'any',
				'numberposts'      => 1,
				'fields'           => 'ids',
				'exclude'          => array( $id ),
				'suppress_filters' => true,
				'date_query'       => array( array( 'after' => $enquiry->post_date_gmt, 'column' => 'post_date_gmt' ) ),
				'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- a handful of enquiries.
					array( 'key' => 'enquiry_email', 'value' => $email ),
					array( 'key' => 'enquiry_source', 'value' => 'finding_what_fits', 'compare' => '!=' ),
				),
			)
		);
		if ( $later ) {
			return __( 'they got in touch with us another way.', 'ccs-wp-theme' );
		}
	}
	return '';
}

/**
 * One follow-up email.
 *
 * @param int $id   Enquiry ID.
 * @param int $step 1, 2 or 3.
 * @return array{subject:string, html:string, plain:string}
 */
function ccs_finder_followup_build( $id, $step ) {
	$first   = (string) get_post_meta( $id, 'ccs_followup_first', true );
	$care    = (string) get_post_meta( $id, 'ccs_followup_care', true );
	$guide   = (string) get_post_meta( $id, 'ccs_followup_guide', true );
	$email   = (string) get_post_meta( $id, 'enquiry_email', true );
	$contact = ccs_get_contact_info();
	$phone   = trim( (string) $contact['phone'] );
	$address = implode( ', ', array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) get_theme_mod( 'ccs_contact_address', "The Maidstone Studios, New Cut Road\nMaidstone, Kent ME14 5NZ" ) ) ) ) ) );
	$sign    = function_exists( 'ccs_finder_email_signoff' ) ? ccs_finder_email_signoff() : array( '', '' );
	$brand   = __( 'Continuity of Care Services', 'ccs-wp-theme' );
	$url     = static function ( $slug ) {
		return function_exists( 'ccs_page_url' ) ? ccs_page_url( $slug ) : home_url( '/' . $slug . '/' );
	};
	$book    = array( __( 'book a free consultation', 'ccs-wp-theme' ), $url( 'contact-us' ) );

	// Paragraphs: [text, optional [link label, address] for {link}].
	if ( 1 === $step ) {
		$subject = sprintf( /* translators: %s: first name. */ __( 'Any questions about your results, %s?', 'ccs-wp-theme' ), $first );
		if ( '' === $first || mb_strlen( $subject ) > 50 ) {
			$subject = __( 'Any questions about your results?', 'ccs-wp-theme' );
		}
		$preview = __( 'Reply to this email and we’ll answer it.', 'ccs-wp-theme' );
		// "Recently", not "a few days ago": it goes on day 7 to people planning ahead.
		$paras   = array(
			array(
				'' !== $care
					/* translators: %s: kind of care, e.g. Personal Care. */
					? sprintf( __( 'You recently used Finding what fits on our website, and it suggested %s as a place to start.', 'ccs-wp-theme' ), mb_strtolower( $care ) )
					: __( 'You recently used Finding what fits on our website.', 'ccs-wp-theme' ),
			),
			array( __( 'You might be wondering what a normal visit looks like, or whether we could work around the help family already give.', 'ccs-wp-theme' ) ),
			array( __( 'Whatever’s on your mind, just reply to this email and someone in our office will get back to you.', 'ccs-wp-theme' ) ),
		);
	} elseif ( 2 === $step && 'health' === $guide ) {
		// Named as CHC, not "the NHS" (client's note, 18 Dec 2026).
		$subject = __( 'Could Continuing Healthcare pay for this care?', 'ccs-wp-theme' );
		$preview = __( 'CHC funding, in plain words.', 'ccs-wp-theme' );
		$paras   = array(
			array( __( 'When someone has complex health needs, Continuing Healthcare (CHC) may pay for care at home. It’s funding from the NHS, and it’s decided by an assessment, not by income or savings.', 'ccs-wp-theme' ) ),
			array( __( 'Not everyone qualifies, and the process can take time. We can help you check whether it’s worth asking for, and talk through what happens either way.', 'ccs-wp-theme' ) ),
			array( __( 'If you’d like help working out whether to ask for it, you can {link}.', 'ccs-wp-theme' ), $book ),
			array( __( 'There’s more about paying for care on our {link}.', 'ccs-wp-theme' ), array( __( 'costs and funding page', 'ccs-wp-theme' ), $url( 'costs-and-funding' ) ) ),
		);
	} elseif ( 2 === $step && 'hospital' === $guide ) {
		$subject = __( 'After a hospital stay: what’s free, what isn’t', 'ccs-wp-theme' );
		$preview = __( 'Some short-term care is free. Here’s what comes after.', 'ccs-wp-theme' );
		$paras   = array(
			array( __( 'Short-term care to help someone recover after leaving hospital is free, usually for up to 6 weeks. It’s arranged by the hospital discharge team, a GP surgery or the council, not by us.', 'ccs-wp-theme' ) ),
			array( __( 'If care is still needed afterwards, we may be able to help. It’s worth talking about before those weeks run out, so nobody is left without support when they end.', 'ccs-wp-theme' ) ),
			array( __( 'To plan what happens next, you can {link}.', 'ccs-wp-theme' ), $book ),
		);
	} elseif ( 2 === $step && 'carer' === $guide ) {
		$respite = get_page_by_path( 'respite-care', OBJECT, 'service' );
		$subject = __( 'A break for you, too', 'ccs-wp-theme' );
		$preview = __( 'Support for the person who does the looking after.', 'ccs-wp-theme' );
		$paras   = array(
			array( __( 'If you help look after someone, you can ask the council for a free carer’s assessment. It looks at what would help you.', 'ccs-wp-theme' ) ),
			array( __( 'Respite care means someone you both trust steps in, for a few hours, a day or longer, so you can rest, see friends or simply sleep.', 'ccs-wp-theme' ) ),
			array( __( 'If a break would help, you can {link}.', 'ccs-wp-theme' ), $book ),
		);
		if ( $respite instanceof WP_Post && 'publish' === $respite->post_status ) {
			$paras[] = array( __( 'There’s more about {link} on our website.', 'ccs-wp-theme' ), array( __( 'respite care', 'ccs-wp-theme' ), get_permalink( $respite ) ) );
		}
	} elseif ( 2 === $step ) {
		$subject = __( 'What happens at a free consultation', 'ccs-wp-theme' );
		$preview = __( 'Twenty minutes, free, and nothing to sign.', 'ccs-wp-theme' );
		$paras   = array(
			array( __( 'The first step is a conversation with someone in our Maidstone office. We ask what’s happening, what a normal day looks like now and what has changed.', 'ccs-wp-theme' ) ),
			array( __( 'It takes about twenty minutes and there’s nothing to sign. If we’re not the right fit, we’ll say so and point you somewhere better.', 'ccs-wp-theme' ) ),
			// As the Getting started page says (step 4).
			array( __( 'If you go ahead, we match you with a small team of carers, and you meet them before they start.', 'ccs-wp-theme' ) ),
			array( __( 'When you’re ready, you can {link}.', 'ccs-wp-theme' ), $book ),
			array( __( 'The steps after that are on our {link} page.', 'ccs-wp-theme' ), array( __( 'Getting started', 'ccs-wp-theme' ), $url( 'getting-started' ) ) ),
		);
	} else {
		$subject = __( 'Your results are here when you need them', 'ccs-wp-theme' );
		$preview = __( 'This is the last email we’ll send about them.', 'ccs-wp-theme' );
		$finder  = function_exists( 'ccs_care_finder_url' ) && ccs_care_finder_url() ? ccs_care_finder_url() : home_url( '/' );
		$paras   = array(
			array( __( 'This is the last email we’ll send about your results. Whenever you’re ready, now or months from now, they’re still in your inbox, and you can {link} if things change.', 'ccs-wp-theme' ), array( __( 'run Finding what fits again', 'ccs-wp-theme' ), $finder ) ),
			array( __( 'And if you’d rather talk to someone, you can {link}.', 'ccs-wp-theme' ), $book ),
		);
	}

	$ink   = '#2B2347';
	$soft  = '#5B5670';
	$plum  = '#564298';
	$font  = "'Open Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif";
	$p     = static function ( $inner, $color = '' ) use ( $ink, $font ) {
		return '<p style="margin:0 0 18px;font-family:' . $font . ';font-size:16px;line-height:1.65;color:' . ( '' !== $color ? $color : $ink ) . ';">' . $inner . '</p>';
	};
	$hello = sprintf( /* translators: %s: first name. */ __( 'Hi %s,', 'ccs-wp-theme' ), '' !== $first ? $first : __( 'there', 'ccs-wp-theme' ) );
	$html  = $p( esc_html( $hello ) );
	$plain = $hello . "\n\n";
	foreach ( $paras as $para ) {
		$text = $para[0];
		if ( isset( $para[1] ) ) {
			$parts  = explode( '{link}', $text, 2 );
			$html  .= $p( esc_html( $parts[0] ) . '<a href="' . esc_url( $para[1][1] ) . '" style="color:' . $plum . ';">' . esc_html( $para[1][0] ) . '</a>' . esc_html( isset( $parts[1] ) ? $parts[1] : '' ) );
			$plain .= $parts[0] . $para[1][0] . ( isset( $parts[1] ) ? $parts[1] : '' ) . ' ' . $para[1][1] . "\n\n";
		} else {
			$html  .= $p( esc_html( $text ) );
			$plain .= $text . "\n\n";
		}
	}

	/*
	 * Sign-off like a person's own email: their name, then their role and
	 * a number to ring, quieter, each on its own short line. The company
	 * name and address are in the footer below, so they aren't repeated.
	 * (Client, 22 Dec 2026: "Keelie and the team at Continuity of Care
	 * Services / 01622 809 881 · Mon–Fri 9am–5pm" on run-on lines was
	 * "ugly".)
	 */
	$name  = '' !== trim( $sign[0] ) ? trim( $sign[0] ) : __( 'The team', 'ccs-wp-theme' );
	$role  = trim( $sign[1] );
	$html .= $p( esc_html__( 'Best wishes,', 'ccs-wp-theme' ) );
	$lines = '<strong style="font-weight:600;color:' . $ink . ';">' . esc_html( $name ) . '</strong>';
	if ( '' !== $role ) {
		$lines .= '<br>' . esc_html( $role );
	}
	if ( '' !== $phone ) {
		$lines .= '<br><a href="' . esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ) . '" style="color:' . $soft . ';text-decoration:none;">' . esc_html( $phone ) . '</a>';
	}
	$html  .= '<p style="margin:0 0 18px;font-family:' . $font . ';font-size:16px;line-height:1.5;color:' . $soft . ';">' . $lines . '</p>';
	$plain .= __( 'Best wishes,', 'ccs-wp-theme' ) . "\n\n" . $name . "\n" . ( '' !== $role ? $role . "\n" : '' ) . ( '' !== $phone ? $phone . "\n" : '' );

	// Footer: who we are, where, and the way out.
	$unsub = function_exists( 'ccs_finder_unsubscribe_url' ) ? ccs_finder_unsubscribe_url( $id, $email ) : '';
	$why   = __( 'You asked for your results on our website and said we could get in touch about home care.', 'ccs-wp-theme' );
	$foot  = esc_html( $brand ) . ( '' !== $address ? '<br>' . esc_html( $address ) : '' ) . '<br><br>' . esc_html( $why );
	if ( '' !== $unsub ) {
		$foot .= ' <a href="' . esc_url( $unsub ) . '" style="color:' . $soft . ';">' . esc_html__( 'Don’t want any more emails? Unsubscribe', 'ccs-wp-theme' ) . '</a>';
	}
	$html .= '<p style="margin:32px 0 0;padding-top:18px;border-top:1px solid #E4E0EE;font-family:' . $font . ';font-size:16px;line-height:1.6;color:' . $soft . ';">' . $foot . '</p>';
	$plain .= "\n--\n" . $brand . "\n" . ( '' !== $address ? $address . "\n" : '' ) . "\n" . $why . "\n" . ( '' !== $unsub ? __( 'Unsubscribe:', 'ccs-wp-theme' ) . ' ' . $unsub . "\n" : '' );

	$doc = '<!DOCTYPE html><html lang="en-GB"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light"><title>' . esc_html( $subject ) . '</title></head>'
		. '<body style="margin:0;padding:0;background:#ffffff;">'
		. '<div style="display:none;max-height:0;overflow:hidden;">' . esc_html( $preview ) . ( function_exists( 'ccs_finder_email_preview_pad' ) ? ccs_finder_email_preview_pad() : '' ) . '</div>'
		. '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"><tr><td style="padding:28px 20px;">'
		. '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:560px;"><tr><td>' . $html . '</td></tr></table>'
		. '</td></tr></table></body></html>';

	return array(
		'subject' => $subject,
		'html'    => $doc,
		'plain'   => $plain,
	);
}

/**
 * Whether now is a reasonable time to land in someone's inbox: 9am to 6pm,
 * UK time.
 *
 * @param int $now Unix time.
 * @return bool
 */
function ccs_finder_followup_window( $now ) {
	$hour = (int) wp_date( 'G', $now, new DateTimeZone( 'Europe/London' ) );
	return $hour >= 9 && $hour < 18;
}

/**
 * The hourly check: send whatever is due.
 *
 * @param int|null $now   Unix time (tests pass one in).
 * @param bool     $force Ignore the 9am to 6pm window (tests only).
 * @return int How many emails were sent.
 */
function ccs_finder_followups_run( $now = null, $force = false ) {
	if ( ! ccs_finder_followups_enabled() ) {
		return 0;
	}
	$now = null === $now ? time() : (int) $now;
	if ( ! $force && ! ccs_finder_followup_window( $now ) ) {
		return 0;
	}
	$mailer = class_exists( 'CCS_Email_Notifications' ) ? CCS_Email_Notifications::$instance : null;
	if ( ! $mailer ) {
		return 0;
	}
	$ids = get_posts(
		array(
			'post_type'        => 'enquiry',
			'post_status'      => 'any',
			'numberposts'      => 50,
			'fields'           => 'ids',
			'orderby'          => 'date',
			'order'            => 'ASC',
			'suppress_filters' => true,
			'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- a handful of enquiries.
				array( 'key' => 'enquiry_source', 'value' => 'finding_what_fits' ),
				array( 'key' => 'ccs_followup_skip', 'value' => '0' ),
				array( 'key' => 'ccs_followup_done', 'compare' => 'NOT EXISTS' ),
			),
		)
	);
	$sent_count = 0;
	foreach ( $ids as $id ) {
		$enquiry = get_post( $id );
		if ( ! $enquiry instanceof WP_Post ) {
			continue;
		}
		$sent = (int) get_post_meta( $id, 'ccs_followup_sent', true );
		$days = ccs_finder_followup_days( (string) get_post_meta( $id, 'ccs_followup_pace', true ) );
		if ( $sent >= count( $days ) ) {
			update_post_meta( $id, 'ccs_followup_done', gmdate( 'c', $now ) );
			continue;
		}
		$due  = strtotime( $enquiry->post_date_gmt . ' UTC' ) + $days[ $sent ] * DAY_IN_SECONDS;
		$last = (int) get_post_meta( $id, 'ccs_followup_last', true );
		if ( $now < $due || ( $last && $now - $last < 2 * DAY_IN_SECONDS ) ) {
			continue;
		}
		$reason = ccs_finder_followup_stop_reason( $enquiry );
		if ( '' !== $reason ) {
			ccs_finder_followup_stop( $id, $reason );
			continue;
		}
		$email = (string) get_post_meta( $id, 'enquiry_email', true );
		if ( ! is_email( $email ) ) {
			ccs_finder_followup_stop( $id, __( 'no valid email address.', 'ccs-wp-theme' ) );
			continue;
		}
		$step  = $sent + 1;
		$built = ccs_finder_followup_build( $id, $step );
		$reply = function_exists( 'ccs_contact_email' ) ? ccs_contact_email() : '';
		$unsub = function_exists( 'ccs_finder_unsubscribe_url' ) ? ccs_finder_unsubscribe_url( $id, $email ) : '';
		if ( $mailer->send_document( array( $email ), $built['subject'], $built['html'], $built['plain'], $reply, $unsub ) ) {
			update_post_meta( $id, 'ccs_followup_sent', (string) $step );
			update_post_meta( $id, 'ccs_followup_last', (string) $now );
			/* translators: 1: email number, 2: subject. */
			ccs_finder_followup_note( $id, sprintf( __( 'Finding what fits follow-up email %1$d of 3 sent: "%2$s".', 'ccs-wp-theme' ), $step, $built['subject'] ) );
			if ( $step >= count( $days ) ) {
				update_post_meta( $id, 'ccs_followup_done', gmdate( 'c', $now ) );
			}
			++$sent_count;
		}
	}
	return $sent_count;
}
add_action( CCS_FOLLOWUP_HOOK, 'ccs_finder_followups_run', 10, 0 );

/**
 * Keep the hourly check scheduled.
 *
 * @return void
 */
function ccs_finder_followups_schedule() {
	if ( ! wp_next_scheduled( CCS_FOLLOWUP_HOOK ) ) {
		wp_schedule_event( time() + 300, 'hourly', CCS_FOLLOWUP_HOOK );
	}
}
add_action( 'init', 'ccs_finder_followups_schedule' );

/**
 * Unschedule when the theme is switched away from.
 *
 * @return void
 */
function ccs_finder_followups_unschedule() {
	wp_clear_scheduled_hook( CCS_FOLLOWUP_HOOK );
}
add_action( 'switch_theme', 'ccs_finder_followups_unschedule' );
