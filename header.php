<?php
/**
 * Header template
 *
 * Top bar (CQC, phone, hours), main header (logo, nav, CTA), optional emergency banner.
 *
 * @package CCS_WP_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ccs_phone           = get_theme_mod( 'ccs_phone', '01622 809 881' );
$ccs_office_hours    = get_theme_mod( 'ccs_office_hours', 'Mon–Fri 9am–5pm' );
$ccs_cqc_url         = get_theme_mod( 'ccs_cqc_url', 'https://www.cqc.org.uk' );
$ccs_cqc_img         = get_theme_mod( 'ccs_cqc_badge_url', '' );
$ccs_emergency_on    = (bool) get_theme_mod( 'ccs_emergency_banner_enabled', false );
$ccs_emergency_text  = get_theme_mod( 'ccs_emergency_banner', '' );
$ccs_emergency_link  = get_theme_mod( 'ccs_emergency_banner_link', '' );
$ccs_emergency       = $ccs_emergency_on && ( $ccs_emergency_text || $ccs_phone );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a href="#main" class="skip-link"><?php esc_html_e( 'Skip to content', 'ccs-wp-theme' ); ?></a>

<?php if ( $ccs_emergency ) : ?>
	<div class="emergency-banner" role="alert">
		<div class="emergency-banner__inner">
			<?php if ( $ccs_emergency_text ) : ?>
				<p class="emergency-banner__text">
					<?php if ( $ccs_emergency_link ) : ?>
						<a href="<?php echo esc_url( $ccs_emergency_link ); ?>"><?php echo wp_kses_post( $ccs_emergency_text ); ?></a>
					<?php else : ?>
						<?php echo wp_kses_post( $ccs_emergency_text ); ?>
					<?php endif; ?>
				</p>
			<?php endif; ?>
			<?php if ( $ccs_phone ) : ?>
				<a href="<?php echo esc_url( 'tel:' . preg_replace( '/\s+/', '', $ccs_phone ) ); ?>" class="emergency-banner__phone btn btn-phone btn-sm"><?php esc_html_e( 'Call now', 'ccs-wp-theme' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
<?php endif; ?>

<header id="masthead" class="site-header" role="banner">
	<?php
	/*
	 * Top utility bar removed 2026-08-19: it added a strip of chrome above the
	 * header that the agreed reference design doesn't have. The phone moved
	 * into the main row as a pill; CQC and office hours are carried by the
	 * hero proof line and the footer instead.
	 */
	?>

	<!-- Main header (CTA-style) -->
	<?php
	$ccs_contact = function_exists( 'ccs_get_contact_info' ) ? ccs_get_contact_info() : array( 'phone' => $ccs_phone, 'phone_link' => $ccs_phone ? 'tel:' . preg_replace( '/\s+/', '', $ccs_phone ) : '' );
	// Resolve the real Contact permalink; the previous home_url( '/contact/' )
	// default pointed at a URL that doesn't exist (the page slug is contact-us).
	$ccs_contact_default = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'contact-us' ) : home_url( '/contact-us/' );
	$ccs_cta_url = get_theme_mod( 'ccs_cta_url', $ccs_contact_default );
	// "Switch to us": families unhappy with their current provider. Its own page
	// since Nov 2026 (inc/switching.php); a Customizer URL still overrides.
	$ccs_switch_url = function_exists( 'ccs_switch_url' ) ? ccs_switch_url() : get_theme_mod( 'ccs_switch_to_us_url', $ccs_contact_default );

	// On careers pages, show careers menu if assigned; otherwise primary.
	$ccs_careers_page_ids = (array) get_option( 'ccs_careers_page_ids', array() );
	$ccs_is_careers_context = false;
	if ( is_page() ) {
		$ccs_page_id = get_queried_object_id();
		if ( in_array( $ccs_page_id, array_values( $ccs_careers_page_ids ), true ) ) {
			$ccs_is_careers_context = true;
		} else {
			$ccs_ancestors = get_post_ancestors( $ccs_page_id );
			foreach ( $ccs_ancestors as $ccs_aid ) {
				$ccs_p = get_post( $ccs_aid );
				if ( $ccs_p && $ccs_p->post_name === 'careers' ) {
					$ccs_is_careers_context = true;
					break;
				}
			}
		}
	}
	$ccs_nav_location = ( $ccs_is_careers_context && has_nav_menu( 'careers' ) ) ? 'careers' : 'primary';
	?>
	<?php
	/*
	 * container container--lg — the site's one standard content width
	 * (1024px, design-system.css), used everywhere except this header and the
	 * homepage hero. Those two used their own separate rules pinned to
	 * --bp-xl (1440px) instead, so on any viewport wider than about 1120px the
	 * logo and nav sat up to 160-200px further out than every heading on every
	 * page beneath them — provable with getBoundingClientRect, not a matter of
	 * taste. Reusing the real classes here (see assets/css/header.css,
	 * .header-container now only adds the transparent background and vertical
	 * padding) means there is exactly one rule for "the site's content width,"
	 * not two that can quietly drift apart again.
	 */
	?>
	<div class="header-container container container--lg">
		<div class="header-inner-wrapper">
			<div class="header-logo">
				<?php
				$ccs_logo_rel     = '/assets/images/brand/ccs-logo-long.png';
				$ccs_logo_default = get_template_directory() . $ccs_logo_rel;
				if ( has_custom_logo() ) :
					the_custom_logo();
				elseif ( file_exists( $ccs_logo_default ) ) :
					// Packaged brand lockup, so the header shows the real logo rather than
					// plain text before anyone uploads one in the Customizer.
					?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-link logo-link--img" rel="home">
						<img
							src="<?php echo esc_url( get_template_directory_uri() . $ccs_logo_rel ); ?>"
							alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
							class="header-logo__img"
							width="1617"
							height="276"
						>
					</a>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-link" rel="home"><?php bloginfo( 'name' ); ?></a>
				<?php endif; ?>
			</div>

			<button type="button" id="mobile-menu-button" class="mobile-menu-btn" aria-expanded="false" aria-controls="mobile-navigation" aria-label="<?php esc_attr_e( 'Open menu', 'ccs-wp-theme' ); ?>">
				<span class="mobile-menu-btn__icon" aria-hidden="true"></span>
			</button>

			<nav id="site-navigation" class="nav-desktop" aria-label="<?php esc_attr_e( 'Primary navigation', 'ccs-wp-theme' ); ?>">
				<?php
				if ( has_nav_menu( $ccs_nav_location ) ) {
					wp_nav_menu(
						array(
							'theme_location'  => $ccs_nav_location,
							'menu_id'         => 'primary-menu',
							'menu_class'      => 'nav-list',
							'container'       => false,
							'fallback_cb'     => false,
							'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
							'link_class'      => 'nav-link',
						)
					);
				} elseif ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location'  => 'primary',
							'menu_id'         => 'primary-menu',
							'menu_class'      => 'nav-list',
							'container'       => false,
							'fallback_cb'     => false,
							'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
							'link_class'      => 'nav-link',
						)
					);
				} else {
					ccs_primary_menu_fallback();
				}
				?>
			</nav>

			<div class="header-actions">
				<?php
				/*
				 * Two actions only. "Book a free consultation" is deliberately absent:
				 * the hero and page-level CTAs carry it, so repeating it here just
				 * competed with itself.
				 */
				?>
				<?php if ( ! empty( $ccs_contact['phone'] ) ) : ?>
					<a href="<?php echo esc_url( $ccs_contact['phone_link'] ); ?>" class="header-actions__phone btn btn-primary">
						<?php echo esc_html( $ccs_contact['phone'] ); ?>
					</a>
				<?php endif; ?>
				<?php
				/*
				 * Quiet, not a second filled pill: the phone is this header's one
				 * primary action, and two filled buttons side by side made them
				 * compete on every page (CCS/CLAUDE.md rule 8).
				 */
				?>
				<?php
				/*
				 * Not on careers pages: "Switch to us" is for families changing
				 * provider, which means nothing to someone looking for a job there.
				 */
				if ( ! $ccs_is_careers_context ) :
					?>
					<a href="<?php echo esc_url( $ccs_switch_url ); ?>" class="header-actions__switch btn btn-quiet btn-sheen"><?php esc_html_e( 'Switch to us', 'ccs-wp-theme' ); ?></a>
				<?php else : ?>
					<?php
					/*
					 * The way back. The careers header swaps in the careers menu, which
					 * left no route to the care side but the logo (client, Nov 2026).
					 */
					?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header-actions__switch btn btn-quiet btn-sheen"><?php esc_html_e( 'Looking for care?', 'ccs-wp-theme' ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<div id="mobile-navigation" class="mobile-menu" aria-label="<?php esc_attr_e( 'Mobile navigation', 'ccs-wp-theme' ); ?>" hidden>
			<nav class="mobile-menu-content" aria-label="<?php esc_attr_e( 'Primary navigation', 'ccs-wp-theme' ); ?>">
				<?php
				if ( has_nav_menu( $ccs_nav_location ) ) {
					wp_nav_menu(
						array(
							'theme_location'  => $ccs_nav_location,
							'menu_id'         => 'mobile-menu-list',
							'menu_class'      => 'mobile-menu-list',
							'container'       => false,
							'fallback_cb'     => false,
							'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
							'link_class'      => 'mobile-menu-link',
						)
					);
				} elseif ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location'  => 'primary',
							'menu_id'         => 'mobile-menu-list',
							'menu_class'      => 'mobile-menu-list',
							'container'       => false,
							'fallback_cb'     => false,
							'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
							'link_class'      => 'mobile-menu-link',
						)
					);
				} else {
					ccs_primary_menu_fallback_mobile();
				}
				?>
			</nav>
			<div class="mobile-menu__actions">
				<?php if ( $ccs_is_careers_context ) : ?>
					<?php
					// Careers: the job seeker's action, then the way back to the care site.
					$ccs_vacancies_url = function_exists( 'ccs_page_url' ) ? ccs_page_url( 'current-vacancies' ) : home_url( '/careers/current-vacancies/' );
					?>
					<a href="<?php echo esc_url( $ccs_vacancies_url ); ?>" class="mobile-menu__cta btn btn-primary"><?php esc_html_e( 'See current vacancies', 'ccs-wp-theme' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mobile-menu__switch btn btn-quiet"><?php esc_html_e( 'Looking for care? Go to our care site', 'ccs-wp-theme' ); ?></a>
				<?php else : ?>
					<a href="<?php echo esc_url( $ccs_cta_url ); ?>" class="mobile-menu__cta btn btn-primary"><?php esc_html_e( 'Book a free consultation', 'ccs-wp-theme' ); ?></a>
					<a href="<?php echo esc_url( $ccs_switch_url ); ?>" class="mobile-menu__switch btn btn-quiet"><?php esc_html_e( 'Switch to us', 'ccs-wp-theme' ); ?></a>
				<?php endif; ?>
			</div>
			<?php
			/*
			 * The phone, hours and office at the foot of the menu (Nov 2026,
			 * client: "i dont like the mobile view"). The header bar on a phone
			 * shows only the logo and this button, so the panel is where people
			 * look for a number; the empty space under the buttons now holds it.
			 */
			$ccs_menu_address = get_theme_mod( 'ccs_contact_address', "The Maidstone Studios, New Cut Road\nMaidstone, Kent ME14 5NZ" );
			$ccs_menu_address = $ccs_menu_address ? trim( preg_replace( '/\s*\n\s*/', ', ', $ccs_menu_address ) ) : '';
			?>
			<?php if ( ! empty( $ccs_contact['phone'] ) || $ccs_menu_address ) : ?>
				<div class="mobile-menu__contact">
					<?php if ( ! empty( $ccs_contact['phone'] ) ) : ?>
						<a class="mobile-menu__phone" href="<?php echo esc_url( $ccs_contact['phone_link'] ); ?>">
							<span class="ccs-badge ccs-badge--sm" aria-hidden="true"><?php echo ccs_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from ccs_icon(). ?></span>
							<span><span class="screen-reader-text"><?php esc_html_e( 'Call', 'ccs-wp-theme' ); ?> </span><?php echo esc_html( $ccs_contact['phone'] ); ?></span>
						</a>
						<?php if ( $ccs_office_hours ) : ?>
							<p class="mobile-menu__hours"><?php echo esc_html( $ccs_office_hours ); ?></p>
						<?php endif; ?>
					<?php endif; ?>
					<?php if ( $ccs_menu_address ) : ?>
						<p class="mobile-menu__address"><?php echo esc_html( $ccs_menu_address ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php // Accessibility menu on its own row under the contact card (client, Dec 2026: inside the card it looked "weird"). ?>
			<?php get_template_part( 'template-parts/a11y-menu', null, array( 'class' => 'a11y-menu--inline', 'id' => 'mobile' ) ); ?>
		</div>
	</div>
</header>

<?php
/*
 * The inline Organization JSON-LD that used to sit here was removed on
 * 2026-08-23. It emitted a third, untyped-@id Organization node describing the
 * same business that the CCS SEO plugin already publishes as
 * #organization, so search engines received three overlapping descriptions of
 * one entity with no way to reconcile them. All structured data now comes from
 * inc/seo-bridge.php (CCS SEO plugin) in a single @graph. Add nothing here — use
 * the ccs_structured_data_organization filter instead.
 */
?>
<div id="content" class="site-content">
