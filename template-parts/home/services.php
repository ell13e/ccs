<?php
/**
 * Homepage care options: §2b "Explore Your Care Options" and three cards (Domiciliary, Respite, Complex).
 * Uses service CPT when available; fallback copy from content guide §3.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact_url           = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'contact-us' ) : home_url( '/contact-us/' );

// Try to get three service posts (Domiciliary, Respite, Complex) by slug.
$service_slugs = array( 'domiciliary-care', 'respite-care', 'complex-care' );
$service_posts = array();
foreach ( $service_slugs as $slug ) {
	$posts = get_posts(
		array(
			'post_type'      => 'service',
			'name'           => $slug,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
		)
	);
	if ( ! empty( $posts ) ) {
		$service_posts[] = $posts[0];
	}
}

// Fallback copy from content guide §3 when no or fewer than 3 service posts.
$fallback_services = array(
	array(
		'title'    => __( 'Domiciliary Care', 'ccs-wp-theme' ),
		'intro'    => __( 'Everyday help at home. Washing, dressing, meals and medication, plus company and a hand with the housework, done at your pace.', 'ccs-wp-theme' ),
		'link_url' => home_url( '/services/domiciliary-care/' ),
	),
	array(
		'title'    => __( 'Respite Care', 'ccs-wp-theme' ),
		'intro'    => __( 'Short breaks so family carers can rest. A few hours, an overnight, or longer, with someone you’ve already met stepping in.', 'ccs-wp-theme' ),
		'link_url' => home_url( '/services/respite-care/' ),
	),
	array(
		'title'    => __( 'Complex Care', 'ccs-wp-theme' ),
		'intro'    => __( 'Expert support for individuals with complex health needs. Our trained team works with healthcare professionals and families to deliver clinical and personal care, day or night.', 'ccs-wp-theme' ),
		'link_url' => home_url( '/services/complex-care/' ),
	),
);

// Build list for output: use service posts when we have them, else fallback (with correct permalinks for CPT).
$services = array();
if ( count( $service_posts ) >= 3 ) {
	foreach ( $service_posts as $post ) {
		$services[] = array(
			'title'   => get_the_title( $post ),
			'intro'   => has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( get_post_field( 'post_content', $post ), 25 ),
			'link_url' => get_permalink( $post ),
		);
	}
} else {
	foreach ( $fallback_services as $i => $fb ) {
		$slug = $service_slugs[ $i ];
		$q   = get_posts( array( 'post_type' => 'service', 'name' => $slug, 'post_status' => 'publish', 'posts_per_page' => 1 ) );
		$services[] = array(
			'title'   => $fb['title'],
			'intro'   => $fb['intro'],
			'link_url' => ! empty( $q ) ? get_permalink( $q[0] ) : $fb['link_url'],
		);
	}
}

/*
 * Card text is the homepage's own (client rewrite, Nov 2026), not the service
 * excerpt: the excerpt is also the Services page summary and the search
 * description, and is written for those. By position in $service_slugs.
 */
$ccs_card_copy = array(
	ccs_copy( 'services_card_domiciliary' ),
	ccs_copy( 'services_card_respite' ),
	ccs_copy( 'services_card_complex' ),
);
foreach ( $services as $i => $svc ) {
	if ( ! empty( $ccs_card_copy[ $i ] ) ) {
		$services[ $i ]['intro'] = $ccs_card_copy[ $i ];
	}
}

/*
 * Imagery. These cards were three bordered boxes of prose, which is what made
 * the section read as a template rather than as this company's work — and the
 * theme already ships photographs named for exactly these three services that
 * nothing was using.
 *
 * A service post's own featured image wins when it has one; otherwise fall back
 * to the packaged asset. The domiciliary and respite photos were 550px files, soft on
 * sharp screens; the client's 25 Nov 2026 photos replaced them.
 */
$ccs_service_fallback_images = array(
	'domiciliary-care' => 'site-photos-extra/domiciliary-care-birthday-at-home.webp',
	'respite-care'     => 'site-photos-extra/respite-care-day-out-at-the-castle.webp',
	'complex-care'     => 'site-photos/ccs-complex-care-maidstone-24-7.webp',
);

/*
 * Intrinsic dimensions travel with the URL. The card's own box is fixed by
 * `aspect-ratio: 4 / 3` in homepage.css, so layout is already stable without
 * them — but an <img> with no width/height still reports as a CLS risk to
 * every auditing tool, and leaves the browser nothing to work with in the
 * (rare) event the stylesheet is slow or absent. Both sources can supply real
 * numbers, so neither has to guess: attachments carry theirs in the metadata,
 * and packaged files are measured through wp_getimagesize(), which caches so
 * this is not a filesystem read on every request.
 */
foreach ( $services as $i => $svc ) {
	$image  = '';
	$srcset = '';
	$width  = 0;
	$height = 0;

	if ( ! empty( $service_posts[ $i ] ) && has_post_thumbnail( $service_posts[ $i ] ) ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id( $service_posts[ $i ] ), 'large' );
		if ( is_array( $src ) && ! empty( $src[0] ) ) {
			$image  = $src[0];
			$width  = isset( $src[1] ) ? (int) $src[1] : 0;
			$height = isset( $src[2] ) ? (int) $src[2] : 0;
			// Media Library photo: let WordPress offer its other sizes, so a phone
			// is not sent the same file as a desktop card.
			$srcset = (string) wp_get_attachment_image_srcset( get_post_thumbnail_id( $service_posts[ $i ] ), 'large' );
		}
	}

	if ( ! $image && isset( $service_slugs[ $i ], $ccs_service_fallback_images[ $service_slugs[ $i ] ] ) ) {
		$rel  = $ccs_service_fallback_images[ $service_slugs[ $i ] ];
		$path = get_template_directory() . '/assets/images/' . $rel;
		if ( file_exists( $path ) ) {
			$image = get_template_directory_uri() . '/assets/images/' . $rel;
			$size  = wp_getimagesize( $path );
			if ( is_array( $size ) ) {
				$width  = isset( $size[0] ) ? (int) $size[0] : 0;
				$height = isset( $size[1] ) ? (int) $size[1] : 0;
			}
		}
	}

	$services[ $i ]['image']        = $image;
	$services[ $i ]['image_srcset'] = $srcset;
	$services[ $i ]['image_width']  = $width;
	$services[ $i ]['image_height'] = $height;
}
?>

<?php
/*
 * One icon per service, by position in $service_slugs (domiciliary, respite,
 * complex). Set in the shared badge (ccs_icon() + .ccs-badge) so these match
 * every other icon on the page.
 */
$ccs_service_icons = array( 'home', 'cup', 'pulse' );
?>

<section class="home-services" aria-labelledby="home-services-heading">
	<div class="container container--lg">

		<header class="ccs-head ccs-head--split">
			<h2 id="home-services-heading" class="ccs-title">
				<?php
				echo esc_html( ccs_copy( 'services_title' ) );
				?>
			</h2>
		</header>

		<?php
		/*
		 * Card anatomy, from the ElderlyCare X service cards: photograph on top, a
		 * white panel lapping over its lower edge, and the service's badge sitting
		 * across the seam. The overlap is what turns "photo with a caption" into a
		 * designed object. The whole card is one link (stretched ::after on the
		 * title link), so there is one large target and the title is read once.
		 */
		?>
		<ul class="home-services__grid" role="list">
			<?php foreach ( $services as $i => $svc ) : ?>
				<li class="svc-card">
					<?php if ( ! empty( $svc['image'] ) ) : ?>
						<div class="svc-card__media">
							<img
								src="<?php echo esc_url( $svc['image'] ); ?>"
								alt=""
								<?php if ( ! empty( $svc['image_width'] ) && ! empty( $svc['image_height'] ) ) : ?>
									width="<?php echo esc_attr( (string) $svc['image_width'] ); ?>"
									height="<?php echo esc_attr( (string) $svc['image_height'] ); ?>"
								<?php endif; ?>
								<?php if ( ! empty( $svc['image_srcset'] ) ) : ?>
									srcset="<?php echo esc_attr( $svc['image_srcset'] ); ?>"
									sizes="(min-width: 900px) 350px, 100vw"
								<?php endif; ?>
								loading="lazy"
								decoding="async"
							>
						</div>
					<?php endif; ?>
					<?php
					/*
					 * The starting price as a tag on the photo, above the
					 * service name rather than in the card's text (client, Nov
					 * 2026). The homepage's separate costs section went, so
					 * the price sits where a family chooses the kind of care.
					 */
					$ccs_svc_slug = basename( untrailingslashit( (string) wp_parse_url( $svc['link_url'], PHP_URL_PATH ) ) );
					echo function_exists( 'ccs_service_price_tag' ) ? ccs_service_price_tag( $ccs_svc_slug ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper.
					?>
					<div class="svc-card__body">
						<span class="ccs-badge ccs-badge--ring svc-card__badge"><?php echo ccs_icon( $ccs_service_icons[ $i ] ?? 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from ccs_icon(). ?></span>
						<h3 class="svc-card__title">
							<a href="<?php echo esc_url( $svc['link_url'] ); ?>" class="svc-card__link"><?php echo esc_html( $svc['title'] ); ?></a>
						</h3>
						<p class="svc-card__text"><?php echo esc_html( $svc['intro'] ); ?></p>
						<span class="svc-card__cue" aria-hidden="true">
							<?php esc_html_e( 'Read more', 'ccs-wp-theme' ); ?> <span class="svc-card__arrow">&rarr;</span>
						</span>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>

		<?php
		/*
		 * The other services (Nov 2026: the site has eight, the homepage shows
		 * three as photo cards). The five without photographs were tried here as
		 * a row of ruled columns and then as pill links; the client rejected
		 * both. They are now one quiet button to the services page, which lists
		 * all eight. The loop below only finds out whether there are more.
		 */
		$ccs_also      = array();
		$ccs_also_desc = function_exists( 'ccs_more_services_2026_11' ) ? ccs_more_services_2026_11() : array();
		foreach ( function_exists( 'ccs_ordered_services' ) ? ccs_ordered_services() : array() as $ccs_also_post ) {
			if ( in_array( $ccs_also_post->post_name, $service_slugs, true ) ) {
				continue;
			}
			$ccs_also[] = array(
				'title' => get_the_title( $ccs_also_post ),
				'desc'  => isset( $ccs_also_desc[ $ccs_also_post->post_name ]['desc'] ) ? $ccs_also_desc[ $ccs_also_post->post_name ]['desc'] : '',
				'url'   => get_permalink( $ccs_also_post ),
			);
		}
		?>
		<?php if ( $ccs_also ) : ?>
			<p class="home-services__all">
				<a class="btn btn-quiet btn-sheen" href="<?php echo esc_url( function_exists( 'ccs_page_url' ) ? ccs_page_url( 'home-care-services-kent' ) : home_url( '/home-care-services-kent/' ) ); ?>"><?php esc_html_e( 'See all our services', 'ccs-wp-theme' ); ?> <span aria-hidden="true">&rarr;</span></a>
			</p>
		<?php endif; ?>

		<?php
		/*
		 * The prompt under the cards, as the site's strip (Nov 2026, client:
		 * a centred line, two buttons and a link stacked under it looked
		 * "shoved there, packed in and cramped"). One row: the question and
		 * the rates link on the left, the one action on the right. "See all
		 * our services" went: every service is linked from this section.
		 */
		$ccs_cta_line  = ccs_copy( 'services_cta_line' );
		$ccs_cta_split = preg_split( '/(?<=\?)\s+/', $ccs_cta_line, 2 );
		$ccs_cta_title = $ccs_cta_split[0];
		$ccs_cta_lede  = isset( $ccs_cta_split[1] ) ? $ccs_cta_split[1] : '';
		$ccs_costs_link = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'costs-and-funding' ) : '';
		/*
		 * Finding what fits lives here (client, 22 Dec 2026). Its own panel sat
		 * one section further down and asked the same question again, so the two
		 * are one: the questions first, a consultation as the quiet second way.
		 * Without a published care finder page, the strip is as it was. The
		 * disclaimer is on the questions page, before anyone starts.
		 */
		$ccs_finder_url = function_exists( 'ccs_care_finder_url' ) ? ccs_care_finder_url() : '';
		if ( $ccs_finder_url ) {
			$ccs_cta_lede = ccs_copy( 'finder_panel_text' );
		}
		?>
		<?php if ( $ccs_finder_url ) : ?>
			<?php
			/*
			 * The first question itself, ready to answer (client's pick of three
			 * sketches, 22 Dec 2026, after the one-line strip "needs
			 * redesigning"). The answers come from the finder, so the two always
			 * match. Each opens the questions with that answer given: it travels
			 * after a "#", which stays in the browser and is never sent to us
			 * (inner-pages.js). Without the script they start at the beginning.
			 */
			$ccs_ask     = ccs_care_finder_questions();
			$ccs_ask_ref = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'referral-information' ) : '';
			?>
			<div class="home-ask">
				<div class="home-ask__text">
					<h3 class="home-ask__title"><?php echo esc_html( $ccs_cta_title ); ?></h3>
					<p class="home-ask__lede"><?php echo esc_html( $ccs_cta_lede ); ?></p>
				</div>
				<div class="home-ask__question">
					<p class="home-ask__label" id="home-ask-label"><?php echo esc_html( $ccs_ask['who']['legend'] ); ?></p>
					<ul class="home-ask__answers" role="list" aria-labelledby="home-ask-label">
						<?php foreach ( $ccs_ask['who']['options'] as $ccs_ask_value => $ccs_ask_option ) : ?>
							<?php // A professional's only next step is the referral page, so go straight there. ?>
							<li><a class="home-ask__answer" href="<?php echo esc_url( 'pro' === $ccs_ask_value && $ccs_ask_ref ? $ccs_ask_ref : $ccs_finder_url . '#who=' . $ccs_ask_value ); ?>"><span><?php echo esc_html( $ccs_ask_option[0] ); ?></span> <span class="home-ask__arrow" aria-hidden="true">&rarr;</span></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<p class="home-ask__book"><a href="<?php echo esc_url( $contact_url ); ?>" class="ccs-text-link"><?php esc_html_e( 'Or book a free consultation', 'ccs-wp-theme' ); ?></a></p>
			</div>
		<?php else : ?>
		<div class="ccs-strip home-services__strip">
			<span class="ccs-badge" aria-hidden="true"><?php echo ccs_icon( 'question' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from ccs_icon(). ?></span>
			<div class="ccs-strip__text">
				<h3 class="ccs-strip__title"><?php echo esc_html( $ccs_cta_title ); ?></h3>
				<p class="ccs-strip__lede">
					<?php echo esc_html( $ccs_cta_lede ); ?>
					<?php if ( $ccs_costs_link ) : ?>
						<a href="<?php echo esc_url( $ccs_costs_link ); ?>"><?php esc_html_e( 'See our rates and ways to pay', 'ccs-wp-theme' ); ?></a>
					<?php endif; ?>
				</p>
			</div>
			<a href="<?php echo esc_url( $contact_url ); ?>" class="btn btn-primary ccs-strip__action"><?php esc_html_e( 'Book a free consultation', 'ccs-wp-theme' ); ?></a>
		</div>
		<?php endif; ?>

	</div>
</section>
