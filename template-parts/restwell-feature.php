<?php
/**
 * Restwell Retreats on the respite care page (client, 22 Dec 2026: "we need a
 * more significant section for restwell"; sketch A of
 * "Claude outputs/restwell"). It was one paragraph at the end of the page's
 * introduction, with no heading.
 *
 * The same panel as "The Continuity family" on About (rule 13): photo with the
 * logo on a white tab, the words, ticked facts, one quiet link out. The photo
 * is Restwell's own and is not used anywhere else on the site.
 *
 * Facts: restwellretreats.co.uk (The Property, read 22 Dec 2026) and the About
 * page. No promise about how soon care can start: carers are matched first.
 *
 * Args: tint (bool), so the page's bands keep alternating.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ccs_rw_url   = 'https://restwellretreats.co.uk/';
$ccs_rw_facts = array();
foreach ( explode( ';', ccs_copy( 'respite_restwell_facts' ) ) as $ccs_rw_fact ) {
	$ccs_rw_bits = array_map( 'trim', explode( '|', $ccs_rw_fact, 2 ) );
	if ( '' !== $ccs_rw_bits[0] ) {
		$ccs_rw_facts[] = array( $ccs_rw_bits[0], isset( $ccs_rw_bits[1] ) ? $ccs_rw_bits[1] : '' );
	}
}
?>
<section class="ccs-section<?php echo ! empty( $args['tint'] ) ? ' ccs-section--tint' : ''; ?> svc-restwell" aria-labelledby="svc-restwell-heading">
	<div class="container container--lg">
		<div class="ccs-media-split ccs-media-split--flip family-feature">
			<div class="family-feature__text">
				<h2 id="svc-restwell-heading" class="ccs-title"><?php echo ccs_copy_accent( 'respite_restwell_title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in ccs_copy_accent(). ?></h2>
				<p class="family-feature__lede"><?php echo esc_html( ccs_copy( 'respite_restwell_text' ) ); ?></p>
				<?php if ( $ccs_rw_facts ) : ?>
					<ul class="family-feature__facts" role="list">
						<?php foreach ( $ccs_rw_facts as $ccs_rw_fact ) : ?>
							<li><?php echo ccs_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from ccs_icon(). ?><span><strong><?php echo esc_html( $ccs_rw_fact[0] ); ?></strong> <?php echo esc_html( $ccs_rw_fact[1] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<a class="btn btn-quiet" href="<?php echo esc_url( $ccs_rw_url ); ?>" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Visit Restwell Retreats', 'ccs-wp-theme' ); ?>
					<span aria-hidden="true">&nearr;</span>
					<span class="screen-reader-text"><?php esc_html_e( '(opens in a new window)', 'ccs-wp-theme' ); ?></span>
				</a>
			</div>
			<div class="family-feature__media">
				<?php
				ccs_section_photo(
					'journey/restwell-garden-path.webp',
					array(
						'alt'   => __( 'A wide, level path curving through the garden at Restwell Retreats in Whitstable', 'ccs-wp-theme' ),
						'sizes' => '(min-width: 900px) 560px, 92vw',
						'class' => 'family-feature__photo',
					)
				);
				?>
				<?php if ( file_exists( get_template_directory() . '/assets/images/partners/restwell.png' ) ) : ?>
					<?php // The button is the keyboard's route to the same place, so the logo is skipped in the tab order. ?>
					<a class="family-feature__badge" href="<?php echo esc_url( $ccs_rw_url ); ?>" target="_blank" rel="noopener noreferrer" tabindex="-1">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/partners/restwell.png' ); ?>" alt="<?php esc_attr_e( 'Restwell Retreats', 'ccs-wp-theme' ); ?>" width="323" height="90" loading="lazy" decoding="async">
						<span class="screen-reader-text"><?php esc_html_e( '(opens in a new window)', 'ccs-wp-theme' ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
