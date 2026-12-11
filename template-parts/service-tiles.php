<?php
/**
 * An area page's services as one row of tall photo tiles that scrolls
 * sideways (client, 11 Dec 2026). It replaced two photo cards over seventeen
 * small icon tiles ("i really hate how this looks"); the client picked the
 * structure from a Dribbble services row: a portrait photo per service, its
 * name on the photo, an arrow in the corner. Without the line of text and
 * button beside the heading ("but not this bit"), and scrolling sideways
 * to see more (client: "maybe have it horizontal scroll to view more") so all
 * the services fit in one short band.
 *
 * Args:
 * - services (WP_Post[]) Services to show, already ordered.
 * - town (string) The area's name, read out after each service's name.
 * - photos (array) Service slug => this area's own photo (ccs_area_card_photos()),
 *   used before the service's own, so the main services' photos differ from
 *   area to area.
 *
 * Each tile is one link. The previous and next buttons are shown by
 * assets/js/interactive.js; without it the row still scrolls by touch, trackpad
 * or keyboard (Tab moves through the tiles).
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ccs_tiles  = isset( $args['services'] ) && is_array( $args['services'] ) ? $args['services'] : ccs_ordered_services();
$ccs_town   = isset( $args['town'] ) ? trim( (string) $args['town'] ) : '';
$ccs_photos = isset( $args['photos'] ) && is_array( $args['photos'] ) ? $args['photos'] : array();
$ccs_sizes  = '(min-width: 1024px) 270px, (min-width: 600px) 40vw, 72vw';

if ( empty( $ccs_tiles ) ) {
	return;
}

// The area's own photos first: they are the ones a visitor won't have seen on another page.
usort(
	$ccs_tiles,
	static function ( $a, $b ) use ( $ccs_photos ) {
		return (int) empty( $ccs_photos[ $a->post_name ] ) - (int) empty( $ccs_photos[ $b->post_name ] );
	}
);
?>
<div class="svc-rail" data-ccs-rail>
	<ul class="svc-rail__list" role="list" data-ccs-rail-list>
		<?php foreach ( $ccs_tiles as $ccs_tile ) : ?>
			<?php
			$ccs_slug = $ccs_tile->post_name;
			$ccs_name = function_exists( 'ccs_service_menu_label' ) ? ccs_service_menu_label( get_the_title( $ccs_tile ) ) : get_the_title( $ccs_tile );
			$ccs_own  = ! empty( $ccs_photos[ $ccs_slug ] ) && file_exists( get_template_directory() . '/assets/images/' . $ccs_photos[ $ccs_slug ] ) ? $ccs_photos[ $ccs_slug ] : '';
			?>
			<li class="svc-tile">
				<a class="svc-tile__link" href="<?php echo esc_url( get_permalink( $ccs_tile ) ); ?>">
					<span class="svc-tile__media" aria-hidden="true">
						<?php
						if ( $ccs_own ) {
							$ccs_dims = wp_getimagesize( get_template_directory() . '/assets/images/' . $ccs_own );
							printf(
								'<img src="%1$s" alt="" width="%2$d" height="%3$d" loading="lazy" decoding="async"%4$s>',
								esc_url( get_template_directory_uri() . '/assets/images/' . $ccs_own ),
								is_array( $ccs_dims ) ? (int) $ccs_dims[0] : 900,
								is_array( $ccs_dims ) ? (int) $ccs_dims[1] : 1125,
								ccs_theme_image_srcset( $ccs_own, $ccs_sizes ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in ccs_theme_image_srcset().
							);
						} elseif ( function_exists( 'ccs_service_chosen_photo' ) && ccs_service_chosen_photo( $ccs_slug ) ) {
							echo ccs_service_card_photo( $ccs_slug, $ccs_sizes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in ccs_service_card_photo().
						} elseif ( has_post_thumbnail( $ccs_tile ) ) {
							echo wp_get_attachment_image( get_post_thumbnail_id( $ccs_tile ), 'large', false, array( 'alt' => '', 'loading' => 'lazy', 'sizes' => $ccs_sizes ) );
						} else {
							// No photo yet: the service's icon on the tint, so the row stays even.
							echo '<span class="svc-tile__icon">' . ccs_icon( ccs_service_icon( $ccs_slug ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from ccs_icon().
						}
						?>
					</span>
					<span class="svc-tile__name">
						<?php echo esc_html( $ccs_name ); ?>
						<?php if ( '' !== $ccs_town ) : ?>
							<?php /* translators: %s: town name. The town is said once in the heading; screen readers hear it with each link so the link makes sense alone. */ ?>
							<span class="screen-reader-text"><?php echo esc_html( sprintf( __( 'in %s', 'ccs-wp-theme' ), $ccs_town ) ); ?></span>
						<?php endif; ?>
					</span>
					<span class="svc-tile__arrow" aria-hidden="true">&rarr;</span>
				</a>
				<?php echo function_exists( 'ccs_service_price_tag' ) ? ccs_service_price_tag( $ccs_slug ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<div class="svc-rail__nav" data-ccs-rail-nav hidden>
		<?php
		// Back to the start, back one, forward one, forward to the end (client, 11 Dec 2026).
		$ccs_rail_buttons = array(
			'first' => array( 'chevron-first', __( 'Back to the first service', 'ccs-wp-theme' ) ),
			'prev'  => array( 'chevron-left', __( 'Previous service', 'ccs-wp-theme' ) ),
			'next'  => array( 'chevron-right', __( 'Next service', 'ccs-wp-theme' ) ),
			'last'  => array( 'chevron-last', __( 'Forward to the last service', 'ccs-wp-theme' ) ),
		);
		foreach ( $ccs_rail_buttons as $ccs_rail_key => $ccs_rail_button ) :
			?>
			<button type="button" class="svc-rail__btn" data-ccs-rail-<?php echo esc_attr( $ccs_rail_key ); ?> aria-label="<?php echo esc_attr( $ccs_rail_button[1] ); ?>"><?php echo ccs_icon( $ccs_rail_button[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from ccs_icon(). ?></button>
		<?php endforeach; ?>
	</div>
</div>
