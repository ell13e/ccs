<?php
/**
 * Template Name: Which Care
 *
 * The questions in one form card (rule 1: a form is its own thing). They
 * form a tree (inc/care-finder.php): who, what prompted this, a normal
 * week, nights, a clinical layer and an optional condition search,
 * then, once answered, the matching services as the site's usual service
 * cards. The result has one filled button, "Book a free consultation"
 * (9 Dec 2026, see the note at the foot of the result), and a quiet "Print
 * or save" link (client picked the sketch, 2 Dec 2026). The result needs no script; the
 * print link does, and stays hidden without one. See inc/care-finder.php.
 * Since 7 Dec 2026 the result is the last screen of the card itself.
 * With script the questions show one at a time (inner-pages.js, block 6).
 *
 * With the script, the three choice questions each need an answer before
 * Next (each offers a "not sure" or covers everyone); the typed condition is
 * optional. Without it the server still accepts any mix: whatever is
 * answered narrows the suggestion, and nothing answered shows the
 * consultation, since "we don't know" is exactly what that call is for.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$ccs_cf_q        = ccs_care_finder_questions();
$ccs_cf_answers  = ccs_care_finder_answers();
// phpcs:ignore WordPress.Security.NonceVerification.Missing -- read-only form, nothing is stored.
$ccs_cf_sent     = isset( $_POST['found'] );
$ccs_cf_conds    = $ccs_cf_sent ? ccs_care_finder_condition_items() : array();
$ccs_cf_cond     = implode( ', ', $ccs_cf_conds );
$ccs_cf_match    = ccs_care_finder_match_items( $ccs_cf_conds );
$ccs_cf_services = $ccs_cf_sent ? ccs_care_finder_services( $ccs_cf_answers, $ccs_cf_match['services'] ) : array();
$ccs_cf_reasons  = $ccs_cf_services ? ccs_care_finder_reasons( $ccs_cf_answers, $ccs_cf_conds ) : array();
// Something typed that matched nothing: never a "no", an invitation to talk.
$ccs_cf_unknown  = $ccs_cf_match['unknown'];
$ccs_cf_cond_q   = __( 'Has a condition been diagnosed?', 'ccs-wp-theme' );
$ccs_cf_who      = isset( $ccs_cf_answers['who'] ) ? $ccs_cf_answers['who'] : '';
$ccs_cf_why      = 'pro' === $ccs_cf_who || ! isset( $ccs_cf_answers['why'] ) ? '' : $ccs_cf_answers['why'];
$ccs_cf_child    = $ccs_cf_sent && 'child' === $ccs_cf_who;
$ccs_cf_contact  = ccs_get_contact_info();
$ccs_cf_phone    = trim( (string) $ccs_cf_contact['phone'] );
$ccs_cf_hours    = trim( (string) get_theme_mod( 'ccs_office_hours', 'Mon–Fri 9am–5pm' ) );
/*
 * Routes that end early, each with a result of its own (client's plan, 7
 * Dec 2026): a professional, switching provider, an emergency, end of life,
 * and somewhere we do not reach. '' is the usual result.
 */
$ccs_cf_exit     = $ccs_cf_sent ? ccs_care_finder_exit( $ccs_cf_answers ) : '';
// Care needed within days gets an honest line about matching, not speed.
$ccs_cf_crisis   = $ccs_cf_sent && '' === $ccs_cf_exit && isset( $ccs_cf_answers['soon'] ) && 'days' === $ccs_cf_answers['soon'];
if ( in_array( $ccs_cf_exit, array( 'pro', 'switch', 'urgent', 'end', 'out' ), true ) ) {
	$ccs_cf_services = array();
}
$ccs_cf_notes    = $ccs_cf_sent && '' === $ccs_cf_exit ? ccs_care_finder_notes( $ccs_cf_answers ) : array();
// The weekly estimate and the email box: the usual result only (client, 10 Dec 2026, her campaign).
$ccs_cf_estimate = $ccs_cf_sent && '' === $ccs_cf_exit && $ccs_cf_services ? ccs_care_finder_estimate( $ccs_cf_answers ) : null;
?>

<main id="main" class="site-main site-main--care-finder" role="main">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/page-header' );
		?>

		<section class="ccs-section care-finder" aria-label="<?php esc_attr_e( 'Questions', 'ccs-wp-theme' ); ?>">
			<div class="container">
				<?php if ( $ccs_cf_sent ) : ?>
			<?php
			/*
			 * The result is a screen of the questionnaire, not a section
			 * further down the page (client, 7 Dec 2026: "I don't like the
			 * results jump whatsoever"). inner-pages.js sends the answers
			 * without leaving the page, takes this block from the reply and
			 * shows it in the card as the last screen. Without the script
			 * the page reloads with this block as a card above the questions.
			 */
			?>
			<div class="care-finder__result ccs-surface ccs-surface--pad-lg" id="care-finder-result" aria-labelledby="care-finder-result-heading" tabindex="-1">
					<?php $ccs_cf_answer = $ccs_cf_services && ! $ccs_cf_unknown && ! $ccs_cf_child; ?>
					<header class="care-finder__result-head<?php echo $ccs_cf_answer ? ' care-finder-answer' : ''; ?>" data-short="<?php esc_attr_e( 'Here’s what may fit', 'ccs-wp-theme' ); ?>">
						<?php
						$ccs_cf_url   = static function ( $slug ) {
							return function_exists( 'ccs_page_url' ) ? ccs_page_url( $slug ) : home_url( '/' . $slug . '/' );
						};
						$ccs_cf_links = array(); // label => [address, one line about it], shown as rows under the lede.
						$ccs_cf_extra = '';      // A second sentence, when one is needed.
						if ( 'pro' === $ccs_cf_exit ) {
							$ccs_cf_head  = __( 'Referring someone to us', 'ccs-wp-theme' );
							$ccs_cf_lede  = esc_html__( 'We take referrals from care and health professionals. Everything you need is on one page.', 'ccs-wp-theme' );
							$ccs_cf_links = array(
								__( 'Referral information', 'ccs-wp-theme' ) => array( $ccs_cf_url( 'referral-information' ), __( 'Who we support, how to refer and what we need from you.', 'ccs-wp-theme' ) ),
							);
						} elseif ( 'switch' === $ccs_cf_exit ) {
							$ccs_cf_head  = __( 'Changing care provider', 'ccs-wp-theme' );
							$ccs_cf_lede  = esc_html__( 'If the care you have isn’t working for you, you can move to us.', 'ccs-wp-theme' );
							$ccs_cf_links = array(
								__( 'How switching works', 'ccs-wp-theme' ) => array( $ccs_cf_url( 'switch-to-us' ), __( 'How a change of provider works, and what we take care of for you.', 'ccs-wp-theme' ) ),
							);
						} elseif ( 'urgent' === $ccs_cf_exit ) {
							$ccs_cf_head = __( 'Get help now', 'ccs-wp-theme' );
							$ccs_cf_lede = esc_html__( 'If someone’s life is at risk, call 999 now. For urgent medical or mental health help that is not life-threatening, call NHS 111. We are not an emergency service.', 'ccs-wp-theme' );
						} elseif ( 'end' === $ccs_cf_exit ) {
							/*
							 * CCS gives palliative care, but doesn't take on someone in
							 * their last weeks (client, 22 Dec 2026). The page never says
							 * so ("don't say THAT"): it points to the people who can help,
							 * and to Palliative Care for longer-term support.
							 */
							$ccs_cf_head  = __( 'Care at the end of life', 'ccs-wp-theme' );
							$ccs_cf_lede  = esc_html__( 'We’re sorry you’re facing this. The best people to speak to first are the GP, district nurse or local hospice. They can talk through the care and support available at home, for the person who is ill and for the family.', 'ccs-wp-theme' );
							$ccs_cf_extra = __( 'If you need medical help or advice when the GP surgery is closed, call NHS 111.', 'ccs-wp-theme' );
							$ccs_cf_links = array(
								__( 'Find a hospice', 'ccs-wp-theme' ) => array( 'https://www.hospiceuk.org/hospice-care-finder', __( 'Search by postcode. This link goes to Hospice UK.', 'ccs-wp-theme' ) ),
							);
							$ccs_cf_pall = get_page_by_path( 'palliative-care', OBJECT, 'service' );
							if ( $ccs_cf_pall instanceof WP_Post && 'publish' === $ccs_cf_pall->post_status ) {
								$ccs_cf_links[ __( 'Palliative care', 'ccs-wp-theme' ) ] = array( (string) get_permalink( $ccs_cf_pall ), __( 'Our longer-term support at home for someone living with a life-limiting illness.', 'ccs-wp-theme' ) );
							}
						} elseif ( 'out' === $ccs_cf_exit ) {
							// Rewritten in the site's voice (client, 7 Dec 2026): warm and
							// direct, "you" and "we", no directory-speak.
							$ccs_cf_head  = __( 'We might be a little too far away', 'ccs-wp-theme' );
							$ccs_cf_lede  = esc_html__( 'Our carers look after people at home across Kent and Medway, so we may not be able to get to you. If you’re near the border, it’s still worth asking. If we’re too far, you don’t have to start from scratch.', 'ccs-wp-theme' );
							$ccs_cf_links = array(
								__( 'Areas we cover', 'ccs-wp-theme' )          => array( (string) get_post_type_archive_link( 'location' ), __( 'See whether your town is one our carers reach.', 'ccs-wp-theme' ) ),
								__( 'Care Quality Commission', 'ccs-wp-theme' ) => array( 'https://www.cqc.org.uk/', __( 'The regulator lists every registered care provider near you.', 'ccs-wp-theme' ) ),
								__( 'Find your council', 'ccs-wp-theme' )       => array( 'https://www.gov.uk/find-local-council', __( 'Your council can help you find care too. This link goes to GOV.UK.', 'ccs-wp-theme' ) ),
							);
							if ( '' === $ccs_cf_links[ __( 'Areas we cover', 'ccs-wp-theme' ) ][0] ) {
								unset( $ccs_cf_links[ __( 'Areas we cover', 'ccs-wp-theme' ) ] );
							}
						} else {
							$ccs_cf_head = $ccs_cf_services && ! $ccs_cf_unknown ? __( 'Care that may fit', 'ccs-wp-theme' ) : __( 'Let’s talk it through', 'ccs-wp-theme' );
							if ( $ccs_cf_crisis ) {
								/*
								 * Honest about speed (client, 7 Dec 2026: "we don't do
								 * 'fast' care... we work on the basis of matching care
								 * staff with clients"; 22 Dec 2026: care within days can't
								 * be taken on, so it no longer asks them to ring and see).
								 */
								$ccs_cf_lede  = esc_html__( 'We can’t start care within days, because we take time to match each person with the right carers.', 'ccs-wp-theme' );
								$ccs_cf_extra = __( 'If help is needed sooner, contact your council’s adult social care team. For someone in hospital, ask the ward. If anyone is at risk of harm, call 999.', 'ccs-wp-theme' ) . ( $ccs_cf_services ? '' : ' ' . __( 'If care can wait a little longer, we’re happy to talk it through.', 'ccs-wp-theme' ) );
							} elseif ( $ccs_cf_child && ! $ccs_cf_services ) {
								$ccs_cf_lede = esc_html__( 'We support children and young people as well as adults. Tell us about your child in a free consultation and we’ll say honestly whether we’re the right fit.', 'ccs-wp-theme' );
							} elseif ( $ccs_cf_unknown ) {
								$ccs_cf_lede = esc_html__( 'We don’t have a page about every condition, but that doesn’t mean we can’t help. Tell us about it in a free consultation and we’ll say honestly whether we’re the right fit.', 'ccs-wp-theme' ) . ( $ccs_cf_services ? ' ' . esc_html__( 'Meanwhile, these fit your other answers.', 'ccs-wp-theme' ) : '' );
							} else {
								$ccs_cf_lede = $ccs_cf_services
									? esc_html__( 'This is somewhere to start. Many people have more than one of these, and a free consultation is where we work out the mix.', 'ccs-wp-theme' )
									: esc_html__( 'That’s fine. Not knowing what you need is what the free consultation is for.', 'ccs-wp-theme' );
								// Planning ahead: the same result, without any hurry in it.
								if ( 'planning' === $ccs_cf_why && $ccs_cf_services ) {
									$ccs_cf_lede = esc_html__( 'There’s no rush. This is the care that may fit when the time comes, and you can come back to it whenever you’re ready.', 'ccs-wp-theme' );
								}
							}
						}
						?>
						<?php
						/*
						 * One clear answer (client's pick of three sketches, 22 Dec
						 * 2026, after "this looks shit" about a list that named
						 * each kind of care three times): the first care that
						 * fits, any others in one line, the weekly figure, and the
						 * booking button. Why, and the working, fold away below.
						 * Care within days, planning ahead and health needs keep
						 * their own opening line. A child, or a condition we don't
						 * have a page for, keeps the heading, line and list.
						 */
						$ccs_cf_health = $ccs_cf_estimate && $ccs_cf_estimate['health'];
						$ccs_cf_total  = $ccs_cf_estimate && ! $ccs_cf_health && ! empty( $ccs_cf_estimate['total'] ) ? $ccs_cf_estimate['total'] : '';
						$ccs_cf_about  = ''; // The line about the cost, under the figure or in its place.
						if ( $ccs_cf_answer ) {
							$ccs_cf_head = get_the_title( $ccs_cf_services[0] );
							if ( $ccs_cf_health ) {
								$ccs_cf_about = __( 'The cost depends on the care needed. Some people get help from the NHS, so it’s worth asking your GP.', 'ccs-wp-theme' );
							} elseif ( '' !== $ccs_cf_total ) {
								$ccs_cf_about = __( 'A rough guide, not a quote.', 'ccs-wp-theme' );
							}
							if ( '' !== $ccs_cf_about && ! $ccs_cf_crisis && 'planning' !== $ccs_cf_why ) {
								$ccs_cf_lede = '';
							}
							$ccs_cf_also = array();
							foreach ( array_slice( $ccs_cf_services, 1 ) as $ccs_cf_service ) {
								$ccs_cf_also[] = '<a href="' . esc_url( get_permalink( $ccs_cf_service ) ) . '">' . esc_html( get_the_title( $ccs_cf_service ) ) . '</a>';
							}
						}
						?>
						<?php if ( $ccs_cf_answer && function_exists( 'ccs_service_icon' ) ) : ?>
							<span class="care-finder-answer__icon" aria-hidden="true"><?php echo ccs_icon( ccs_service_icon( $ccs_cf_services[0]->post_name ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from ccs_icon(). ?></span>
						<?php endif; ?>
						<h2 id="care-finder-result-heading" class="ccs-title">
							<?php if ( $ccs_cf_answer ) : ?>
								<a href="<?php echo esc_url( get_permalink( $ccs_cf_services[0] ) ); ?>"><?php echo esc_html( $ccs_cf_head ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $ccs_cf_head ); ?>
							<?php endif; ?>
						</h2>
						<?php if ( $ccs_cf_answer && $ccs_cf_also ) : ?>
							<p class="care-finder-answer__also">
								<?php
								/* translators: %s: one or more kinds of care. */
								echo wp_kses_post( sprintf( __( 'with %s too', 'ccs-wp-theme' ), wp_sprintf( '%l', $ccs_cf_also ) ) );
								?>
							</p>
						<?php endif; ?>
						<?php if ( '' !== $ccs_cf_lede ) : ?>
							<p class="ccs-lede"><?php echo $ccs_cf_lede; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped where it is built, above. ?></p>
						<?php endif; ?>
						<?php if ( '' !== $ccs_cf_extra ) : ?>
							<p class="ccs-lede care-finder-result__closed"><?php echo esc_html( $ccs_cf_extra ); ?></p>
						<?php endif; ?>
						<?php
						/*
						 * With no services to list, the notes follow the opening
						 * line as plain paragraphs. Under their own "Worth
						 * knowing" heading they made a second heading-and-a-line
						 * pair straight after the first, with a gap between that
						 * belonged to neither (client, 9 Dec 2026: "what on
						 * earth is this spacing").
						 */
						?>
						<?php if ( $ccs_cf_notes && ! $ccs_cf_services ) : ?>
							<?php foreach ( $ccs_cf_notes as $ccs_cf_note ) : ?>
								<p class="ccs-lede"><?php echo esc_html( $ccs_cf_note ); ?></p>
							<?php endforeach; ?>
						<?php endif; ?>
						<?php if ( $ccs_cf_answer && '' !== $ccs_cf_total ) : ?>
							<p class="care-finder-answer__price">
								<?php
								/* translators: %s: weekly range. */
								echo esc_html( sprintf( __( '%s a week', 'ccs-wp-theme' ), $ccs_cf_total ) );
								?>
							</p>
						<?php endif; ?>
						<?php if ( '' !== $ccs_cf_about ) : ?>
							<p class="care-finder-answer__note"><?php echo esc_html( $ccs_cf_about ); ?></p>
						<?php endif; ?>
					</header>
					<?php
					/*
					 * Where a route that ends early points: the same rows as
					 * the services below, a name and a line saying what is
					 * there (client, 9 Dec 2026, on a row of bare links over
					 * a second row of bare links: "ugly af"). One list, one
					 * pattern on every result (rule 13).
					 */
					?>
					<?php if ( $ccs_cf_links ) : ?>
						<ul class="care-finder__services care-finder__services--links">
							<?php foreach ( $ccs_cf_links as $ccs_cf_label => $ccs_cf_link ) : ?>
								<li>
									<a href="<?php echo esc_url( $ccs_cf_link[0] ); ?>">
										<strong><?php echo esc_html( $ccs_cf_label ); ?></strong>
										<span><?php echo esc_html( $ccs_cf_link[1] ); ?></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php
					if ( $ccs_cf_services ) {
						?>
						<?php // The list, for results without one clear answer: the name, linked to its page, and a plain line. ?>
						<?php if ( ! $ccs_cf_answer ) : ?>
							<ul class="care-finder__services care-finder__services--tiles">
								<?php foreach ( $ccs_cf_services as $ccs_cf_service ) : ?>
									<li>
										<a href="<?php echo esc_url( get_permalink( $ccs_cf_service ) ); ?>" data-line="<?php echo esc_attr( ccs_care_finder_plain( $ccs_cf_service ) ); ?>">
											<?php if ( function_exists( 'ccs_service_icon' ) ) : ?>
												<span class="care-finder__service-icon" aria-hidden="true"><?php echo ccs_icon( ccs_service_icon( $ccs_cf_service->post_name ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from ccs_icon(). ?></span>
											<?php endif; ?>
											<strong><?php echo esc_html( get_the_title( $ccs_cf_service ) ); ?></strong>
											<span><?php echo esc_html( ccs_care_finder_plain( $ccs_cf_service ) ); ?></span>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php // The printed page: hidden on screen, and the only thing that prints (inner-pages.css). ?>
						<?php
						/*
						 * Redesigned 7 Dec 2026 (client, on the first version: "it
						 * works but god is it shit"; it was two bullet lists and a
						 * line). Now a one-page summary a family can bring to the
						 * consultation: logo and date, the answers as a table, each
						 * service with its one-line description, and the ways to
						 * get in touch in a tinted panel.
						 */
						$ccs_cf_logo = '/assets/images/brand/ccs-logo-long.png';
						$ccs_cf_site = (string) wp_parse_url( home_url(), PHP_URL_HOST );
						$ccs_cf_mail = isset( $ccs_cf_contact['email'] ) ? trim( (string) $ccs_cf_contact['email'] ) : '';
						?>
						<div class="care-finder-print">
							<div class="care-finder-print__top">
								<?php if ( file_exists( get_template_directory() . $ccs_cf_logo ) ) : ?>
									<img class="care-finder-print__logo" src="<?php echo esc_url( get_template_directory_uri() . $ccs_cf_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="234" height="40">
								<?php else : ?>
									<p class="care-finder-print__from"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
								<?php endif; ?>
								<div class="care-finder-print__meta">
									<p class="care-finder-print__date"><?php echo esc_html( wp_date( 'j F Y' ) ); ?></p>
								</div>
							</div>
							<p class="care-finder-print__title"><?php esc_html_e( 'Care that may fit', 'ccs-wp-theme' ); ?></p>
							<p class="care-finder-print__lede"><?php esc_html_e( 'This is somewhere to start. Many people have more than one of these, and a free consultation is where we work out the mix.', 'ccs-wp-theme' ); ?></p>
							<?php if ( $ccs_cf_answers || '' !== $ccs_cf_cond ) : ?>
								<p class="care-finder-print__head"><?php esc_html_e( 'Your answers', 'ccs-wp-theme' ); ?></p>
								<dl class="care-finder-print__answers">
									<?php foreach ( $ccs_cf_q as $ccs_cf_name => $ccs_cf_question ) : ?>
										<?php if ( isset( $ccs_cf_answers[ $ccs_cf_name ] ) && ccs_care_finder_applies( $ccs_cf_question, $ccs_cf_answers ) ) : ?>
											<?php
											$ccs_cf_said = array();
											foreach ( (array) $ccs_cf_answers[ $ccs_cf_name ] as $ccs_cf_value ) {
												$ccs_cf_said[] = $ccs_cf_question['options'][ $ccs_cf_value ][0];
											}
											?>
											<div><dt><?php echo esc_html( ccs_care_finder_legend( $ccs_cf_question, $ccs_cf_answers ) ); ?></dt><dd><?php echo esc_html( implode( ', ', $ccs_cf_said ) ); ?></dd></div>
										<?php endif; ?>
									<?php endforeach; ?>
									<?php if ( '' !== $ccs_cf_cond ) : ?>
										<div><dt><?php echo esc_html( $ccs_cf_cond_q ); ?></dt><dd><?php echo esc_html( $ccs_cf_cond ); ?></dd></div>
									<?php endif; ?>
								</dl>
							<?php endif; ?>
							<p class="care-finder-print__head"><?php esc_html_e( 'Care to ask about', 'ccs-wp-theme' ); ?></p>
							<ul class="care-finder-print__services">
								<?php foreach ( $ccs_cf_services as $ccs_cf_service ) : ?>
									<?php $ccs_cf_plain = ccs_care_finder_plain( $ccs_cf_service ); ?>
									<li>
										<strong><?php echo esc_html( get_the_title( $ccs_cf_service ) . ( '' !== $ccs_cf_plain ? ' (' . lcfirst( $ccs_cf_plain ) . ')' : '' ) ); ?></strong>
										<?php if ( has_excerpt( $ccs_cf_service ) ) : ?>
											<span><?php echo esc_html( wp_strip_all_tags( get_the_excerpt( $ccs_cf_service ) ) ); ?></span>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
							<?php if ( $ccs_cf_notes ) : ?>
								<p class="care-finder-print__head"><?php esc_html_e( 'Worth knowing', 'ccs-wp-theme' ); ?></p>
								<div class="care-finder-print__notes">
									<?php foreach ( $ccs_cf_notes as $ccs_cf_note ) : ?>
										<p><?php echo esc_html( $ccs_cf_note ); ?></p>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<div class="care-finder-print__contact">
								<p class="care-finder-print__contact-head"><?php esc_html_e( 'Talk it through, free', 'ccs-wp-theme' ); ?></p>
								<?php if ( '' !== $ccs_cf_phone ) : ?>
									<p class="care-finder-print__phone"><?php echo esc_html( $ccs_cf_phone ); ?></p>
								<?php endif; ?>
								<p class="care-finder-print__ways">
									<?php foreach ( array_filter( array( $ccs_cf_hours, $ccs_cf_mail, $ccs_cf_site ) ) as $ccs_cf_way ) : ?>
										<span><?php echo esc_html( $ccs_cf_way ); ?></span>
									<?php endforeach; ?>
								</p>
							</div>
						</div>
						<?php
					}
					?>
					<?php
					/*
					 * The result's own action (9 Dec 2026). When the result was a
					 * section of the page the CTA band below carried the booking;
					 * now it is a screen of the card, the band is a scroll away
					 * and the card's foot held only a quiet Back. The moment
					 * someone sees what may fit is the moment to offer the
					 * conversation, so the one filled button (rule 8) sits where
					 * Next was: inner-pages.js moves it into the card's foot. Under
					 * one clear answer it stays here, below the figure.
					 * Only on results that lead to a consultation; the routes
					 * that point elsewhere (a referral, 999, another provider,
					 * "no rush") keep their own links and no button.
					 */
					?>
					<?php if ( '' === $ccs_cf_exit ) : ?>
						<p class="care-finder-result__action">
							<a class="btn btn-primary care-finder-result__book" href="<?php echo esc_url( $ccs_cf_url( 'contact-us' ) ); ?>"><?php esc_html_e( 'Book a free consultation', 'ccs-wp-theme' ); ?></a>
						</p>
					<?php endif; ?>
					<?php if ( $ccs_cf_sent && '' === $ccs_cf_exit && $ccs_cf_services ) : ?>
						<?php
						/*
						 * Email me my results (client, 10 Dec 2026: "it should get
						 * their email", as in her Finding what fits campaign: the ask
						 * comes after the result, never before). Not a <form>: with the
						 * script this block sits inside the questions form, so the
						 * fields have no names and inner-pages.js sends them itself.
						 * Hidden until that script is there, and asked for. Two separate boxes
						 * (consent is not bundled): one to send the email, one to let
						 * us follow up, and only the second keeps their details.
						 */
						$ccs_cf_privacy = get_privacy_policy_url();
						$ccs_cf_keep    = array_merge( $ccs_cf_answers, array( 'conds' => $ccs_cf_conds ) );
						?>
						<?php // A link until it is wanted (client's pick of sketch, 22 Dec 2026). ?>
						<p class="care-finder-email__ask" data-ccs-finder-ask hidden>
							<button type="button" class="care-finder-email__open" data-ccs-finder-open><?php esc_html_e( 'Email me my results', 'ccs-wp-theme' ); ?></button>
						</p>
						<div class="care-finder-email has-doodle" data-ccs-finder-email hidden
							data-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
							data-nonce="<?php echo esc_attr( wp_create_nonce( 'ccs_finder_email' ) ); ?>"
							data-answers="<?php echo esc_attr( wp_json_encode( $ccs_cf_keep ) ); ?>"
							data-sending="<?php esc_attr_e( 'Sending…', 'ccs-wp-theme' ); ?>">
							<?php echo ccs_doodle( 'envelope', 'doodle--beside' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in ccs_doodle(). ?>
							<h3 class="care-finder-email__head"><?php esc_html_e( 'Email me my results', 'ccs-wp-theme' ); ?></h3>
							<p class="care-finder-email__lede"><?php esc_html_e( 'We’ll send you what you found out here, to keep or share with family.', 'ccs-wp-theme' ); ?></p>
							<div class="ccs-field">
								<label class="ccs-field__label" for="cf-email-address"><?php esc_html_e( 'Email', 'ccs-wp-theme' ); ?></label>
								<input class="ccs-field__input" id="cf-email-address" data-field="email" type="email" autocomplete="email" maxlength="120">
							</div>
							<div class="care-finder-email__row">
								<div class="ccs-field">
									<label class="ccs-field__label" for="cf-email-first"><?php esc_html_e( 'First name', 'ccs-wp-theme' ); ?></label>
									<input class="ccs-field__input" id="cf-email-first" data-field="first_name" type="text" autocomplete="given-name" maxlength="60">
								</div>
								<div class="ccs-field">
									<label class="ccs-field__label" for="cf-email-phone"><?php esc_html_e( 'Phone', 'ccs-wp-theme' ); ?> <span class="ccs-field__optional"><?php esc_html_e( '(optional)', 'ccs-wp-theme' ); ?></span></label>
									<input class="ccs-field__input" id="cf-email-phone" data-field="phone" type="tel" autocomplete="tel" maxlength="30">
								</div>
							</div>
							<label class="ccs-choice ccs-choice--tick">
								<input type="checkbox" data-field="send_consent">
								<span><?php esc_html_e( 'Yes, email me my results.', 'ccs-wp-theme' ); ?></span>
							</label>
							<label class="ccs-choice ccs-choice--tick">
								<input type="checkbox" data-field="followup_consent">
								<span><?php esc_html_e( 'It’s OK for Continuity of Care Services to get in touch about home care.', 'ccs-wp-theme' ); ?> <span class="ccs-field__optional"><?php esc_html_e( '(optional)', 'ccs-wp-theme' ); ?></span></span>
							</label>
							<input type="text" data-field="_company" class="screen-reader-text" tabindex="-1" autocomplete="off" aria-hidden="true">
							<p class="care-finder-email__small">
								<?php esc_html_e( 'We only keep your details if you tick the second box.', 'ccs-wp-theme' ); ?>
								<?php if ( $ccs_cf_privacy ) : ?>
									<a href="<?php echo esc_url( $ccs_cf_privacy ); ?>"><?php esc_html_e( 'Privacy notice', 'ccs-wp-theme' ); ?></a>
								<?php endif; ?>
							</p>
							<button type="button" class="btn btn-quiet care-finder-email__send" data-ccs-finder-send><?php esc_html_e( 'Send my results', 'ccs-wp-theme' ); ?></button>
							<p class="care-finder-email__msg" role="status" aria-live="polite"></p>
						</div>
					<?php endif; ?>
					<?php
					/*
					 * The detail, folded away under the answer (option A): how the
					 * figure was worked out, and the things worth knowing. Native
					 * <details>, so it opens by keyboard and without the script.
					 * Without a single figure (a few hours' break, charged by the
					 * hour) the rates show open, as they are the answer.
					 */
					$ccs_cf_has_total = $ccs_cf_estimate && ! $ccs_cf_estimate['health'] && ! empty( $ccs_cf_estimate['total'] );
					?>
					<?php if ( $ccs_cf_services && ( $ccs_cf_answer || $ccs_cf_notes || ( $ccs_cf_estimate && ! $ccs_cf_health ) ) ) : ?>
						<div class="care-finder-folds">
							<?php $ccs_cf_rates = $ccs_cf_estimate && ! $ccs_cf_health; ?>
							<?php if ( $ccs_cf_answer || $ccs_cf_rates ) : ?>
								<details class="care-finder-fold"<?php echo $ccs_cf_rates && ! $ccs_cf_has_total ? ' open' : ''; ?>>
									<summary><?php esc_html_e( 'How we worked it out', 'ccs-wp-theme' ); ?></summary>
									<div class="care-finder-fold__body care-finder-estimate">
										<?php if ( $ccs_cf_answer ) : ?>
											<?php // Each kind of care, and the answer that led to it. The names here are also what the scripts read. ?>
											<ul class="care-finder__services care-finder__services--tiles care-finder__services--why">
												<?php foreach ( $ccs_cf_services as $ccs_cf_service ) : ?>
													<li>
														<a href="<?php echo esc_url( get_permalink( $ccs_cf_service ) ); ?>" data-line="<?php echo esc_attr( ccs_care_finder_plain( $ccs_cf_service ) ); ?>"><strong><?php echo esc_html( get_the_title( $ccs_cf_service ) ); ?></strong></a>
														<span><?php echo esc_html( isset( $ccs_cf_reasons[ $ccs_cf_service->post_name ] ) ? $ccs_cf_reasons[ $ccs_cf_service->post_name ] : ccs_care_finder_plain( $ccs_cf_service ) ); ?></span>
													</li>
												<?php endforeach; ?>
											</ul>
										<?php endif; ?>
										<?php if ( $ccs_cf_rates ) : ?>
										<?php // One line of cost is the figure above again, so it only shows when there are more, as in the email. ?>
										<?php if ( ! $ccs_cf_has_total || ! $ccs_cf_answer || count( $ccs_cf_estimate['lines'] ) > 1 ) : ?>
										<dl class="care-finder-estimate__lines">
											<?php foreach ( $ccs_cf_estimate['lines'] as $ccs_cf_line ) : ?>
												<div><dt><?php echo esc_html( $ccs_cf_line[0] ); ?></dt><dd><?php echo esc_html( $ccs_cf_line[1] ); ?></dd></div>
											<?php endforeach; ?>
										</dl>
										<?php endif; ?>
										<p><?php echo esc_html( implode( ' ', $ccs_cf_estimate['working'] ) ); ?></p>
										<?php endif; ?>
										<?php if ( $ccs_cf_rates && ! $ccs_cf_has_total ) : ?>
											<p><?php esc_html_e( 'A rough guide, not a quote.', 'ccs-wp-theme' ); ?></p>
										<?php endif; ?>
										<?php if ( $ccs_cf_answer ) : ?>
											<div class="care-finder-estimate__costs"><a class="ccs-text-link" href="<?php echo esc_url( $ccs_cf_url( 'costs-and-funding' ) ); ?>"><?php esc_html_e( 'What care costs, and help with paying', 'ccs-wp-theme' ); ?></a></div>
										<?php endif; ?>
									</div>
								</details>
							<?php endif; ?>
							<?php if ( $ccs_cf_notes && $ccs_cf_services ) : ?>
								<details class="care-finder-fold">
									<summary><?php esc_html_e( 'Worth knowing', 'ccs-wp-theme' ); ?></summary>
									<div class="care-finder-fold__body">
										<?php foreach ( $ccs_cf_notes as $ccs_cf_note ) : ?>
											<p><?php echo esc_html( $ccs_cf_note ); ?></p>
										<?php endforeach; ?>
										<p data-check-note><?php echo ccs_check_note(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in ccs_check_note(). ?></p>
									</div>
								</details>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<?php if ( $ccs_cf_services ) : ?>
						<p class="care-finder__disclaimer"><?php echo esc_html( ccs_copy( 'finder_disclaimer' ) ); // Client, Dec 2026. ?></p>
					<?php endif; ?>
					<?php // The same foot on every result: what it costs, and a way to begin again (client's plan, 7 Dec 2026). ?>
					<?php // One row of quiet links closes every result. Print or save sits here too (7 Dec 2026): on its own line it made a fourth block with its own gaps. ?>
					<div class="care-finder-result__foot">
						<?php // Under one clear answer the costs link is with the working, in the fold above. ?>
						<?php if ( ! $ccs_cf_answer && ! in_array( $ccs_cf_exit, array( 'urgent', 'pro', 'end' ), true ) ) : ?>
							<a class="ccs-text-link" href="<?php echo esc_url( $ccs_cf_url( 'costs-and-funding' ) ); ?>"><?php esc_html_e( 'What care costs, and help with paying', 'ccs-wp-theme' ); ?></a>
						<?php endif; ?>
						<a class="ccs-text-link" href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Start again', 'ccs-wp-theme' ); ?></a>
					</div>
			</div>
				<?php endif; ?>
				<?php
				/*
				 * data-ccs-steps: inner-pages.js shows one question at a time,
				 * with Back and Next (client picked the sketch, 7 Dec
				 * 2026). The markup is unchanged, so without the script this
				 * is still the one form of four questions, and it still posts.
				 */
				?>
				<form class="care-finder__form ccs-surface ccs-surface--pad-lg has-doodle" method="post" action="<?php echo esc_url( get_permalink() . '#care-finder-result' ); ?>"
					data-ccs-steps
					<?php /* translators: 1: this question's number, 3: the name of the stage it belongs to. */ ?>
					data-count="<?php esc_attr_e( 'Question %1$s · %3$s', 'ccs-wp-theme' ); ?>"
					data-back="<?php esc_attr_e( 'Back', 'ccs-wp-theme' ); ?>"
					data-next="<?php esc_attr_e( 'Next', 'ccs-wp-theme' ); ?>"
					data-continue="<?php esc_attr_e( 'Continue', 'ccs-wp-theme' ); ?>"
					data-busy="<?php esc_attr_e( 'One moment…', 'ccs-wp-theme' ); ?>"
					data-need-one="<?php esc_attr_e( 'Choose an answer to continue.', 'ccs-wp-theme' ); ?>"
					data-need-any="<?php esc_attr_e( 'Choose at least one answer to continue.', 'ccs-wp-theme' ); ?>">
					<input type="hidden" name="found" value="1">
					<?php
					// A result kept from before a refresh: hide the questions before
					// they paint, so the first question never flashes up while the
					// footer script loads and puts the result back (inner-pages.js
					// removes the class). Without that script nothing is kept.
					?>
					<script>try{var k=JSON.parse(sessionStorage.getItem('ccsFindingWhatFits')||'null');if((k&&k.result)||/^#who=[a-z]+$/.test(location.hash)){document.currentScript.parentNode.classList.add('is-restoring');}}catch(e){}</script>
					<?php // Puzzle pieces on the card's corner: finding what fits (client, 10 Dec 2026: "where are our fun little doodles"). ?>
					<?php echo ccs_doodle( 'puzzle-pieces', 'doodle--corner' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in ccs_doodle(). ?>
					<?php foreach ( $ccs_cf_q as $ccs_cf_name => $ccs_cf_question ) : ?>
						<?php
						$ccs_cf_multi  = ! empty( $ccs_cf_question['multi'] );
						$ccs_cf_chosen = isset( $ccs_cf_answers[ $ccs_cf_name ] ) ? (array) $ccs_cf_answers[ $ccs_cf_name ] : array();
						$ccs_cf_hint   = isset( $ccs_cf_question['hint'] ) ? $ccs_cf_question['hint'] : '';
						?>
						<?php if ( 'visits' === $ccs_cf_name ) : ?>
							<?php
							/*
							 * A pause before the cost questions (client, 10 Dec 2026:
							 * "a oh hey we think it's xyz care type break in questioning
							 * before the questions to determine cost"). Not a question:
							 * inner-pages.js shows it before the first of the cost
							 * questions on the route, asks the page what fits so far,
							 * and names it. Hidden without the script, which never
							 * reaches it.
							 */
							?>
							<div class="care-finder__pause" data-pause data-stage="<?php esc_attr_e( 'A normal week', 'ccs-wp-theme' ); ?>" hidden
								data-one="<?php /* translators: %s: a kind of care. */ esc_attr_e( 'It sounds like %s may fit', 'ccs-wp-theme' ); ?>"
								data-and="<?php esc_attr_e( 'and', 'ccs-wp-theme' ); ?>"
								data-none="<?php esc_attr_e( 'We’re getting a picture of what may fit', 'ccs-wp-theme' ); ?>">
								<?php echo ccs_doodle( 'lightbulb', 'care-finder__pause-doodle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in ccs_doodle(). ?>
								<h2 class="care-finder__pause-head" data-pause-head data-working="<?php esc_attr_e( 'Working out what fits…', 'ccs-wp-theme' ); ?>"><?php esc_html_e( 'Working out what fits…', 'ccs-wp-theme' ); ?></h2>
								<p class="care-finder__pause-text"><?php esc_html_e( 'Next, a few quick questions about how much help would make a difference. That’s how we work out a rough weekly cost for you.', 'ccs-wp-theme' ); ?></p>
							</div>
						<?php endif; ?>
						<?php // data-q and data-when let inner-pages.js follow the tree; data-me is the wording when the care is for the person answering. ?>
						<fieldset class="ccs-field ccs-choices" data-q="<?php echo esc_attr( $ccs_cf_name ); ?>" data-stage="<?php echo esc_attr( isset( $ccs_cf_question['stage'] ) ? $ccs_cf_question['stage'] : '' ); ?>"<?php echo ! empty( $ccs_cf_question['when'] ) ? ' data-when="' . esc_attr( wp_json_encode( $ccs_cf_question['when'] ) ) . '"' : ''; ?><?php echo '' !== $ccs_cf_hint ? ' aria-describedby="care-finder-' . esc_attr( $ccs_cf_name ) . '-hint"' : ''; ?>>
							<legend class="ccs-field__label"<?php echo ! empty( $ccs_cf_question['legend_me'] ) ? ' data-me="' . esc_attr( $ccs_cf_question['legend_me'] ) . '" data-other="' . esc_attr( $ccs_cf_question['legend'] ) . '"' : ''; ?>><?php echo esc_html( ccs_care_finder_legend( $ccs_cf_question, $ccs_cf_answers ) ); ?></legend>
							<?php if ( '' !== $ccs_cf_hint ) : ?>
								<p id="care-finder-<?php echo esc_attr( $ccs_cf_name ); ?>-hint" class="ccs-field__hint"><?php echo esc_html( $ccs_cf_hint ); ?></p>
							<?php endif; ?>
							<?php // One wrapper for the answers, so they can share a height and a gap (inner-pages.css). ?>
							<div class="care-finder__answers">
							<?php foreach ( $ccs_cf_question['options'] as $ccs_cf_value => $ccs_cf_option ) : ?>
								<label class="ccs-choice">
									<input type="<?php echo $ccs_cf_multi ? 'checkbox' : 'radio'; ?>" name="<?php echo esc_attr( $ccs_cf_name . ( $ccs_cf_multi ? '[]' : '' ) ); ?>" value="<?php echo esc_attr( $ccs_cf_value ); ?>" <?php checked( in_array( $ccs_cf_value, $ccs_cf_chosen, true ) ); ?>>
									<span><?php echo esc_html( $ccs_cf_option[0] ); ?></span>
								</label>
							<?php endforeach; ?>
							</div>
							<?php if ( 'where' === $ccs_cf_name ) : ?>
								<?php
								/*
								 * For someone who is not sure: type a postcode or a
								 * town and the script says whether it is in Kent or
								 * Medway and picks the answer above. The box has no
								 * name, so what is typed is never sent. Hidden until
								 * the script is there to answer.
								 */
								?>
								<div class="care-finder__check" data-ccs-area-check hidden
									data-areas="<?php echo esc_attr( wp_json_encode( ccs_care_finder_areas() ) ); ?>"
									<?php /* translators: %s: the postcode district or place typed. */ ?>
									data-in="<?php esc_attr_e( '%s is in Kent or Medway.', 'ccs-wp-theme' ); ?>"
									<?php /* translators: %s: the postcode district typed. */ ?>
									data-out="<?php esc_attr_e( '%s is outside Kent and Medway.', 'ccs-wp-theme' ); ?>"
									data-unknown="<?php esc_attr_e( 'We don’t recognise that place. Try the postcode.', 'ccs-wp-theme' ); ?>">
									<label for="care-finder-area" class="ccs-field__hint"><?php esc_html_e( 'Not sure? Type the postcode or the town and we’ll check.', 'ccs-wp-theme' ); ?></label>
									<input type="text" id="care-finder-area" class="ccs-field__input" autocomplete="off" maxlength="40">
									<p class="care-finder__check-msg" aria-live="polite"></p>
								</div>
							<?php endif; ?>
							<?php // A message tied to one answer; the script shows it only while that answer is chosen. ?>
							<?php foreach ( isset( $ccs_cf_question['alerts'] ) ? $ccs_cf_question['alerts'] : array() as $ccs_cf_value => $ccs_cf_alert ) : ?>
								<p class="care-finder__alert" data-for="<?php echo esc_attr( $ccs_cf_value ); ?>" role="alert"><?php echo esc_html( $ccs_cf_alert ); ?></p>
							<?php endforeach; ?>
						</fieldset>
					<?php endforeach; ?>
					<?php
					/*
					 * The condition question is last: it is the optional one, and
					 * the only one that needs a keyboard. Plain, it is a text box
					 * with the browser's own suggestions for the conditions we
					 * have a page for. inner-pages.js (block 7) turns it into a
					 * picker: its own suggestion list under the box, drawn from
					 * the names in the script tag, and each condition added as a
					 * tag, so several can be given (client, 7 Dec 2026). The
					 * browser's list did not show at all in some browsers.
					 */
					?>
					<div class="ccs-field care-finder__cond" data-stage="<?php esc_attr_e( 'Health', 'ccs-wp-theme' ); ?>" data-when="<?php echo esc_attr( wp_json_encode( ccs_care_finder_search_when() ) ); ?>" data-ccs-conditions
						data-chosen="<?php echo esc_attr( wp_json_encode( $ccs_cf_conds ) ); ?>"
						<?php /* translators: %s: what the visitor typed. */ ?>
						data-own="<?php esc_attr_e( 'Add “%s” in your own words', 'ccs-wp-theme' ); ?>"
						<?php /* translators: %s: a condition. */ ?>
						data-remove="<?php esc_attr_e( 'Remove %s', 'ccs-wp-theme' ); ?>"
						<?php /* translators: %s: a condition. */ ?>
						data-added="<?php esc_attr_e( '%s added', 'ccs-wp-theme' ); ?>"
						<?php /* translators: %s: a condition. */ ?>
						data-removed="<?php esc_attr_e( '%s removed', 'ccs-wp-theme' ); ?>"
						data-chosen-label="<?php esc_attr_e( 'Conditions added', 'ccs-wp-theme' ); ?>">
						<label for="care-finder-cond" class="ccs-field__label"><?php echo esc_html( $ccs_cf_cond_q ); ?></label>
						<p id="care-finder-cond-hint" class="ccs-field__hint"><?php esc_html_e( 'Search for a condition, or describe it in your own words. Add as many as apply, or leave this blank.', 'ccs-wp-theme' ); ?></p>
						<input type="text" id="care-finder-cond" name="cond" class="ccs-field__input" list="care-finder-conditions" autocomplete="off" maxlength="100" aria-describedby="care-finder-cond-hint" value="<?php echo esc_attr( $ccs_cf_cond ); ?>">
						<datalist id="care-finder-conditions">
							<?php foreach ( array_keys( ccs_care_finder_conditions() ) as $ccs_cf_label ) : ?>
								<option value="<?php echo esc_attr( $ccs_cf_label ); ?>"></option>
							<?php endforeach; ?>
						</datalist>
						<script type="application/json" class="care-finder__names"><?php echo wp_json_encode( ccs_care_finder_condition_names(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON, tags and ampersands hex-encoded. ?></script>
						<template class="care-finder__icons"><?php echo ccs_icon( 'close' ) . ccs_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from ccs_icon(). ?></template>
					</div>
					<div class="care-finder__foot">
						<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Show the care that fits', 'ccs-wp-theme' ); ?></button>
					</div>
				</form>
				<p class="care-finder__disclaimer care-finder__disclaimer--form"><?php echo esc_html( ccs_copy( 'finder_disclaimer' ) ); // Client, Dec 2026: said before anyone starts, as well as with the result. ?></p>
				<?php
				/*
				 * The card's small print, under it: the privacy promise, then the
				 * line required by the licence the condition names are reused
				 * under (inc/care-finder.php). The promise was a loose line under
				 * the buttons, which left them off-centre in the card's foot
				 * (client, 7 Dec 2026: "weird spacing").
				 */
				?>
				<p class="care-finder__licence">
					<?php
					// "Your answers aren't stored or sent" came out (client, 10 Dec 2026): the results can now be emailed, and kept if the family agrees.
					printf(
						/* translators: %s: the licence's name, as a link. */
						esc_html__( 'The list of conditions contains public sector information licensed under the %s.', 'ccs-wp-theme' ),
						'<a href="https://www.nationalarchives.gov.uk/doc/open-government-licence/version/3/">' . esc_html__( 'Open Government Licence v3.0', 'ccs-wp-theme' ) . '</a>'
					);
					?>
				</p>
			</div>
		</section>

		<?php
	endwhile;
	?>

	<?php get_template_part( 'template-parts/cta-band' ); ?>
</main>

<?php
get_footer();
