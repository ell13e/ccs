<?php
/**
 * Accessibility menu (client, Dec 2026: "not just font size, font TYPE";
 * "just make an accessibility menu").
 *
 * One "Accessibility" button that opens a small panel of display choices:
 * text size (three steps), an easier-to-read font, more space between lines,
 * underlined links, and stopping moving effects (the snow, the logo strip,
 * transitions). Each choice is a class on <html>, remembered on this device
 * and applied in <head> before the page draws (ccs_a11y_early() in
 * inc/theme-setup.php). The easier font is Verdana, which every device has,
 * so nothing new is downloaded. Used three times: floating above Back to top
 * on tablets and computers, as a row in the phone menu, and at the top of the
 * Finding what fits chat, which covers the floating one.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ccs_am_class = isset( $args['class'] ) ? (string) $args['class'] : '';
$ccs_am_id    = 'a11y-panel-' . ( isset( $args['id'] ) ? sanitize_key( $args['id'] ) : 'main' );
$ccs_am_opts  = array(
	'font'    => array( __( 'Easier-to-read font', 'ccs-wp-theme' ), __( 'A plain, wide font', 'ccs-wp-theme' ) ),
	'spacing' => array( __( 'More space between lines', 'ccs-wp-theme' ), __( 'Lines and paragraphs further apart', 'ccs-wp-theme' ) ),
	'links'   => array( __( 'Underline all links', 'ccs-wp-theme' ), __( 'So every link stands out', 'ccs-wp-theme' ) ),
	'still'   => array( __( 'Stop moving effects', 'ccs-wp-theme' ), __( 'No snow, sliding or fading', 'ccs-wp-theme' ) ),
);
?>
<div class="a11y-menu <?php echo esc_attr( $ccs_am_class ); ?>" data-a11y-menu>
	<button type="button" class="a11y-menu__toggle" title="<?php esc_attr_e( 'Accessibility', 'ccs-wp-theme' ); ?>" aria-expanded="false" aria-controls="<?php echo esc_attr( $ccs_am_id ); ?>">
		<span class="a11y-menu__glyph" aria-hidden="true">A<span>A</span></span>
		<span class="a11y-menu__label"><?php esc_html_e( 'Accessibility', 'ccs-wp-theme' ); ?></span>
	</button>
	<div class="a11y-menu__panel" id="<?php echo esc_attr( $ccs_am_id ); ?>" role="group" aria-label="<?php esc_attr_e( 'Accessibility options', 'ccs-wp-theme' ); ?>" hidden>
		<p class="a11y-menu__heading"><?php esc_html_e( 'Text size', 'ccs-wp-theme' ); ?></p>
		<div class="a11y-menu__sizes">
			<button type="button" class="a11y-menu__size" data-a11y-size="" aria-pressed="true"><span aria-hidden="true">A</span><span class="screen-reader-text"><?php esc_html_e( 'Normal text', 'ccs-wp-theme' ); ?></span></button>
			<button type="button" class="a11y-menu__size a11y-menu__size--lg" data-a11y-size="lg" aria-pressed="false"><span aria-hidden="true">A</span><span class="screen-reader-text"><?php esc_html_e( 'Larger text', 'ccs-wp-theme' ); ?></span></button>
			<button type="button" class="a11y-menu__size a11y-menu__size--xl" data-a11y-size="xl" aria-pressed="false"><span aria-hidden="true">A</span><span class="screen-reader-text"><?php esc_html_e( 'Largest text', 'ccs-wp-theme' ); ?></span></button>
		</div>
		<ul class="a11y-menu__options" role="list">
			<?php foreach ( $ccs_am_opts as $ccs_am_key => $ccs_am_opt ) : ?>
				<li>
					<button type="button" class="a11y-menu__option" data-a11y-option="<?php echo esc_attr( $ccs_am_key ); ?>" aria-pressed="false">
						<span class="a11y-menu__switch" aria-hidden="true"></span>
						<span class="a11y-menu__text"><span class="a11y-menu__name"><?php echo esc_html( $ccs_am_opt[0] ); ?></span><span class="a11y-menu__hint"><?php echo esc_html( $ccs_am_opt[1] ); ?></span></span>
					</button>
				</li>
			<?php endforeach; ?>
		</ul>
		<button type="button" class="a11y-menu__reset" data-a11y-reset><?php esc_html_e( 'Clear my choices', 'ccs-wp-theme' ); ?></button>
	</div>
</div>
