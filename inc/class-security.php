<?php
/**
 * Theme security: headers and optional security event logging.
 *
 * Does not duplicate rate limiting or input validation (handled in form handlers).
 *
 * @package CCS_WP_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CCS_Security {

	/**
	 * Hook into WordPress.
	 */
	public function __construct() {
		add_action( 'template_redirect', array( $this, 'send_security_headers' ), 0 );
		add_action( 'ccs_security_event', array( $this, 'log_security_event' ), 10, 2 );

		/*
		 * Close off the usual ways of finding the site's login name or guessing
		 * its password (security check, Nov 2026). XML-RPC accepted logins and
		 * hundreds of guesses in one request; the public users list and the
		 * ?author=1 archive both gave away the login "admin"; the generator tag
		 * named the WordPress version. The site uses none of them: there are no
		 * plugins, and its posts carry no author pages.
		 */
		add_filter( 'xmlrpc_enabled', '__return_false' );
		add_filter( 'wp_headers', array( $this, 'remove_pingback_header' ) );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wp_generator' );
		add_filter( 'rest_endpoints', array( $this, 'hide_users_endpoints' ) );
		add_action( 'template_redirect', array( $this, 'redirect_author_archives' ), 1 );

		/*
		 * Comments are off (client, Dec 2026). No page shows a comment form, but
		 * WordPress still accepted comments sent straight to it, which is how
		 * spam arrives. Applies to every post, old and new, whatever its own
		 * setting; the editor's Discussion box goes too, as it would do nothing.
		 */
		add_filter( 'comments_open', '__return_false', 20 );
		add_filter( 'pings_open', '__return_false', 20 );
		add_filter( 'feed_links_show_comments_feed', '__return_false' );
		add_action( 'init', array( $this, 'remove_comment_support' ), 100 );
	}

	/**
	 * Take the Discussion box out of the editor for every post type.
	 *
	 * @return void
	 */
	public function remove_comment_support() {
		foreach ( get_post_types_by_support( 'comments' ) as $type ) {
			remove_post_type_support( $type, 'comments' );
		}
		foreach ( get_post_types_by_support( 'trackbacks' ) as $type ) {
			remove_post_type_support( $type, 'trackbacks' );
		}
	}

	/**
	 * Drop the X-Pingback header, which points at the disabled XML-RPC.
	 *
	 * @param array $headers Response headers.
	 * @return array
	 */
	public function remove_pingback_header( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}

	/**
	 * Hide the REST API's users list from visitors who are not logged in.
	 * The editor still has it, because editors are logged in.
	 *
	 * @param array $endpoints REST routes.
	 * @return array
	 */
	public function hide_users_endpoints( $endpoints ) {
		if ( is_user_logged_in() ) {
			return $endpoints;
		}
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
				unset( $endpoints[ $route ] );
			}
		}
		return $endpoints;
	}

	/**
	 * Send author archives (and ?author=1) to the home page, so they no
	 * longer reveal login names. The site has no author pages.
	 *
	 * @return void
	 */
	public function redirect_author_archives() {
		if ( is_author() || isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read only, to redirect.
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}

	/**
	 * Send security-related HTTP headers on front-end responses.
	 *
	 * Runs at template_redirect priority 0 so it runs before cache headers (priority 1).
	 * Skips if headers already sent or in admin.
	 */
	public function send_security_headers() {
		if ( is_admin() || headers_sent() ) {
			return;
		}

		$headers = array(
			'X-Frame-Options'             => 'SAMEORIGIN',
			'X-Content-Type-Options'      => 'nosniff',
			'Referrer-Policy'             => 'strict-origin-when-cross-origin',
			'X-XSS-Protection'            => '1; mode=block', // Legacy; CSP is preferred when used.
			'Content-Security-Policy'     => $this->get_content_security_policy(),
			'Permissions-Policy'         => 'geolocation=(), microphone=(), camera=()',
		);

		/**
		 * Filter security headers before sending.
		 *
		 * @param array $headers Associative array of header name => value.
		 */
		$headers = apply_filters( 'ccs_security_headers', $headers );

		foreach ( $headers as $name => $value ) {
			if ( $value !== '' && $value !== null ) {
				header( sprintf( '%s: %s', $name, $value ), true );
			}
		}
	}

	/**
	 * Build Content-Security-Policy header value.
	 *
	 * Allows same-origin, inline scripts/styles (WordPress and theme patterns).
	 * Filter with ccs_security_headers to override or set to empty to disable CSP.
	 *
	 * @return string
	 */
	private function get_content_security_policy() {
		/*
		 * Named third-party hosts, each for one embed the theme itself ships.
		 * Without them default-src 'self' blocked every one in production, not
		 * just in local preview: the Current Vacancies job portal rendered as an
		 * empty grey box, the About story video could not play, and the live CQC
		 * rating widget never loaded (its static fallback badge showed instead).
		 *
		 * - www.cqc.org.uk: rating widget script, its JSONP callback and its
		 *   stylesheets (template-parts/home/cqc-section.php).
		 * - cvminder.com: job portal iframe (template-parts/careers/cv-minder-embed.php).
		 * - www.youtube-nocookie.com: click-to-load video (assets/js/video-embed.js).
		 * - www.google.com: optional Maps embed set in the Customizer for the
		 *   contact page (ccs_contact_map_embed).
		 *
		 * Analytics hosts (Google Tag Manager, Meta pixel) are not listed here:
		 * CCS_Analytics::allow_tracking_hosts() adds them through the
		 * ccs_content_security_policy filter, and only for the integrations that
		 * have an ID set in the Customizer.
		 */
		$directives = array(
			"default-src 'self'",
			"script-src 'self' 'unsafe-inline' https://www.cqc.org.uk", // WP localize and inline scripts; CQC widget.
			"style-src 'self' 'unsafe-inline' https://www.cqc.org.uk",
			"img-src 'self' data: https:",
			"font-src 'self' data:",
			"connect-src 'self'",
			"frame-src 'self' https://cvminder.com https://www.youtube-nocookie.com https://www.google.com",
			"frame-ancestors 'self'",
			"base-uri 'self'",
			"form-action 'self'",
		);
		$value = implode( '; ', $directives );
		return (string) apply_filters( 'ccs_content_security_policy', $value );
	}

	/**
	 * Log a security event (e.g. failed nonce, rate limit, honeypot).
	 *
	 * Only logs when enabled via constant CCS_LOG_SECURITY or filter ccs_log_security_events.
	 * Does not log request bodies or tokens.
	 *
	 * @param string $event   Event type (e.g. 'nonce_failed', 'rate_limit_exceeded', 'honeypot').
	 * @param array  $context Optional. Safe context (e.g. ip, action). Do not pass raw input.
	 */
	public function log_security_event( $event, $context = array() ) {
		if ( ! $this->is_security_logging_enabled() ) {
			return;
		}

		$event = is_string( $event ) ? $event : 'unknown';
		$context = is_array( $context ) ? $context : array();

		// Never log raw POST or tokens.
		$allowed_keys = array( 'ip', 'action', 'form', 'user_id' );
		$safe = array();
		foreach ( $allowed_keys as $key ) {
			if ( isset( $context[ $key ] ) && is_string( $context[ $key ] ) ) {
				$safe[ $key ] = sanitize_text_field( $context[ $key ] );
			}
		}

		$ip = isset( $safe['ip'] ) ? $safe['ip'] : $this->get_client_ip();
		$line = sprintf(
			"[CCS Security] %s ip=%s",
			$event,
			$ip
		);
		if ( ! empty( $safe ) ) {
			$line .= ' ' . wp_json_encode( $safe );
		}

		if ( defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
			error_log( $line );
		}
	}

	/**
	 * Whether security event logging is enabled.
	 *
	 * @return bool
	 */
	private function is_security_logging_enabled() {
		if ( defined( 'CCS_LOG_SECURITY' ) && CCS_LOG_SECURITY ) {
			return true;
		}
		return (bool) apply_filters( 'ccs_log_security_events', false );
	}

	/**
	 * Get client IP for logging (sanitized, no raw headers).
	 *
	 * @return string
	 */
	private function get_client_ip() {
		$ip = '';
		if ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) && is_string( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
			$parts = array_map( 'trim', explode( ',', $_SERVER['HTTP_X_FORWARDED_FOR'] ) );
			$ip = sanitize_text_field( $parts[0] );
		} elseif ( ! empty( $_SERVER['REMOTE_ADDR'] ) && is_string( $_SERVER['REMOTE_ADDR'] ) ) {
			$ip = sanitize_text_field( $_SERVER['REMOTE_ADDR'] );
		}
		return $ip === '' ? '-' : $ip;
	}
}
