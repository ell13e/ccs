<?php
/**
 * The bold care guide layout: whole pages of flat colour, one looping line
 * travelling through the guide, and the client's drawings at full size.
 *
 * A line is either a ribbon that runs off the page edge, with its arrowhead
 * out of sight, or an arrow that points at something to act on (a phone
 * number, the QR code). Never an arrow pointing at nothing (client, 22 Dec
 * 2026: "all the arrows make no sense").
 *
 * Follows the client's references of 22 Dec 2026 (Lagerhaus, Sonbola,
 * OfficeRnD and similar). Structure only. The lines and drawings are from the
 * client's own packs (assets/images/doodles/README.md); nothing is drawn here.
 * Used by guides with 'layout' => 'bold' in care-guide-booklets.php.
 *
 * @package ccs-wp-theme
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- $h['img'], $h['photo'], ccs_bold_line() and ccs_bold_contact() escape their own output.

/**
 * A looping line from the Hand Drawn Arrows pack, inline so that it stays
 * sharp at any size and takes the page's colour.
 *
 * @param int    $n     Number in the pack.
 * @param string $class CSS class that places it.
 * @return string
 */
function ccs_bold_line( $n, $class ) {
	$file = get_template_directory() . '/assets/images/doodles/lines/line-' . (int) $n . '.svg';
	if ( ! file_exists( $file ) ) {
		return '';
	}
	$svg = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a theme file.
	if ( ! preg_match( '/viewBox="([\d. ]+)"/', $svg, $box ) || ! preg_match( '/<path[^>]* d="([^"]+)"/', $svg, $path ) ) {
		return '';
	}
	return '<svg class="bb-line ' . esc_attr( $class ) . '" viewBox="' . esc_attr( $box[1] ) . '" aria-hidden="true"><path fill="currentColor" d="' . esc_attr( $path[1] ) . '"/></svg>';
}

/**
 * Who to contact.
 *
 * @param array $c Contact data.
 * @return string
 */
function ccs_bold_contact( $c ) {
	return '<div class="bb-contact"><h3>' . esc_html( $c['name'] ) . '</h3><p class="bb-phone">' . esc_html( $c['phone'] ) . '</p><p>' . esc_html( $c['hours'] ) . '</p>' . ( '' === $c['web'] ? '' : '<p>' . esc_html( $c['web'] ) . '</p>' ) . '</div>';
}

/**
 * A section's points.
 *
 * @param array  $s   Section data.
 * @param string $tag List tag: div, or ol for numbered steps.
 * @return string
 */
function ccs_bold_points( $s, $tag = 'div' ) {
	$out = '';
	foreach ( $s['points'] as $pt ) {
		$item = '<h3>' . esc_html( rtrim( $pt[0], '.' ) ) . '</h3><p>' . esc_html( $pt[1] ) . '</p>';
		$out .= 'ol' === $tag ? '<li>' . $item . '</li>' : '<div>' . $item . '</div>';
	}
	return '<' . $tag . ' class="bb-points">' . $out . '</' . $tag . '>';
}

/**
 * Every page of the guide, cover to back.
 *
 * @param array $b Booklet data.
 * @param array $h Helpers and contact details from ccs_booklet_html().
 * @return void
 */
function ccs_booklet_bold_pages( $b, $h ) {
	$sec  = $b['sections'];
	$tip  = static function ( $text ) {
		return '' === (string) $text ? '' : '<p class="bb-tip"><strong>' . esc_html__( 'Tip:', 'ccs-wp-theme' ) . '</strong> ' . esc_html( $text ) . '</p>';
	};
	$foot = static function ( $key ) use ( $h ) {
		return '<footer class="bb-foot"><span>' . esc_html( $h['brand'] ) . '</span><span>' . ( (int) $h['page_of'][ $key ] + 1 ) . '</span></footer>';
	};
	$art  = static function ( $name, $class ) use ( $h ) {
		return $h['img']( 'doodles/large/' . $name . '.png', 'bb-art ' . $class );
	};
	$page = array( 'pay-0', 'pay-1', 'pay-2', 'pay-3' );
	?>
<section class="bk-sheet bb bb-cover bb--plum" data-page="cover">
	<?php echo ccs_bold_line( 114, 'bb-cover__line' ) . $art( 'jar-of-hearts', 'bb-cover__art' ); ?>
	<img class="bb-cover__logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/brand/ccs-logo-long-white.png' ); ?>" alt="<?php echo esc_attr( $h['brand'] ); ?>">
	<h1><?php echo esc_html( $b['title'] ); ?></h1>
	<p class="bb-cover__sub"><?php echo esc_html( $b['subtitle'] ); ?></p>
	<p class="bb-cover__foot"><?php esc_html_e( 'A care guide for families', 'ccs-wp-theme' ); ?><br><?php esc_html_e( 'Free to print and keep', 'ccs-wp-theme' ); ?></p>
</section>

<section class="bk-sheet bb bb-glance bb--lilac" data-page="glance">
	<?php echo ccs_bold_line( 14, 'bb-glance__line' ); ?>
	<h2><?php esc_html_e( 'At a glance', 'ccs-wp-theme' ); ?></h2>
	<p class="bb-lede"><?php echo esc_html( $b['intro'][0] ); ?></p>
	<div class="bb-grid">
		<?php foreach ( $sec as $k => $s ) : ?>
		<div>
			<p class="bb-num"><?php echo (int) $h['page_of'][ $page[ $k ] ] + 1; ?></p>
			<h3><?php echo esc_html( $s['title'] ); ?></h3>
			<p><?php echo esc_html( $s['glance'][0] ); ?></p>
			<p class="bb-grid__who"><?php echo esc_html( $s['glance'][1] ); ?></p>
		</div>
		<?php endforeach; ?>
	</div>
	<div class="bb-start">
		<h3><?php echo esc_html( $b['how_title'] ); ?></h3>
		<ol><?php foreach ( $b['how'] as $step ) : ?><li><?php echo esc_html( $step ); ?></li><?php endforeach; ?></ol>
	</div>
	<?php echo $foot( 'glance' ); ?>
</section>

	<?php $s = $sec[0]; ?>
<section class="bk-sheet bb bb-council bb--white" data-page="pay-0">
	<?php echo ccs_bold_line( 97, 'bb-council__line' ) . $art( 'handshake', 'bb-council__art' ); // The arrow points at the phone number. ?>
	<h2><?php echo esc_html( $s['title'] ); ?></h2>
	<div class="bb-text">
		<p class="bb-lede"><?php echo esc_html( $s['why'] ); ?></p>
		<?php echo ccs_bold_points( $s ) . ccs_bold_contact( $s['contact'] ); ?>
	</div>
	<div class="bb-circle"><p class="bb-circle__big"><?php echo esc_html( $s['figure'][0] ); ?></p><p><?php echo esc_html( $s['figure'][1] ); ?></p></div>
	<?php echo $foot( 'pay-0' ); ?>
</section>

	<?php $s = $sec[1]; ?>
<section class="bk-sheet bb bb-savings bb--deep" data-page="pay-1">
	<?php echo ccs_bold_line( 80, 'bb-savings__line' ); ?>
	<h2><?php echo esc_html( $s['title'] ); ?></h2>
	<p class="bb-savings__big"><?php echo esc_html( $s['figure'][0] ); ?></p>
	<p class="bb-savings__say"><?php echo esc_html( $s['figure'][1] ); ?></p>
	<div class="bb-savings__more">
		<p class="bb-lede"><?php echo esc_html( $s['why'] ); ?></p>
		<?php echo ccs_bold_points( $s ) . $tip( $s['tip'] ); ?>
	</div>
	<?php echo $foot( 'pay-1' ); ?>
</section>

	<?php $s = $sec[2]; ?>
<section class="bk-sheet bb bb-allowance bb--lilac" data-page="pay-2">
	<h2><?php echo esc_html( $s['title'] ); ?></h2>
	<p class="bb-lede"><?php echo esc_html( $s['why'] ); ?></p>
	<?php echo ccs_bold_points( $s ) . $tip( $s['tip'] ) . $h['photo']( 'bb-allowance__photo', $s['photo'] ); ?>
	<div class="bb-circle"><?php echo ccs_bold_contact( $s['contact'] ); ?></div>
	<?php echo $foot( 'pay-2' ); ?>
</section>

	<?php $s = $sec[3]; ?>
<section class="bk-sheet bb bb-nhs bb--pop" data-page="pay-3">
	<?php echo ccs_bold_line( 98, 'bb-nhs__line' ) . $art( 'stethoscope', 'bb-nhs__art' ); ?>
	<h2><?php echo esc_html( $s['title'] ); ?></h2>
	<p class="bb-lede"><?php echo esc_html( $s['why'] ); ?></p>
	<?php echo ccs_bold_points( $s, 'ol' ); ?>
	<div class="bb-nhs__foot"><?php echo $tip( $s['tip'] ) . ccs_bold_contact( $s['contact'] ); ?></div>
	<?php echo $foot( 'pay-3' ); ?>
</section>

	<?php $c = $b['compare']; ?>
<section class="bk-sheet bb bb-track bb--white" data-page="compare">
	<?php echo ccs_bold_line( 15, 'bb-track__line' ); ?>
	<h2><?php echo esc_html( $c['title'] ); ?></h2>
	<p class="bb-lede"><?php echo esc_html( $c['lede'] ); ?></p>
	<table>
		<thead><tr><td></td><?php foreach ( $c['cols'] as $col ) : ?><th scope="col"><?php echo esc_html( $col ); ?></th><?php endforeach; ?></tr></thead>
		<tbody>
			<?php foreach ( $c['rows'] as $row ) : ?>
			<tr><th scope="row"><?php echo esc_html( $row ); ?></th><?php echo str_repeat( '<td></td>', count( $c['cols'] ) ); ?></tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php echo $tip( $b['how_tip'] ) . $foot( 'compare' ); ?>
</section>

<section class="bk-sheet bb bb-end bb--plum" data-page="end">
	<?php echo ccs_bold_line( 46, 'bb-end__line' ) . $art( 'two-mugs', 'bb-end__art' ); // The arrow points at the QR code. ?>
	<h2><?php echo esc_html( $b['ours']['title'] ); ?></h2>
	<div class="bb-end__ours">
		<p class="bb-lede"><?php echo esc_html( $b['ours']['lede'] ); ?></p>
		<?php foreach ( $b['ours']['points'] as $pt ) : ?><p><?php echo esc_html( $pt ); ?></p><?php endforeach; ?>
		<?php if ( '' !== $h['rating'] && empty( $b['ours']['no_rating'] ) ) : ?>
			<p><?php /* translators: %s: CQC rating, e.g. Good. */ echo esc_html( sprintf( __( 'We are rated %s by the Care Quality Commission.', 'ccs-wp-theme' ), $h['rating'] ) ); ?></p>
		<?php endif; ?>
	</div>
	<div class="bb-end__call">
		<h3><?php esc_html_e( 'Talk it through with us', 'ccs-wp-theme' ); ?></h3>
		<p><?php esc_html_e( 'A first conversation is free, and there’s nothing to sign.', 'ccs-wp-theme' ); ?></p>
		<p class="bb-end__phone"><?php echo esc_html( $h['phone'] ); ?></p>
		<p><?php echo esc_html( $h['hours'] ); ?></p>
		<p class="bb-end__web"><?php esc_html_e( 'Or book a free consultation at', 'ccs-wp-theme' ); ?><br><strong><?php echo esc_html( $h['book'] ); ?></strong></p>
	</div>
	<figure class="bb-end__qr"><?php echo $h['img']( 'qr/book-a-consultation.png', '' ); ?><figcaption><?php esc_html_e( 'Scan to book', 'ccs-wp-theme' ); ?></figcaption></figure>
	<div class="bb-end__small">
		<p><?php esc_html_e( 'Where the facts in this guide come from:', 'ccs-wp-theme' ); ?> <?php echo esc_html( implode( '; ', $b['sources'] ) . '.' ); ?></p>
		<p><?php echo esc_html( $h['brand'] . ', ' . $h['address'] . '.' ); ?> <?php /* translators: %s: month and year. */ echo esc_html( sprintf( __( 'Information checked %s. This guide is general information, not advice about a particular person’s care.', 'ccs-wp-theme' ), $b['checked'] ) ); ?></p>
	</div>
	<?php echo $foot( 'end' ); ?>
</section>
	<?php
}
// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
