<?php
/**
 * The care guide page design ('layout' => 'guide' in care-guide-booklets.php).
 *
 * One design, repeated, so the guide reads as one thing (client, 22 Dec 2026:
 * "spacing is awful", "arrows are so random"). Every page shares the same
 * margins and the same gaps, with its title in the same place. A topic page
 * is text on white above a plum band; the band holds the question to think
 * about and one large drawing from the client's packs. No arrows or lines.
 * Spacing lives in booklet-guide.css as one scale.
 *
 * @package ccs-wp-theme
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- $h['img'], $art and $foot escape their own output.

/**
 * Every page of the guide, cover to back.
 *
 * @param array $b Booklet data.
 * @param array $h Helpers and contact details from ccs_booklet_html().
 * @return void
 */
function ccs_booklet_guide_pages( $b, $h ) {
	$foot = static function ( $key ) use ( $h ) {
		return '<footer class="bg-foot"><span>' . esc_html( $h['brand'] ) . '</span><span>' . ( (int) $h['page_of'][ $key ] + 1 ) . '</span></footer>';
	};
	$art  = static function ( $name, $class ) use ( $h ) {
		return $h['img']( 'doodles/large/' . $name . '.png', $class );
	};
	?>
<section class="bk-sheet bg bg-cover" data-page="cover">
	<div class="bg-main">
		<img class="bg-cover__logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/brand/ccs-logo-long-white.png' ); ?>" alt="<?php echo esc_attr( $h['brand'] ); ?>">
		<h1><?php echo esc_html( $b['title'] ); ?></h1>
		<p class="bg-cover__sub"><?php echo esc_html( $b['subtitle'] ); ?></p>
		<p class="bg-cover__foot"><?php esc_html_e( 'A care guide for families', 'ccs-wp-theme' ); ?><br><?php esc_html_e( 'Free to print and keep', 'ccs-wp-theme' ); ?></p>
	</div>
	<?php echo $art( $b['doodle'], 'bg-cover__art' ); ?>
</section>

<section class="bk-sheet bg bg-glance" data-page="glance">
	<div class="bg-main bg-fit">
		<h2><?php esc_html_e( 'At a glance', 'ccs-wp-theme' ); ?></h2>
		<p class="bg-lede"><?php echo esc_html( $b['intro'][0] ); ?></p>
		<table class="bg-table">
			<thead><tr><th scope="col"><?php esc_html_e( 'Page', 'ccs-wp-theme' ); ?></th><?php foreach ( $b['glance_cols'] as $col ) : ?><th scope="col"><?php echo esc_html( $col ); ?></th><?php endforeach; ?></tr></thead>
			<tbody>
			<?php foreach ( $b['sections'] as $k => $s ) : ?>
				<tr>
					<td class="bg-table__page"><?php echo (int) $h['page_of'][ 'section-' . $k ] + 1; ?></td>
					<th scope="row"><?php echo esc_html( $s['title'] ); ?></th>
					<td><?php echo esc_html( $s['glance'][0] ); ?></td>
					<td><?php echo esc_html( $s['glance'][1] ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<p class="bg-tip"><strong><?php esc_html_e( 'Tip:', 'ccs-wp-theme' ); ?></strong> <?php echo esc_html( $b['how_tip'] ); ?></p>
	</div>
	<?php echo $foot( 'glance' ); ?>
</section>

	<?php foreach ( $b['sections'] as $k => $s ) : ?>
<section class="bk-sheet bg bg-topic" data-page="<?php echo esc_attr( 'section-' . $k ); ?>">
	<div class="bg-main bg-fit">
		<header class="bg-head"><span class="bg-no"><?php echo esc_html( sprintf( '%02d', $k + 1 ) ); ?></span><h2><?php echo esc_html( $s['title'] ); ?></h2></header>
		<p class="bg-lede"><?php echo esc_html( $s['why'] ); ?></p>
		<div class="bg-points">
			<?php foreach ( $s['points'] as $pt ) : ?>
			<div><h3><?php echo esc_html( rtrim( $pt[0], '.' ) ); ?></h3><p><?php echo esc_html( $pt[1] ); ?></p></div>
			<?php endforeach; ?>
		</div>
		<p class="bg-tip"><strong><?php esc_html_e( 'Tip:', 'ccs-wp-theme' ); ?></strong> <?php echo esc_html( $s['tip'] ); ?></p>
	</div>
	<div class="bg-band">
		<p class="bg-ask"><?php echo esc_html( $s['write'][0] ); ?></p>
		<?php echo $art( $s['doodle'], 'bg-band__art' ) . $foot( 'section-' . $k ); ?>
	</div>
</section>
	<?php endforeach; ?>

<section class="bk-sheet bg bg-notes" data-page="notes">
	<div class="bg-main bg-fit">
		<h2><?php esc_html_e( 'Your notes', 'ccs-wp-theme' ); ?></h2>
		<p class="bg-lede"><?php echo esc_html( $b['how'][2] ); ?></p>
		<div class="bg-notes__list">
			<?php foreach ( $b['sections'] as $s ) : ?>
			<div><p><?php echo esc_html( $s['write'][0] ); ?></p><span></span><span></span><span></span></div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php echo $foot( 'notes' ); ?>
</section>

<section class="bk-sheet bg bg-end" data-page="end">
	<div class="bg-main bg-fit">
		<div class="bg-end__ours">
			<h2><?php echo esc_html( $b['ours']['title'] ); ?></h2>
			<p class="bg-lede"><?php echo esc_html( $b['ours']['lede'] ); ?></p>
			<?php foreach ( $b['ours']['points'] as $pt ) : ?><p><?php echo esc_html( $pt ); ?></p><?php endforeach; ?>
			<?php if ( '' !== $h['rating'] && empty( $b['ours']['no_rating'] ) ) : ?>
				<p><?php /* translators: %s: CQC rating, e.g. Good. */ echo esc_html( sprintf( __( 'We are rated %s by the Care Quality Commission.', 'ccs-wp-theme' ), $h['rating'] ) ); ?></p>
			<?php endif; ?>
		</div>
		<div class="bg-end__call">
			<div>
				<h3><?php esc_html_e( 'Talk it through with us', 'ccs-wp-theme' ); ?></h3>
				<p><?php esc_html_e( 'A first conversation is free, and there’s nothing to sign.', 'ccs-wp-theme' ); ?></p>
				<p class="bg-end__phone"><?php echo esc_html( $h['phone'] ); ?></p>
				<p><?php echo esc_html( $h['hours'] ); ?></p>
				<p class="bg-end__web"><?php esc_html_e( 'Or book a free consultation at', 'ccs-wp-theme' ); ?><br><strong><?php echo esc_html( $h['book'] ); ?></strong></p>
			</div>
			<figure><?php echo $h['img']( 'qr/book-a-consultation.png', '' ); ?><figcaption><?php esc_html_e( 'Scan to book', 'ccs-wp-theme' ); ?></figcaption></figure>
		</div>
		<div class="bg-end__small">
			<p><?php esc_html_e( 'Where the facts in this guide come from:', 'ccs-wp-theme' ); ?> <?php echo esc_html( implode( '; ', $b['sources'] ) . '.' ); ?></p>
			<p><?php echo esc_html( $h['brand'] . ', ' . $h['address'] . '.' ); ?> <?php /* translators: %s: month and year. */ echo esc_html( sprintf( __( 'Information checked %s. This guide is general information, not advice about a particular person’s care.', 'ccs-wp-theme' ), $b['checked'] ) ); ?></p>
		</div>
	</div>
	<?php echo $art( 'two-mugs', 'bg-end__art' ) . $foot( 'end' ); ?>
</section>
	<?php
}
// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
