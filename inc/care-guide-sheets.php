<?php
/**
 * The plain care guide design ('layout' => 'sheet' in care-guide-booklets.php).
 *
 * Follows the care plan guide the client supplied and liked (22 Dec 2026):
 * white pages, very large bold titles, plum numbers, tick boxes, a plum
 * prompt and writing lines, with one illustration on the cover. The back
 * page was the part she disliked, so it is rebuilt here in the same style as
 * its own page, not a second cover (client: "back should not mirror front";
 * she chose this of two options): the illustration whole in the upper part,
 * then three things on plum: the heading, the phone number with the QR
 * code, and the logo. The small print is on the How we work page. How CCS works has its own inside
 * page before it. The illustrations, the drawn
 * underline and the spark marks are the client's own (assets/images/guides).
 *
 * @package ccs-wp-theme
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- $h['img'] and $foot escape their own output; $title is escaped inside ccs_sheet_title().

/**
 * The cover title, with one phrase picked out in plum italic and underlined.
 *
 * @param string $title  The title.
 * @param string $accent The phrase to pick out, as it appears in the title.
 * @return string
 */
function ccs_sheet_title( $title, $accent ) {
	$safe = esc_html( $title );
	if ( '' === $accent || false === strpos( $title, $accent ) ) {
		return $safe;
	}
	return str_replace( esc_html( $accent ), '<em>' . esc_html( $accent ) . '</em>', $safe );
}

/**
 * Every page of the guide, cover to back.
 *
 * @param array $b Booklet data.
 * @param array $h Helpers and contact details from ccs_booklet_html().
 * @return void
 */
function ccs_booklet_sheet_pages( $b, $h ) {
	$num  = static function ( $n ) {
		return sprintf( '%02d', (int) $n );
	};
	$foot = static function ( $key ) use ( $h, $num ) {
		return '<footer class="bs-foot"><span>' . esc_html( $h['brand'] ) . '</span><span>' . $num( $h['page_of'][ $key ] + 1 ) . '</span></footer>';
	};
	$rows = array( array( 'start', __( 'Before you start', 'ccs-wp-theme' ), $b['start_about'] ) );
	foreach ( $b['sections'] as $k => $s ) {
		$rows[] = array( 'section-' . $k, $s['title'], $s['about'] );
	}
	if ( ! empty( $b['knowing'] ) ) {
		$rows[] = array( 'knowing', $b['knowing']['title'], $b['knowing']['about'] );
	}
	$rows[] = array( 'ours', $b['ours']['title'], $b['ours']['lede'] );
	?>
<section class="bk-sheet bs bs-cover" data-page="cover">
	<h1><?php echo ccs_sheet_title( $b['title'], $b['accent'] ?? '' ); ?></h1>
	<p class="bs-cover__sub"><?php echo esc_html( $b['subtitle'] ); ?></p>
	<?php echo $h['img']( $b['cover_image'], 'bs-cover__art' ) . $h['img']( 'guides/sparks-left.svg', 'bs-spark bs-spark--left' ) . $h['img']( 'guides/sparks-right.svg', 'bs-spark bs-spark--right' ); ?>
	<div class="bs-cover__band"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/brand/ccs-logo-long-white.png' ); ?>" alt="<?php echo esc_attr( $h['brand'] ); ?>"></div>
</section>

<section class="bk-sheet bs bs-contents" data-page="contents">
	<div class="bs-main bs-fit">
		<h2 class="bs-title"><?php esc_html_e( 'Contents', 'ccs-wp-theme' ); ?></h2>
		<ol class="bs-toc">
			<?php foreach ( $rows as $row ) : ?>
			<li><span class="bs-big"><?php echo esc_html( $num( $h['page_of'][ $row[0] ] + 1 ) ); ?></span><div><h3><?php echo esc_html( $row[1] ); ?></h3><p><?php echo esc_html( $row[2] ); ?></p></div></li>
			<?php endforeach; ?>
		</ol>
	</div>
	<?php echo $foot( 'contents' ); ?>
</section>

<section class="bk-sheet bs bs-start" data-page="start">
	<div class="bs-main bs-fit">
		<div class="bs-start__top">
			<h2 class="bs-title"><?php esc_html_e( 'Before you start', 'ccs-wp-theme' ); ?></h2>
			<p class="bs-lede"><?php echo esc_html( $b['start_lede'] ); ?></p>
		</div>
		<ol class="bs-steps">
			<?php foreach ( $b['steps'] as $n => $step ) : ?>
			<li><span class="bs-big"><?php echo esc_html( $num( $n + 1 ) ); ?></span><div><h3><?php echo esc_html( $step[0] ); ?></h3><p><?php echo esc_html( $step[1] ); ?></p></div></li>
			<?php endforeach; ?>
		</ol>
		<?php if ( ! empty( $b['start_note'] ) ) : ?>
		<p class="bs-note"><strong><?php echo esc_html( $b['start_note'][0] ); ?></strong> <?php echo esc_html( $b['start_note'][1] ); ?></p>
		<?php endif; ?>
	</div>
	<?php echo $foot( 'start' ); ?>
</section>

	<?php foreach ( $b['sections'] as $k => $s ) : ?>
<section class="bk-sheet bs bs-check" data-page="<?php echo esc_attr( 'section-' . $k ); ?>">
	<div class="bs-main bs-fit">
		<h2 class="bs-title"><?php echo esc_html( $s['title'] ); ?></h2>
		<p class="bs-lede"><?php echo esc_html( $s['why'] ); ?></p>
		<?php // Every checklist page has seven rows, so the question, the hint and the writing lines sit at the same height on each (design review, 22 Dec 2026). A date to fill in takes the seventh row. ?>
		<ul class="bs-checks">
			<?php foreach ( $s['checks'] as $item ) : ?>
			<li><span class="bs-box" aria-hidden="true"></span><span><?php echo esc_html( $item ); ?></span></li>
			<?php endforeach; ?>
			<?php if ( ! empty( $s['date'] ) ) : ?>
			<li class="bs-date"><strong><?php echo esc_html( $s['date'] ); ?></strong><span></span></li>
			<?php endif; ?>
		</ul>
		<h3 class="bs-ask"><?php echo esc_html( $s['ask'] ); ?></h3>
		<p class="bs-hint"><?php echo esc_html( $s['tip'] ); ?></p>
		<div class="bs-lines" aria-hidden="true"><?php echo str_repeat( '<span></span>', 5 ); ?></div>
	</div>
	<?php echo $foot( 'section-' . $k ); ?>
</section>
	<?php endforeach; ?>

<?php if ( ! empty( $b['knowing'] ) ) : ?>
<section class="bk-sheet bs bs-knowing" data-page="knowing">
	<div class="bs-main bs-fit">
		<h2 class="bs-title"><?php echo esc_html( $b['knowing']['title'] ); ?></h2>
		<?php // No numbers: these are facts, not steps. Heading in a left column, text beside it, and one fact set large in a tinted band at the foot (guide design research, 22 Dec 2026). ?>
		<div class="bs-labels">
			<?php foreach ( $b['knowing']['items'] as $item ) : ?>
			<div><h3><?php echo esc_html( $item[0] ); ?></h3><p><?php echo esc_html( $item[1] ); ?></p></div>
			<?php endforeach; ?>
		</div>
		<?php if ( ! empty( $b['knowing']['pull'] ) ) : ?>
		<p class="bs-pull"><?php echo esc_html( $b['knowing']['pull'] ); ?></p>
		<?php endif; ?>
	</div>
	<?php echo $foot( 'knowing' ); ?>
</section>
<?php endif; ?>

<section class="bk-sheet bs bs-start bs-ours" data-page="ours">
	<div class="bs-main bs-fit">
		<div class="bs-start__top">
			<h2 class="bs-title"><?php echo esc_html( $b['ours']['title'] ); ?></h2>
			<p class="bs-lede"><?php echo esc_html( $b['ours']['lede'] ); ?></p>
		</div>
		<?php // No numbers: four facts with plum headings in one column under a large opening line. The client chose this from three rendered options (22 Dec 2026). ?>
		<div class="bs-points">
			<?php foreach ( $b['ours']['points'] as $pt ) : ?>
			<div><h3><?php echo esc_html( $pt[0] ); ?></h3><p><?php echo esc_html( $pt[1] ); ?></p></div>
			<?php endforeach; ?>
		</div>
		<p class="bs-note"><strong><?php esc_html_e( 'Where the facts in this guide come from:', 'ccs-wp-theme' ); ?></strong> <?php echo esc_html( implode( '; ', $b['sources'] ) . '.' ); ?></p>
		<p class="bs-note"><?php echo esc_html( $h['brand'] . ', ' . $h['address'] . '.' ); ?> <?php /* translators: %s: month and year. */ echo esc_html( sprintf( __( 'Information checked %s. This guide is general information, not advice about a particular person’s care.', 'ccs-wp-theme' ), $b['checked'] ) ); ?></p>
	</div>
	<?php echo $foot( 'ours' ); ?>
</section>

<section class="bk-sheet bs bs-back bs-back--<?php echo esc_attr( $b['back_style'] ?? 'split' ); ?>" data-page="end">
	<?php echo $h['img']( $b['back_image'], 'bs-back__art' ); ?>
	<div class="bs-back__text">
		<div>
			<h2 class="bs-title"><?php esc_html_e( 'Talk it through with us', 'ccs-wp-theme' ); ?></h2>
			<p class="bs-lede"><?php esc_html_e( 'A first conversation is free, and there’s nothing to sign.', 'ccs-wp-theme' ); ?></p>
		</div>
		<?php
		// The area code, then the number with no second space, as the client
		// asked (22 Dec 2026). She later had the "Tel:" label removed.
		$digits = preg_replace( '/\D/', '', (string) $h['phone'] );
		$tel    = 11 === strlen( $digits ) ? substr( $digits, 0, 5 ) . ' ' . substr( $digits, 5 ) : $h['phone'];
		?>
		<div class="bs-back__call">
			<p class="bs-back__phone"><?php echo esc_html( $tel ); ?></p>
			<figure><?php echo $h['img']( 'qr/book-a-consultation.png', '' ); ?></figure>
			<p class="bs-back__hours"><?php echo esc_html( $h['hours'] ); ?></p>
			<p class="bs-back__web"><?php echo esc_html( $h['book'] ); ?></p>
		</div>
		<img class="bs-back__logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/brand/ccs-logo-long-white.png' ); ?>" alt="<?php echo esc_attr( $h['brand'] ); ?>">
	</div>
</section>
	<?php
}
// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
