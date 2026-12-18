<?php
/**
 * Homepage referral strip (client, Dec 2026, option A of the sketches): one
 * line for case managers and other professionals, above the closing call to
 * action, linking to Referral information. A strip, not a section, so the
 * homepage does not grow by a band (don't grow approved pages).
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ccs_rs_url = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'referral-information' ) : home_url( '/resources/referral-information/' );
?>
<aside class="home-referral" aria-labelledby="home-referral-heading">
	<div class="container container--lg">
		<?php
		/*
		 * Redesigned 18 Dec 2026 (client: "redesign this section"; a bare line
		 * under a hairline read as an afterthought). Now the kit's strip
		 * (.ccs-strip, the same as "Not sure which care you need?"): badge,
		 * question, one line, one quiet button (rule 8: Book a free
		 * consultation stays the page's one filled action). A white card at
		 * the foot of the news band's tint.
		 */
		?>
		<div class="ccs-strip home-referral__strip">
			<span class="ccs-badge" aria-hidden="true"><?php echo ccs_icon( 'people' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from ccs_icon(). ?></span>
			<div class="ccs-strip__text">
				<h2 id="home-referral-heading" class="ccs-strip__title"><?php echo esc_html( ccs_copy( 'referral_strip_lead' ) ); ?></h2>
				<p class="ccs-strip__lede"><?php echo esc_html( ccs_copy( 'referral_strip_text' ) ); ?></p>
			</div>
			<a class="btn btn-quiet ccs-strip__action" href="<?php echo esc_url( $ccs_rs_url ); ?>"><?php echo esc_html( ccs_copy( 'referral_strip_link' ) ); ?></a>
		</div>
	</div>
</aside>
