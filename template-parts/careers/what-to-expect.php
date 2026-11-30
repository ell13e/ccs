<?php
/**
 * Careers hub: "Here's what you can expect", four points on the tint band,
 * icon and text with no box (.feature-grid--plain): none of them is clickable
 * or a separate object, so a card would only add weight (CCS/CLAUDE.md rule 1).
 *
 * Copy carried over from the live site's careers page (Ellie's own wording,
 * kept close to verbatim rather than rewritten).
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = array(
	array(
		// The client's training photos (25 Nov 2026): a newer session with new faces.
		'photo' => 'careers/team-at-the-training-bed.webp',
		'pos'   => '50% 35%',
		'alt'   => __( 'Members of the team gathered round a care bed at a training session', 'ccs-wp-theme' ),
		'title' => __( 'Support from day one', 'ccs-wp-theme' ),
		'body'  => __( "Practical training, a team you can rely on, and a manager who means it when they ask how you're doing.", 'ccs-wp-theme' ),
	),
	array(
		// Not the pier photo: the homepage uses it (client, Nov 2026: no repeated photos).
		'photo' => 'site-photos/client-picking-flowers.webp',
		'pos'   => '50% 25%',
		'alt'   => __( 'Someone sitting in a meadow picking buttercups on a day out', 'ccs-wp-theme' ),
		'title' => __( 'Hours that fit your life', 'ccs-wp-theme' ),
		'body'  => __( 'School hours, overnight shifts or steady full-time work. We build the rota around you.', 'ccs-wp-theme' ),
	),
	array(
		'photo' => 'site-photos/team-talking-through-care-notes.webp',
		'pos'   => '35% 40%',
		'alt'   => __( 'Members of the team talking through care notes together', 'ccs-wp-theme' ),
		'title' => __( "You're listened to", 'ccs-wp-theme' ),
		'body'  => __( "The people who deliver care often see problems first. If something's not right, we want to know.", 'ccs-wp-theme' ),
	),
	array(
		'photo' => 'careers/practising-with-a-care-bed.webp',
		'pos'   => '50% 35%',
		'alt'   => __( 'Members of the team practising with a care bed during training', 'ccs-wp-theme' ),
		'title' => __( 'Room to grow', 'ccs-wp-theme' ),
		'body'  => __( 'After the Care Certificate, you can take health and social care qualifications or train in a new area of care.', 'ccs-wp-theme' ),
	),
);?>
<section class="ccs-section ccs-section--tint careers-expect" aria-labelledby="careers-expect-heading">
	<div class="container container--lg">
		<header class="ccs-head ccs-head--center">
			<h2 id="careers-expect-heading" class="ccs-title">
				<?php
				/* translators: %s: the emphasised word, drawn with a brush underline. */
				printf( esc_html__( "Here's what you can %s", 'ccs-wp-theme' ), ccs_accent( __( 'expect', 'ccs-wp-theme' ) ) );
				?>
			</h2>
			<?php
			// "No experience needed" up front (client approved 30 Nov 2026,
			// docs/drafts/2027-01-careers-push.md): one of the most searched job
			// phrases, and until now only on Working with us. A line under the
			// heading rather than a fifth photo card, which would break the row of
			// four and need another unused photo.
			?>
			<p class="ccs-lede"><?php esc_html_e( "No experience needed. Kindness and reliability come first: we train you, paid, and you shadow an experienced carer until you're ready.", 'ccs-wp-theme' ); ?></p>
		</header>
		<ul class="feature-grid feature-grid--photo" role="list">
			<?php foreach ( $items as $item ) : ?>
				<?php // A photo stacked on each card instead of an icon badge (Nov 2026, user): real people say more about the job than four pictograms. ?>
				<li class="feature-card feature-card--photo" data-ccs-exception="rule 1: cards at the client's request (Nov 2026); as loose icon-and-text points this section looked unfinished">
					<?php
					ccs_section_photo(
						$item['photo'],
						array(
							'alt'   => $item['alt'],
							'sizes' => '(min-width: 700px) 240px, 92vw',
							'class' => 'feature-card__photo',
							'position' => $item['pos'],
						)
					);
					?>
					<div class="feature-card__body">
						<h3 class="feature-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
						<p class="feature-card__text"><?php echo esc_html( $item['body'] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
