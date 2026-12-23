<?php
/**
 * Finding what fits, as a panel (client, Dec 2026, option B of the sketches):
 * on Contact. (On the homepage it repeated "Not sure which care you need?" one
 * section above, so the two were joined there: template-parts/home/services.php.)
 * One tinted panel
 * with a heading, a line, the disclaimer and one button. The button is the quiet
 * style (23 Dec 2026; it was filled, as in the sketch), so on Contact the main
 * action is the only filled one (rule 8).
 * Prints nothing if the care finder page is not published.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ccs_fp_url = function_exists( 'ccs_care_finder_url' ) ? ccs_care_finder_url() : '';
if ( '' === $ccs_fp_url ) {
	return;
}
$ccs_fp_class = isset( $args['class'] ) ? (string) $args['class'] : '';
?>
<aside class="finder-panel <?php echo esc_attr( $ccs_fp_class ); ?>" aria-labelledby="finder-panel-heading">
	<div class="finder-panel__body">
		<h2 id="finder-panel-heading" class="finder-panel__title"><?php echo ccs_copy_accent( 'finder_panel_title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in ccs_copy_accent(). ?></h2>
		<p class="finder-panel__text"><?php echo esc_html( ccs_copy( 'finder_panel_text' ) ); ?></p>
		<p class="finder-panel__note"><?php echo esc_html( ccs_copy( 'finder_disclaimer' ) ); ?></p>
	</div>
	<a class="btn btn-quiet finder-panel__btn" href="<?php echo esc_url( $ccs_fp_url ); ?>"><?php echo esc_html( ccs_copy( 'finder_panel_button' ) ); ?></a>
</aside>
